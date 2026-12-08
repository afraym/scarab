<?php
require __DIR__ . '/includes/bootstrap.php';
$slug = (string) ($_GET['slug'] ?? '');
$tour = find_by_slug(tours(), $slug);
if (!$tour) {
    render_not_found('That journey is not on the list.');
}
$ids = ['nile' => 'nile', 'monuments' => 'monuments', 'desert' => 'desert', 'journey' => 'itineraries'];
$pageId = $ids[$tour['category']] ?? 'home';
$pageTitle = $tour['title'] . ' — Scarab Tours Egypt';
$pageDescription = $tour['summary'];
$bannerTitle = $tour['title'];
$bannerLead = $tour['days_label'] . ' · From ' . money($tour['price']) . ' per person';
$bannerImage = $tour['image'];
$crumbs = [['Home', 'index.php'], [$tour['title'], '']];
require __DIR__ . '/includes/header.php';
?>
<main id="content" class="section-tight">
    <div class="wrap split">
        <article>
            <p class="lead"><?= e($tour['summary']) ?></p>
            <h2>Highlights</h2>
            <ul class="checklist">
                <?php foreach ($tour['highlights'] as $item): ?><li><?= e($item) ?></li><?php endforeach; ?>
            </ul>
            <h2>The days</h2>
            <?php foreach ($tour['itinerary'] as $index => $day): ?>
                <div class="day">
                    <div class="day-label">Day <?= $index + 1 ?></div>
                    <div>
                        <h3><?= e($day[0]) ?></h3>
                        <p><?= e($day[1]) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
            <div class="cards-2" style="margin-top:22px">
                <div class="panel">
                    <h3>Included</h3>
                    <ul class="checklist"><?php foreach ($tour['included'] as $item): ?><li><?= e($item) ?></li><?php endforeach; ?></ul>
                </div>
                <div class="panel">
                    <h3>Not included</h3>
                    <ul class="checklist"><?php foreach ($tour['excluded'] as $item): ?><li><?= e($item) ?></li><?php endforeach; ?></ul>
                </div>
            </div>
        </article>
        <aside class="side-card">
            <p class="price"><?= e(money($tour['price'])) ?></p>
            <p class="fine">From, per person · <?= e($tour['days_label']) ?></p>
            <p><?= e($tour['summary']) ?></p>
            <a class="btn btn-gold" href="<?= e(url('booking.php?tour=' . rawurlencode($tour['slug']))) ?>">Book Now</a>
        </aside>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
