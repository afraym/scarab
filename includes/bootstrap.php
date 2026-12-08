<?php

define('ROOT_PATH', dirname(__DIR__));

$config = require ROOT_PATH . '/includes/config.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require ROOT_PATH . '/includes/data.php';
require ROOT_PATH . '/includes/render.php';

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function base_path(): string
{
    static $base = null;
    if ($base !== null) {
        return $base;
    }
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
    $dir = str_replace('\\', '/', dirname($script));
    $dir = rtrim($dir, '/');
    if ($dir === '' || $dir === '.' || $dir === '/') {
        $base = '';
    } else {
        $base = $dir;
    }
    return $base;
}

function url(string $path = ''): string
{
    $base = base_path();
    if ($path === '' || $path === '/') {
        return ($base === '' ? '/' : $base . '/');
    }
    return $base . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    return url($path);
}

function asset_v(string $path): string
{
    $abs = ROOT_PATH . '/' . ltrim($path, '/');
    $v = is_file($abs) ? (string) filemtime($abs) : '1';
    return asset($path) . '?v=' . $v;
}

function media(string $path): string
{
    $rel = ltrim(str_replace('\\', '/', $path), '/');
    if (!is_file(ROOT_PATH . '/' . $rel)) {
        $rel = 'assets/images/hero.jpg';
    }
    return asset($rel);
}

function money($amount): string
{
    return '$' . number_format((float) $amount, 0);
}

function scarab_svg(string $class = 'scarab-icon'): string
{
    $class = htmlspecialchars($class, ENT_QUOTES, 'UTF-8');
    return '<svg class="' . $class . '" viewBox="0 0 120 72" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"><g fill="currentColor"><path d="M56 30c-8-2-18-8-30-14 6 6 14 10 24 12-10 1-20 0-30-4 8 8 18 12 30 12-6 4-12 10-16 18 8-4 16-10 22-18z"/><path d="M58 36c-14 2-28-2-40-10 10 10 24 14 38 12 0 8-2 16-6 24 6-6 10-16 10-26z"/><path d="M64 30c8-2 18-8 30-14-6 6-14 10-24 12 10 1 20 0 30-4-8 8-18 12-30 12 6 4 12 10 16 18-8-4-16-10-22-18z"/><path d="M62 36c14 2 28-2 40-10-10 10-24 14-38 12 0 8 2 16 6 24-6-6-10-16-10-26z"/><ellipse cx="60" cy="42" rx="7" ry="12"/><circle cx="60" cy="28" r="5.5"/></g></svg>';
}

function icon_svg(string $name): string
{
    $paths = [
        'facebook' => 'M14 8h3V5h-3c-2.2 0-4 1.8-4 4v2H8v3h2v7h3v-7h2.6l.4-3H13v-2c0-.6.4-1 1-1z',
        'instagram' => 'M7 3h10a4 4 0 0 1 4 4v10a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V7a4 4 0 0 1 4-4zm5 4.2A4.8 4.8 0 1 0 16.8 12 4.8 4.8 0 0 0 12 7.2zm6.3-.8a1.1 1.1 0 1 0 1.1 1.1 1.1 1.1 0 0 0-1.1-1.1zM12 9.2A2.8 2.8 0 1 1 9.2 12 2.8 2.8 0 0 1 12 9.2z',
        'youtube' => 'M23 12.2s0-3.2-.4-4.6a3 3 0 0 0-2.1-2.1C18.9 5 12 5 12 5s-6.9 0-8.5.5a3 3 0 0 0-2.1 2.1C1 9 1 12.2 1 12.2s0 3.2.4 4.6a3 3 0 0 0 2.1 2.1C5.1 19.4 12 19.4 12 19.4s6.9 0 8.5-.5a3 3 0 0 0 2.1-2.1c.4-1.4.4-4.6.4-4.6zM9.8 15.5v-6.6l6.2 3.3z',
        'whatsapp' => 'M12 3a9 9 0 0 0-7.8 13.5L3 21l4.7-1.2A9 9 0 1 0 12 3zm5.2 12.7c-.2.6-1.2 1.1-1.7 1.2-.4.1-.9.2-1.5 0-.3-.1-.7-.2-1.2-.5-2.1-.9-3.5-3-3.6-3.1-.1-.2-.9-1.2-.9-2.3s.6-1.6.8-1.8.4-.3.6-.3h.4c.1 0 .3 0 .5.4.2.5.6 1.6.7 1.7.1.1.1.3 0 .4-.1.2-.2.3-.3.5l-.2.3c-.1.1-.2.2-.1.4.1.2.6 1 1.3 1.6.9.8 1.6 1 1.8 1.1.2.1.3.1.4 0s.5-.6.6-.8.3-.2.5-.1 1.2.6 1.4.7.3.2.4.3.1.5 0 1.1z',
        'mail' => 'M3 6h18v12H3V6zm9 6L4.5 7.5h15L12 12z',
        'pin' => 'M12 2a7 7 0 0 0-7 7c0 5.2 7 13 7 13s7-7.8 7-13a7 7 0 0 0-7-7zm0 9.5A2.5 2.5 0 1 1 14.5 9 2.5 2.5 0 0 1 12 11.5z',
        'phone' => 'M7 3h3l1.5 4-2 1.5a12 12 0 0 0 6 6L17 13l4 1.5V18a2 2 0 0 1-2 2A15 15 0 0 1 4 5a2 2 0 0 1 2-2z',
    ];
    $d = $paths[$name] ?? '';
    return '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="' . $d . '"/></svg>';
}

