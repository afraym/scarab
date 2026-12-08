<?php
require __DIR__ . '/includes/bootstrap.php';

$pageId = 'home';
$pageTitle = 'Scarab Tours Egypt — Nile Cruises & Historical Journeys';
$pageDescription = 'Book a Nile cruise, a dahabiya, a felucca, or a private journey through Cairo, Luxor, Aswan, and the desert.';
$hero = hero_media();

require __DIR__ . '/includes/header.php';
?>
<main id="content">
    <section class="hero">
        <!-- Replace assets/images/hero.jpg, or drop a video at assets/media/hero.mp4 -->
        <div class="hero-media">
            <?php if ($hero['type'] === 'video'): ?>
                <video autoplay muted loop playsinline poster="<?= e($hero['poster']) ?>">
                    <source src="<?= e($hero['src']) ?>" type="<?= e($hero['mime']) ?>">
                </video>
            <?php else: ?>
                <img src="<?= e($hero['src']) ?>" alt="The Nile at golden hour, temple walls on the bank and a felucca under sail">
            <?php endif; ?>
            <div class="hero-shade"></div>
        </div>
        <div class="hero-inner">
            <h1>Discover the Magic of Ancient Egypt</h1>
            <p class="hero-lead">Book Your Unforgettable Nile Cruise &amp; Historical Journey</p>
            <a class="btn btn-gold" href="<?= e(url('booking.php')) ?>">Book Now</a>
        </div>
        <?php render_search_form(); ?>
    </section>

    <section class="featured">
        <div class="wrap cards-4">
            <?php foreach (featured_tours() as $index => $tour): ?>
                <?php render_tour_card($tour, $index + 1); ?>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="section">
        <div class="wrap">
            <?php render_section_head('The river', 'Four ways to be on the Nile', 'A ship, a private dahabiya, a sandal, or a felucca. They are not the same week.'); ?>
            <div class="cards-4">
                <a class="style-tile" href="<?= e(url('cruise.php?type=standard')) ?>">
                    <img src="<?= e(media('assets/images/cruise.jpg')) ?>" alt="A white Nile cruise ship" loading="lazy">
                    <span><strong>Standard &amp; Luxury</strong><em>5-star ships, Luxor to Aswan</em></span>
                </a>
                <a class="style-tile" href="<?= e(url('cruise.php?type=dahabiya')) ?>">
                    <img src="<?= e(media('assets/images/dahabiya.jpg')) ?>" alt="A dahabiya under sail" loading="lazy">
                    <span><strong>Dahabiya</strong><em>Private sail, your own pace</em></span>
                </a>
                <a class="style-tile" href="<?= e(url('cruise.php?type=sandal')) ?>">
                    <img src="<?= e(media('assets/images/sandal.jpg')) ?>" alt="A traditional sandal boat" loading="lazy">
                    <span><strong>Sandal</strong><em>Two masts, a wide deck</em></span>
                </a>
                <a class="style-tile" href="<?= e(url('cruise.php?type=felucca')) ?>">
                    <img src="<?= e(media('assets/images/felucca.jpg')) ?>" alt="A felucca at sunset" loading="lazy">
                    <span><strong>Felucca</strong><em>The hour, or the night</em></span>
                </a>
            </div>
        </div>
    </section>

    <section class="section band">
        <div class="wrap">
            <?php render_section_head('How a trip is built', 'Tell us the pace. We shape the route.'); ?>
            <div class="steps">
                <article class="step">
                    <p class="step-num">01</p>
                    <h3>The week you actually have</h3>
                    <p>Dates, who is traveling, and whether you want a ship, a private boat, or no boat at all. The customizer is a start. A person answers it.</p>
                </article>
                <article class="step">
                    <p class="step-num">02</p>
                    <h3>A route with the heat in mind</h3>
                    <p>West Bank at opening. Karnak in the late light. Abu Simbel only if the dawn is worth it to you. We do not stack eight tombs into one morning.</p>
                </article>
                <article class="step">
                    <p class="step-num">03</p>
                    <h3>A guide who stays</h3>
                    <p>The same Egyptologist through the city or the cruise, not a different badge at every gate. You get the price before you fly.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="wrap">
            <?php render_section_head('Places', 'Cairo, Luxor, Aswan', 'Three cities. Most good trips are a choice about how many nights each one gets.'); ?>
            <div class="cards-3">
                <?php foreach (destinations() as $slug => $place): ?>
                    <a class="place-card" href="<?= e(url('destination.php?slug=' . $slug)) ?>">
                        <img src="<?= e(media($place['image'])) ?>" alt="<?= e($place['title']) ?>" loading="lazy">
                        <span><strong><?= e($place['title']) ?></strong><em><?= e($place['lead']) ?></em></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section band-navy">
        <div class="wrap">
            <?php render_section_head('Also on the map', 'Desert, monuments, and a day that is only a day'); ?>
            <div class="stat-row">
                <div class="stat"><strong>12</strong><span>Sites in the monuments guide</span></div>
                <div class="stat"><strong>4</strong><span>Ways to travel the river</span></div>
                <div class="stat"><strong>2</strong><span>Nights is enough for the White Desert</span></div>
                <div class="stat"><strong>1</strong><span>Quote, before you pay anyone</span></div>
            </div>
            <div class="cta-row" style="margin-top:28px">
                <a class="btn btn-gold" href="<?= e(url('monuments.php')) ?>">Monuments guide</a>
                <a class="btn btn-line light" href="<?= e(url('desert-safari.php')) ?>">Desert trips</a>
                <a class="btn btn-line light" href="<?= e(url('itineraries.php')) ?>">Itineraries</a>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="wrap">
            <?php render_section_head('Journal', 'Notes from the route', 'When to go, which boat, and how not to ruin a morning in the valley.'); ?>
            <div class="cards-3">
                <?php foreach (array_slice(posts(), 0, 3) as $post): ?>
                    <a class="post-card" href="<?= e(url('article.php?slug=' . $post['slug'])) ?>">
                        <span class="post-card-media"><img src="<?= e(media($post['image'])) ?>" alt="" loading="lazy"></span>
                        <span class="post-card-body">
                            <span class="tag"><?= e($post['category']) ?></span>
                            <h3><?= e($post['title']) ?></h3>
                            <p><?= e($post['excerpt']) ?></p>
                        </span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
