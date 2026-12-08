<?php
require __DIR__ . '/includes/bootstrap.php';
$pageId = 'nile';
$pageTitle = 'Nile Cruises — Scarab Tours Egypt';
$pageDescription = 'Standard and luxury ships, dahabiya, sandal, and felucca. Choose how you want to travel the Nile.';
$bannerTitle = 'Nile Cruises';
$bannerLead = 'The same river, four very different boats. Start with the one that matches the group you are actually traveling with.';
$bannerImage = 'assets/images/cruise.jpg';
$crumbs = [['Home', 'index.php'], ['Nile Cruises', '']];
require __DIR__ . '/includes/header.php';
?>
<main id="content" class="section-tight">
    <div class="wrap">
        <div class="cards-4" style="margin-bottom:42px">
            <?php foreach (cruise_types() as $key => $type): ?>
                <a class="style-tile" href="<?= e(url('cruise.php?type=' . $key)) ?>">
                    <img src="<?= e(media($type['image'])) ?>" alt="<?= e($type['title']) ?>" loading="lazy">
                    <span><strong><?= e($type['title']) ?></strong><em>Read the difference</em></span>
                </a>
            <?php endforeach; ?>
        </div>
        <div class="table-wrap">
            <table class="compare">
                <thead>
                    <tr>
                        <th></th>
                        <th>Standard ship</th>
                        <th>Luxury ship</th>
                        <th>Dahabiya</th>
                        <th>Sandal</th>
                        <th>Felucca</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Best for</td>
                        <td>First visit, families</td>
                        <td>Couples, quieter decks</td>
                        <td>A private group</td>
                        <td>Sailors with light bags</td>
                        <td>A sunset or one night</td>
                    </tr>
                    <tr>
                        <td>Group</td>
                        <td>Dozens of cabins</td>
                        <td>Fewer cabins</td>
                        <td>Your party only</td>
                        <td>Small shared or private</td>
                        <td>A handful of guests</td>
                    </tr>
                    <tr>
                        <td>Sleeping</td>
                        <td>Hotel cabin</td>
                        <td>Larger cabin or suite</td>
                        <td>Cabin, private bath</td>
                        <td>Simple cabin</td>
                        <td>Deck mattresses</td>
                    </tr>
                    <tr>
                        <td>Pace</td>
                        <td>Fixed timetable</td>
                        <td>Fixed, a little calmer</td>
                        <td>Wind and the lock</td>
                        <td>Wind and the lock</td>
                        <td>An hour, or a night</td>
                    </tr>
                    <tr>
                        <td>From</td>
                        <td>$480</td>
                        <td>$850</td>
                        <td>$1,200</td>
                        <td>$760</td>
                        <td>$190</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <p class="fine" style="margin-top:10px">Prices are per person, from, for the sample weeks on this site. A dahabiya can have a boat minimum.</p>
        <div class="cards-3" style="margin-top:36px">
            <?php foreach (tours() as $tour): ?>
                <?php if ($tour['category'] !== 'nile') continue; ?>
                <?php render_tour_card($tour); ?>
            <?php endforeach; ?>
        </div>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