function travelers_label(int $adults, int $children): string
{
    $a = $adults . ' ' . ($adults === 1 ? 'Adult' : 'Adults');
    $c = $children . ' ' . ($children === 1 ? 'Child' : 'Children');
    return $a . ', ' . $c;
}

function nav_items(): array
{
    return [
        ['id' => 'home', 'label' => 'Home', 'href' => 'index.php'],
        ['id' => 'nile', 'label' => 'Nile Cruises', 'href' => 'nile-cruises.php', 'children' => [
            ['label' => 'All Nile cruises', 'href' => 'nile-cruises.php'],
            ['label' => 'Standard & Luxury', 'href' => 'cruise.php?type=standard'],
            ['label' => 'Dahabiya', 'href' => 'cruise.php?type=dahabiya'],
            ['label' => 'Sandal', 'href' => 'cruise.php?type=sandal'],
            ['label' => 'Felucca', 'href' => 'cruise.php?type=felucca'],
        ]],
        ['id' => 'monuments', 'label' => 'Monuments', 'href' => 'monuments.php', 'children' => [
            ['label' => 'Monuments guide', 'href' => 'monuments.php'],
            ['label' => 'Cairo', 'href' => 'destination.php?slug=cairo'],
            ['label' => 'Luxor', 'href' => 'destination.php?slug=luxor'],
            ['label' => 'Aswan', 'href' => 'destination.php?slug=aswan'],
        ]],
        ['id' => 'itineraries', 'label' => 'Itineraries', 'href' => 'itineraries.php'],
        ['id' => 'desert', 'label' => 'Desert & Safari', 'href' => 'desert-safari.php', 'children' => [
            ['label' => 'Desert trips', 'href' => 'desert-safari.php'],
            ['label' => 'Safari & activities', 'href' => 'safari-activities.php'],
        ]],
        ['id' => 'blog', 'label' => 'Blog', 'href' => 'blog.php'],
        ['id' => 'booking', 'label' => 'Booking', 'href' => 'booking.php'],
        ['id' => 'contact', 'label' => 'Contact', 'href' => 'contact.php'],
    ];
}

function find_by_slug(array $items, string $slug): ?array
{
    foreach ($items as $item) {
        if (($item['slug'] ?? '') === $slug) {
            return $item;
        }
    }
    return null;
}

