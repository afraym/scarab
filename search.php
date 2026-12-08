<?php
require __DIR__ . '/includes/bootstrap.php';
$query = [
    'from' => clean_text((string) ($_GET['from'] ?? ''), 20),
    'to' => clean_text((string) ($_GET['to'] ?? ''), 20),
    'trip' => clean_text((string) ($_GET['trip'] ?? 'any'), 40),
    'place' => clean_text((string) ($_GET['place'] ?? 'any'), 40),
    'adults' => max(1, (int) ($_GET['adults'] ?? 2)),
    'children' => max(0, (int) ($_GET['children'] ?? 0)),
];
$results = search_tours($query);
$pageId = '';
$pageTitle = 'Search Tours — Scarab Tours Egypt';
$pageDescription = 'Find a Nile cruise, a Cairo day, or a desert camp that fits the dates and the places you chose.';
$bannerTitle = 'Search Tours';
$bannerLead = 'The dates travel with you into the request. We do not pretend a cabin is held until you ask for it.';
$bannerImage = 'assets/images/hero.jpg';
$crumbs = [['Home', 'index.php'], ['Search', '']];
require __DIR__ . '/includes/header.php';
?>
<main id="content" class="section-tight">
    <div class="wrap search-slot">
        <?php render_search_form($query); ?>
    </div>
    <div class="wrap" style="margin-top:28px">
        <p class="lead"><?= count($results) ?> journey<?= count($results) === 1 ? '' : 's' ?><?php if ($query['from'] !== ''): ?> from <?= e($query['from']) ?><?php endif; ?> · <?= e(travelers_label($query['adults'], $query['children'])) ?></p>
        <?php if (!$results): ?>
            <div class="note">Nothing matched those filters. Widen the places, or <a href="<?= e(url('booking.php')) ?>">describe the week in the customizer</a>.</div>
        <?php else: ?>
            <div class="cards-3">
                <?php foreach ($results as $tour): ?>
                    <?php render_tour_card($tour); ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
