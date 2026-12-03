<?php

namespace App\Support\Installer;

use RuntimeException;

class EnvWriter
{
    public function write(array $values): void
    {
        $path = base_path('.env');

        if (! file_exists($path)) {
            $example = base_path('.env.example');
            if (! file_exists($example) || ! copy($example, $path)) {
                throw new RuntimeException('Could not create .env from .env.example. Check project permissions.');
            }
        }

        if (! is_writable($path)) {
            throw new RuntimeException('.env is not writable. Set file permission to 640 or 660 temporarily.');
        }

        $contents = (string) file_get_contents($path);

        foreach ($values as $key => $value) {
            $line = $key.'='.$this->escape((string) $value);
            $pattern = '/^'.preg_quote($key, '/').'\s*=.*$/m';

            if (preg_match($pattern, $contents)) {
                $contents = (string) preg_replace($pattern, $line, $contents);
            } else {
                $contents = rtrim($contents).PHP_EOL.$line.PHP_EOL;
            }
        }

        if (file_put_contents($path, $contents, LOCK_EX) === false) {
            throw new RuntimeException('Could not save .env. Check file permissions.');
        }
    }

    private function escape(string $value): string
    {
        if ($value === '') {
            return '';
        }

        // Quoting every value safely handles spaces, #, =, quotes and other
        // characters frequently found in generated MySQL passwords.
        return '"'.str_replace(['\\', '"'], ['\\\\', '\\"'], $value).'"';
    }
}
