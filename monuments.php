<?php
require __DIR__ . '/includes/bootstrap.php';
$pageId = 'monuments';
$pageTitle = 'The Monuments Guide — Scarab Tours Egypt';
$pageDescription = 'A practical guide to the pyramids, Karnak, the Valley of the Kings, Philae, Abu Simbel, and the temples along the Nile.';
$bannerTitle = 'The Monuments Guide';
$bannerLead = 'What each place is for, and the mistake that ruins the visit. Hours change. Your guide checks them the week you travel.';
$bannerImage = 'assets/images/karnak.jpg';
$crumbs = [['Home', 'index.php'], ['Monuments', '']];
require __DIR__ . '/includes/header.php';
?>
<main id="content" class="section-tight">
    <div class="wrap">
        <div class="filters" data-filter-group="#monument-grid" data-query="region">
            <button class="chip is-active" type="button" data-filter="all">All</button>
            <button class="chip" type="button" data-filter="cairo">Cairo</button>
            <button class="chip" type="button" data-filter="luxor">Luxor</button>
            <button class="chip" type="button" data-filter="aswan">Aswan</button>
            <button class="chip" type="button" data-filter="nile">Along the Nile</button>
        </div>
        <div class="cards-3" id="monument-grid">
            <?php foreach (monuments() as $monument): ?>
                <a class="info-card" data-item="<?= e($monument['region']) ?>" href="<?= e(url('monument.php?slug=' . $monument['slug'])) ?>">
                    <span class="info-card-media"><img src="<?= e(media($monument['image'])) ?>" alt="<?= e($monument['title']) ?>" loading="lazy"></span>
                    <span class="info-card-body">
                        <span class="tag"><?= e($monument['place']) ?></span>
                        <h3><?= e($monument['title']) ?></h3>
                        <p><?= e($monument['summary']) ?></p>
                    </span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
