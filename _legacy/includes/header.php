<?php
$pageTitle = $pageTitle ?? 'Scarab Tours Egypt';
$pageDescription = $pageDescription ?? 'Nile cruises, a monuments guide, desert safaris, and tailor-made journeys with Scarab Tours Egypt.';
$pageId = $pageId ?? '';
$bannerImage = $bannerImage ?? 'assets/images/hero.jpg';
$crumbs = $crumbs ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($pageDescription) ?>">
    <meta property="og:image" content="<?= e(asset('assets/images/hero.jpg')) ?>">
    <link rel="icon" href="<?= e(asset('assets/favicon.svg')) ?>" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Outfit:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset_v('assets/css/style.css')) ?>">
</head>
<body class="<?= $pageId === 'home' ? 'is-home' : 'is-inner' ?> page-<?= e($pageId !== '' ? $pageId : 'page') ?>">
<a class="skip-link" href="#content">Skip to content</a>
<header class="site-header">
    <div class="header-inner">
        <a class="brand" href="<?= e(url('index.php')) ?>">
            <?= scarab_svg('brand-scarab') ?>
            <span class="brand-name">Scarab Tours</span>
            <span class="brand-country">Egypt</span>
        </a>
        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav">
            <span></span><span></span><span></span>
            <span class="sr-only">Menu</span>
        </button>
        <nav class="nav" id="site-nav" aria-label="Primary">
            <ul class="nav-list">
                <?php foreach (nav_items() as $item): ?>
                    <li class="nav-item<?= !empty($item['children']) ? ' has-sub' : '' ?>">
                        <a class="<?= $pageId === $item['id'] ? 'is-active' : '' ?>" href="<?= e(url($item['href'])) ?>"><?= e($item['label']) ?></a>
                        <?php if (!empty($item['children'])): ?>
                            <div class="dropdown">
                                <?php foreach ($item['children'] as $child): ?>
                                    <a href="<?= e(url($child['href'])) ?>"><?= e($child['label']) ?></a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>
    </div>
</header>
<?php if (!empty($bannerTitle)): ?>
<section class="page-hero" style="background-image:url('<?= e(media($bannerImage)) ?>')">
    <div class="page-hero-shade"></div>
    <div class="wrap page-hero-content">
        <?php if ($crumbs): ?>
            <nav class="crumbs" aria-label="Breadcrumb">
                <?php foreach ($crumbs as $i => $crumb): ?>
                    <?php if ($i > 0): ?><span aria-hidden="true">/</span><?php endif; ?>
                    <?php if (!empty($crumb[1])): ?>
                        <a href="<?= e(url($crumb[1])) ?>"><?= e($crumb[0]) ?></a>
                    <?php else: ?>
                        <span><?= e($crumb[0]) ?></span>
                    <?php endif; ?>
                <?php endforeach; ?>
            </nav>
        <?php endif; ?>
        <h1><?= e($bannerTitle) ?></h1>
        <?php if (!empty($bannerLead)): ?><p><?= e($bannerLead) ?></p><?php endif; ?>
    </div>
</section>
<?php endif; ?>
