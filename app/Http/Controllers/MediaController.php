<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class MediaController extends Controller
{
    /**
     * Serve uploaded/public disk files without needing storage:link.
     */
    public function show(Request $request, string $path): BinaryFileResponse
    {
        $path = str_replace('\\', '/', $path);
        $path = ltrim($path, '/');

        if ($path === '' || str_contains($path, '..')) {
            abort(404);
        }

        $full = storage_path('app/public/'.$path);

        if (! is_file($full)) {
            // Fallback for hosts that only uploaded public/storage copies.
            $fallback = public_path('storage/'.$path);
            if (! is_file($fallback)) {
                abort(404);
            }
            $full = $fallback;
        }

        $mime = File::mimeType($full) ?: 'application/octet-stream';

        return response()->file($full, [
            'Content-Type' => $mime,
            'Cache-Control' => 'public, max-age=2592000',
        ]);
    }
}
