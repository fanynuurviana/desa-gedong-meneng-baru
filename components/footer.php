<?php
declare(strict_types=1);

$identitasFooter = $site['identitas'];
$kontakFooter = $site['kontak'];
$footerUi = $site['footer_ui'];
$petaFooter = trim((string) $kontakFooter['tautan_maps']);
$teleponFooter = preg_replace('/[^0-9+]/', '', (string) $kontakFooter['telepon']) ?? '';
$teleponFooterHref = preg_match('/\d/', $teleponFooter) ? 'tel:' . $teleponFooter : '';
$emailFooterHref = tautan_mailto((string) $kontakFooter['email']);
?>
<footer class="site-footer" id="site-footer">
    <div class="container site-footer__main">
        <section class="site-footer__identity" aria-label="<?= e($identitasFooter['nama']) ?>">
            <a class="site-footer__brand" href="index.php" aria-label="<?= e($identitasFooter['nama']) ?> — Beranda">
                <span class="site-footer__logo" aria-hidden="true"><?= e($identitasFooter['inisial_logo']) ?></span>
                <span class="site-footer__name"><?= e($identitasFooter['nama']) ?></span>
            </a>
            <p><?= e($identitasFooter['deskripsi_singkat']) ?></p>
        </section>

        <section class="site-footer__contact" aria-labelledby="footer-contact-title">
            <h2 id="footer-contact-title"><?= e($footerUi['kontak']) ?></h2>
            <ul class="site-footer__list">
                <li>
                    <?= svg_icon('map-pin') ?>
                    <span><span class="site-footer__item-label"><?= e($footerUi['alamat']) ?></span>
                        <?php if ($petaFooter !== ''): ?><a href="<?= e($petaFooter) ?>" target="_blank" rel="noopener"><?= e($kontakFooter['alamat']) ?></a>
                        <?php else: ?><span><?= e($kontakFooter['alamat']) ?></span><?php endif; ?>
                    </span>
                </li>
                <li>
                    <?= svg_icon('mail') ?>
                    <span><span class="site-footer__item-label"><?= e($footerUi['email']) ?></span>
                        <?php if ($emailFooterHref !== ''): ?><a href="<?= e($emailFooterHref) ?>"><?= e($kontakFooter['email']) ?></a>
                        <?php else: ?><span><?= e($kontakFooter['email']) ?></span><?php endif; ?>
                    </span>
                </li>
                <li>
                    <?= svg_icon('phone') ?>
                    <span><span class="site-footer__item-label"><?= e($footerUi['telepon']) ?></span>
                        <?php if ($teleponFooterHref !== ''): ?><a href="<?= e($teleponFooterHref) ?>"><?= e($kontakFooter['telepon']) ?></a>
                        <?php else: ?><span><?= e($kontakFooter['telepon']) ?></span><?php endif; ?>
                    </span>
                </li>
            </ul>
        </section>

        <nav class="site-footer__links" aria-labelledby="footer-links-title">
            <h2 id="footer-links-title"><?= e($footerUi['tautan_terkait']) ?></h2>
            <ul>
                <?php foreach ($site['link_terkait'] as $tautan): ?>
                    <li><a href="<?= e($tautan['href']) ?>"><?= e($tautan['label']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </nav>
    </div>
    <div class="site-footer__copyright">
        <p>© <?= e(date('Y')) ?> <?= e($identitasFooter['nama']) ?>. <?= e($footerUi['hak_cipta']) ?></p>
    </div>
</footer>
<script src="<?= e($assetBase) ?>/assets/js/main.js?v=<?= e($jsVersion) ?>" defer></script>
</body>
</html>
