<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/components/icons.php';
$site = require __DIR__ . '/data/site.php';
$ui = $site['lokasi_ui'];
$kontak = $site['kontak'];
$judulKunci = 'lokasi';
$judulHalaman = $site['seo']['lokasi_title'];
$deskripsiHalaman = $site['seo']['lokasi_description'];
$pageHeaderTitle = $ui['judul'];
$pageHeaderSubtitle = $ui['subjudul'];
$pageBreadcrumbs = [
    ['label' => $ui['breadcrumb_beranda'], 'href' => 'index.php'],
    ['label' => $ui['breadcrumb_lokasi']],
];
$mapsUrl = trim((string) $kontak['tautan_maps']);
$directionsUrl = trim((string) $kontak['tautan_petunjuk_arah']);
$embedMapsUrl = trim((string) ($kontak['embed_maps'] ?? ''));
$phoneDigits = preg_replace('/[^0-9+]/', '', (string) $kontak['telepon']) ?? '';
$phoneUrl = preg_match('/\d/', $phoneDigits) ? 'tel:' . $phoneDigits : '';
$whatsappBase = tautan_wa((string) $kontak['whatsapp']);
$whatsappUrl = $whatsappBase !== ''
    ? $whatsappBase . '?text=' . rawurlencode((string) $ui['pesan_whatsapp'])
    : '';
$emailUrl = tautan_mailto((string) $kontak['email']);
$socialIcons = ['instagram' => 'instagram', 'facebook' => 'facebook', 'youtube' => 'youtube'];

