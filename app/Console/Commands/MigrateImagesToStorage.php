<?php

namespace App\Console\Commands;

use App\Models\Activity;
use App\Models\CruiseType;
use App\Models\Destination;
use App\Models\Itinerary;
use App\Models\Monument;
use App\Models\Post;
use App\Models\Setting;
use App\Models\Tour;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MigrateImagesToStorage extends Command
{
    protected $signature = 'site:migrate-images';

    protected $description = 'Copy legacy assets/images paths into storage so Filament uploads can manage them';

    public function handle(): int
    {
        $map = [];

        $convert = function (?string $path) use (&$map): ?string {
            if (! $path) {
                return null;
            }
            $path = ltrim(str_replace('\\', '/', $path), '/');
            if (! str_starts_with($path, 'assets/')) {
                return $path;
            }
            if (isset($map[$path])) {
                return $map[$path];
            }

            $source = public_path($path);
            if (! is_file($source)) {
                $this->warn("Missing: {$path}");

                return $path;
            }

            $name = 'imported/'.Str::slug(pathinfo($path, PATHINFO_FILENAME)).'-'.substr(md5($path), 0, 8).'.'.pathinfo($path, PATHINFO_EXTENSION);
            $dest = storage_path('app/public/'.$name);
            File::ensureDirectoryExists(dirname($dest));
            if (! is_file($dest)) {
                File::copy($source, $dest);
            }
            $map[$path] = $name;
            $this->line("Copied {$path} -> {$name}");

            return $name;
        };

        foreach (Tour::query()->cursor() as $tour) {
            $tour->image = $convert($tour->image);
            $gallery = [];
            foreach ($tour->gallery ?? [] as $item) {
                $gallery[] = $convert(is_string($item) ? $item : ($item['path'] ?? null));
            }
            $tour->gallery = array_values(array_filter($gallery));
            $tour->save();
        }

        foreach ([Monument::class, Destination::class, Itinerary::class, Post::class, Activity::class, CruiseType::class] as $model) {
            foreach ($model::query()->cursor() as $row) {
                if (! isset($row->image)) {
                    continue;
                }
                $row->image = $convert($row->image);
                $row->save();
            }
        }

        foreach (Setting::query()->where('type', 'image')->orWhere('key', 'hero_image')->cursor() as $setting) {
            $setting->value = $convert($setting->value);
            $setting->type = 'image';
            $setting->save();
        }

        Setting::forgetCache();
        $this->info('Done. Images are now on the public disk for Filament uploads.');

        return self::SUCCESS;
    }
}
