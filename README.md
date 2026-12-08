# Website Kelurahan Gedong Meneng Baru

Website profil satu halaman dan halaman pendukung untuk Kelurahan Gedong Meneng Baru. Isinya mencakup Beranda, Berita, Detail Berita, Galeri, serta Lokasi dan Kontak. Seluruh data yang belum dikonfirmasi ditandai sebagai contoh dan harus diperiksa sebelum website dipublikasikan.

## Teknologi

- PHP Native, HTML5, CSS3, dan Vanilla JavaScript.
- Font Poppins dari Google Fonts; `system-ui` menjadi fallback jika font daring tidak tersedia.
- Tidak memakai framework, database, login, dashboard admin, CRUD, maupun backend formulir.

## Struktur folder aktif

```text
index.php
berita.php
berita-detail.php
galeri.php
lokasi.php
components/
  cta.php
  footer.php
  head.php
  icons.php
  navbar.php
  news-card.php
  page-header.php
includes/
  helpers.php
data/
  site.php
assets/
  css/style.css
  js/main.js
  images/
    favicon.svg
    [foto yang ditambahkan]
README.md
```

## Menjalankan melalui Laragon

1. Letakkan folder proyek di direktori web Laragon, misalnya `C:\laragon\www\DESA_GEDONG_MENENG_BARU`.
2. Jalankan Apache dari Laragon.
3. Buka `http://localhost/DESA_GEDONG_MENENG_BARU/` di browser.
4. Tidak ada langkah instalasi dependency atau konfigurasi database.

Poppins memerlukan koneksi internet. Jika Google Fonts tidak dapat dimuat, halaman memakai font `system-ui`.

## Data contoh yang wajib diperiksa dan diganti

Semua teks, berita, statistik, kontak, label, dan tautan berada di `data/site.php`. Cari komentar `CONTOH` dan ganti setiap nilai contoh dengan data yang sudah disetujui pihak kelurahan.

- Identitas, subjudul wilayah, tagline, dan deskripsi situs.
- Empat angka statistik: jumlah penduduk, jumlah wilayah administratif yang digunakan, luas, dan rumah tangga. Ganti juga periode pada `statistik_per` dengan bulan dan tahun pengambilan data resmi.
- Sejarah dan profil, visi, serta lima poin misi.
- Seluruh berita contoh: judul, tanggal, kategori, ringkasan, isi, dan teks alternatif foto.
- Alamat kantor, nomor telepon, WhatsApp, email, jam pelayanan, tautan Google Maps dan petunjuk arah, serta akun media sosial.
- Keterangan foto dan kategori galeri.
- Teks SEO, deskripsi CTA, label navigasi, dan informasi footer jika perlu disesuaikan.

Nomor telepon/WhatsApp dan email yang ada sekarang adalah data contoh yang tidak aktif. Isi kontak hanya dengan kanal resmi kantor kelurahan, bukan nomor pribadi. Tautan Maps yang tersedia saat ini hanya pencarian nama kantor; ganti dengan titik dan rute yang telah dikonfirmasi.

## Daftar nama foto dan ukuran

Simpan foto di `assets/images/` dengan nama persis seperti tabel. Helper `foto()` menampilkan placeholder netral jika file belum tersedia. Foto nyata ditampilkan dengan `object-fit: cover`, dimensi HTML untuk menekan layout shift, dan lazy loading, kecuali foto hero yang dimuat lebih awal.

| Nama file | Ukuran yang disarankan | Penggunaan |
| --- | ---: | --- |
| `hero.jpg` | 1920 × 1080 px | Latar hero Beranda |
| `sejarah.jpg` | 1200 × 900 px | Foto Sejarah dan Profil |
| `berita-1.jpg` sampai `berita-6.jpg` | 1200 × 800 px | Foto kartu dan detail berita |
| `galeri-01.jpg` sampai `galeri-12.jpg` | 1200 × 900 px | Foto galeri dan lightbox |
| `peta-lokasi.jpg` | 1400 × 900 px | Gambar tautan peta pada halaman Lokasi |
| `logo.png` | 512 × 512 px | Logo kelurahan opsional di navbar |

### Mengganti logo

Jangan gunakan lambang yang belum disahkan. Tanpa `logo.png`, navbar menampilkan lingkaran inisial `GM`; footer tetap memakai lingkaran inisial. Untuk memasang logo resmi, simpan file persegi sebagai `assets/images/logo.png`. Ubah `identitas.inisial_logo` di `data/site.php` jika inisial navbar/footer perlu disesuaikan; ubah teks `GM` pada `assets/images/favicon.svg` jika ikon tab juga perlu mengikuti inisial tersebut.

## Pemeriksaan sebelum hosting PHP

1. Ganti semua nilai contoh dan pastikan konten serta foto telah disetujui untuk dipublikasikan.
2. Pastikan hosting mendukung PHP yang sesuai dengan versi Laragon yang digunakan.
3. Unggah file dan folder aktif ke document root hosting, lalu uji halaman, tautan, font, dan aset melalui domain ber-HTTPS.
4. Periksa ulang metadata halaman, alamat, kontak resmi, serta tautan peta di domain produksi.
5. Tidak diperlukan database atau berkas rahasia konfigurasi. Deployment belum dilakukan.
