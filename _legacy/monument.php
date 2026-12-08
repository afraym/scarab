<?php
require __DIR__ . '/includes/bootstrap.php';
$slug = (string) ($_GET['slug'] ?? '');
$monument = find_by_slug(monuments(), $slug);
if (!$monument) {
    render_not_found('That monument is not in the guide.');
}
$pageId = 'monuments';
$pageTitle = $monument['title'] . ' — Monuments Guide';
$pageDescription = $monument['summary'];
$bannerTitle = $monument['title'];
$bannerLead = $monument['place'] . ' · ' . $monument['summary'];
$bannerImage = $monument['image'];
$crumbs = [['Home', 'index.php'], ['Monuments', 'monuments.php'], [$monument['title'], '']];
require __DIR__ . '/includes/header.php';
?>
<main id="content" class="section-tight">
    <div class="wrap split">
        <article class="prose">
            <h2>What to look at</h2>
            <ul class="checklist">
                <?php foreach ($monument['see'] as $item): ?><li><?= e($item) ?></li><?php endforeach; ?>
            </ul>
            <h2>Before you go</h2>
            <ul class="checklist">
                <?php foreach ($monument['tips'] as $item): ?><li><?= e($item) ?></li><?php endforeach; ?>
            </ul>
        </article>
        <aside class="side-card">
            <p class="eyebrow"><?= e($monument['place']) ?></p>
            <h2 style="margin-top:0">See it with a guide</h2>
            <p>Tell us the city and the days. We will not add this to a day that is already full.</p>
            <a class="btn btn-gold" href="<?= e(url('booking.php?style=monuments&place=' . rawurlencode($monument['region'] === 'nile' ? 'luxor' : $monument['region']))) ?>">Add to a journey</a>
            <p style="margin-top:16px"><a href="<?= e(url('monuments.php?region=' . rawurlencode($monument['region']))) ?>">More in this region</a></p>
        </aside>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
