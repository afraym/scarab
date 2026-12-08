<?php
require __DIR__ . '/includes/bootstrap.php';
$pageId = 'desert';
$pageTitle = 'Safari & Activities — Scarab Tours Egypt';
$pageDescription = 'Sunrise balloons over Luxor, a camel or a horse at Giza, felucca sunset, quad bikes, and a Red Sea day.';
$bannerTitle = 'Safari & Activities';
$bannerLead = 'Hours, not weeks. Add one to a cruise day, or build a short stay out of them.';
$bannerImage = 'assets/images/balloon.jpg';
$crumbs = [['Home', 'index.php'], ['Safari & Activities', '']];
require __DIR__ . '/includes/header.php';
?>
<main id="content" class="section-tight">
    <div class="wrap">
        <div class="cards-3">
            <?php foreach (addon_activities() as $activity): ?>
                <article class="info-card">
                    <a class="info-card-media" href="<?= e(url('booking.php?style=activities&activity=' . $activity['id'])) ?>">
                        <img src="<?= e(media($activity['id'] === 'balloon' ? 'assets/images/balloon.jpg' : ($activity['id'] === 'sunset' ? 'assets/images/felucca.jpg' : ($activity['id'] === 'snorkel' ? 'assets/images/aswan.jpg' : 'assets/images/pyramids.jpg')))) ?>" alt="" loading="lazy">
                    </a>
                    <div class="info-card-body">
                        <span class="tag">From <?= e(money($activity['price'])) ?></span>
                        <h3><?= e($activity['label']) ?></h3>
                        <p><?= e($activity['note']) ?></p>
                        <p style="margin-top:12px"><a class="btn btn-gold-sm" href="<?= e(url('booking.php?style=activities&days=1&activity=' . rawurlencode($activity['id']))) ?>">Add this</a></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <p class="note" style="margin-top:22px">Balloon flights depend on the wind. If dawn is cancelled, we do not pretend the afternoon is the same thing. You ride another morning or you do not pay for the flight.</p>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
