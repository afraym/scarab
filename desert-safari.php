<?php
require __DIR__ . '/includes/bootstrap.php';
$pageId = 'desert';
$pageTitle = 'Desert & Safari Trips — Scarab Tours Egypt';
$pageDescription = 'White Desert camps from Bahariya, Siwa, and the Western Desert. Nights under the rocks, not a staged wildlife show.';
$bannerTitle = 'Desert & Safari Trips';
$bannerLead = 'The Western Desert is a different country from the Nile. Two nights in the White Desert, or four in Siwa if you have the road in you.';
$bannerImage = 'assets/images/desert.jpg';
$crumbs = [['Home', 'index.php'], ['Desert & Safari', '']];
require __DIR__ . '/includes/header.php';
$trips = array_values(array_filter(tours(), function ($tour) {
    return $tour['category'] === 'desert';
}));
?>
<main id="content" class="section-tight">
    <div class="wrap split">
        <div>
            <article class="prose" style="margin-bottom:28px">
                <p class="lead">These are camp and oasis trips. If you want a balloon, a camel, or a quad for an hour, that lives under Safari &amp; Activities and can be added to almost any week.</p>
                <ul class="checklist">
                    <li>White Desert: leave Bahariya after breakfast, camp among the chalk, drive out after sunrise.</li>
                    <li>Siwa needs a long day on the road from Cairo. Do not pretend it is a side trip from a cruise.</li>
                    <li>Winter nights in the desert are cold. We say so when we send the list.</li>
                </ul>
            </article>
            <div class="cards-2">
                <?php foreach ($trips as $tour): ?>
                    <?php render_tour_card($tour); ?>
                <?php endforeach; ?>
            </div>
        </div>
        <aside class="side-card">
            <p class="eyebrow">Add it</p>
            <h2 style="margin-top:0">Before or after Cairo</h2>
            <p>The cleanest place for the desert is at the start or the end, when you are already in the north.</p>
            <a class="btn btn-gold" href="<?= e(url('booking.php?style=desert&days=2')) ?>">Plan a desert night</a>
            <p style="margin-top:16px"><a href="<?= e(url('safari-activities.php')) ?>">Looking for a day activity instead?</a></p>
        </aside>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
