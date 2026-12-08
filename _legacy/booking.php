<?php
require __DIR__ . '/includes/bootstrap.php';

$errors = [];
$preset = trip_preset_from_request();
$sent = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok()) {
        $errors[] = 'The form expired. Please send it again.';
    }
    if (trim((string) ($_POST['company'] ?? '')) !== '') {
        $_SESSION['flash'] = ['ref' => 'ST-OK', 'quiet' => true];
        header('Location: ' . url('booking.php?sent=1'));
        exit;
    }
    $styles = array_keys(style_options());
    $boats = array_keys(boat_options());
    $places = array_keys(destination_options());
    $addons = array_keys(trip_rates()['activities']);
    $style = in_array($_POST['style'] ?? '', $styles, true) ? $_POST['style'] : '';
    $boat = in_array($_POST['boat'] ?? '', $boats, true) ? $_POST['boat'] : 'luxury';
    $days = max(1, min(14, (int) ($_POST['days'] ?? 1)));
    $adults = max(1, min(12, (int) ($_POST['adults'] ?? 1)));
    $children = max(0, min(10, (int) ($_POST['children'] ?? 0)));
    $name = clean_text((string) ($_POST['name'] ?? ''), 120);
    $email = clean_text((string) ($_POST['email'] ?? ''), 160);
    $phone = clean_text((string) ($_POST['phone'] ?? ''), 40);
    $country = clean_text((string) ($_POST['country'] ?? ''), 80);
    $notes = clean_text((string) ($_POST['notes'] ?? ''), 2000);
    $start = clean_text((string) ($_POST['start'] ?? ''), 20);
    $end = clean_text((string) ($_POST['end'] ?? ''), 20);
    $flexible = !empty($_POST['flexible']);
    $tour = clean_text((string) ($_POST['tour'] ?? ''), 80);
    $destinations = array_values(array_intersect((array) ($_POST['destinations'] ?? []), $places));
    $activities = array_values(array_intersect((array) ($_POST['activities'] ?? []), $addons));

    if ($name === '') $errors[] = 'Add your name.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Add a real email so we can answer.';
    if ($phone === '') $errors[] = 'Add a phone or WhatsApp number.';
    if ($style === '') $errors[] = 'Choose the kind of journey.';
    if (!$flexible && ($start === '' || $end === '')) $errors[] = 'Add dates, or mark them as flexible.';

    $preset = array_merge($preset, [
        'style' => $style ?: $preset['style'],
        'boat' => $boat,
        'days' => $days,
        'adults' => $adults,
        'children' => $children,
        'destinations' => $destinations,
        'activities' => $activities,
        'start' => $start,
        'end' => $end,
        'tour' => $tour,
    ]);

    if (!$errors) {
        $quote = estimate_trip($preset);
        $ref = 'ST-' . date('ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));
        save_inquiry([
            'ref' => $ref,
            'created_at' => date('c'),
            'type' => 'booking',
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'country' => $country,
            'style' => $style,
            'boat' => $style === 'cruise' ? $boat : '',
            'days' => $days,
            'adults' => $adults,
            'children' => $children,
            'start' => $start,
            'end' => $end,
            'flexible' => $flexible,
            'destinations' => $destinations,
            'activities' => $activities,
            'notes' => $notes,
            'tour' => $tour,
            'estimate' => $quote['total'],
        ]);
        $_SESSION['flash'] = ['ref' => $ref];
        header('Location: ' . url('booking.php?sent=1'));
        exit;
    }
}

if (($_GET['sent'] ?? '') === '1' && !empty($_SESSION['flash']['ref'])) {
    $sent = $_SESSION['flash']['ref'];
    unset($_SESSION['flash']);
}

