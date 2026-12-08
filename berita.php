<?php
declare(strict_types=1);

$site = require __DIR__ . '/data/site.php';
$judulHalaman = $site['seo']['berita_title'];
$deskripsiHalaman = $site['seo']['berita_description'];
require __DIR__ . '/components/head.php';
require __DIR__ . '/components/navbar.php';
$semuaBerita = urutkan_berita_terbaru($site['berita']);
$pageHeaderTitle = $site['berita_ui']['judul_daftar'];
$pageHeaderSubtitle = $site['berita_ui']['subjudul_daftar'];
$pageBreadcrumbs = [
    ['label' => $site['berita_ui']['label_beranda'], 'href' => 'index.php'],
    ['label' => $site['berita_ui']['label_berita']],
];
?>
<main id="main-content" class="site-main">
    <?php require __DIR__ . '/components/page-header.php'; ?>
    <section class="section news-list-section" aria-label="<?= e($site['berita_ui']['judul_daftar']) ?>">
        <div class="container">
            <?php if ($semuaBerita !== []): ?>
                <div class="news-grid">
                    <?php foreach ($semuaBerita as $item): ?>
                        <?php require __DIR__ . '/components/news-card.php'; ?>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="news-empty-state">
                    <h2><?= e($site['berita_ui']['kosong_judul']) ?></h2>
                    <p><?= e($site['berita_ui']['kosong_deskripsi']) ?></p>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>
<?php require __DIR__ . '/components/cta.php'; ?>
<?php require __DIR__ . '/components/footer.php'; ?>
