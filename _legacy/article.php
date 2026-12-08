<?php
require __DIR__ . '/includes/bootstrap.php';
$slug = (string) ($_GET['slug'] ?? '');
$post = find_by_slug(posts(), $slug);
if (!$post) {
    render_not_found('That note is not in the journal.');
}
$pageId = 'blog';
$pageTitle = $post['title'] . ' — Travel Blog';
$pageDescription = $post['excerpt'];
$bannerTitle = $post['title'];
$bannerLead = ucfirst($post['category']) . ' · ' . $post['date'];
$bannerImage = $post['image'];
$crumbs = [['Home', 'index.php'], ['Blog', 'blog.php'], [$post['title'], '']];
$related = array_values(array_filter(posts(), function ($item) use ($post) {
    return $item['slug'] !== $post['slug'];
}));
require __DIR__ . '/includes/header.php';
?>
<main id="content" class="section-tight">
    <div class="wrap split">
        <article class="prose">
            <?php render_blocks($post['body']); ?>
        </article>
        <aside>
            <div class="side-card">
                <p class="eyebrow">Plan from this</p>
                <h2 style="margin-top:0">Talk to us about the week</h2>
                <a class="btn btn-gold" href="<?= e(url('booking.php')) ?>">Open the customizer</a>
            </div>
            <div style="margin-top:18px">
                <?php foreach (array_slice($related, 0, 3) as $item): ?>
                    <p><a href="<?= e(url('article.php?slug=' . $item['slug'])) ?>"><?= e($item['title']) ?></a></p>
                <?php endforeach; ?>
            </div>
        </aside>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