$quote = estimate_trip($preset);
$pageId = 'booking';
$pageTitle = 'Booking & Customizer — Scarab Tours Egypt';
$pageDescription = 'Shape a Nile cruise, a monuments route, or a desert trip and send it. You get a reference and a confirmed price before you pay.';
$bannerTitle = 'Booking & Customizer';
$bannerLead = 'Choose the shape of the week. The figure on the right is a starting estimate. We confirm the ship, the guide, and the price in writing.';
$bannerImage = 'assets/images/hero.jpg';
$crumbs = [['Home', 'index.php'], ['Booking', '']];
$pageScripts = ['assets/js/booking.js'];
require __DIR__ . '/includes/header.php';
?>
<main id="content" class="section-tight">
    <div class="wrap">
        <?php if ($sent): ?>
            <div class="success">
                <p class="eyebrow">Request received</p>
                <h2>Your reference is <?= e($sent) ?></h2>
                <p>We will write back with a plan and a price. Nothing is reserved, and nothing is charged, until you accept that note.</p>
            </div>
        <?php endif; ?>
        <?php if ($errors): ?>
            <div class="errors">
                <?php foreach ($errors as $error): ?><div><?= e($error) ?></div><?php endforeach; ?>
            </div>
        <?php endif; ?>
        <form id="builder" class="builder" method="post" action="<?= e(url('booking.php')) ?>">
            <div>
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="tour" value="<?= e($preset['tour']) ?>">
                <p class="hp"><label>Company <input type="text" name="company" tabindex="-1" autocomplete="off"></label></p>
                <section class="form-card">
                    <h2>1. The journey</h2>
                    <div class="choice-grid">
                        <?php foreach (style_options() as $id => $meta): ?>
                            <label class="choice">
                                <input type="radio" name="style" value="<?= e($id) ?>"<?= checked_attr($preset['style'], $id) ?>>
                                <strong><?= e($meta[0]) ?></strong>
                                <span><?= e($meta[1]) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </section>
                <section class="form-card<?= $preset['style'] === 'cruise' ? '' : ' is-hidden' ?>" id="boat-block">
                    <h2>2. The boat</h2>
                    <div class="choice-grid">
                        <?php foreach (boat_options() as $id => $label): ?>
                            <label class="choice">
                                <input type="radio" name="boat" value="<?= e($id) ?>"<?= checked_attr($preset['boat'], $id) ?>>
                                <strong><?= e($label) ?></strong>
                                <span><?= e(money(trip_rates()['boats'][$id])) ?> per adult / night</span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </section>
                <section class="form-card">
                    <h2>3. Places and days</h2>
                    <div class="check-grid cols-3">
                        <?php foreach (destination_options() as $id => $label): ?>
                            <label class="check">
                                <input type="checkbox" name="destinations[]" value="<?= e($id) ?>"<?= selected_in($preset['destinations'], $id) ?>>
                                <strong><?= e($label) ?></strong>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    <div class="days-row" style="margin-top:16px">
                        <input id="days" name="days" type="range" min="1" max="14" value="<?= (int) $preset['days'] ?>">
                        <strong><span id="days-label"><?= (int) $preset['days'] ?></span> days</strong>
                    </div>
                </section>
                <section class="form-card">
                    <h2>4. Add-ons</h2>
                    <div class="check-grid">
                        <?php foreach (addon_activities() as $activity): ?>
                            <label class="check">
                                <input type="checkbox" name="activities[]" value="<?= e($activity['id']) ?>"<?= selected_in($preset['activities'], $activity['id']) ?>>
                                <strong><?= e($activity['label']) ?></strong>
                                <span><?= e(money($activity['price'])) ?> per adult · <?= e($activity['note']) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </section>
                <section class="form-card">
                    <h2>5. Who and when</h2>
                    <div class="fields">
                        <label class="field"><span>Adults</span><input type="number" name="adults" min="1" max="12" value="<?= (int) $preset['adults'] ?>"></label>
                        <label class="field"><span>Children under 12</span><input type="number" name="children" min="0" max="10" value="<?= (int) $preset['children'] ?>"></label>
                        <label class="field"><span>Start</span><input type="date" name="start" value="<?= e($preset['start']) ?>"></label>
                        <label class="field"><span>End</span><input type="date" name="end" value="<?= e($preset['end']) ?>"></label>
                        <label class="field full"><span><input type="checkbox" name="flexible" value="1"> Dates are flexible</span></label>
                        <label class="field"><span>Name</span><input name="name" required value="<?= e($_POST['name'] ?? '') ?>" autocomplete="name"></label>
                        <label class="field"><span>Email</span><input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>" autocomplete="email"></label>
                        <label class="field"><span>Phone or WhatsApp</span><input name="phone" required value="<?= e($_POST['phone'] ?? '') ?>" autocomplete="tel"></label>
                        <label class="field"><span>Country</span><input name="country" value="<?= e($_POST['country'] ?? '') ?>" autocomplete="country-name"></label>
                        <label class="field full"><span>Notes</span><textarea name="notes"><?= e($_POST['notes'] ?? '') ?></textarea></label>
                    </div>
                    <p style="margin-top:16px"><button class="btn btn-gold" type="submit">Send the request</button></p>
                </section>
            </div>
            <aside class="summary-card" aria-live="polite">
                <p class="eyebrow">Starting estimate</p>
                <h2>Your week</h2>
                <p id="sum-people"><?= (int) $quote['adults'] ?> adults<?= $quote['children'] ? ', ' . (int) $quote['children'] . ' children' : '' ?></p>
                <ul class="sum-lines" id="sum-lines">
                    <?php foreach ($quote['lines'] as $line): ?>
                        <li><span><?= e($line[0]) ?></span><strong><?= e(money($line[1])) ?></strong></li>
                    <?php endforeach; ?>
                </ul>
                <p class="fine" id="sum-pp"><?= e(money($quote['pp'])) ?> per adult</p>
                <p class="total" id="sum-total"><?= e(money($quote['total'])) ?></p>
                <p class="fine">Children are counted at half. A private dahabiya may have a minimum for the boat. This is not a charge.</p>
            </aside>
        </form>
    </div>
</main>
<script>
window.SCARAB = <?= json_encode([
    'rates' => trip_rates(),
    'boats' => boat_options(),
    'styles' => array_map(function ($item) { return $item[0]; }, style_options()),
    'activities' => array_column(addon_activities(), 'label', 'id'),
], JSON_UNESCAPED_UNICODE) ?>;
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
