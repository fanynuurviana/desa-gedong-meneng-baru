<?php
declare(strict_types=1);

$cta = $site['cta_ui'];
?>
<section class="site-cta" aria-labelledby="site-cta-title">
    <div class="container site-cta__inner">
        <h2 id="site-cta-title"><?= e($cta['judul']) ?></h2>
        <p><?= e($cta['deskripsi']) ?></p>
        <div class="site-cta__actions">
            <a class="button button--light" href="lokasi.php">
                <?= e($cta['hubungi']) ?> <?= svg_icon('arrow-right') ?>
            </a>
            <a class="button button--light-outline" href="lokasi.php">
                <?= svg_icon('map-pin') ?> <?= e($cta['lihat_lokasi']) ?>
            </a>
        </div>
    </div>
</section>
