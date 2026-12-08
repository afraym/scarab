<?php

/**
 * One-time admin password fix for hosting without SSH/artisan.
 * Upload to public/, open once in the browser, then DELETE this file.
 *
 * URL: https://your-domain/scarap/fix-admin.php
 */

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Hash;

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$email = 'admin@scarabtours.com';
$password = 'password';

$user = \App\Models\User::query()->where('email', $email)->first();

if (! $user) {
    $user = \App\Models\User::query()->create([
        'name' => 'Admin',
        'email' => $email,
        'password' => Hash::make($password),
    ]);
    $created = true;
} else {
    $user->forceFill([
        'password' => Hash::make($password),
    ])->save();
    $created = false;
}

header('Content-Type: text/plain; charset=utf-8');
echo $created ? "Admin user created.\n" : "Admin password reset.\n";
echo "Email: {$email}\n";
echo "Password: {$password}\n";
echo "DELETE this file (public/fix-admin.php) now.\n";
