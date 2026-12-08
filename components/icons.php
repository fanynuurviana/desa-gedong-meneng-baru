<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/helpers.php';

if (!function_exists('svg_icon')) {
    /** Mengembalikan ikon SVG garis yang aman dari daftar ikon yang disediakan. */
    function svg_icon(string $nama, string $class = ''): string
    {
        $jalur = [
            'users' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
            'home' => '<path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/>',
            'map-pin' => '<path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/>',
            'layers' => '<path d="m12 3 9 5-9 5-9-5 9-5Z"/><path d="m3 12 9 5 9-5M3 16l9 5 9-5"/>',
            'phone' => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.4 19.4 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7l.5 3a2 2 0 0 1-.6 1.7L7.7 9.7a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 1.7-.6l3 .5a2 2 0 0 1 1.3 2.6Z"/>',
            'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
            'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18"/>',
            'arrow-right' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
            'quote' => '<path d="M3 21c3 0 5-2 5-5V5H2v8h4c0 2-1 3-3 3v5ZM14 21c3 0 5-2 5-5V5h-6v8h4c0 2-1 3-3 3v5Z"/>',
            'target' => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1"/>',
            'list-check' => '<path d="m3 6 2 2 4-4M3 12l2 2 4-4M3 18l2 2 4-4M13 6h8M13 12h8M13 18h8"/>',
            'menu' => '<path d="M4 6h16M4 12h16M4 18h16"/>',
            'x' => '<path d="m18 6-12 12M6 6l12 12"/>',
            'whatsapp' => '<path d="M20.5 11.5a8.5 8.5 0 0 1-12.6 7.4L3 20l1.2-4.7a8.5 8.5 0 1 1 16.3-3.8Z"/><path d="M8 8.5c.4 2.8 2.7 5.1 5.5 5.5l1.2-1.2 2 .8c-.1 1.1-.9 1.9-2 1.9a8.5 8.5 0 0 1-6.9-6.9c0-1.1.8-1.9 1.9-2l.8 2L9.3 10"/>',
            'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
            'chevron' => '<path d="m6 9 6 6 6-6"/>',
            'zoom-in' => '<circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4.5 4.5M10.8 8v5.6M8 10.8h5.6"/>',
            'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".75" fill="currentColor" stroke="none"/>',
            'facebook' => '<path d="M15 21v-8h3l.5-4H15V7c0-1.2.4-2 2-2h1.7V1.4A22 22 0 0 0 16.2 1C13.7 1 12 2.5 12 5.3V9H9v4h3v8z"/>',
            'youtube' => '<path d="M22 12s0-3.1-.4-4.6a2.8 2.8 0 0 0-2-2C17.8 5 12 5 12 5s-5.8 0-7.6.4a2.8 2.8 0 0 0-2 2C2 8.9 2 12 2 12s0 3.1.4 4.6a2.8 2.8 0 0 0 2 2C6.2 19 12 19 12 19s5.8 0 7.6-.4a2.8 2.8 0 0 0 2-2C22 15.1 22 12 22 12Z"/><path d="m10 9 5 3-5 3z"/>',
        ];

        if (!isset($jalur[$nama])) {
            return '';
        }

        $classAman = trim('icon ' . $class);
        return '<svg class="' . e($classAman) . '" viewBox="0 0 24 24" width="24" height="24"'
            . ' fill="none" stroke="currentColor" stroke-width="1.75"'
            . ' stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">'
            . $jalur[$nama] . '</svg>';
    }
}
