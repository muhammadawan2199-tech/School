<?php

namespace App\Support\Installer;

class RequirementsChecker
{
    public function report(): array
    {
        return [
            'php' => [
                'label' => 'PHP 8.2 or newer',
                'current' => PHP_VERSION,
                'passed' => version_compare(PHP_VERSION, '8.2.0', '>='),
            ],
            'extensions' => $this->extensions(),
            'permissions' => $this->permissions(),
        ];
    }

    public function allPassed(): bool
    {
        $report = $this->report();

        if (! $report['php']['passed']) {
            return false;
        }

        foreach (array_merge($report['extensions'], $report['permissions']) as $item) {
            if (! $item['passed']) {
                return false;
            }
        }

        return true;
    }

    private function extensions(): array
    {
        $required = [
            'bcmath', 'ctype', 'curl', 'fileinfo', 'gd', 'json', 'mbstring',
            'openssl', 'pdo', 'pdo_mysql', 'tokenizer', 'xml', 'zip',
        ];

        return array_map(
            fn (string $extension) => [
                'label' => $extension,
                'passed' => extension_loaded($extension),
            ],
            $required,
        );
    }

    private function permissions(): array
    {
        $paths = [
            'Project root (.env creation)' => base_path(),
            'storage' => storage_path(),
            'storage/app' => storage_path('app'),
            'storage/framework' => storage_path('framework'),
            'storage/logs' => storage_path('logs'),
            'bootstrap/cache' => base_path('bootstrap/cache'),
        ];

        return array_map(
            fn (string $path, string $label) => [
                'label' => $label,
                'path' => $path,
                'passed' => is_dir($path) && is_writable($path),
            ],
            $paths,
            array_keys($paths),
        );
    }
}
