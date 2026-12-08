<?php
declare(strict_types=1);

$pageHeaderTitle = (string) ($pageHeaderTitle ?? '');
$pageHeaderSubtitle = (string) ($pageHeaderSubtitle ?? '');
$pageBreadcrumbs = is_array($pageBreadcrumbs ?? null) ? $pageBreadcrumbs : [];
?>
<section class="page-header">
    <div class="container page-header__inner">
        <?php if ($pageBreadcrumbs !== []): ?>
            <nav class="page-header__breadcrumb" aria-label="<?= e($site['berita_ui']['label_breadcrumb']) ?>">
                <ol>
                    <?php foreach ($pageBreadcrumbs as $index => $crumb): ?>
                        <li>
                            <?php if (!empty($crumb['href'])): ?>
                                <a href="<?= e($crumb['href']) ?>"><?= e($crumb['label'] ?? '') ?></a>
                            <?php else: ?>
                                <span aria-current="page"><?= e($crumb['label'] ?? '') ?></span>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ol>
            </nav>
        <?php endif; ?>
        <h1><?= e($pageHeaderTitle) ?></h1>
        <?php if ($pageHeaderSubtitle !== ''): ?>
            <p><?= e($pageHeaderSubtitle) ?></p>
        <?php endif; ?>
    </div>
</section>
