<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class PublishStorage extends Command
{
    protected $signature = 'site:publish-storage';

    protected $description = 'Copy storage/app/public files into public/storage (for hosts that cannot symlink)';

    public function handle(): int
    {
        $sources = [
            storage_path('app/public'),
            public_path('assets/uploads'),
        ];
        $targets = [
            public_path('assets/uploads'),
            public_path('storage'),
        ];

        $copied = false;
        foreach ($sources as $from) {
            if (! File::isDirectory($from)) {
                continue;
            }
            foreach ($targets as $to) {
                if ($from === $to) {
                    continue;
                }
                if (is_link($to) || $this->isJunction($to)) {
                    continue;
                }
                File::ensureDirectoryExists($to);
                File::copyDirectory($from, $to);
                $copied = true;
                $this->line("Synced {$from} -> {$to}");
            }
        }

        if (! $copied) {
            $this->warn('Nothing to sync. Ensure storage/app/public or assets/uploads has files.');

            return self::FAILURE;
        }

        $this->info('Media published to public/assets/uploads (no storage:link needed).');

        return self::SUCCESS;
    }

    protected function isJunction(string $path): bool
    {
        if (! file_exists($path) || is_file($path)) {
            return false;
        }

        // Windows junctions report as directories but are not is_link(); detect via realpath mismatch.
        $real = realpath($path);
        $parent = realpath(dirname($path));

        return is_string($real) && is_string($parent) && ! str_starts_with($real, $parent.DIRECTORY_SEPARATOR.'storage');
    }
}
