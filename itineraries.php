<?php
require __DIR__ . '/includes/bootstrap.php';
$pageId = 'itineraries';
$pageTitle = 'Itineraries & Day Programs — Scarab Tours Egypt';
$pageDescription = 'Multi-day routes and single days in Cairo, Luxor, and Aswan. Built around the heat, not around filling every hour.';
$bannerTitle = 'Itineraries & Day Programs';
$bannerLead = 'Longer routes for a first visit, and single days when you already know where you are sleeping.';
$bannerImage = 'assets/images/hero.jpg';
$crumbs = [['Home', 'index.php'], ['Itineraries', '']];
require __DIR__ . '/includes/header.php';
?>
<main id="content" class="section-tight">
    <div class="wrap">
        <div class="filters" data-filter-group="#itinerary-grid" data-query="kind">
            <button class="chip is-active" type="button" data-filter="all">All</button>
            <button class="chip" type="button" data-filter="multi">Multi-day</button>
            <button class="chip" type="button" data-filter="day">Day programs</button>
        </div>
        <div class="cards-3" id="itinerary-grid">
            <?php foreach (itineraries() as $item): ?>
                <a class="info-card" data-item="<?= e($item['kind']) ?>" href="<?= e(url('itinerary.php?slug=' . $item['slug'])) ?>">
                    <span class="info-card-media"><img src="<?= e(media($item['image'])) ?>" alt="" loading="lazy"></span>
                    <span class="info-card-body">
                        <span class="tag"><?= e($item['days']) ?></span>
                        <h3><?= e($item['title']) ?></h3>
                        <p><?= e($item['summary']) ?></p>
                    </span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
