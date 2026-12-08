<?php
declare(strict_types=1);

$site = require __DIR__ . '/data/site.php';
$heroFotoAda = is_file(__DIR__ . '/assets/images/hero.jpg');
$judulKunci = 'beranda';
$judulHalaman = $site['seo']['beranda_title'];
$deskripsiHalaman = $site['seo']['beranda_description'];
require __DIR__ . '/components/head.php';
require __DIR__ . '/components/navbar.php';
$beritaBeranda = array_slice(urutkan_berita_terbaru($site['berita']), 0, 6);
?>
<main id="main-content" class="site-main">
    <section class="home-hero" id="beranda" data-nav-section="beranda">
        <?php if ($heroFotoAda): ?>
            <?= foto('hero.jpg', $site['hero']['alt_gambar'], 'home-hero__image', 'eager') ?>
        <?php else: ?>
            <div class="home-hero__placeholder" aria-hidden="true"></div>
            <p class="home-hero__placeholder-note"><?= e($site['hero']['placeholder_foto']) ?></p>
        <?php endif; ?>
        <div class="home-hero__overlay" aria-hidden="true"></div>
        <div class="container home-hero__inner">
            <p class="home-hero__badge"><?= e($site['hero']['badge']) ?></p>
            <h1>
                <span class="home-hero__title-line"><?= e($site['hero']['judul_baris_1']) ?></span>
                <span class="home-hero__title-accent"><?= e($site['hero']['judul_baris_2']) ?></span>
            </h1>
            <p class="home-hero__description"><?= e($site['hero']['deskripsi']) ?></p>
            <div class="home-hero__actions">
                <a class="button" href="#profil">
                    <?= e($site['hero']['tombol_profil']) ?>
                    <?= svg_icon('arrow-right') ?>
                </a>
                <a class="button button--hero-outline" href="lokasi.php">
                    <?= svg_icon('phone') ?>
                    <?= e($site['hero']['tombol_kontak']) ?>
                </a>
            </div>
        </div>
    </section>

    <section class="stats-section container" aria-label="<?= e($site['hero']['badge']) ?>">
        <div class="stats-grid">
            <?php foreach ($site['statistik'] as $stat): ?>
                <article class="stat-card">
                    <span class="stat-card__icon" aria-hidden="true"><?= svg_icon((string) $stat['ikon']) ?></span>
                    <div class="stat-card__content">
                        <p class="stat-card__value<?= is_numeric($stat['nilai']) ? '' : ' is-pending' ?>">
                            <?= e($stat['nilai']) ?>
                            <?php if (is_numeric($stat['nilai'])): ?>
                                <span><?= e($stat['satuan']) ?></span>
                            <?php endif; ?>
                        </p>
                        <p class="stat-card__label"><?= e($stat['label']) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <p class="stats-asof">
            <?= e($site['statistik_per']['label']) ?> <?= e($site['statistik_per']['periode']) ?>
        </p>
    </section>

    <section class="section profile-introduction" id="profil" data-nav-section="profil">
        <div class="container">
            <header class="section-heading section-heading--center">
                <span class="badge section-heading__badge"><?= e($site['mengenal']['badge']) ?></span>
                <h2><?= e($site['mengenal']['judul']) ?></h2>
                <p class="section-heading__description"><?= e($site['mengenal']['subjudul']) ?></p>
            </header>

            <div class="profile-history-grid">
                <figure class="profile-history-media">
                    <?= foto($site['sejarah']['gambar'], $site['sejarah']['alt_gambar'], 'profile-history-image') ?>
                </figure>
                <div class="profile-history-copy">
                    <h3><?= e($site['sejarah']['judul']) ?></h3>
                    <span class="profile-history-rule" aria-hidden="true"></span>
                    <div class="profile-history-paragraphs">
                        <?php foreach ($site['sejarah']['paragraf'] as $paragraf): ?>
                            <p><?= e($paragraf) ?></p>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section section--light vision-mission-section">
        <div class="container">
            <header class="section-heading section-heading--center">
                <span class="badge section-heading__badge"><?= e($site['visi_misi']['badge']) ?></span>
                <h2><?= e($site['visi_misi']['judul']) ?></h2>
                <p class="section-heading__description"><?= e($site['visi_misi']['subjudul']) ?></p>
            </header>

            <div class="grid grid--two vision-mission-grid">
                <article class="vision-mission-card vision-card">
                    <span class="vision-mission-icon" aria-hidden="true"><?= svg_icon('target') ?></span>
                    <h3><?= e($site['visi_misi']['judul_visi']) ?></h3>
                    <span class="vision-mission-rule" aria-hidden="true"></span>
                    <blockquote><?= e($site['visi']) ?></blockquote>
                </article>

                <article class="vision-mission-card mission-card">
                    <span class="vision-mission-icon" aria-hidden="true"><?= svg_icon('list-check') ?></span>
                    <h3><?= e($site['visi_misi']['judul_misi']) ?></h3>
                    <span class="vision-mission-rule" aria-hidden="true"></span>
                    <ol class="mission-list">
                        <?php foreach ($site['misi'] as $nomor => $butir): ?>
                            <li>
                                <span class="mission-number" aria-hidden="true"><?= e((string) ($nomor + 1)) ?></span>
                                <span><?= e($butir) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                </article>
            </div>
        </div>
    </section>

    <section class="section home-news-section" aria-labelledby="home-news-title">
        <div class="container">
            <div class="home-news-header">
                <header class="section-heading news-section-heading">
                    <span class="badge section-heading__badge"><?= e($site['berita_ui']['badge_beranda']) ?></span>
                    <h2 id="home-news-title"><?= e($site['berita_ui']['judul_beranda']) ?></h2>
                    <p class="section-heading__description"><?= e($site['berita_ui']['subjudul_beranda']) ?></p>
                </header>
                <a class="button home-news-all" href="berita.php">
                    <?= e($site['berita_ui']['lihat_semua']) ?>
                    <?= svg_icon('arrow-right') ?>
                </a>
            </div>

            <?php if ($beritaBeranda !== []): ?>
                <div class="news-grid">
                    <?php foreach ($beritaBeranda as $item): ?>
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
</main>
<?php require __DIR__ . '/components/cta.php'; ?>
<?php require __DIR__ . '/components/footer.php'; ?>