function hero_media(): array
{
    global $config;
    $mode = $config['hero_mode'] ?? 'auto';
    $image = 'assets/images/hero.jpg';
    $candidates = [
        'assets/media/hero.mp4' => 'video/mp4',
        'assets/media/hero.webm' => 'video/webm',
    ];
    $video = null;
    foreach ($candidates as $rel => $mime) {
        if (is_file(ROOT_PATH . '/' . $rel)) {
            $video = ['src' => asset($rel), 'mime' => $mime];
            break;
        }
    }
    $useVideo = $mode === 'video' || ($mode === 'auto' && $video !== null);
    if ($useVideo && $video !== null) {
        return [
            'type' => 'video',
            'src' => $video['src'],
            'mime' => $video['mime'],
            'poster' => asset($image),
        ];
    }
    return [
        'type' => 'image',
        'src' => asset($image),
        'poster' => asset($image),
        'mime' => '',
    ];
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_ok(): bool
{
    $sent = (string) ($_POST['csrf'] ?? '');
    $real = (string) ($_SESSION['csrf'] ?? '');
    return $real !== '' && hash_equals($real, $sent);
}

function clean_text(string $value, int $max): string
{
    $value = trim(preg_replace('/\s+/', ' ', $value) ?? '');
    if (strlen($value) > $max) {
        $value = substr($value, 0, $max);
    }
    return $value;
}

function save_inquiry(array $row): bool
{
    $dir = ROOT_PATH . '/data';
    if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
        return false;
    }
    $file = $dir . '/inquiries.json';
    $fh = fopen($file, 'c+');
    if ($fh === false) {
        return false;
    }
    flock($fh, LOCK_EX);
    $raw = stream_get_contents($fh);
    $list = json_decode($raw ?: '[]', true);
    if (!is_array($list)) {
        $list = [];
    }
    $list[] = $row;
    rewind($fh);
    ftruncate($fh, 0);
    fwrite($fh, json_encode($list, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    fflush($fh);
    flock($fh, LOCK_UN);
    fclose($fh);
    return true;
}

function render_not_found(string $message): void
{
    global $config;
    http_response_code(404);
    $pageTitle = 'Page not found — Scarab Tours Egypt';
    $pageDescription = $message;
    $pageId = '';
    $bannerTitle = 'Page not found';
    $bannerLead = $message;
    $bannerImage = 'assets/images/hero.jpg';
    $crumbs = [
        ['Home', 'index.php'],
        ['Not found', ''],
    ];
    require ROOT_PATH . '/includes/header.php';
    echo '<main class="section"><div class="wrap narrow prose"><p>' . e($message) . '</p><p><a class="btn btn-gold" href="' . e(url('index.php')) . '">Back to Home</a></p></div></main>';
    require ROOT_PATH . '/includes/footer.php';
    exit;
}

function trip_preset_from_request(): array
{
    $preset = [
        'style' => 'cruise',
        'boat' => 'luxury',
        'days' => 5,
        'adults' => 2,
        'children' => 0,
        'destinations' => ['luxor', 'aswan'],
        'activities' => [],
        'start' => '',
        'end' => '',
        'tour' => '',
    ];
    $tourSlug = clean_text((string) ($_GET['tour'] ?? ''), 80);
    if ($tourSlug !== '') {
        $tour = find_by_slug(tours(), $tourSlug);
        if ($tour && !empty($tour['preset'])) {
            $preset = array_merge($preset, $tour['preset']);
            $preset['tour'] = $tourSlug;
        }
    }
    $styles = array_keys(style_options());
    $boats = array_keys(boat_options());
    $places = array_keys(destination_options());
    $addons = array_keys(trip_rates()['activities']);
    if (isset($_GET['style']) && in_array($_GET['style'], $styles, true)) {
        $preset['style'] = $_GET['style'];
    }
    if (isset($_GET['boat']) && in_array($_GET['boat'], $boats, true)) {
        $preset['boat'] = $_GET['boat'];
    }
    if (isset($_GET['days'])) {
        $preset['days'] = max(1, min(14, (int) $_GET['days']));
    }
    if (isset($_GET['adults'])) {
        $preset['adults'] = max(1, min(12, (int) $_GET['adults']));
    }
    if (isset($_GET['children'])) {
        $preset['children'] = max(0, min(10, (int) $_GET['children']));
    }
    if (isset($_GET['start'])) {
        $preset['start'] = clean_text((string) $_GET['start'], 20);
    }
    if (isset($_GET['end'])) {
        $preset['end'] = clean_text((string) $_GET['end'], 20);
    }
    if (isset($_GET['activity']) && in_array($_GET['activity'], $addons, true)) {
        $preset['activities'] = [$_GET['activity']];
    }
    if (!empty($_GET['place']) && in_array($_GET['place'], $places, true)) {
        $preset['destinations'] = [$_GET['place']];
    }
    return $preset;
}
