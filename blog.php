<?php
require __DIR__ . '/includes/bootstrap.php';
$pageId = 'blog';
$pageTitle = 'Travel Blog — Scarab Tours Egypt';
$pageDescription = 'Notes on Nile cruises, when to go, what to pack, and how to spend a morning in the Valley of the Kings.';
$bannerTitle = 'Travel Blog';
$bannerLead = 'Short notes we wish every traveler read before they picked a boat or a month.';
$bannerImage = 'assets/images/felucca.jpg';
$crumbs = [['Home', 'index.php'], ['Blog', '']];
require __DIR__ . '/includes/header.php';
?>
<main id="content" class="section-tight">
    <div class="wrap">
        <div class="filters" data-filter-group="#blog-grid" data-query="category">
            <button class="chip is-active" type="button" data-filter="all">All</button>
            <button class="chip" type="button" data-filter="planning">Planning</button>
            <button class="chip" type="button" data-filter="nile">Nile</button>
            <button class="chip" type="button" data-filter="culture">Culture</button>
            <button class="chip" type="button" data-filter="desert">Desert</button>
        </div>
        <div class="cards-3" id="blog-grid">
            <?php foreach (posts() as $post): ?>
                <a class="post-card" data-item="<?= e($post['category']) ?>" href="<?= e(url('article.php?slug=' . $post['slug'])) ?>">
                    <span class="post-card-media"><img src="<?= e(media($post['image'])) ?>" alt="" loading="lazy"></span>
                    <span class="post-card-body">
                        <span class="tag"><?= e($post['category']) ?> · <?= e($post['date']) ?></span>
                        <h3><?= e($post['title']) ?></h3>
                        <p><?= e($post['excerpt']) ?></p>
                    </span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
