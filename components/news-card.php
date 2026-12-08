<?php
declare(strict_types=1);

require_once __DIR__ . '/icons.php';

$item = is_array($item ?? null) ? $item : [];
$slug = (string) ($item['slug'] ?? '');
$judul = (string) ($item['judul'] ?? '');
$tanggal = isset($item['tanggal']) && is_string($item['tanggal']) ? $item['tanggal'] : '';
$tanggalTampil = format_tanggal($tanggal);
$tautanDetail = 'berita-detail.php?slug=' . rawurlencode($slug);
?>
<article class="news-card">
    <figure class="news-card__media">
        <?= foto((string) ($item['gambar'] ?? ''), (string) ($item['alt_gambar'] ?? $judul), 'news-card__image') ?>
        <span class="news-card__category"><?= e($item['kategori'] ?? '') ?></span>
    </figure>
    <div class="news-card__body">
        <p class="news-card__date">
            <?= svg_icon('calendar') ?>
            <time<?= $tanggal !== '' ? ' datetime="' . e($tanggal) . '"' : '' ?>>
                <?= e($tanggalTampil !== '' ? $tanggalTampil : $site['berita_ui']['tanggal_belum_tersedia']) ?>
            </time>
        </p>
        <h3 class="news-card__title"><a href="<?= e($tautanDetail) ?>"><?= e($judul) ?></a></h3>
        <p class="news-card__summary"><?= e($item['ringkasan'] ?? '') ?></p>
        <a class="news-card__more" href="<?= e($tautanDetail) ?>">
            <?= e($site['berita_ui']['baca_selengkapnya']) ?>
            <?= svg_icon('arrow-right') ?>
        </a>
    </div>
</article>
