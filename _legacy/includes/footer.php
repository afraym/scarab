<?php
$wa = preg_replace('/\D+/', '', (string) ($config['whatsapp'] ?? ''));
?>
<footer class="site-footer">
    <div class="footer-seal"><?= scarab_svg('scarab-icon') ?></div>
    <div class="footer-mark"><?= scarab_svg('scarab-icon') ?></div>
    <div class="wrap footer-grid">
        <div>
            <h2>Quick Links</h2>
            <a href="<?= e(url('index.php')) ?>">Home</a>
            <a href="<?= e(url('monuments.php')) ?>">Monuments guide</a>
            <a href="<?= e(url('itineraries.php')) ?>">Itineraries</a>
            <a href="<?= e(url('blog.php')) ?>">Travel blog</a>
            <a href="<?= e(url('booking.php')) ?>">Booking &amp; customizer</a>
            <a href="<?= e(url('contact.php')) ?>">Contact</a>
        </div>
        <div>
            <h2>Nile Cruises</h2>
            <a href="<?= e(url('cruise.php?type=standard')) ?>">Standard &amp; Luxury</a>
            <a href="<?= e(url('cruise.php?type=dahabiya')) ?>">Dahabiya</a>
            <a href="<?= e(url('cruise.php?type=sandal')) ?>">Sandal</a>
            <a href="<?= e(url('cruise.php?type=felucca')) ?>">Felucca</a>
        </div>
        <div>
            <h2>Explore</h2>
            <a href="<?= e(url('destination.php?slug=cairo')) ?>">Cairo</a>
            <a href="<?= e(url('destination.php?slug=luxor')) ?>">Luxor</a>
            <a href="<?= e(url('destination.php?slug=aswan')) ?>">Aswan</a>
            <a href="<?= e(url('desert-safari.php')) ?>">Desert trips</a>
            <a href="<?= e(url('safari-activities.php')) ?>">Safari &amp; activities</a>
        </div>
        <div>
            <h2>Contact</h2>
            <p class="footer-line"><?= icon_svg('mail') ?> <a href="mailto:<?= e($config['email']) ?>"><?= e($config['email']) ?></a></p>
            <p class="footer-line"><?= icon_svg('phone') ?> <a href="tel:<?= e($config['phone_href']) ?>"><?= e($config['phone']) ?></a></p>
            <p class="footer-line"><?= icon_svg('pin') ?> <?= e($config['city']) ?></p>
            <div class="socials">
                <?php if ($wa !== ''): ?>
                    <a href="https://wa.me/<?= e($wa) ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><?= icon_svg('whatsapp') ?></a>
                <?php endif; ?>
                <?php if (!empty($config['facebook'])): ?>
                    <a href="<?= e($config['facebook']) ?>" target="_blank" rel="noopener" aria-label="Facebook"><?= icon_svg('facebook') ?></a>
                <?php endif; ?>
                <?php if (!empty($config['instagram'])): ?>
                    <a href="<?= e($config['instagram']) ?>" target="_blank" rel="noopener" aria-label="Instagram"><?= icon_svg('instagram') ?></a>
                <?php endif; ?>
                <?php if (!empty($config['youtube'])): ?>
                    <a href="<?= e($config['youtube']) ?>" target="_blank" rel="noopener" aria-label="YouTube"><?= icon_svg('youtube') ?></a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="wrap footer-base">
        <p>&copy; <?= date('Y') ?> Scarab Tours Egypt. All Rights Reserved.</p>
    </div>
</footer>
<?php if ($wa !== ''): ?>
    <a class="wa-float" href="https://wa.me/<?= e($wa) ?>" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"><?= icon_svg('whatsapp') ?></a>
<?php endif; ?>
<script src="<?= e(asset_v('assets/js/main.js')) ?>"></script>
<?php foreach ($pageScripts ?? [] as $script): ?>
    <script src="<?= e(asset_v($script)) ?>"></script>
<?php endforeach; ?>
</body>
</html>
