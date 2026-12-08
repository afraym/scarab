<?php

$src = dirname(__DIR__).'/public/assets/images/logo.png';
$backup = dirname(__DIR__).'/public/assets/images/logo-original.png';

if (! is_file($backup) && is_file($src)) {
    copy($src, $backup);
}

$sourcePath = is_file($backup) ? $backup : $src;
$im = imagecreatefrompng($sourcePath);
if (! $im) {
    fwrite(STDERR, "Failed to load logo\n");
    exit(1);
}

$w = imagesx($im);
$h = imagesy($im);
imagesavealpha($im, true);

$minX = $w;
$minY = $h;
$maxX = 0;
$maxY = 0;
$found = false;

for ($y = 0; $y < $h; $y++) {
    for ($x = 0; $x < $w; $x++) {
        $rgba = imagecolorat($im, $x, $y);
        $a = ($rgba & 0x7F000000) >> 24; // 0 opaque .. 127 transparent
        $r = ($rgba >> 16) & 0xFF;
        $g = ($rgba >> 8) & 0xFF;
        $b = $rgba & 0xFF;

        $isTransparent = $a >= 115;
        $isNearBlack = $r < 28 && $g < 28 && $b < 28;
        if ($isTransparent || $isNearBlack) {
            continue;
        }

        $found = true;
        if ($x < $minX) {
            $minX = $x;
        }
        if ($y < $minY) {
            $minY = $y;
        }
        if ($x > $maxX) {
            $maxX = $x;
        }
        if ($y > $maxY) {
            $maxY = $y;
        }
    }
}

if (! $found) {
    fwrite(STDERR, "No content found\n");
    exit(1);
}

// Small padding so edges aren't clipped, still tight crop
$pad = 8;
$minX = max(0, $minX - $pad);
$minY = max(0, $minY - $pad);
$maxX = min($w - 1, $maxX + $pad);
$maxY = min($h - 1, $maxY + $pad);

$cw = $maxX - $minX + 1;
$ch = $maxY - $minY + 1;

$out = imagecreatetruecolor($cw, $ch);
imagealphablending($out, false);
imagesavealpha($out, true);
$transparent = imagecolorallocatealpha($out, 0, 0, 0, 127);
imagefilledrectangle($out, 0, 0, $cw, $ch, $transparent);
imagealphablending($out, true);
imagecopy($out, $im, 0, 0, $minX, $minY, $cw, $ch);
imagealphablending($out, false);
imagesavealpha($out, true);

imagepng($out, $src, 6);

echo "Cropped {$w}x{$h} -> {$cw}x{$ch} (from {$minX},{$minY})\n";
echo 'Saved '.$src.' ('.filesize($src)." bytes)\n";
