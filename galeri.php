<?php
declare(strict_types=1);

$site = require __DIR__ . '/data/site.php';
$judulHalaman = $site['seo']['galeri_title'];
$deskripsiHalaman = $site['seo']['galeri_description'];
require __DIR__ . '/components/head.php';
require __DIR__ . '/components/navbar.php';

$kategoriData = array_values(array_unique(array_filter(array_map(
    static fn (array $foto): string => (string) ($foto['kategori'] ?? ''),
    $site['galeri']
))));
$kategoriPrioritas = array_values(array_intersect($site['galeri_ui']['kategori_filter'], $kategoriData));
$kategoriTambahan = array_values(array_diff($kategoriData, $kategoriPrioritas));
$kategoriFilter = array_merge($kategoriPrioritas, $kategoriTambahan);

$pageHeaderTitle = $site['galeri_ui']['judul'];
$pageHeaderSubtitle = $site['galeri_ui']['subjudul'];
$pageBreadcrumbs = [
    ['label' => $site['galeri_ui']['label_beranda'], 'href' => 'index.php'],
    ['label' => $site['galeri_ui']['label_galeri']],
];
?>
<main id="main-content" class="site-main">
    <?php require __DIR__ . '/components/page-header.php'; ?>

    <section class="section gallery-section" aria-label="<?= e($site['galeri_ui']['judul']) ?>">
        <div class="container">
            <div class="gallery-filters" role="group" aria-label="<?= e($site['galeri_ui']['label_filter']) ?>">
                <button class="gallery-filter is-active" type="button" data-gallery-filter="all" aria-pressed="true">
                    <?= e($site['galeri_ui']['filter_semua']) ?>
                </button>
                <?php foreach ($kategoriFilter as $kategori): ?>
                    <button class="gallery-filter" type="button" data-gallery-filter="<?= e($kategori) ?>" aria-pressed="false">
                        <?= e($kategori) ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <?php if ($site['galeri'] !== []): ?>
                <div class="gallery-grid" id="gallery-grid">
                    <?php foreach ($site['galeri'] as $index => $fotoGaleri): ?>
                        <?php
                        $fileFoto = (string) ($fotoGaleri['file'] ?? '');
                        $fileTersedia = $fileFoto !== '' && is_file(__DIR__ . '/assets/images/' . basename($fileFoto));
                        $sumberFoto = $fileTersedia ? 'assets/images/' . rawurlencode(basename($fileFoto)) : '';
                        $keterangan = (string) ($fotoGaleri['keterangan'] ?? $site['gambar']['alt_placeholder']);
                        $kategori = (string) ($fotoGaleri['kategori'] ?? '');
                        ?>
                        <button class="gallery-item" type="button"
                            data-gallery-index="<?= (int) $index ?>"
                            data-gallery-category="<?= e($kategori) ?>"
                            data-gallery-src="<?= e($sumberFoto) ?>"
                            data-gallery-alt="<?= e($keterangan) ?>"
                            data-gallery-caption="<?= e($keterangan) ?>"
                            aria-label="<?= e($keterangan) ?>"
                            aria-haspopup="dialog">
                            <span class="gallery-item__media">
                                <?= foto($fileFoto, $keterangan, 'gallery-item__image') ?>
                            </span>
                            <span class="gallery-item__overlay" aria-hidden="true">
                                <span class="gallery-item__zoom"><?= svg_icon('zoom-in') ?></span>
                                <span class="gallery-item__caption"><?= e($keterangan) ?></span>
                            </span>
                        </button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <dialog class="gallery-lightbox" id="gallery-lightbox"
        aria-labelledby="gallery-lightbox-title"
        aria-describedby="gallery-lightbox-caption">
        <div class="gallery-lightbox__panel">
            <header class="gallery-lightbox__toolbar">
                <h2 id="gallery-lightbox-title"><?= e($site['galeri_ui']['judul_lightbox']) ?></h2>
                <button class="gallery-lightbox__close" type="button" aria-label="<?= e($site['galeri_ui']['tutup_lightbox']) ?>">
                    <?= svg_icon('x') ?>
                </button>
            </header>
            <div class="gallery-lightbox__stage">
                <img class="gallery-lightbox__image" alt="" width="1200" height="900" loading="lazy" decoding="async" hidden>
                <div class="gallery-lightbox__placeholder" role="img" aria-label="<?= e($site['gambar']['alt_placeholder']) ?>" hidden>
                    <span><?= e($site['gambar']['placeholder']) ?></span>
                </div>
                <button class="gallery-lightbox__navigation gallery-lightbox__previous" type="button" aria-label="<?= e($site['galeri_ui']['foto_sebelumnya']) ?>">
                    <?= svg_icon('chevron') ?>
                </button>
                <button class="gallery-lightbox__navigation gallery-lightbox__next" type="button" aria-label="<?= e($site['galeri_ui']['foto_berikutnya']) ?>">
                    <?= svg_icon('chevron') ?>
                </button>
            </div>
            <p class="gallery-lightbox__caption" id="gallery-lightbox-caption"></p>
            <p class="gallery-lightbox__count" aria-live="polite">0 / 0</p>
        </div>
    </dialog>
</main>
<?php require __DIR__ . '/components/cta.php'; ?>
<?php require __DIR__ . '/components/footer.php'; ?>
