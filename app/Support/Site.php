<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\File;

class Site
{
    public static function setting(string $key, mixed $default = null): mixed
    {
        return Setting::getValue($key, $default);
    }

    public static function media(?string $path): string
    {
        if (! $path) {
            return asset('assets/images/hero.jpg');
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $path = ltrim(str_replace('\\', '/', $path), '/');

        if (str_starts_with($path, 'assets/')) {
            return asset($path);
        }

        // Legacy DB values: storage/... or Filament disk paths like imported/x.jpg
        if (str_starts_with($path, 'storage/')) {
            $path = substr($path, strlen('storage/'));
        }
        if (str_starts_with($path, 'app/public/')) {
            $path = substr($path, strlen('app/public/'));
        }

        // Prefer static files under public/assets/uploads (works on shared hosting)
        $uploadsRel = 'assets/uploads/'.$path;
        if (is_file(public_path($uploadsRel))) {
            return asset($uploadsRel);
        }

        // Fallbacks
        if (is_file(public_path('storage/'.$path))) {
            return asset('storage/'.$path);
        }

        return url('media/'.$path);
    }

    public static function hero(): array
    {
        $mode = (string) static::setting('hero_mode', 'auto');
        $image = (string) static::setting('hero_image', 'assets/images/hero.jpg');
        $video = null;
        foreach (['media/hero.mp4' => 'video/mp4', 'media/hero.webm' => 'video/webm', 'assets/media/hero.mp4' => 'video/mp4'] as $rel => $mime) {
            if (File::exists(public_path($rel))) {
                $video = ['src' => asset($rel), 'mime' => $mime];
                break;
            }
        }

        $useVideo = $mode === 'video' || ($mode === 'auto' && $video);
        if ($useVideo && $video) {
            return [
                'type' => 'video',
                'src' => $video['src'],
                'mime' => $video['mime'],
                'poster' => static::media($image),
            ];
        }

        return [
            'type' => 'image',
            'src' => static::media($image),
            'poster' => static::media($image),
            'mime' => '',
        ];
    }

    public static function money(float|int|string|null $amount): string
    {
        return '$'.number_format((float) $amount, 0);
    }
}
