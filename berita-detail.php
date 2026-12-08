<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';
$site = require __DIR__ . '/data/site.php';
$judulKunci = 'berita-detail';
$slug = $_GET['slug'] ?? '';
$semuaBerita = $site['berita'];
$beritaDetail = null;

if (is_string($slug) && $slug !== '') {
    foreach ($semuaBerita as $item) {
        if (isset($item['slug']) && is_string($item['slug']) && hash_equals($item['slug'], $slug)) {
            $beritaDetail = $item;
            break;
        }
    }
}

if ($beritaDetail === null) {
    http_response_code(404);
    $judulHalaman = $site['seo']['berita_404_title'];
    $deskripsiHalaman = $site['seo']['berita_404_description'];
} else {
    $judulHalaman = $beritaDetail['judul'] . ' - ' . $site['identitas']['nama'];
    $deskripsiHalaman = ringkas((string) ($beritaDetail['ringkasan'] ?? $site['seo']['berita_description']), 160);
}

require __DIR__ . '/components/head.php';
require __DIR__ . '/components/navbar.php';

if ($beritaDetail === null) {
    $pageHeaderTitle = $site['berita_ui']['tidak_ditemukan_judul'];
    $pageHeaderSubtitle = $site['berita_ui']['tidak_ditemukan_deskripsi'];
    $pageBreadcrumbs = [
        ['label' => $site['berita_ui']['label_beranda'], 'href' => 'index.php'],
        ['label' => $site['berita_ui']['label_berita'], 'href' => 'berita.php'],
        ['label' => $site['berita_ui']['tidak_ditemukan_judul']],
    ];
} else {
    $pageHeaderTitle = (string) $beritaDetail['judul'];
    $pageHeaderSubtitle = $site['berita_ui']['subjudul_detail'];
    $pageBreadcrumbs = [
        ['label' => $site['berita_ui']['label_beranda'], 'href' => 'index.php'],
        ['label' => $site['berita_ui']['label_berita'], 'href' => 'berita.php'],
        ['label' => (string) $beritaDetail['judul']],
    ];
    $beritaLainnya = array_slice(array_values(array_filter(
        urutkan_berita_terbaru($semuaBerita),
        static fn (array $item): bool => (string) ($item['slug'] ?? '') !== (string) $beritaDetail['slug']
    )), 0, 3);
}
?>
<main id="main-content" class="site-main">
    <?php require __DIR__ . '/components/page-header.php'; ?>

    <?php if ($beritaDetail === null): ?>
        <section class="section news-not-found-section">
            <div class="container news-not-found">
                <a class="button" href="berita.php"><?= e($site['berita_ui']['kembali_berita']) ?> <?= svg_icon('arrow-right') ?></a>
            </div>
        </section>
    <?php else: ?>
        <section class="section news-detail-section">
            <div class="container">
                <article class="news-detail">
                    <div class="news-detail__meta">
                        <p class="news-card__date">
                            <?= svg_icon('calendar') ?>
                            <time<?= !empty($beritaDetail['tanggal']) ? ' datetime="' . e($beritaDetail['tanggal']) . '"' : '' ?>>
                                <?= e(format_tanggal(isset($beritaDetail['tanggal']) ? (string) $beritaDetail['tanggal'] : '') ?: $site['berita_ui']['tanggal_belum_tersedia']) ?>
                            </time>
                        </p>
                        <span class="badge news-detail__category"><?= e($beritaDetail['kategori'] ?? '') ?></span>
                    </div>

                    <figure class="news-detail__media">
                        <?= foto((string) ($beritaDetail['gambar'] ?? ''), (string) ($beritaDetail['alt_gambar'] ?? $beritaDetail['judul']), 'news-detail__image') ?>
                    </figure>

                    <div class="news-detail__copy">
                        <?php foreach ((array) ($beritaDetail['isi'] ?? []) as $paragraf): ?>
                            <p><?= e($paragraf) ?></p>
                        <?php endforeach; ?>
                    </div>

                    <div class="news-detail__back">
                        <a class="button button--outline" href="berita.php"><?= e($site['berita_ui']['kembali_berita']) ?> <?= svg_icon('arrow-right') ?></a>
                    </div>
                </article>
            </div>
        </section>

        <section class="section related-news-section section--light" aria-labelledby="related-news-title">
            <div class="container">
                <header class="related-news-heading">
                    <h2 id="related-news-title"><?= e($site['berita_ui']['berita_lainnya']) ?></h2>
                    <span class="related-news-heading__rule" aria-hidden="true"></span>
                </header>
                <?php if ($beritaLainnya !== []): ?>
                    <div class="news-grid">
                        <?php foreach ($beritaLainnya as $item): ?>
                            <?php require __DIR__ . '/components/news-card.php'; ?>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="news-empty-state">
                        <h3><?= e($site['berita_ui']['kosong_judul']) ?></h3>
                        <p><?= e($site['berita_ui']['kosong_deskripsi']) ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/components/footer.php'; ?>
