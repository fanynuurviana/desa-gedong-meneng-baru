<?php
declare(strict_types=1);

require_once __DIR__ . '/icons.php';
$menu = $site['navigasi'];
$identitas = $site['identitas'];
$logoPath = __DIR__ . '/../assets/images/logo.png';
$menuItems = [
    ['key' => 'beranda', 'href' => 'index.php#beranda', 'page' => 'index.php', 'anchor' => 'beranda'],
    ['key' => 'profil', 'href' => 'index.php#profil', 'page' => 'index.php', 'anchor' => 'profil'],
    ['key' => 'berita', 'href' => 'berita.php', 'page' => 'berita.php'],
    ['key' => 'galeri', 'href' => 'galeri.php', 'page' => 'galeri.php'],
    ['key' => 'lokasi', 'href' => 'lokasi.php', 'page' => 'lokasi.php'],
];
?>
<header class="site-header" id="site-header">
    <nav class="container site-nav" aria-label="<?= e($menu['label']) ?>">
        <a class="site-brand" href="index.php#beranda" aria-label="<?= e($menu['beranda'] . ' — ' . $identitas['nama']) ?>">
            <?php if (is_file($logoPath)): ?>
                <img class="brand-logo" src="assets/images/logo.png" alt="" width="48" height="48" loading="lazy" decoding="async">
            <?php else: ?>
                <span class="brand-mark" aria-hidden="true"><?= e($identitas['inisial_logo']) ?></span>
            <?php endif; ?>
            <span class="brand-copy">
                <span class="brand-name"><?= e($identitas['nama']) ?></span>
                <span class="brand-subtitle"><?= e($identitas['subjudul']) ?></span>
            </span>
        </a>

        <input class="nav-fallback-checkbox" type="checkbox" id="nav-fallback-toggle"
            aria-controls="nav-menu" aria-label="<?= e($menu['buka_menu']) ?>">
        <label class="nav-toggle nav-toggle--fallback" for="nav-fallback-toggle"
            aria-controls="nav-menu" aria-label="<?= e($menu['buka_menu']) ?>">
            <span class="nav-toggle__open"><?= svg_icon('menu') ?></span>
            <span class="nav-toggle__close"><?= svg_icon('x') ?></span>
        </label>

        <button class="nav-toggle" type="button" id="nav-toggle" aria-expanded="false" aria-controls="nav-menu"
            aria-label="<?= e($menu['buka_menu']) ?>"
            data-open-label="<?= e($menu['buka_menu']) ?>"
            data-close-label="<?= e($menu['tutup_menu']) ?>">
            <span class="nav-toggle__open"><?= svg_icon('menu') ?></span>
            <span class="nav-toggle__close"><?= svg_icon('x') ?></span>
        </button>

        <ul class="nav-list" id="nav-menu">
            <?php foreach ($menuItems as $item): ?>
                <?php $active = isset($item['anchor'])
                    ? ($item['key'] === 'beranda' && is_active($item['page']))
                    : is_active($item['page']); ?>
                <li>
                    <a class="nav-link<?= $active ? ' is-active' : '' ?>"
                        href="<?= e($item['href']) ?>"
                        <?= $active ? 'aria-current="page"' : '' ?>
                        <?= isset($item['anchor']) ? 'data-nav-anchor="' . e($item['anchor']) . '"' : '' ?>>
                        <?= e($menu[$item['key']]) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
</header>
