<?php
require __DIR__ . '/includes/bootstrap.php';
$slug = (string) ($_GET['slug'] ?? '');
$places = destinations();
if (!isset($places[$slug])) {
    render_not_found('That city is not on this map.');
}
$place = $places[$slug];
$pageId = 'monuments';
$pageTitle = $place['title'] . ' — Scarab Tours Egypt';
$pageDescription = $place['lead'];
$bannerTitle = $place['title'];
$bannerLead = $place['lead'];
$bannerImage = $place['image'];
$crumbs = [['Home', 'index.php'], [$place['title'], '']];
$monumentsHere = array_values(array_filter(monuments(), function ($monument) use ($place) {
    return $monument['region'] === $place['region'];
}));
$toursHere = array_values(array_filter(tours(), function ($tour) use ($slug) {
    return in_array($slug, $tour['places'], true);
}));
require __DIR__ . '/includes/header.php';
?>
<main id="content" class="section-tight">
    <div class="wrap prose" style="margin-bottom:28px">
        <?php render_blocks($place['text']); ?>
    </div>
    <?php if ($monumentsHere): ?>
        <div class="wrap" style="margin-bottom:28px">
            <h2>In the guide</h2>
            <div class="cards-3">
                <?php foreach ($monumentsHere as $monument): ?>
                    <a class="info-card" href="<?= e(url('monument.php?slug=' . $monument['slug'])) ?>">
                        <span class="info-card-media"><img src="<?= e(media($monument['image'])) ?>" alt="" loading="lazy"></span>
                        <span class="info-card-body">
                            <h3><?= e($monument['title']) ?></h3>
                            <p><?= e($monument['summary']) ?></p>
                        </span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
    <?php if ($toursHere): ?>
        <div class="wrap">
            <h2>Journeys that include <?= e($place['title']) ?></h2>
            <div class="cards-3">
                <?php foreach ($toursHere as $tour): ?>
                    <?php render_tour_card($tour); ?>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
