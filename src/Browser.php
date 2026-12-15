<?php

declare(strict_types=1);

namespace App;

class Browser
{
    public function open(string $url): bool
    {
        $command = match (PHP_OS_FAMILY) {
            'Windows' => 'start ""',
            'Darwin' => 'open',
            default => 'xdg-open',
        };
        exec($command . ' ' . escapeshellarg($url), $output, $code);
        return $code === 0;
    }
}
