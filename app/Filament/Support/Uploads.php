<?php

namespace App\Filament\Support;

use Filament\Forms\Components\FileUpload;

class Uploads
{
    public static function image(string $name, string $directory, string $label = 'Image'): FileUpload
    {
        return FileUpload::make($name)
            ->label($label)
            ->image()
            ->disk('public')
            ->directory($directory)
            ->visibility('public')
            ->imageEditor()
            ->downloadable()
            ->openable()
            ->maxSize(8192)
            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif'])
            ->helperText('Upload an image from your device (JPG, PNG, or WebP).');
    }

    public static function gallery(string $name, string $directory, string $label = 'Photo gallery'): FileUpload
    {
        return static::image($name, $directory, $label)
            ->multiple()
            ->reorderable()
            ->appendFiles()
            ->maxFiles(24)
            ->helperText('Upload several photos. Drag to reorder.');
    }
}
