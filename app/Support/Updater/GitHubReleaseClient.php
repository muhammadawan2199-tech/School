<?php

namespace App\Support\Updater;

use App\Models\Setting;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class GitHubReleaseClient
{
    public function latest(): array
    {
        [$owner, $repository] = $this->repository();

        $response = $this->client()->get("https://api.github.com/repos/{$owner}/{$repository}/releases/latest");

        if ($response->status() === 404) {
            throw new RuntimeException('No published GitHub release was found. Create a release before using automatic updates.');
        }

        $response->throw();
        $release = $response->json();

        if (empty($release['tag_name']) || empty($release['zipball_url'])) {
            throw new RuntimeException('The latest GitHub release is missing its tag or ZIP download URL.');
        }

        return [
            'version' => ltrim((string) $release['tag_name'], 'vV'),
            'tag' => (string) $release['tag_name'],
            'name' => (string) ($release['name'] ?: $release['tag_name']),
            'notes' => (string) ($release['body'] ?? ''),
            'published_at' => $release['published_at'] ?? null,
            'zipball_url' => (string) $release['zipball_url'],
            'html_url' => (string) ($release['html_url'] ?? ''),
        ];
    }

    public function download(string $url, string $destination): void
    {
        [$owner, $repository] = $this->repository();
        $expectedPrefix = "https://api.github.com/repos/{$owner}/{$repository}/zipball/";

        if (! str_starts_with($url, $expectedPrefix)) {
            throw new RuntimeException('The update download URL does not match the configured repository.');
        }

        $response = $this->client()->withOptions(['sink' => $destination])->get($url);
        $response->throw();

        if (! file_exists($destination) || filesize($destination) < 1000) {
            throw new RuntimeException('The downloaded update archive is invalid or empty.');
        }
    }

    private function client(): PendingRequest
    {
        $request = Http::acceptJson()
            ->withHeaders(['X-GitHub-Api-Version' => '2022-11-28'])
            ->withUserAgent('School-Management-System-Updater')
            ->timeout(60)
            ->retry(2, 500);

        if ($token = Setting::valueFor('github_token')) {
            $request = $request->withToken($token);
        }

        return $request;
    }

    private function repository(): array
    {
        $owner = trim((string) Setting::valueFor('github_owner', 'muhammadawan2199-tech'));
        $repository = trim((string) Setting::valueFor('github_repository', 'School'));

        if (! preg_match('/^[A-Za-z0-9_.-]+$/', $owner) || ! preg_match('/^[A-Za-z0-9_.-]+$/', $repository)) {
            throw new RuntimeException('The configured GitHub owner or repository name is invalid.');
        }

        return [$owner, $repository];
    }
}
