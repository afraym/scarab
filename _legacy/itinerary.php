<?php
require __DIR__ . '/includes/bootstrap.php';
$slug = (string) ($_GET['slug'] ?? '');
$item = find_by_slug(itineraries(), $slug);
if (!$item) {
    render_not_found('That itinerary is not on the list.');
}
$pageId = 'itineraries';
$pageTitle = $item['title'] . ' — Itineraries';
$pageDescription = $item['summary'];
$bannerTitle = $item['title'];
$bannerLead = $item['days'] . ' · ' . $item['summary'];
$bannerImage = $item['image'];
$crumbs = [['Home', 'index.php'], ['Itineraries', 'itineraries.php'], [$item['title'], '']];
$book = !empty($item['tour']) ? 'booking.php?tour=' . rawurlencode($item['tour']) : 'booking.php';
require __DIR__ . '/includes/header.php';
?>
<main id="content" class="section-tight">
    <div class="wrap split">
        <article>
            <?php foreach ($item['days_plan'] as $index => $day): ?>
                <div class="day">
                    <div class="day-label"><?= $item['kind'] === 'day' ? 'Part ' . ($index + 1) : 'Day ' . ($index + 1) ?></div>
                    <div>
                        <h3><?= e($day[0]) ?></h3>
                        <p><?= e($day[1]) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </article>
        <aside class="side-card">
            <p class="eyebrow"><?= e($item['days']) ?></p>
            <h2 style="margin-top:0">Use this shape</h2>
            <p>The days can move. The idea is the part worth keeping: one bank of Luxor before you try to do both.</p>
            <a class="btn btn-gold" href="<?= e(url($book)) ?>">Build this trip</a>
        </aside>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
