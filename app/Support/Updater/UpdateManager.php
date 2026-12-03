<?php

namespace App\Support\Updater;

use App\Models\ActivityLog;
use App\Models\Setting;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use RuntimeException;
use Symfony\Component\Process\Process;
use ZipArchive;

class UpdateManager
{
    public function __construct(private readonly GitHubReleaseClient $github)
    {
    }

    public function preflight(): array
    {
        $checks = [
            'zip' => ['label' => 'ZIP extension', 'passed' => class_exists(ZipArchive::class)],
            'storage' => ['label' => 'Writable storage', 'passed' => is_writable(storage_path())],
            'root' => ['label' => 'Writable project files', 'passed' => is_writable(base_path())],
            'env' => ['label' => '.env exists and is readable', 'passed' => is_readable(base_path('.env'))],
            'lock' => ['label' => 'Installation lock exists', 'passed' => file_exists(storage_path('app/installed.lock'))],
            'composer' => ['label' => 'Composer command is available', 'passed' => $this->composerAvailable()],
        ];

        $free = @disk_free_space(base_path());
        $checks['disk'] = [
            'label' => 'At least 250 MB free disk space',
            'passed' => $free === false || $free >= 250 * 1024 * 1024,
        ];

        return $checks;
    }

    public function canUpdate(): bool
    {
        foreach ($this->preflight() as $check) {
            if (! $check['passed']) {
                return false;
            }
        }
        return true;
    }

    public function apply(array $release): void
    {
        $current = (string) Setting::valueFor('app_version', '1.0.0');
        $target = (string) $release['version'];

        if (! preg_match('/^\d+\.\d+\.\d+(?:[-+][0-9A-Za-z.-]+)?$/', $target)) {
            throw new RuntimeException('The release tag must be semantic, for example v1.1.0.');
        }

        if (version_compare($target, $current, '<=')) {
            throw new RuntimeException("Version {$target} is not newer than installed version {$current}.");
        }

        if (! $this->canUpdate()) {
            throw new RuntimeException('One or more update preflight checks failed.');
        }

        $work = storage_path('app/update-work/'.date('YmdHis'));
        $archive = $work.'/release.zip';
        $extract = $work.'/extract';
        $backup = $work.'/backup';
        File::ensureDirectoryExists($extract);
        File::ensureDirectoryExists($backup);

        $oldBatch = (int) (\Illuminate\Support\Facades\DB::table('migrations')->max('batch') ?? 0);
        $down = false;

        try {
            $this->github->download($release['zipball_url'], $archive);
            $source = $this->extractAndValidate($archive, $extract);
            $this->backupApplication($backup);

            Artisan::call('down', ['--retry' => 60]);
            $down = true;

            $this->copyRelease($source);
            $this->runComposer();
            Artisan::call('migrate', ['--force' => true]);
            Artisan::call('db:seed', ['--force' => true]);
            Artisan::call('optimize:clear');

            if (! file_exists(base_path('artisan')) || ! file_exists(base_path('composer.json'))) {
                throw new RuntimeException('Post-update application smoke check failed.');
            }

            Setting::put('app_version', $target, false, 'system');
            Setting::put('last_update_at', now()->toIso8601String(), false, 'system');
            ActivityLog::record('system.updated', null, null, ['from' => $current, 'to' => $target]);
        } catch (\Throwable $exception) {
            if (is_dir($backup.'/application')) {
                $this->restoreApplication($backup.'/application');
                try {
                    $newBatch = (int) (\Illuminate\Support\Facades\DB::table('migrations')->max('batch') ?? 0);
                    while ($newBatch > $oldBatch) {
                        Artisan::call('migrate:rollback', ['--force' => true, '--step' => 1]);
                        $newBatch = (int) (\Illuminate\Support\Facades\DB::table('migrations')->max('batch') ?? 0);
                    }
                    $this->runComposer();
                    Artisan::call('optimize:clear');
                } catch (\Throwable $rollbackError) {
                    report($rollbackError);
                }
            }

            ActivityLog::record('system.update_failed', null, null, ['target' => $target, 'error' => $exception->getMessage()]);
            throw $exception;
        } finally {
            if ($down) {
                Artisan::call('up');
            }
            File::deleteDirectory($work.'/extract');
            @unlink($archive);
        }
    }

    private function extractAndValidate(string $archive, string $destination): string
    {
        $zip = new ZipArchive();
        if ($zip->open($archive) !== true) {
            throw new RuntimeException('Could not open the update ZIP.');
        }
        if (! $zip->extractTo($destination)) {
            $zip->close();
            throw new RuntimeException('Could not extract the update ZIP.');
        }
        $zip->close();

        $directories = collect(File::directories($destination));
        $source = $directories->count() === 1 ? $directories->first() : $destination;

        if (! file_exists($source.'/artisan') || ! file_exists($source.'/composer.json')) {
            throw new RuntimeException('The release is not a valid School Management System package.');
        }

        $composer = json_decode((string) file_get_contents($source.'/composer.json'), true);
        if (($composer['name'] ?? '') !== 'school/management-system') {
            throw new RuntimeException('Package identity verification failed.');
        }

        return $source;
    }

    private function backupApplication(string $backup): void
    {
        $target = $backup.'/application';
        File::ensureDirectoryExists($target);

        foreach (File::directories(base_path()) as $directory) {
            $name = basename($directory);
            if (in_array($name, ['storage', 'vendor', '.git'], true)) {
                continue;
            }
            File::copyDirectory($directory, $target.'/'.$name);
        }

        foreach (File::files(base_path()) as $file) {
            if ($file->getFilename() === '.env') {
                continue;
            }
            File::copy($file->getPathname(), $target.'/'.$file->getFilename());
        }
    }

    private function copyRelease(string $source): void
    {
        foreach (File::directories($source) as $directory) {
            $name = basename($directory);
            if (in_array($name, ['storage', 'vendor', '.git'], true)) {
                continue;
            }
            File::copyDirectory($directory, base_path($name));
        }

        foreach (File::files($source) as $file) {
            if (in_array($file->getFilename(), ['.env', 'installed.lock'], true)) {
                continue;
            }
            File::copy($file->getPathname(), base_path($file->getFilename()));
        }
    }

    private function restoreApplication(string $source): void
    {
        foreach (File::directories($source) as $directory) {
            File::copyDirectory($directory, base_path(basename($directory)));
        }
        foreach (File::files($source) as $file) {
            File::copy($file->getPathname(), base_path($file->getFilename()));
        }
    }

    private function composerAvailable(): bool
    {
        try {
            $process = Process::fromShellCommandline('composer --version', base_path());
            $process->setTimeout(20)->run();
            return $process->isSuccessful();
        } catch (\Throwable) {
            return false;
        }
    }

    private function runComposer(): void
    {
        $process = Process::fromShellCommandline(
            'composer install --no-dev --prefer-dist --no-interaction --optimize-autoloader',
            base_path(),
        );
        $process->setTimeout(600)->run();

        if (! $process->isSuccessful()) {
            throw new RuntimeException('Composer failed: '.trim($process->getErrorOutput() ?: $process->getOutput()));
        }
    }
}
