# wilayah v3.3.4
Aplikasi web visualisasi dan pencarian Kode serta Data Wilayah Administrasi Pemerintahan Indonesia dan Pulau sesuai Kepmendagri No 300.2.2-2430 Tahun 2025 dengan PHP + MySQL + AJaX + Leaflet.js.

[![GitHub license](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)
[![GitHub issues](https://img.shields.io/github/issues/cahyadsn/wilayah.svg)](https://github.com/cahyadsn/wilayah/issues)
[![GitHub forks](https://img.shields.io/github/forks/cahyadsn/wilayah.svg)](https://github.com/cahyadsn/wilayah/network)
[![GitHub stars](https://img.shields.io/github/stars/cahyadsn/wilayah.svg)](https://github.com/cahyadsn/wilayah/stargazers)

---

## DEMO
Tautan demo web [apps versi 3.2.0](https://wilayah.cahyadsn.com/apps)

## SCREENSHOT
[![screenshot](https://github.com/cahyadsn/wilayah/blob/master/apps/img/apps_3.2.0_261008.png?raw=true 'wilayah apps web demo v3.2.0')](https://wilayah.cahyadsn.com/apps)

---

## Ringkasan Data Wilayah (Level 1 & 2)
Aplikasi ini menggunakan basis data tabel `wilayah_level_1_2` (provinsi & kabupaten/kota) dan `wilayah_pulau` (daftar pulau) sesuai standar Kepmendagri No 300.2.2-2430 Tahun 2025 yang dilengkapi dengan titik koordinat (latitude/longitude), elevasi, zona waktu, batas poligon (boundaries), luas wilayah, dan estimasi jumlah penduduk.

| id_prov | nama                      | kab  | kota |
|:-------:|---------------------------|-----:|-----:|
| 11      | Aceh                      |   18 |    5 |
| 12      | Sumatera Utara            |   25 |    8 |
| 13      | Sumatera Barat            |   12 |    7 |
| 14      | Riau                      |   10 |    2 |
| 15      | Jambi                     |    9 |    2 |
| 16      | Sumatera Selatan          |   13 |    4 |
| 17      | Bengkulu                  |    9 |    1 |
| 18      | Lampung                   |   13 |    2 |
| 19      | Kepulauan Bangka Belitung |    6 |    1 |
| 21      | Kepulauan Riau            |    5 |    2 |
| 31      | DKI Jakarta               |    1 |    5 |
| 32      | Jawa Barat                |   18 |    9 |
| 33      | Jawa Tengah               |   29 |    6 |
| 34      | DI Yogyakarta             |    4 |    1 |
| 35      | Jawa Timur                |   29 |    9 |
| 36      | Banten                    |    4 |    4 |
| 51      | Bali                      |    8 |    1 |
| 52      | Nusa Tenggara Barat       |    8 |    2 |
| 53      | Nusa Tenggara Timur       |   21 |    1 |
| 61      | Kalimantan Barat          |   12 |    2 |
| 62      | Kalimantan Tengah         |   13 |    1 |
| 63      | Kalimantan Selatan        |   11 |    2 |
| 64      | Kalimantan Timur          |    7 |    3 |
| 65      | Kalimantan Utara          |    4 |    1 |
| 71      | Sulawesi Utara            |   11 |    4 |
| 72      | Sulawesi Tengah           |   12 |    1 |
| 73      | Sulawesi Selatan          |   21 |    3 |
| 74      | Sulawesi Tenggara         |   15 |    2 |
| 75      | Gorontalo                 |    5 |    1 |
| 76      | Sulawesi Barat            |    6 |    0 |
| 81      | Maluku                    |    9 |    2 |
| 82      | Maluku Utara              |    8 |    2 |
| 91      | Papua                     |    8 |    1 |
| 92      | Papua Barat               |    7 |    0 |
| 93      | Papua Selatan             |    4 |    0 |
| 94      | Papua Tengah              |    8 |    0 |
| 95      | Papua Pegunungan          |    8 |    0 |
| 96      | Papua Barat Daya          |    5 |    1 |
|         | **TOTAL**                 | **416** | **98** |

---

## Panduan Instalasi (Installation Guide)

### 1. Prasyarat Sistem (Prerequisites)
Pastikan lingkungan server / lokal Anda telah memenuhi persyaratan berikut:
- **PHP**: Versi `>= 8.0` (disarankan PHP 8.1 / 8.2 / 8.3)
- **Ekstensi PHP**: `pdo`, `pdo_mysql`, `json`, `session`, `mbstring`, `fileinfo`
- **Database Server**: MySQL `>= 5.7` / MySQL 8.0+ atau MariaDB `>= 10.3`
- **Web Server**: Apache / Nginx / Laragon / XAMPP / PHP Built-in Server
- **Composer**: (Opsional, untuk menjalankan test suite PHPUnit)

---

### 2. Langkah-Langkah Instalasi

#### Langkah 1: Kloning Repositori
Kloning repositori kode sumber ke direktori web server lokal Anda:
```bash
git clone https://github.com/cahyadsn/wilayah.git
cd wilayah
```

#### Langkah 2: Pembuatan dan Impor Database
1. Buat database baru di MySQL/MariaDB (misalnya dengan nama `wilayah`):
   ```sql
   CREATE DATABASE wilayah CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
2. Impor tabel-tabel SQL yang dibutuhkan aplikasi:
   ```bash
   # Impor tabel level 1-2 (Provinsi & Kabupaten/Kota + koordinat & poligon) [WAJIB]
   mysql -u root -p wilayah < db/wilayah_level_1_2.sql

   # Impor tabel daftar pulau Indonesia [WAJIB untuk fitur panel pulau v3.2.0]
   mysql -u root -p wilayah < db/wilayah_pulau.sql

   # (Opsional) Impor tabel lengkap hierarki wilayah sampai kecamatan & kelurahan/desa
   mysql -u root -p wilayah < db/wilayah.sql

   # (Opsional) Impor data luas wilayah & kependudukan
   mysql -u root -p wilayah < db/wilayah_luas.sql
   mysql -u root -p wilayah < db/wilayah_penduduk.sql
   ```

#### Langkah 3: Konfigurasi Environment (`.env`)
Salin file template konfigurasi `.env.example` ke `.env`:
```bash
# Pada direktori apps/
cp apps/.env.example apps/.env
```
Buka file `apps/.env` dan sesuaikan kredensial database Anda:
```env
DB_HOST=localhost
DB_USER=root
DB_PASS=
DB_NAME=wilayah
APP_VER=3.2.0
```
> *Catatan: File `apps/inc/db.php` otomatis memuat variabel dari `apps/.env` atau `.env` root.*

#### Langkah 4: Pengaturan Izin Direktori Cache
Aplikasi menggunakan caching berbasis file untuk respon AJAX dan opsi dropdown. Pastikan folder cache memiliki izin tulis (writable):
```bash
# Linux / macOS
chmod -R 775 apps/cache/
```
*(Untuk Windows / Laragon / XAMPP, pastikan folder `apps/cache/` dapat diakses dan ditulis oleh user web server).*

---

### 3. Menjalankan Aplikasi

#### Opsi A: Menggunakan PHP Built-in Server (Praktis & Cepat)
Jalankan server PHP langsung dari root repositori:
```bash
php -S localhost:8000
```
Buka web browser dan akses:
```
http://localhost:8000/apps/
```

#### Opsi B: Menggunakan Web Server Stack (Laragon / XAMPP / Apache / Nginx)
- **Laragon**: Tempatkan repositori pada folder `C:/laragon/www/wilayah` atau `D:/laragon/repo/wilayah` dengan virtual host, lalu akses:
  ```
  http://localhost/wilayah/apps/
  # atau jika menggunakan virtual host:
  http://wilayah.test/apps/
  ```
- **XAMPP**: Tempatkan folder pada `C:/xampp/htdocs/wilayah` dan buka:
  ```
  http://localhost/wilayah/apps/
  ```

---

### 4. Menjalankan Pengujian Unit (Testing)
Untuk menjalankan pengujian otomatis PHPUnit:
```bash
# Install dependency pengujian jika belum terpasang
composer install

# Jalankan seluruh test suite
vendor/bin/phpunit
```

---

### 5. Pengerasan Keamanan Web Server (PHP2Shell & CVE-2026-111497 Hardening)
Aplikasi ini telah dilengkapi dengan pertahanan berlapis terhadap kerentanan **PHP2Shell** (**CVE-2026-109618 & CVE-2026-109619**) dan **Brotli Decoder Buffer Overflow / Node2Shell** (**CVE-2026-111497**):

- **Apache / LiteSpeed**: Aturan pada berkas `.htaccess` akan secara otomatis menolak permintaan upload progress, memblokir payload `multipart/form-data`, memblokir request body terkompresi `Content-Encoding: br` / `brotli`, dan menonaktifkan fitur upload di tingkat interpreter.
- **PHP-FPM / FastCGI**: Berkas `.user.ini` secara otomatis menonaktifkan `session.upload_progress.enabled = Off` dan `file_uploads = Off`.
- **Nginx (Reverse Proxy / PHP-FPM)**:
  Tambahkan blokade berikut pada konfigurasi blok `server` atau `location` Nginx:
  ```nginx
  # Blokir vektor PHP2Shell (CVE-2026-109618 & CVE-2026-109619)
  if ($http_content_type ~* "multipart/form-data") {
      return 403;
  }
  if ($args ~* "(?:PHP_SESSION_UPLOAD_PROGRESS|upload_progress_)") {
      return 403;
  }

  # Blokir vektor Brotli Decoder Buffer Overflow / Node2Shell (CVE-2026-111497)
  if ($http_content_encoding ~* "(?:br|brotli)") {
      return 415;
  }
  ```
- **Rekomendasi Patch Runtime**: Administrator disarankan untuk selalu memperbarui runtime ke versi rilis perbaikan resmi:
  - PHP 8.3: Versi `>= 8.3.36` (PHP 8.4 `>= 8.4.27`, PHP 8.5 `>= 8.5.12`)
  - Node.js: Versi `>= 22.23.4`, `>= 24.22.1`, `>= 26.12.1`
  - Google Brotli Library: Versi `>= 1.2.1` (atau `>= 1.0.10`, `>= 1.1.1`)

---

## Fitur Utama (Key Features)

1. **Peta Interaktif (Leaflet.js)**:
   - Menampilkan visualisasi batas poligon (boundaries) provinsi dan kabupaten/kota secara otomatis.
   - Pilihan multi-basemap (OpenStreetMap, CartoDB Positron, CartoDB Dark Matter, OpenTopoMap, Esri World Imagery).
   - Marker centroid dengan informasi koordinat, elevasi, luas wilayah, dan jumlah penduduk.
2. **Panel Daftar Pulau Interaktif (v3.2.0)**:
   - Panel sidebar kanan (`#islandPanel`) menampilkan daftar seluruh pulau di bawah provinsi atau kabupaten/kota yang sedang aktif.
   - Dilengkapi badge counter jumlah pulau (`#islandCount`), filter pencarian instan nama/kode pulau (`#islandSearch`), serta tombol toggle collapse dengan persistensi status di `localStorage`.
   - Interaksi peta satu klik: mengklik item pulau akan mengarahkan kamera peta (`flyTo`), membuat marker pulau, dan menampilkan popup info status & luas pulau.
3. **Dropdown Hierarkis Cepat (AJAX)**:
   - Pemilihan provinsi dan kabupaten/kota dinamis dan responsif berbasis AJAX.
4. **Pencarian Terbalik (Reverse Geocoding)**:
   - Mengidentifikasi wilayah administrasi berdasarkan koordinat klik pada peta menggunakan algoritma Ray-Casting (*point-in-polygon*).
5. **Dukungan Tema (Light & Dark Mode)**:
   - Tampilan antarmuka modern yang mendukung pergantian tema terang dan gelap.
6. **Keamanan & Optimasi**:
   - Mitigasi kerentanan PHP2Shell (CVE-2026-109618 & CVE-2026-109619) dengan penonaktifan upload progress & file uploads di `.user.ini`, filtering request di `.htaccess`, dan fungsi guard runtime `is_php2shell_request()`.
   - Proteksi CSRF Token pada request AJAX dan form login/logout.
   - Sanitasi input dan prepared statement PDO untuk mencegah SQL Injection & XSS.
   - Caching file tingkat server untuk respon query wilayah dan kompresi aset CSS/JS.

---

## Struktur Direktori `apps/`

```text
apps/
├── .env                  # Konfigurasi database & versi lokal
├── .env.example          # Template konfigurasi environment
├── index.php             # Halaman utama aplikasi (v3.2.0)
├── login.php             # Halaman login otentikasi aman
├── logout.php            # Endpoint logout & penghapusan session
├── README.md             # Dokumentasi dan panduan instalasi
├── cache/                # Direktori cache respon query & dropdown
├── css/                  # Berkas stylesheet CSS (styles.css, styles.min.css, dll.)
├── js/                   # Berkas JavaScript aplikasi (zepto.min.js, leaflet.js, ajax.js, dll.)
├── img/                  # Aset gambar, ikon, dan screenshot
└── inc/                  # Komponen backend PHP
    ├── db.php            # Handler koneksi database PDO & loader .env
    ├── session.php       # Manajemen session & helper CSRF token
    ├── geo_ajax.php      # Endpoint AJAX data wilayah & pulau
    ├── geo_helpers.php   # Helper query data provinsi & pulau
    ├── geo_js.php        # Generator skrip JS konfigurasi dinamis
    ├── geo_utils.php     # Helper kalkulasi geospasial
    └── reverse_lookup.php# Algoritma reverse geocoding
```

---

## Referensi
- Dokumen Referensi : https://github.com/cahyadsn/wilayah_ref
- Keputusan Menteri Dalam Negeri Nomor 300.2.2-2430 tahun 2025 Tentang Perubahan Atas Keputusan Menteri Dalam Negeri Nomor 300.2.2-2138 Таhun 2025 Tentang Pemberian Dan Pemutakhiran Kode, Data Wilayah Administrasi Pemerintahan, Dan Pulau (Ditetapkan pada 23 Juni 2025)
- Keputusan Menteri Dalam Negeri Nomor 300.2.2-2138 tahun 2025 Tentang Pemberian Dan Pemutakhiran Kode, Data Wilayah Administrasi Pemerintahan, Dan Pulau (Ditetapkan pada 25 April 2025)
- Keputusan Menteri Dalam Negeri Nomor 100.1.1-6117 Tahun 2022 Tentang Pemberian dan Pemutakhiran Kode, Data Wilayah Adminstrasi Pemerintahan, dan Pulau (Ditetapkan pada 9 November 2022)
- UU No 14 Tahun 2022 tentang Pembentukan Provinsi Papua Selatan (LN.2022/No.157, TLN No.6803, jdih.setneg.go.id: 15 hlm., 25 Juli 2022)
- UU No 15 Tahun 2022 tentang Pembentukan Provinsi Papua Tengah (LN.2022/No.158, TLN No.6804, jdih.setneg.go.id: 14 hlm., 25 Juli 2022)
- UU No 16 Tahun 2022 tentang Pembentukan Provinsi Papua Pegunungan (LN.2022/No.159, TLN No.6805, jdih.setneg.go.id: 14 hlm., 25 Juli 2022)
- Keputusan Menteri Dalam Negeri Nomor 050-145 Tahun 2022 Tentang Pemberian Kode, Data Wilayah Administrasi Pemerintahan, Dan Pulau Tahun 2021 (Kepmendagri No. 050-145 Tahun 2022, https://www.kemendagri.go.id/arsip/detail/10857/keputusan-menteri-dalam-negeri-nomor-050145-tahun-2022-tentang-pemberian-kode-data-wilayah-administrasi-pemerintahan-dan-pulau-tahun-2021 (Ditetapkan pada tanggal 14 Februari 2022)
- Peraturan Menteri Dalam Negeri Republik Indonesia Nomor 58 Tahun 2021 Tentang Kode, Data Wilayah Administrasi Pemerintahan, Dan Pulau https://paralegal.id/peraturan/peraturan-menteri-dalam-negeri-nomor-58-tahun-2021/ (Permendagri No.58 2021, Ditetapkan pada tanggal 13 Desember 2021,Berita Negara Tahun 2021 Nomor 1391)
- Penetapan Nama, Kode Dan Jumlah Desa Seluruh Indonesia Tahun 2020 (Kepmendagri No. 146.1-4717 - 2020) http://binapemdes.kemendagri.go.id/produkhukum/detil/keputusan-menteri-dalam-negeri-nomor-1461-4717-tahun-2020 (Ditetapkan pada tanggal 21 Desember 2020)
- Kode dan Data Wilayah Administrasi Pemerintahan (Permendagri No.72-2019) https://www.kemendagri.go.id/page/read/48/peraturan-menteri-dalam-negeri-no72-tahun-2019 (Berita Negara Republik Indonesia Tahun 2019 Nomor 1327, Ditetapkan pada tanggal 8 Oktober 2019)
- Kode dan Data Wilayah Administrasi Pemerintahan (Permendagri No.137-2017) http://www.kemendagri.go.id/produk-hukum/2018/01/18/kode-dan-data-wilayah-administrasi-pemerintahan-tahun-2017 (Berita Negara Republik Indonesia Tahun 2017 Nomor 1955, Ditetapkan pada tanggal 27 Desember 2017)
- Kode dan Data Wilayah Administrasi Pemerintahan (Permendagri No.56-2015) www.kemendagri.go.id/pages/data-wilayah (Berita Negara Republik Indonesia Tahun 2015 Nomor 1045, Ditetapkan pada tanggal 29 Juni 2015)

---

## TO DO
- [x] **Analitik Topografi, Elevasi & Profil Zona Waktu Nusantara**: Visualisasi choropleth elevasi (*hypsometric tint*) dan zona waktu (WIB/WITA/WIT) beserta jam lokal *real-time* dan peringkat wilayah tertinggi/terendah.
- [x] **Studio Kartu Infografis & Fakta Wilayah Siap Bagikan**: Generator kartu infografis *client-side* (PNG/SVG) berisi siluet poligon wilayah, metrik resmi Kepmendagri 2025, dan kode QR *deep link*.
- [x] **Kuis Edukasi Geografi & Tebak Wilayah Nusantara**: Permainan interaktif berbasis peta buta (*map pin*), tebak siluet poligon, duel statistik, dan kuis kodefikasi Kepmendagri.
- [ ] **Validasi Massal & Pemetaan Kode Wilayah Batch**: Alat pembersihan data CSV/Excel untuk pencocokan nama wilayah *fuzzy*, migrasi kode lama ke 2025, dan *batch reverse geocoding* koordinat.
- [ ] **Mode Offline PWA & Paket Data Lapangan Regional**: Dukungan *Progressive Web App* dengan unduhan paket wilayah selektif ke `IndexedDB`, *fallback* pencarian/GPS offline, dan catatan lapangan.

## Catatan Rilis (Changelog)

### v3.4.1 (2026-12-17)
- **Fitur Kuis Edukasi Geografi & Tebak Wilayah Nusantara (Nusantara GeoQuiz - P13)**:
  - Penambahan endpoint `apps/inc/geo_quiz.php` untuk 4 mode permainan (`map_pin`, `silhouette`, `stat_duel`, `code_rule`).
  - Penambahan mesin permainan klien `apps/js/geo_quiz.js` dengan basemap tanpa label, skor jarak Haversine, dan persistensi `localStorage`.
  - Integrasi antarmuka lobi, HUD kuis, dan ringkasan hasil di `apps/index.php` dan `apps/css/styles.css`.
  - Penambahan unit test `tests/apps/inc/GeoQuizTest.php` dan `tests/apps/inc/geo_quiz.test.js`.

### v3.4.0 (2026-11-30)
- **Fitur Studio Kartu Infografis & Fakta Wilayah Siap Bagikan (Exportable Region Fact-Card Studio - P12)**:
  - Mesin render infografis klien `apps/js/infographic_studio.js` untuk proyeksi poligon ke SVG vektor, QR Code *deep link*, dan ekspor PNG resolusi tinggi.
  - Modal `#infographicModal` pada `apps/index.php` dengan pilihan rasio (`1:1`, `16:9`, `9:16`) dan tema kartu.
- **Fitur Analitik Topografi, Elevasi & Profil Zona Waktu Nusantara (P11)**:
  - Perluasan `apps/inc/geo_thematic.php` untuk mode choropleth `elevation` (*hypsometric tint*) dan `timezone` (WIB/WITA/WIT).
  - Endpoint `apps/inc/geo_topo.php` untuk peringkat elevasi ekstrem serta jam lokal *real-time* di `#infoStrip`.

### v3.3.5 (2026-11-28)
- **Fitur Developer Playground, Sandbox API & Generator Widget Dropdown (P10)**:
  - Endpoint dokumentasi `apps/inc/geo_docs.php`, generator kode multi-bahasa (`apps/js/api_generator.js`), dan *scaffolder* dropdown bertingkat mandiri.
- **Fitur Deteksi GPS "Wilayah di Sekitar Saya" & Pencari Pulau Terdekat (P9)**:
  - Endpoint `apps/inc/geo_locate.php` dengan *Ray-Casting* dan identifikasi 3 pulau terdekat tanpa penyimpanan koordinat (*zero persistence*).
- **Fitur Analisis Radius & Pengukuran Spasial Maritim (P8)**:
  - Endpoint `apps/inc/geo_proximity.php` dengan formula Haversine, *bounding box pre-filter*, penggaris jarak (km/NM), dan *buffer zone*.
- **Fitur Linimasa Histori Pemekaran Wilayah 2016–2025 (P7)**:
  - Endpoint `apps/inc/geo_timeline.php` dan kontrol slider linimasa evolusi administratif Indonesia.
- **Fitur Perbandingan Wilayah Multidimensi (P6)**:
  - Endpoint `apps/inc/geo_compare.php` untuk komparasi *head-to-head* statistik demografi dan batas poligon ganda.

### v3.3.4 (2026-11-19)
- **Fitur Cluster Marker Seluruh Pulau (Island Marker Clustering - P5)**:
  - Integrasi pustaka `Leaflet.markercluster` 1.5.3 dengan konfigurasi pemrosesan terpecah (*chunked loading*) untuk menangani ribuan pulau tanpa lag.
  - Komponen antarmuka sakelar *"Sebarkan di peta"* (`#toggleShowAllIslands`) pada panel pulau dengan persistensi preferensi di `localStorage` (`wilayahShowAllIslands`).
  - Manajemen layer clustering dinamis (`populateIslandClusters`, `clearIslandClusters`) yang terikat dengan perubahan provinsi / kabupaten / kota.
  - Interaksi sinkronisasi dua arah: klik marker cluster menyorot dan auto-scroll item sidebar terkait; klik item sidebar memicu `zoomToShowLayer` untuk membuka cluster dan popup marker terkait.
  - Template popup pulau seragam (`.island-popup`) dengan informasi kode, status, luas, koordinat, dan sanitasi ketat anti-XSS via `escapeHtml()`.
  - Penataan gaya tema adaptif (terang & gelap) untuk marker cluster bubble dan sakelar slider pada `apps/css/styles.css` dan `apps/css/styles.min.css`.
  - Penambahan unit test komprehensif pada Jest test suite `tests/apps/inc/geo_js.test.js`.

### v3.3.3 (2026-11-13)
- **Fitur Unduh Poligon & Data Spasial (Spatial Data Export - P4)**:
  - Generator ekspor geospasial `apps/inc/geo_export.php` untuk batas wilayah (GeoJSON RFC 7946, KML 2.2 Placemark), daftar pulau (CSV/GeoJSON), dan profil statistik demografi (CSV).
  - Penataan koordinat standar GeoJSON `[lng, lat]` otomatis dengan penutupan linear ring dan dukungan poligon multi-ring / MultiPolygon.
  - Streaming file efisien berbasis memori (`php://output` dan `fputcsv` dengan UTF-8 BOM) serta sanitasi ketat nama file unduhan dan parameter request.
  - Kontrol antarmuka ekspor: dropdown menu pada info strip peta (`#exportDropdownWrapper`) dan tombol unduh CSV pulau (`#btnExportIslands`) pada panel daftar pulau.
  - Penambahan test suite PHPUnit `tests/apps/inc/GeoExportTest.php` dan perluasan Jest unit tests `tests/apps/inc/geo_js.test.js`.

### v3.3.2 (2026-11-12)
- **Fitur Choropleth Map & Peta Tematik Demografi (Choropleth Map)**:
  - Endpoint agregasi spasial `apps/inc/geo_thematic.php` untuk poligon level provinsi & kabupaten/kota dengan metrik kepadatan penduduk dan sex ratio.
  - GeoJSON standard RFC 7946 converter (`[lng, lat]`) dan caching server-side 7 hari berbasis file.
  - Kontrol Leaflet interaktif untuk pemilihan mode peta tematik (*Standar | Kepadatan Penduduk | Rasio Gender*).
  - Skala warna ColorBrewer adaptif tema (dark/light) dan legenda dinamis di pojok peta.
  - Interaksi hover sorot poligon, tooltip statistik detail, klik sinkronisasi dropdown, dan deep link URL `&thematic=density|sex_ratio`.
  - Penambahan unit test PHPUnit `tests/apps/inc/GeoThematicTest.php` dan Jest `tests/apps/inc/geo_js.test.js`.

### v3.3.1 (2026-11-11)
- **Fitur Tautan Berbagi & Deep Linking (Shareable URL & Deep Linking)**:
  - Sinkronisasi status aplikasi (wilayah, pulau, koordinat, preferensi tema) ke URL query parameter (`kode`, `pulau`, `theme`) secara real-time via `history.replaceState`.
  - Cold-start hydration otomatis: memuat hierarki wilayah berantai (`applyReverseSelection`), poligon batas peta, dan pemusatan pulau terpilih saat tautan dibuka langsung.
  - Tombol berbagi pada navbar (`#btnShareLink`) dan overlay bar (`#btnCopyLocation`) dengan integrasi Web Share API dan Clipboard API.
  - Komponen toast notifikasi ringan (`#toastNotification`) dan sanitasi ketat input URL anti-XSS di PHP & JS.
  - Penambahan unit test pada `tests/apps/IndexDeepLinkTest.php` (PHPUnit) dan perluasan `tests/apps/inc/geo_js.test.js` (Jest).

### v3.3.0 (2026-11-10)
- **Fitur Pencarian Global Instan (Global Search Autocomplete )**:
  - Menambahkan endpoint pencarian cepat `apps/inc/geo_search.php` untuk seluruh tingkatan wilayah administrasi (Provinsi, Kab/Kota, Kecamatan, Desa/Kelurahan) dan pulau Indonesia.
  - Kueri teroptimasi B-Tree index (`wilayah_name_idx` & `pulau_nama_idx`), batch parent resolution, dan file caching SHA-256.
  - Menambahkan antarmuka pencarian instan pada `apps/index.php` dengan badge warna per level, navigasi keyboard (panah/enter/esc), dan kartu dropdown rekomendasi.
  - Integrasi dua arah dengan hierarki dropdown (`applyReverseSelection`) dan kamera peta Leaflet (`map.flyTo` & batas poligon/marker pulau).
  - Menambahkan pengujian unit lengkap pada `tests/apps/inc/GeoSearchTest.php` (PHPUnit) dan `tests/apps/inc/geo_js.test.js` (Jest).

### v3.2.3 (2026-10-31)
- **Optimasi Kinerja Iterasi Superglobal Guard PHP2Shell**:
  - Mengoptimalkan fungsi deteksi payload mencurigakan `is_php2shell_request()` pada `apps/inc/db.php` dan `apps/inc/session.php` dengan mengganti iterasi `array_keys()` menjadi `foreach ($bag as $key => $value)`.
  - Mengurangi alokasi memori berlebih dan memangkas waktu eksekusi traversal superglobal hingga ~21%.
  - Memperbarui header info `last edit` pada berkas `apps/inc/db.php` dan `apps/inc/session.php`.
- **Mitigasi Kerentanan Brotli Decoder Buffer Overflow / Node2Shell (2026-10-27)**:
  - Perlindungan terhadap CVE-2026-111497 (Google Brotli decoder heap out-of-bounds write / buffer overflow) melalui pemblokiran request body dengan `Content-Encoding: br` atau `brotli` pada `apps/.htaccess` dan filter runtime PHP `is_php2shell_request()`.
  - Pembaruan dependensi `undici` ke versi `7.30.1` pada `package-lock.json` untuk mengatasi risiko denial of service pada content-encoding decompression.
  - Penambahan skenario pengujian unit PHPUnit pada `tests/apps/inc/SessionTest.php` untuk validasi pemblokiran header encoding Brotli.

### v3.2.2 (2026-10-23)
- **Mitigasi Kerentanan PHP2Shell**:
  - Perlindungan terhadap CVE-2026-109618 (heap use-after-free/OOM corruption) dan CVE-2026-109619 (worker memory persistence) melalui penonaktifan upload progress (`session.upload_progress.enabled = Off`) dan upload berkas (`file_uploads = Off`) pada `apps/.user.ini` dan `apps/.htaccess`.
  - Penambahan filter `mod_rewrite` pada `apps/.htaccess` untuk memblokir permintaan mengandung `PHP_SESSION_UPLOAD_PROGRESS`, prefix `upload_progress_`, dan payload `multipart/form-data`.
  - Implementasi fungsi guard runtime `is_php2shell_request()` pada `apps/inc/session.php` dan `apps/inc/db.php` yang secara otomatis menolak anomali payload upload progress dan multipart dengan status HTTP 400 Bad Request.
  - Penambahan skenario pengujian unit PHPUnit pada `tests/apps/inc/SessionTest.php` untuk memvalidasi pencegahan vektor serangan PHP2Shell.

### v3.2.1 (2026-10-20)
- **Peningkatan Keamanan & Kinerja**:
  - Migrasi algoritma pembuatan nama berkas cache dari `md5()` ke `hash('sha256', ...)` pada `apps/inc/geo_ajax.php` untuk mencegah potensi risiko collision dan cache key vulnerability.
  - Refactoring validasi poligon batas wilayah dengan menggunakan fungsi bersama `isPathNearCentroid()` dari `apps/inc/geo_utils.php` guna mereduksi kompleksitas kode.
  - Optimasi iterasi traversal koordinat bounding box dan eliminasi duplikasi JSON decode pada reverse geocoding (`apps/inc/reverse_lookup.php`).

### v3.2.0 (2026-10-11)
- **Interactive Island Panel (Daftar Pulau) pada Right Sidebar**:
  - Menambahkan sidebar panel interaktif kanan (`#islandPanel`) yang menampilkan daftar kode dan nama pulau sesuai lokasi aktif provinsi atau kabupaten/kota.
  - Menambahkan badge jumlah pulau (`#islandCount`), judul lokasi aktif (`#islandLocationName`), form pencarian instan (`#islandSearch`), dan daftar pulau (`#islandList`).
  - Integrasi interaktif peta: mengklik item pulau akan menggeser peta (`map.flyTo`), menambahkan marker dengan popup detail (nama, kode, status, luas), dan memperbarui koordinat status bar.
  - Menambahkan tombol toggle collapse (`#islandToggle`) dengan persistensi status pada `localStorage`.
  - Mengonfigurasi tabel pulau `$tbl_pulau = "wilayah_pulau";` di `apps/inc/db.php`.
  - Menambahkan fungsi `getIslandsForCode($db, $tbl_pulau, $kode)` di `apps/inc/geo_helpers.php` dan menyatukan respon data pulau pada `apps/inc/geo_ajax.php`.
  - Menambahkan gaya CSS responsif pada `apps/css/styles.css` dan `apps/css/styles.min.css`.
  - Menambahkan unit test PHPUnit di `tests/inc/GeoHelpersTest.php` dan `tests/apps/index_php_test.php`.
- **Panduan Instalasi Komprehensif**:
  - Menambahkan panduan instalasi lengkap untuk web server stack (Laragon/XAMPP/Apache/Nginx) dan PHP built-in server pada `apps/README.md`.
- **Peningkatan Versi Aplikasi**:
  - Pemutakhiran versi aplikasi menjadi `3.2.0` pada `apps/.env`, `apps/.env.example`, `apps/index.php`, dan dokumentasi.

### v3.1.0 (2026-10-01)
- **Konfigurasi Environment (.env) & Dynamic Versioning**:
  - Menambahkan dukungan file `.env` untuk kredensial database dan versi aplikasi (`APP_VER`).
  - Mengganti kredensial database hardcoded di `apps/inc/db.php` dengan environment loader dinamis.

### v3.0.1 (2026-06-11)
- **Optimasi Kinerja & Minifikasi Aset**:
  - Implementasi minifikasi CSS dan JavaScript (`styles.min.css`, `zepto.min.js`).
  - Optimasi strategi caching server-side dan browser.
  - Perbaikan keamanan CSRF token dan sanitasi input.

---

## DONASI
- Untuk donasi via transfer bank:
  - **Bank BCA Digital (Blu)**: `(501) 000 576 776 186`
  - **Bank Jago**: `(542) 5003 5796 1022`
  - **Bank Sinarmas**: `(153) 005 462 4719`
  - **Bank Syariah Indonesia (BSI)**: `821-342-5550`
- Donasi via PayPal: [https://paypal.me/cahyadwiana](https://paypal.me/cahyadwiana)
- Donasi via QRIS CAHYADSN (ID1022183125288):

![Donasi via QRIS CAHYADSN](https://github.com/cahyadsn/wilayah/blob/master/docs/qr_code.cahyadsn.png?raw=true 'Donasi via QRIS CAHYADSN')
