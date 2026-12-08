<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/helpers.php';
$site = $site ?? require __DIR__ . '/../data/site.php';
$judulKunci = $judulKunci ?? '';
$judulHalaman = $judulHalaman ?? ($site['judul_sementara'][$judulKunci] ?? $site['identitas']['judul_halaman']);
$deskripsiHalaman = $deskripsiHalaman ?? $site['identitas']['deskripsi_halaman'];
$jenisOpenGraph = $judulKunci === 'berita-detail' && isset($beritaDetail) ? 'article' : 'website';
$scriptDirectory = str_replace('\\', '/', dirname((string) ($_SERVER['SCRIPT_NAME'] ?? '/')));
$assetBase = $scriptDirectory === '/' || $scriptDirectory === '.' ? '' : rtrim($scriptDirectory, '/');
$cssFile = __DIR__ . '/../assets/css/style.css';
$jsFile = __DIR__ . '/../assets/js/main.js';
$cssVersion = is_file($cssFile) ? (string) filemtime($cssFile) : '1';
$jsVersion = is_file($jsFile) ? (string) filemtime($jsFile) : '1';
?>
<!doctype html>
<html lang="id" class="no-js">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= e($deskripsiHalaman) ?>">
    <meta name="theme-color" content="#C81E1E">
    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="<?= e($jenisOpenGraph) ?>">
    <meta property="og:site_name" content="<?= e($site['identitas']['nama']) ?>">
    <meta property="og:title" content="<?= e($judulHalaman) ?>">
    <meta property="og:description" content="<?= e($deskripsiHalaman) ?>">
    <title><?= e($judulHalaman) ?></title>
    <link rel="icon" href="assets/images/favicon.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e($assetBase) ?>/assets/css/style.css?v=<?= e($cssVersion) ?>">
</head>
<body data-page="<?= e(basename((string) ($_SERVER['SCRIPT_NAME'] ?? 'index.php'))) ?>">
