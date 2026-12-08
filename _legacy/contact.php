<?php
require __DIR__ . '/includes/bootstrap.php';
$errors = [];
$sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok()) {
        $errors[] = 'The form expired. Please send it again.';
    }
    if (trim((string) ($_POST['company'] ?? '')) !== '') {
        $_SESSION['flash'] = ['contact' => true];
        header('Location: ' . url('contact.php?sent=1'));
        exit;
    }
    $name = clean_text((string) ($_POST['name'] ?? ''), 120);
    $email = clean_text((string) ($_POST['email'] ?? ''), 160);
    $phone = clean_text((string) ($_POST['phone'] ?? ''), 40);
    $message = clean_text((string) ($_POST['message'] ?? ''), 2000);
    if ($name === '') $errors[] = 'Add your name.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Add a real email.';
    if ($message === '') $errors[] = 'Write a short message.';
    if (!$errors) {
        $ref = 'ST-' . date('ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));
        save_inquiry([
            'ref' => $ref,
            'created_at' => date('c'),
            'type' => 'contact',
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'notes' => $message,
        ]);
        $_SESSION['flash'] = ['contact' => $ref];
        header('Location: ' . url('contact.php?sent=1'));
        exit;
    }
}
if (($_GET['sent'] ?? '') === '1' && !empty($_SESSION['flash']['contact'])) {
    $sent = $_SESSION['flash']['contact'];
    unset($_SESSION['flash']);
}
$pageId = 'contact';
$pageTitle = 'Contact — Scarab Tours Egypt';
$pageDescription = 'Write to Scarab Tours about a Nile cruise, a private journey, or a question the customizer does not cover.';
$bannerTitle = 'Contact';
$bannerLead = 'A question, a date, or a group that does not fit the form. We answer by email or WhatsApp.';
$bannerImage = 'assets/images/cairo.jpg';
$crumbs = [['Home', 'index.php'], ['Contact', '']];
require __DIR__ . '/includes/header.php';
?>
<main id="content" class="section-tight">
    <div class="wrap split">
        <div>
            <?php if ($sent): ?>
                <div class="success"><h2>Message received</h2><p>Your reference is <?= e($sent) ?>. We will reply to the email you gave us.</p></div>
            <?php endif; ?>
            <?php if ($errors): ?>
                <div class="errors"><?php foreach ($errors as $error): ?><div><?= e($error) ?></div><?php endforeach; ?></div>
            <?php endif; ?>
            <form class="form-card" method="post" action="<?= e(url('contact.php')) ?>">
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <p class="hp"><label>Company <input type="text" name="company" tabindex="-1" autocomplete="off"></label></p>
                <div class="fields">
                    <label class="field"><span>Name</span><input name="name" required value="<?= e($_POST['name'] ?? '') ?>" autocomplete="name"></label>
                    <label class="field"><span>Email</span><input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>" autocomplete="email"></label>
                    <label class="field full"><span>Phone or WhatsApp</span><input name="phone" value="<?= e($_POST['phone'] ?? '') ?>" autocomplete="tel"></label>
                    <label class="field full"><span>Message</span><textarea name="message" required><?= e($_POST['message'] ?? '') ?></textarea></label>
                </div>
                <p style="margin-top:16px"><button class="btn btn-gold" type="submit">Send</button></p>
            </form>
        </div>
        <aside>
            <div class="side-card">
                <p class="eyebrow">Studio</p>
                <h2 style="margin-top:0"><?= e($config['name']) ?></h2>
                <p class="footer-line" style="color:inherit"><?= icon_svg('mail') ?> <a href="mailto:<?= e($config['email']) ?>"><?= e($config['email']) ?></a></p>
                <p class="footer-line" style="color:inherit"><?= icon_svg('phone') ?> <a href="tel:<?= e($config['phone_href']) ?>"><?= e($config['phone']) ?></a></p>
                <p class="footer-line" style="color:inherit"><?= icon_svg('pin') ?> <?= e($config['address']) ?></p>
                <p class="fine">Change the phone, email, and WhatsApp number in includes/config.php.</p>
            </div>
            <iframe class="map-frame" style="margin-top:16px" title="Map of Cairo" src="https://www.openstreetmap.org/export/embed.html?bbox=31.20%2C29.99%2C31.32%2C30.08&amp;layer=mapnik"></iframe>
        </aside>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
