<?php

function render_tour_card(array $tour, ?int $number = null): void
{
    $href = url('tour.php?slug=' . rawurlencode($tour['slug']));
    $book = url('booking.php?tour=' . rawurlencode($tour['slug']));
    ?>
    <article class="tour-card">
        <a class="tour-card-media" href="<?= e($href) ?>">
            <img src="<?= e(media($tour['image'])) ?>" alt="<?= e($tour['title']) ?>"<?= $number === 1 ? '' : ' loading="lazy"' ?>>
            <?php if ($number !== null): ?>
                <span class="num-badge"><?= (int) $number ?></span>
            <?php endif; ?>
        </a>
        <div class="tour-card-body">
            <h3><a href="<?= e($href) ?>"><?= e($tour['title']) ?></a></h3>
            <div class="tour-meta">
                <span class="tour-days"><?= e($tour['days_label']) ?></span>
                <span class="tour-price"><?= e(money($tour['price'])) ?></span>
            </div>
            <div class="tour-actions">
                <a class="btn btn-outline" href="<?= e($href) ?>">View Details</a>
                <a class="btn btn-gold-sm" href="<?= e($book) ?>">Book Now</a>
            </div>
        </div>
    </article>
    <?php
}

function render_search_form(array $values = []): void
{
    $from = (string) ($values['from'] ?? '');
    $to = (string) ($values['to'] ?? '');
    $trip = (string) ($values['trip'] ?? 'cruise');
    $place = (string) ($values['place'] ?? 'cairo-luxor-aswan');
    $adults = max(1, (int) ($values['adults'] ?? 2));
    $children = max(0, (int) ($values['children'] ?? 0));
    $trips = [
        'any' => 'Any journey',
        'cruise' => 'Nile Cruise',
        'monuments' => 'Monuments',
        'desert' => 'Desert & Safari',
        'itinerary' => 'Itinerary',
    ];
    $places = [
        'any' => 'Anywhere',
        'cairo-luxor-aswan' => 'Cairo, Luxor, Aswan',
        'cairo' => 'Cairo',
        'luxor' => 'Luxor',
        'aswan' => 'Aswan',
        'nile' => 'Nile route',
        'desert' => 'Western Desert',
    ];
    ?>
    <form class="search-card" action="<?= e(url('search.php')) ?>" method="get" role="search">
        <div class="search-dates">
            <div>
                <label for="search-from">From</label>
                <input id="search-from" type="date" name="from" value="<?= e($from) ?>">
            </div>
            <div>
                <label for="search-to">To</label>
                <input id="search-to" type="date" name="to" value="<?= e($to) ?>">
            </div>
        </div>
        <div class="search-place">
            <label for="search-trip">Destination</label>
            <div class="search-pair">
                <select id="search-trip" name="trip">
                    <?php foreach ($trips as $value => $label): ?>
                        <option value="<?= e($value) ?>"<?= $trip === $value ? ' selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
                <select id="search-place" name="place" aria-label="Places">
                    <?php foreach ($places as $value => $label): ?>
                        <option value="<?= e($value) ?>"<?= $place === $value ? ' selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="search-travelers">
            <label>Travelers</label>
            <div class="travelers" data-travelers>
                <button type="button" class="travelers-btn" aria-expanded="false">
                    <span data-travelers-label><?= e(travelers_label($adults, $children)) ?></span>
                </button>
                <div class="travelers-panel">
                    <div class="stepper">
                        <span>Adults</span>
                        <button type="button" data-step="-1" data-target="adults" aria-label="Fewer adults">−</button>
                        <strong data-count="adults"><?= $adults ?></strong>
                        <button type="button" data-step="1" data-target="adults" aria-label="More adults">+</button>
                    </div>
                    <div class="stepper">
                        <span>Children</span>
                        <button type="button" data-step="-1" data-target="children" aria-label="Fewer children">−</button>
                        <strong data-count="children"><?= $children ?></strong>
                        <button type="button" data-step="1" data-target="children" aria-label="More children">+</button>
                    </div>
                    <p class="stepper-hint">Children under 12</p>
                </div>
                <input type="hidden" name="adults" value="<?= $adults ?>">
                <input type="hidden" name="children" value="<?= $children ?>">
            </div>
        </div>
        <button class="btn-search" type="submit">Search Tours</button>
        <div class="search-scarab"><?= scarab_svg('scarab-icon') ?></div>
    </form>
    <?php
}

function render_section_head(string $eyebrow, string $title, string $lead = ''): void
{
    ?>
    <div class="section-head">
        <?php if ($eyebrow !== ''): ?><p class="eyebrow"><?= e($eyebrow) ?></p><?php endif; ?>
        <h2><?= e($title) ?></h2>
        <?php if ($lead !== ''): ?><p><?= e($lead) ?></p><?php endif; ?>
    </div>
    <?php
}

function render_blocks(array $blocks): void
{
    foreach ($blocks as $block) {
        $type = $block[0] ?? 'p';
        $text = $block[1] ?? '';
        if ($type === 'h2') {
            echo '<h2>' . e($text) . '</h2>';
        } elseif ($type === 'ul') {
            echo '<ul>';
            foreach ((array) $text as $item) {
                echo '<li>' . e($item) . '</li>';
            }
            echo '</ul>';
        } else {
            echo '<p>' . e($text) . '</p>';
        }
    }
}

function checked_attr($current, $value): string
{
    return (string) $current === (string) $value ? ' checked' : '';
}

function selected_in(array $list, string $value): string
{
    return in_array($value, $list, true) ? ' checked' : '';
}
