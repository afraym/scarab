<?php
require __DIR__ . '/includes/bootstrap.php';
$key = (string) ($_GET['type'] ?? '');
$types = cruise_types();
if (!isset($types[$key])) {
    render_not_found('That Nile boat is not in the fleet guide.');
}
$type = $types[$key];
$pageId = 'nile';
$pageTitle = $type['title'] . ' — Scarab Tours Egypt';
$pageDescription = $type['lead'];
$bannerTitle = $type['title'];
$bannerLead = $type['lead'];
$bannerImage = $type['image'];
$crumbs = [['Home', 'index.php'], ['Nile Cruises', 'nile-cruises.php'], [$type['title'], '']];
$related = array_values(array_filter(tours(), function ($tour) use ($type) {
    return in_array($tour['boat'], $type['boats'], true);
}));
require __DIR__ . '/includes/header.php';
?>
<main id="content" class="section-tight">
    <div class="wrap split">
        <article class="prose">
            <ul class="checklist">
                <?php foreach ($type['points'] as $point): ?>
                    <li><?= e($point) ?></li>
                <?php endforeach; ?>
            </ul>
            <h2>Weeks you can book</h2>
            <div class="cards-2">
                <?php foreach ($related as $tour): ?>
                    <?php render_tour_card($tour); ?>
                <?php endforeach; ?>
            </div>
        </article>
        <aside class="side-card">
            <p class="eyebrow">Plan it</p>
            <h2 style="margin-top:0">Ask for this boat</h2>
            <p>Tell us the month and the number of people. We answer with a real cabin, not a range that moves later.</p>
            <a class="btn btn-gold" href="<?= e(url('booking.php?style=cruise&boat=' . rawurlencode($type['boats'][0]))) ?>">Build this cruise</a>
        </aside>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