require __DIR__ . '/components/head.php';
require __DIR__ . '/components/navbar.php';
?>
<main id="main-content" class="site-main location-page">
    <?php require __DIR__ . '/components/page-header.php'; ?>

    <section class="section location-contact-section" aria-label="<?= e($ui['judul']) ?>">
        <div class="container">
            <div class="location-contact-grid">
                <div class="location-map-column">
                    <?php if ($embedMapsUrl !== ''): ?>
                        <div class="location-map-embed-frame">
                            <iframe
                                src="<?= e($embedMapsUrl) ?>"
                                title="Peta lokasi Kantor Kelurahan Gedong Meneng Baru"
                                loading="lazy"
                                allowfullscreen
                                referrerpolicy="strict-origin-when-cross-origin"></iframe>
                        </div>
                    <?php elseif ($mapsUrl !== ''): ?>
                        <a class="location-map-link" href="<?= e($mapsUrl) ?>" target="_blank" rel="noopener" aria-label="<?= e($ui['buka_maps']) ?>">
                            <?= foto('peta-lokasi.jpg', $ui['alt_peta'], 'location-map-photo') ?>
                            <span class="location-map-pin" aria-hidden="true"><?= svg_icon('map-pin') ?></span>
                            <span class="location-map-chip"><?= e($ui['buka_maps']) ?> <?= svg_icon('arrow-right') ?></span>
                        </a>
                    <?php else: ?>
                        <div class="location-map-link location-map-link--disabled">
                            <?= foto('peta-lokasi.jpg', $ui['alt_peta'], 'location-map-photo') ?>
                            <span class="location-map-pin" aria-hidden="true"><?= svg_icon('map-pin') ?></span>
                            <span class="location-map-chip"><?= e($ui['alt_peta']) ?></span>
                        </div>
                    <?php endif; ?>
                    <div class="location-map-actions">
                        <?php if ($mapsUrl !== ''): ?>
                            <a class="button button--primary" href="<?= e($mapsUrl) ?>" target="_blank" rel="noopener">
                                <?= svg_icon('map-pin') ?> <?= e($ui['buka_maps']) ?>
                            </a>
                        <?php endif; ?>
                        <?php if ($directionsUrl !== ''): ?>
                            <a class="button button--outline" href="<?= e($directionsUrl) ?>" target="_blank" rel="noopener">
                                <?= e($ui['petunjuk_arah']) ?> <?= svg_icon('arrow-right') ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <section class="location-contact-card" aria-labelledby="location-contact-title">
                    <h2 id="location-contact-title"><?= e($ui['judul_kontak']) ?></h2>
                    <div class="location-contact-list">
                        <div class="location-contact-item">
                            <span class="location-contact-icon"><?= svg_icon('home') ?></span>
                            <div><span class="location-contact-label"><?= e($ui['label_nama']) ?></span><strong><?= e($kontak['nama_kantor']) ?></strong></div>
                        </div>
                        <div class="location-contact-item">
                            <span class="location-contact-icon"><?= svg_icon('map-pin') ?></span>
                            <div><span class="location-contact-label"><?= e($ui['label_alamat']) ?></span>
                                <?php if ($mapsUrl !== ''): ?><a href="<?= e($mapsUrl) ?>" target="_blank" rel="noopener"><?= e($kontak['alamat']) ?></a>
                                <?php else: ?><span><?= e($kontak['alamat']) ?></span><?php endif; ?>
                            </div>
                        </div>
                        <div class="location-contact-item">
                            <span class="location-contact-icon"><?= svg_icon('phone') ?></span>
                            <div><span class="location-contact-label"><?= e($ui['label_telepon']) ?></span>
                                <?php if ($phoneUrl !== ''): ?><a href="<?= e($phoneUrl) ?>"><?= e($kontak['telepon']) ?></a>
                                <?php else: ?><span><?= e($kontak['telepon']) ?></span><?php endif; ?>
                            </div>
                        </div>
                        <div class="location-contact-item">
                            <span class="location-contact-icon"><?= svg_icon('whatsapp') ?></span>
                            <div><span class="location-contact-label"><?= e($ui['label_whatsapp']) ?></span>
                                <?php if ($whatsappUrl !== ''): ?><a href="<?= e($whatsappUrl) ?>" target="_blank" rel="noopener"><?= e($kontak['whatsapp']) ?></a>
                                <?php else: ?><span><?= e($kontak['whatsapp']) ?></span><?php endif; ?>
                            </div>
                        </div>
                        <div class="location-contact-item">
                            <span class="location-contact-icon"><?= svg_icon('mail') ?></span>
                            <div><span class="location-contact-label"><?= e($ui['label_email']) ?></span>
                                <?php if ($emailUrl !== ''): ?><a href="<?= e($emailUrl) ?>"><?= e($kontak['email']) ?></a>
                                <?php else: ?><span><?= e($kontak['email']) ?></span><?php endif; ?>
                            </div>
                        </div>
                        <div class="location-contact-item">
                            <span class="location-contact-icon"><?= svg_icon('clock') ?></span>
                            <div><span class="location-contact-label"><?= e($ui['label_jam']) ?></span><span><?= e($kontak['jam_pelayanan']) ?></span></div>
                        </div>
                        <?php
                        $activeSocials = array_filter(
                            $kontak['media_sosial'],
                            static fn ($url): bool => is_string($url) && trim($url) !== ''
                        );
                        ?>
                        <?php if ($activeSocials !== []): ?>
                            <div class="location-contact-item location-contact-item--social">
                                <span class="location-contact-icon"><?= svg_icon('users') ?></span>
                                <div><span class="location-contact-label"><?= e($ui['judul_sosial']) ?></span>
                                    <div class="location-social-links">
                                        <?php foreach ($activeSocials as $network => $url): ?>
                                            <?php if (isset($socialIcons[$network])): ?>
                                                <a href="<?= e($url) ?>" target="_blank" rel="noopener" aria-label="<?= e(ucfirst($network)) ?>">
                                                    <?= svg_icon($socialIcons[$network]) ?> <span><?= e(ucfirst($network)) ?></span>
                                                </a>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                    <?php if ($whatsappUrl !== ''): ?>
                        <a class="button button--primary location-whatsapp-cta" href="<?= e($whatsappUrl) ?>" target="_blank" rel="noopener">
                            <?= svg_icon('whatsapp') ?> <?= e($ui['chat_whatsapp']) ?>
                        </a>
                    <?php endif; ?>
                </section>
            </div>

            <section class="location-directions" aria-labelledby="location-directions-title">
                <div class="location-directions-heading">
                    <h2 id="location-directions-title"><?= e($ui['judul_perjalanan']) ?></h2>
                    <p><?= e($ui['subjudul_perjalanan']) ?></p>
                </div>
                <ol class="location-directions-steps">
                    <?php foreach ($ui['langkah'] as $index => $langkah): ?>
                        <li><span><?= e((string) ($index + 1)) ?></span><p><?= e($langkah) ?></p></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        </div>
    </section>
</main>
<?php require __DIR__ . '/components/footer.php'; ?>
