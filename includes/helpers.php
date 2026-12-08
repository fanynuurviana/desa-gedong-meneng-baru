<?php
declare(strict_types=1);

if (!function_exists('e')) {
    function e(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('foto')) {
    /** Menghasilkan elemen foto atau placeholder netral dengan rasio sesuai jenis berkas. */
    function foto(string $namaFile, string $alt, string $class = '', string $loading = 'lazy'): string
    {
        static $placeholderConfig = null;
        if ($placeholderConfig === null) {
            $siteFoto = require __DIR__ . '/../data/site.php';
            $placeholderConfig = [
                'text' => (string) ($siteFoto['gambar']['placeholder'] ?? 'Foto menyusul'),
                'alt' => (string) ($siteFoto['gambar']['alt_placeholder'] ?? 'Foto menyusul'),
            ];
        }

        $namaAman = basename($namaFile);
        $path = __DIR__ . '/../assets/images/' . $namaAman;
        $teksPlaceholder = $placeholderConfig['text'];
        $altPlaceholder = $placeholderConfig['alt'];
        $rasioKelas = 'photo-ratio--landscape';
        $dimensi = [1200, 800];

        if (preg_match('/^hero\./i', $namaAman)) {
            $rasioKelas = 'photo-ratio--hero';
            $dimensi = [1920, 1080];
        } elseif (preg_match('/^(sejarah|galeri-\d+)\./i', $namaAman)) {
            $rasioKelas = 'photo-ratio--four-three';
            $dimensi = [1200, 900];
        } elseif (preg_match('/^peta-lokasi\./i', $namaAman)) {
            $rasioKelas = 'photo-ratio--map';
            $dimensi = [1400, 900];
        } elseif (preg_match('/^logo\./i', $namaAman)) {
            $rasioKelas = 'photo-ratio--square';
            $dimensi = [512, 512];
        }

        $classAman = trim('photo ' . $rasioKelas . ' ' . $class);
        $attributeClass = $classAman !== '' ? ' class="' . e($classAman) . '"' : '';
        $loadingAman = $loading === 'eager' ? 'eager' : 'lazy';

        if (is_file($path)) {
            $src = 'assets/images/' . rawurlencode($namaAman);
            return '<img' . $attributeClass
                . ' src="' . e($src) . '" alt="' . e($alt) . '"'
                . ' width="' . $dimensi[0] . '" height="' . $dimensi[1] . '"'
                . ' loading="' . $loadingAman . '" decoding="async"'
                . ($loadingAman === 'eager' ? ' fetchpriority="high"' : '') . '>';
        }

        $label = e($teksPlaceholder);
        $aria = e($alt !== '' ? $alt : $altPlaceholder);
        $placeholderClass = e(trim($classAman . ' photo-placeholder'));
        return '<span class="' . $placeholderClass . '" role="img" aria-label="' . $aria . '">'
            . '<svg viewBox="0 0 600 400" aria-hidden="true" focusable="false">'
            . '<rect class="photo-placeholder__surface" width="600" height="400" rx="12"></rect>'
            . '<path class="photo-placeholder__mark" d="M242 205l38-38 78 78H242z"></path>'
            . '<circle class="photo-placeholder__sun" cx="325" cy="184" r="13"></circle>'
            . '<text class="photo-placeholder__label" x="300" y="286" text-anchor="middle">' . $label . '</text>'
            . '</svg></span>';
    }
}

if (!function_exists('format_tanggal')) {
    function format_tanggal(?string $tanggal): string
    {
        if ($tanggal === null || trim($tanggal) === '') {
            return '';
        }

        $timestamp = strtotime($tanggal);
        if ($timestamp === false) {
            return '';
        }

        $bulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        return date('j', $timestamp) . ' ' . $bulan[(int) date('n', $timestamp)] . ' ' . date('Y', $timestamp);
    }
}

if (!function_exists('ringkas')) {
    function ringkas(string $teks, int $batas = 160): string
    {
        $batas = max(0, $batas);
        $panjang = function_exists('mb_strlen') ? mb_strlen($teks, 'UTF-8') : strlen($teks);
        if ($panjang <= $batas) {
            return $teks;
        }

        $potongan = function_exists('mb_substr') ? mb_substr($teks, 0, $batas, 'UTF-8') : substr($teks, 0, $batas);
        return rtrim($potongan) . '…';
    }
}

if (!function_exists('urutkan_berita_terbaru')) {
    /** Mengurutkan berita terbaru lebih dulu; tanggal kosong atau tidak valid diletakkan di akhir. */
    function urutkan_berita_terbaru(array $berita): array
    {
        $beritaTerindeks = [];
        foreach (array_values($berita) as $urutan => $item) {
            if (!is_array($item)) {
                continue;
            }

            $timestamp = isset($item['tanggal']) && is_string($item['tanggal'])
                ? strtotime($item['tanggal'])
                : false;
            $beritaTerindeks[] = [
                'item' => $item,
                'timestamp' => $timestamp === false ? PHP_INT_MIN : $timestamp,
                'urutan' => $urutan,
            ];
        }

        usort($beritaTerindeks, static function (array $a, array $b): int {
            $tanggalCompare = $b['timestamp'] <=> $a['timestamp'];
            return $tanggalCompare !== 0 ? $tanggalCompare : ($a['urutan'] <=> $b['urutan']);
        });

        return array_column($beritaTerindeks, 'item');
    }
}

if (!function_exists('is_active')) {
    function is_active(string $halaman): bool
    {
        $saatIni = basename((string) ($_SERVER['SCRIPT_NAME'] ?? 'index.php'));
        $tujuan = basename($halaman);

        if ($saatIni === $tujuan) {
            return true;
        }

        return $tujuan === 'berita.php' && $saatIni === 'berita-detail.php';
    }
}

if (!function_exists('tautan_wa')) {
    function tautan_wa(string $nomor): string
    {
        $digit = preg_replace('/\D+/', '', $nomor) ?? '';
        return $digit === '' ? '' : 'https://wa.me/' . $digit;
    }
}

if (!function_exists('tautan_mailto')) {
    function tautan_mailto(string $alamatEmail): string
    {
        $alamatEmail = trim($alamatEmail);
        return filter_var($alamatEmail, FILTER_VALIDATE_EMAIL) ? 'mailto:' . $alamatEmail : '';
    }
}
