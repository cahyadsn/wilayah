# WILAYAH
Kode dan Data Wilayah Administrasi Pemerintahan dan Kode Pulau Indonesia sesuai Kepmendagri No 300.2.2-2430 Tahun 2025 menggunakan PHP+MySQL+AJaX

[![GitHub license](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)
[![GitHub issues](https://img.shields.io/github/issues/cahyadsn/wilayah.svg)](https://github.com/cahyadsn/wilayah/issues)
[![GitHub forks](https://img.shields.io/github/forks/cahyadsn/wilayah.svg)](https://github.com/cahyadsn/wilayah/network)
[![GitHub stars](https://img.shields.io/github/stars/cahyadsn/wilayah.svg)](https://github.com/cahyadsn/wilayah/stargazers)
![GitHub commit activity](https://img.shields.io/github/commit-activity/m/cahyadsn/wilayah)
[![GitHub last commit](https://img.shields.io/github/last-commit/cahyadsn/wilayah.svg?style=flat)](https://github.com/cahyadsn/wilayah)
[![Donate](https://img.shields.io/badge/$-support-ff69b4.svg?style=flat)](https://paypal.me/cahyadwiana)

## DEMO
tautan demo web [apps versi 3.2.0](https://wilayah.cahyadsn.com/apps)

## SCREENSHOT
[![screenshot](https://github.com/cahyadsn/wilayah/blob/master/apps/img/apps_3.2.0_261008.png?raw=true 'wilayah apps web demo v3.2.0')](https://wilayah.cahyadsn.com/apps)

Kode dan Data Wilayah Pemerintahan Indonesia dalam database :
- **db/wilayah.sql** sesuai dengan Kepmendagri No. 300.2.2-2430 Tahun 2025 
- **db/wilayah_level_1_2.sql** sesuai Kepmendagri No. 300.2.2-2430 Tahun 2025 untuk data provinsi dan kab/kota dengan koordinat,elevation,timezone,luas, jumlah penduduk dan boundaries
- **db/archive/wilayah_2023.sql** sesuai Kepmendagri No. 100.1.1-6117 Tahun 2022
- **db/archive/wilayah_2022.sql** sesuai Permendagri No. 58 Tahun 2021 (_revised by Kepmendagri No. 050-145 Tahun 2022_)
- **db/archive/wilayah_2020.sql** sesuai Permendagri No. 72 Tahun 2019 (_revised by Kepmendagri No.146.1-4717 Tahun 2020_)
- **db/archive/wilayah_2018.sql** sesuai Permendagri No. 137 tahun 2017
- **db/archive/wilayah_2016.sql** sesuai Permendagri No. 56 Tahun 2015
- **db/archive/wilayah_level_1_2-2022.sql** sesuai Kepmendagri No. 100.1.1-6117 Tahun 2022 untuk data provinsi dan kab/kota dengan koordinat,elevation,timezone,luas, jumlah penduduk dan boundaries (mysql)
- **db/archive/wilayah_level_1_2_postgresql.sql** sesuai Kepmendagri No. 100.1.1-6117 Tahun 2022 untuk data provinsi dan kab/kota dengan koordinat,elevation,timezone,luas, jumlah penduduk dan boundaries (postgresql)

Kode dan Data Pulau Indonesia dalam database :
- **db/wilayah_pulau.sql** sesuai Kepmendagri No. 300.2.2-2430 Tahun 2025 untuk data pulau Indonesia dilengkapi dengan koordinat (lat, lng), status pulau (BP/TBP), luas, dan catatan
- **db/archive/pulau_2025.sql** sesuai Kepmendagri No 300.2.2-2138 Tahun 2025
- **db/archive/pulau_2023.sql** sesuai Kepmendagri No 100.1.1-6117 Tahun 2022
- **db/archive/pulau_2022.sql** sesuai Permendagri No 58 Tahun 2021 (revised by Kepmendagri No. 050-145 Tahun 2022)

Data Jumlah Penduduk Indonesia per propinsi dan per kabupaten/kota dalam database
- **db/wilayah_penduduk.sql** sesuai Kepmendagri No 300.2.2-2430 Tahun 2025 *

Data Luas wilayah Indonesia per provinsi dan per kabupaten/kota dalam database
- **db/wilayah_luas.sql** sesuai dengan Kepmendagri No 300.2.2-2430 Tahun 2025 dan Badan Informasi Geospasial berdasarkan Surat Deputi Bidang Informasi Geospasial Dasar Nomor B-16.10/DIGD-BIG/IGD.04.04/12/2024, Tanggal 16 Desember 2024, Hal Penghitungan Luas Wilayah di Seluruh Indonesia

## TAUTAN TERKAIT
- Data kodepos vs kode wilayah administrasi pemerintahan Indonesia : https://github.com/cahyadsn/wilayah_kodepos
- Data referensi Kode dan Data Wilayah Administrasi Pemerintahan dan Pulau Indonesia : https://github.com/cahyadsn/wilayah_ref
- Data boundaries/polygon berdasarkan kode wilayah administrasi pemerintahan Indonesia : https://github.com/cahyadsn/wilayah_boundaries
- Data logo/lambang berdasarkan kode wilayah administrasi pemerintahan Indonesia (prov,kab/kota) : https://github.com/cahyadsn/wilayah_logo
- Implementasi API data kode wilayah administrasi pemerintahan Indonesia : https://github.com/cahyadsn/wilayah_api

## Data Kepmendagri No 300.2.2-2430 Tahun 2025
Database Data dan Kode Wilayah Administrasi Pemerintahan sesuai Kepmendagri No 300.2.2-2430 Tahun 2025 (wilayah.sql)

| id_prov | nama                       | kab   | kota  | kec  | kel   | desa  |    luas     | penduduk  | pulau  |
|---------|----------------------------|------:|------:|------|------:|------:|------------:|----------:|-------:|
| 11      | Aceh*                      |   18  |    5  | 290  |    0  | 6500  |   56835.019 |   5623479 |   369* |
| 12      | Sumatera Utara*            |   25  |    8  | 455  |  693  | 5417  |   72437.755 |  15640905 |   224* |
| 13      | Sumatera Barat             |   12  |    7  | 179  |  230  | 1035  |   42107.674 |   5820359 |   219  |
| 14      | Riau                       |   10  |    2  | 172  |  271  | 1591  |   89900.780 |   7099297 |   144  |
| 15      | Jambi                      |    9  |    2  | 144  |  171  | 1414  |   49023.037 |   3834439 |    14  |
| 16      | Sumatera Selatan           |   13  |    4  | 241  |  403  | 2856  |   86771.918 |   9064690 |    24  |
| 17      | Bengkulu                   |    9  |    1  | 129  |  172  | 1341  |   20122.210 |   2127957 |     9  |
| 18      | Lampung                    |   13  |    2  | 229  |  205  | 2446  |   33570.758 |   9144263 |   172  |
| 19      | Kepulauan Bangka Belitung  |    6  |    1  |  47  |   84  |  309  |   16670.225 |   1549562 |   501  |
| 21      | Kepulauan Riau             |    5  |    2  |  80  |  144  |  275  |    8170.375 |   2271890 |  2028  |
| 31      | DKI Jakarta                |    1  |    5  |  44  |  267  |    0  |     661.530 |  11038216 |   113  |
| 32      | Jawa Barat                 |   18  |    9  | 627  |  646  | 5311  |   37053.331 |  51316378 |    30  |
| 33      | Jawa Tengah                |   29  |    6  | 576  |  753  | 7810  |   34347.428 |  38430645 |    71  |
| 34      | DI Yogyakarta              |    4  |    1  |  78  |   46  |  392  |    3170.363 |   3743365 |    37  |
| 35      | Jawa Timur                 |   29  |    9  | 666  |  773  | 7721  |   48055.876 |  41919906 |   538  |
| 36      | Banten                     |    4  |    4  | 155  |  314  | 1238  |    9355.763 |  12881374 |    80  |
| 51      | Bali                       |    8  |    1  |  57  |   80  |  636  |    5582.827 |   4375263 |    41  |
| 52      | Nusa Tenggara Barat        |    8  |    2  | 117  |  145  | 1021  |   19631.991 |   5751295 |   430  |
| 53      | Nusa Tenggara Timur        |   21  |    1  | 315  |  305  | 3137  |   46378.105 |   5700772 |   653  |
| 61      | Kalimantan Barat           |   12  |    2  | 174  |   99  | 2046  |  147018.063 |   5646268 |   260  |
| 62      | Kalimantan Tengah          |   13  |    1  | 136  |  139  | 1432  |  153430.363 |   2825290 |    71  |
| 63      | Kalimantan Selatan         |   11  |    2  | 156  |  144  | 1872  |   37125.426 |   4305281 |   165  |
| 64      | Kalimantan Timur           |    7  |    3  | 105  |  197  |  841  |  126951.758 |   4123303 |   244  |
| 65      | Kalimantan Utara           |    4  |    1  |  55  |   35  |  447  |   69900.886 |    770627 |   196  |
| 71      | Sulawesi Utara             |   11  |    4  | 171  |  332  | 1507  |   14488.429 |   2645291 |   382  |
| 72      | Sulawesi Tengah            |   12  |    1  | 177  |  175  | 1842  |   61496.983 |   3219494 |  1600  |
| 73      | Sulawesi Selatan           |   21  |    3  | 313  |  793  | 2266  |   45323.975 |   9528276 |   394  |
| 74      | Sulawesi Tenggara          |   15  |    2  | 221  |  377  | 1908  |   36139.303 |   2824589 |   591  |
| 75      | Gorontalo                  |    5  |    1  |  77  |   72  |  657  |   12024.982 |   1250960 |   127  |
| 76      | Sulawesi Barat             |    6  |    0  |  69  |   73  |  575  |   16590.667 |   1466741 |    69  |
| 81      | Maluku*                    |    9  |    2  | 119  |   35  | 1200  |   46133.832 |   1935586 |  1422  |
| 82      | Maluku Utara               |    8  |    2  | 118  |  118  | 1067  |   31465.977 |   1394231 |   975  |
| 91      | Papua*                     |    8  |    1  | 105  |   51  |  948  |   81383.315 |   1102360 |   544  |
| 92      | Papua Barat                |    7  |    0  |  91  |   21  |  803  |   60308.590 |    576255 |  1498  |
| 93      | Papua Selatan              |    4  |    0  |  82  |   13  |  677  |  117858.969 |    562220 |     7  |
| 94      | Papua Tengah               |    8  |    0  | 131  |   36  | 1172  |   61079.587 |   1369112 |    50  |
| 95      | Papua Pegunungan           |    8  |    0  | 252  |   10  | 2617  |   52508.656 |   1470518 |     0  |
| 96+     | Papua Barat Daya           |    5  |    1  | 132  |   74  |  939  |   39103.058 |    623186 |  3082  |
|         | TOTAL                      |  416  |   98  |7285  | 8496  |75266  | 1890179.784 | 284973643 | 17380  |

**NOTE** :

)* data mengalami perubahan dari data sebelumnya (data Kepmendagri No. 300.2.2-2138 Tahun 2025)

- Nama Provinsi diurutkan sesuai dengan Kode Wilayah Administrasi Pemerintahan
- Luas wilayah (dalam km persegi) bersumber dari Badan Informasi Geospasial berdasarkan Surat Deputi Bidang Informasi Geospasial Dasar Nomor B-16.10/DIGD-BIG/IGD.04.04/12/2024, Tanggal 16 Desember 2024, Hal Penghitungan Luas Wilayah di Seluruh Indonesia
- Jumlah penduduk bersumber dari Ditjen Kependudukan dan Pencatatan Sipil Kemendagri (Data Kependudukan Semester II Bulan Desember Tahun 2024)
- Jumlah pulau termasuk 6 pulau besar ( Sumatera, Jawa, Kalimantan, Sulawesi, Timor, dan Papua) 
- Sumber data pulau Gazeter Republik Indonesia (GRI) Tahun 2024 yang diterbitkan oleh Badan Informasi Geospasial (BIG)

> link demo bisa dilihat di sini : https://wilayah.cahyadsn.com/
[![screenshot](https://github.com/cahyadsn/wilayah/blob/master/apps/img/wilayah_6.2.1_261008.png?raw=true 'wilayah web demo v6.2.1')](https://wilayah.cahyadsn.com/)

## KODEFIKASI DATA WILAYAH
Kode Wilayah Administrasi Pemerintahan adalah serangkaian angka dan titik yang menunjukkan Kode dan Data Wilayah Administrasi Pemerintahan Indonesia pada setiap daerah/wilayah mulai dari tingkat desa/kelurahan, kecamatan, kota/kabupaten, hingga provinsi yang digunakan untuk mempermudah dan mempercepat pengelolaan wilayah administrasi pemerintahan Republik Indonesia.

Berdasarkan Permendagri No 58 Tahun 2021 kodefikasi data wilayah administrasi pemerintahan dan pulau adalah sesuai aturan susunan sebagai berikut:

## FUNGSI DAN TUJUAN KODE WILAYAH
-  **Identifikasi administratif**: Memudahkan pengelolaan data dan informasi pemerintahan.
-  **Standarisasi nasional**: Digunakan dalam dokumen resmi, statistik, dan sistem informasi pemerintah.
-  **Referensi geografis**: Menunjukkan lokasi dan hierarki wilayah secara sistematis.

### KODE WILAYAH
**Kode Provinsi**
Kode untuk daerah provinsi terdiri dari 2 (dua) digit yaitu:
1. Digit pertama Kode untuk daerah provinsi didasarkan pada letak geografis Pulau/kepulauan Indonesia yang dimulai dari arah barat ke timur; dan
2. Digit kedua diisi sesuai dengan urutan pembentukan provinsi.

**Kode Kabupaten/Kota**
Kode untuk daerah kabupaten/kota terdiri dari 4 (empat) digit, yaitu:
1. Kode untuk daerah provinsi berjumlah 2 (dua) digit;
2. Kode untuk daerah kabupaten/kota berjumlah 2 (dua) digit yang ditulis secara berurutan;
3. Digit ketiga dan keempat dari 4 (empat) digit Kode untuk kabupaten diisi dengan angka 01 (nol  satu)  sampai  dengan  69  (enam  puluh sembilan); dan
4. Digit ketiga dan keempat dari 4 (empat) digit Kode untuk kota diisi dengan angka 71 (tujuh puluh satu) sampai dengan 99 (sembilan puluh sembilan).

**Kode Kecamatan**
Kode  untuk  Kecamatan  berjumlah  6  (enam)  digit yang terdiri dari Kode untuk daerah provinsi 2 (dua) digit, Kode untuk daerah kabupaten/kota berjumlah 2 (dua) digit, dan Kode untuk Kecamatan berjumlah 2 (dua) digit yang ditulis secara berurutan.

**Kode Desa/Kelurahan**
Kode untuk Kelurahan dan Desa berjumlah 10 (sepuluh) digit, terdiri dari Kode untuk daerah provinsi berjumlah 2 (dua) digit, Kode untuk daerah kabupaten/kota berjumlah 2 (dua) digit, Kode untuk Kecamatan berjumlah 2 (dua) digit, dan Kode untuk Kelurahan dan Desa berjumlah 4 (empat) digit yang ditulis secara berurutan, sebagai berikut:
1. urutan pertama dari 4 (empat) digit Kode untuk Kelurahan menggunakan angka 1 (satu); dan
2. urutan pertama dari 4 (empat) digit Kode untuk Desa menggunakan angka 2 (dua).
3. urutan pertama dari 4 (empat) digit Kode untuk Desa adat menggunakan angka 3 (tiga).

### KODE PULAU
Kode Pulau berjumlah 9 (sembilan) digit terdiri dari:
1. Kode untuk daerah provinsi berjumlah 2 (dua) digit,
2. Kode untuk daerah kabupaten/kota berjumlah 2 (dua) digit; dan
3. Kode  Pulau  berjumlah  5  (lima)  digit  dengan urutan pertama menggunakan angka 4 (empat).

## REFERENSI
- Dokumen Referensi : https://github.com/cahyadsn/wilayah_ref
- Keputusan Menteri Dalam Negeri Nomor 300.2.2-2430 tahun 2025 Tentang Perubahan Atas Keputusan Menteri Dalam Negeri Nomor 300.2.2-2138 Таhun 2025 Tentang Pemberian Dan Pemutakhiran Kode, Data Wilayah Administrasi Pemerintahan, Dan Pulau (Ditetapkan pada 23 Juni 2025)
- Keputusan Menteri Dalam Negeri Nomor 300.2.2-2138 tahun 2025 Tentang Pemberian Dan Pemutakhiran Kode, Data Wilayah Administrasi Pemerintahan, Dan Pulau (Ditetapkan pada 25 April 2025)
- Keputusan Menteri Dalam Negeri Nomor 100.1.1-6117 Tahun 2022 Tentang Pemberian dan Pemutakhiran Kode, Data Wilayah Adminstrasi Pemerintahan, dan Pulau (Ditetapkan pada 9 November 2022)
- UU No 29 Tahun 2022 tentang Pembentukan Provinsi Papua Barat Daya (_LN.2022/No.223, TLN No.6831, jdih.setneg.go.id: 15 hlm., 08 Desember 2022_)
- UU No 14 Tahun 2022 tentang Pembentukan Provinsi Papua Selatan (LN.2022/No.157, TLN No.6803, jdih.setneg.go.id: 15 hlm., 25 Juli 2022)
- UU No 15 Tahun 2022 tentang Pembentukan Provinsi Papua Tengah (LN.2022/No.158, TLN No.6804, jdih.setneg.go.id: 14 hlm., 25 Juli 2022)
- UU No 16 Tahun 2022 tentang Pembentukan Provinsi Papua Pegunungan (LN.2022/No.159, TLN No.6805, jdih.setneg.go.id: 14 hlm., 25 Juli 2022)
- Keputusan Menteri Dalam Negeri Nomor 050-145 Tahun 2022 Tentang Pemberian Kode, Data Wilayah Administrasi Pemerintahan, Dan Pulau Tahun 2021 (Kepmendagri No. 050-145 Tahun 2022, https://www.kemendagri.go.id/arsip/detail/10857/keputusan-menteri-dalam-negeri-nomor-050145-tahun-2022-tentang-pemberian-kode-data-wilayah-administrasi-pemerintahan-dan-pulau-tahun-2021 (Ditetapkan pada tanggal 14 Februari 2022)
- Peraturan Menteri Dalam Negeri Republik Indonesia Nomor 58 Tahun 2021 Tentang Kode, Data Wilayah Administrasi Pemerintahan, Dan Pulau https://paralegal.id/peraturan/peraturan-menteri-dalam-negeri-nomor-58-tahun-2021/ (Permendagri No.58 2021, Ditetapkan pada tanggal 13 Desember 2021,Berita Negara Tahun 2021 Nomor 1391)
- Penetapan Nama, Kode Dan Jumlah Desa Seluruh Indonesia Tahun 2020 (Kepmendagri No. 146.1-4717 - 2020) http://binapemdes.kemendagri.go.id/produkhukum/detil/keputusan-menteri-dalam-negeri-nomor-1461-4717-tahun-2020 (Ditetapkan pada tanggal 21 Desember 2020)
- Kode dan Data Wilayah Administrasi Pemerintahan (Permendagri No.72-2019) https://www.kemendagri.go.id/page/read/48/peraturan-menteri-dalam-negeri-no72-tahun-2019 (Berita Negara Republik Indonesia Tahun 2019 Nomor 1327, Ditetapkan pada tanggal 8 Oktober 2019)
- Kode dan Data Wilayah Administrasi Pemerintahan (Permendagri No.137-2017) http://www.kemendagri.go.id/produk-hukum/2018/01/18/kode-dan-data-wilayah-administrasi-pemerintahan-tahun-2017 (Berita Negara Republik Indonesia Tahun 2017 Nomor 1955, Ditetapkan pada tanggal 27 Desember 2017)
- Kode dan Data Wilayah Administrasi Pemerintahan (Permendagri No.56-2015) www.kemendagri.go.id/pages/data-wilayah (Berita Negara Republik Indonesia Tahun 2015 Nomor 1045, Ditetapkan pada tanggal 29 Juni 2015)
## PENGUJIAN DATABASE

Untuk memeriksa validitas sintaksis file SQL di dalam direktori `db/` serta mendeteksi duplikasi nilai `'kode'`, Anda dapat menjalankan skrip pemeriksa (syntax checker) berbasis Node.js yang terdapat pada folder `tools/`:

```bash
# Memeriksa data wilayah utama
node tools/check_sql_wilayah.js

# Memeriksa data wilayah tingkat 1 & 2 (Provinsi, Kab/Kota) beserta batas wilayah (polygon)
node tools/check_sql_wilayah_level_1_2.js

# Memeriksa data luas wilayah
node tools/check_sql_wilayah_luas.js

# Memeriksa data penduduk wilayah
node tools/check_sql_wilayah_penduduk.js

# Memeriksa data pulau
node tools/check_sql_wilayah_pulau.js
```

## TO DO
- [x] **Analitik Topografi, Elevasi & Profil Zona Waktu Nusantara**: Visualisasi choropleth elevasi (*hypsometric tint*) dan zona waktu (WIB/WITA/WIT) beserta jam lokal *real-time* dan peringkat wilayah tertinggi/terendah.
- [x] **Studio Kartu Infografis & Fakta Wilayah Siap Bagikan**: Generator kartu infografis *client-side* (PNG/SVG) berisi siluet poligon wilayah, metrik resmi Kepmendagri 2025, dan kode QR *deep link*.
- [x] **Kuis Edukasi Geografi & Tebak Wilayah Nusantara**: Permainan interaktif berbasis peta buta (*map pin*), tebak siluet poligon, duel statistik, dan kuis kodefikasi Kepmendagri.
- [ ] **Validasi Massal & Pemetaan Kode Wilayah Batch**: Alat pembersihan data CSV/Excel untuk pencocokan nama wilayah *fuzzy*, migrasi kode lama ke 2025, dan *batch reverse geocoding* koordinat.
- [ ] **Mode Offline PWA & Paket Data Lapangan Regional**: Dukungan *Progressive Web App* dengan unduhan paket wilayah selektif ke `IndexedDB`, *fallback* pencarian/GPS offline, dan catatan lapangan.

## CHANGE LOG
- [2026-12-17] 🆕
  - **Fitur Kuis Edukasi Geografi & Tebak Wilayah Nusantara (Nusantara GeoQuiz - P13)**:
    - **Backend Generator Soal (`apps/inc/geo_quiz.php`)**: Endpoint penyedia soal acak untuk 4 mode permainan (`map_pin`, `silhouette`, `stat_duel`, `code_rule`) dengan filter kawasan (`all`, `1`–`9`) dan batas 1–20 soal.
    - **Mesin Permainan Klien (`apps/js/geo_quiz.js`)**: State machine kuis (`LOBBY`, `PLAYING`, `FEEDBACK`, `SUMMARY`), basemap tanpa label (*CartoDB Positron No Labels*), kalkulasi skor jarak Haversine, dan penyimpanan statistik di `localStorage` (`wilayahQuizStats`).
    - **Antarmuka & Pengujian (`apps/index.php`, `apps/css/styles.css`, `tests/apps/inc/GeoQuizTest.php`, `tests/apps/inc/geo_quiz.test.js`)**: Tombol **Kuis** di navbar, modal lobi, HUD kuis mengambang, dan ringkasan hasil akhir.
- [2026-11-30] 🆕
  - **Fitur Studio Kartu Infografis & Fakta Wilayah Siap Bagikan (Exportable Region Fact-Card Studio - P12)**:
    - **Mesin Render Infografis Klien (`apps/js/infographic_studio.js`)**:
      - Proyeksi poligon geografis `Polygon` & `MultiPolygon` ke vektor SVG dengan koreksi aspek lintang (*Mercator-adjusted scaling*).
      - Pembangkit kartu infografis SVG dengan sanitasi XML ketat (`escapeXml`), matriks QR *deep-link*, serta konversi *client-side* ke PNG resolusi tinggi (`canvas.toBlob`) dan SVG vektor.
    - **Antarmuka Studio Modal (`apps/index.php`, `apps/inc/geo_js.php`)**:
      - Tombol **Buat Infografis (P12)** (`#btnInfographic`) di menu ekspor dengan *lazy-loading* skrip `infographic_studio.js`.
      - Modal `#infographicModal` dengan pemilih rasio kanvas (`1:1`, `16:9`, `9:16`), tema kartu (`Modern Terang`, `Mode Gelap`, `Kartografi Blueprint`), catatan kustom, serta sakelar elemen.
    - **Pengujian Unit**:
      - Menambahkan [`tests/apps/inc/infographic_studio.test.js`](tests/apps/inc/infographic_studio.test.js) untuk menguji proyeksi poligon, sanitasi XSS pada SVG, dan dimensi rasio aspek.
  - **Fitur Analitik Topografi, Elevasi & Profil Zona Waktu Nusantara (Elevation, Timezone & Topographic Explorer - P11)**:
    - **Perluasan Backend Tematik & Endpoint Topografi (`apps/inc/geo_thematic.php` & `apps/inc/geo_topo.php`)**:
      - Mendukung metrik `elevation` dan `timezone` pada `geo_thematic.php` dengan whitelist ketat, properti `elv`, `tz`, dan `tz_label` (`WIB`/`WITA`/`WIT`) pada setiap `Feature` GeoJSON.
      - Endpoint analitik baru `apps/inc/geo_topo.php` untuk agregasi statistik elevasi nasional/provinsi (`min`, `max`, `avg_elv`, `top_highest`, `top_lowest`, distribusi 5 kelas hypsometric) dan rekapitulasi zona waktu (`WIB`, `WITA`, `WIT`) dengan *server-side cache* (`apps/cache/topo_{prov}.json`).
    - **Layer Choropleth, Jam Lokal Real-Time & Modal Topografi (`apps/index.php`, `apps/inc/geo_js.php`)**:
      - Mode tematik baru **Elevasi (mdpl)** dan **Zona Waktu (WIB/WITA/WIT)** lengkap dengan legenda dinamis, tooltip interaktif, dan sinkronisasi URL (`?thematic=elevation` / `?thematic=timezone`).
      - Indikator jam lokal *real-time* (`#regionClockItem`) di `#infoStrip` menggunakan `Intl.DateTimeFormat` (`Asia/Jakarta`, `Asia/Makassar`, `Asia/Jayapura`) serta modal `#topoModal` berisi grafik distribusi elevasi, daftar Top-10 tertinggi/terendah yang dapat diklik (`map.flyTo`), dan konverter waktu lintas 3 zona Indonesia.
    - **Pengujian Unit**:
      - Menambahkan [`tests/apps/inc/GeoTopoTest.php`](tests/apps/inc/GeoTopoTest.php) untuk memverifikasi endpoint `geo_topo.php` dan dukungan metrik `elevation`/`timezone` pada `geo_thematic.php`.
  - **Fitur Developer Playground, Sandbox API & Generator Widget Dropdown (Interactive API & Embed Sandbox - P10)**:
    - **Backend Metadata & Skema Dokumentasi API (`apps/inc/geo_docs.php`)**:
      - Menyajikan endpoint katalog terstandarisasi untuk 8 endpoint utama (`geo_search`, `geo_ajax`, `geo_export`, `geo_thematic`, `geo_compare`, `geo_timeline`, `geo_proximity`, `geo_locate`).
      - Menyediakan skema lengkap metode HTTP, deskripsi, parameter query, parameter wajib/opsional, tipe data, nilai default, contoh panggilan, dan contoh respons JSON.
      - Mendukung filter kueri `?endpoint={key}` untuk inspeksi spesifik serta preflight request `OPTIONS` (HTTP 204).
    - **Mesin Generator Cuplikan Kode Multi-Bahasa (`apps/js/api_generator.js`)**:
      - Generator cuplikan kode reaktif instan dalam 5 bahasa pemrograman: JavaScript (`fetch` async/await), PHP (`cURL`), Python (`requests`), Dart / Flutter (`http` package), dan cURL CLI.
      - Sinkronisasi dinamis parameter query aktif dari form interaktif (*live reactive preview*).
    - **Scaffolder Widget Dropdown Bertingkat Mandiri (Zero-Dependency Dropdown Generator)**:
      - Generator kode formulir bertingkat (*Cascading Dropdown*) mandiri murni tanpa dependensi pustaka luar:
        - Pilihan tingkat kedalaman hierarki: 2 Tingkat (Provinsi $\rightarrow$ Kab/Kota), 3 Tingkat (hingga Kecamatan), atau 4 Tingkat lengkap (hingga Desa/Kelurahan).
        - Pilihan gaya tampilan: Standar Minimalis murni, Bootstrap 5, dan Tailwind CSS.
      - Jendela *Live Preview Sandbox* terintegrasi untuk menguji interaktivitas AJAX cascading dropdown secara langsung di dalam modal sebelum menyalin kode.
    - **Antarmuka Pengguna & Dialog Modal Developer Hub (`apps/index.php`, `apps/css/styles.css`, `apps/css/styles.min.css`)**:
      - Tombol navigasi *"Developer Hub"* (`#btnDevHub`) pada navbar atas.
      - Modal interaktif `#devHubModal` dengan 3 tab navigasi terpadu: **API Console & Sandbox**, **Code Generator**, dan **Dropdown Scaffolder**.
      - Eksekusi pengujian API langsung (*Live Sandbox Execution*) dengan penampil respons JSON terformat (*JSON Inspector*), status HTTP badge, dan waktu latensi (ms).
      - Tombol salin instan (*copy-to-clipboard*) dengan umpan balik visual animasi checkmark.
      - Dukungan penuh aksesibilitas keyboard (`Escape` untuk menutup modal), navigasi tab, serta tema gelap (*Dark Mode*) dan terang (*Light Mode*).
    - **Otomatisasi Pengujian & Kualitas Kode**:
      - Test suite PHPUnit baru [`tests/apps/inc/GeoDocsTest.php`](tests/apps/inc/GeoDocsTest.php) (6 pengujian, 97 asersi) dengan kelulusan 100%.
      - Test suite Jest baru [`tests/apps/inc/api_generator.test.js`](tests/apps/inc/api_generator.test.js) (17 pengujian unit Jest lulus 100%).
- [2026-11-28]
  - **Fitur Deteksi GPS "Wilayah di Sekitar Saya" & Pencari Pulau Terdekat (Real-time Geolocation & Proximity Finder - P9)**:
    - **Backend Mesin Geolokasi & Ray-Casting (`apps/inc/geo_locate.php`)**:
      - Endpoint geolokasi presisi dengan validasi koordinat numerik dan validasi Batas Nasional Indonesia (Bounding Box Lintang $-11.5^\circ \dots 6.5^\circ$, Bujur $94.5^\circ \dots 141.5^\circ$) dengan kode eror `OUT_OF_BOUNDS`.
      - Algoritma *Point-in-Polygon* (Ray-Casting) untuk mencocokkan koordinat terhadap kandidat batas wilayah administrasi tingkat 1 dan 2 (`wilayah_level_1_2`) yang dipangkas berdasarkan jarak geodesik.
      - Rekonstruksi struktur hierarki otomatis (`provinsi`, `kabupaten`).
      - Identifikasi 3 pulau terdekat dari tabel `wilayah_pulau` dengan kalkulasi formula Haversine (jarak km & Nautical Miles), sudut azimuth/bearing ($0^\circ - 360^\circ$), dan 16 arah mata angin kompas (N, NNE, NE, dst.).
      - Kebijakan privasi ketat (*Zero Data Persistence*): koordinat pengguna diproses secara *in-memory* dan tidak pernah disimpan atau dicatat ke log server.
    - **Antarmuka Pengguna & Efek Radar Peta (`apps/index.php`, `apps/css/styles.css`, `apps/css/styles.min.css`)**:
      - Tombol peluncur *"Lokasi Saya"* (`#btnLocateUser`) pada overlay info peta dengan transisi halus dan status aktif.
      - Marker lokasi dinamis dengan animasi gelombang radar (*pulsing radar dot*) `@keyframes gpsRadarPulse` dan lingkaran akurasi transparan (`userLocAccuracyCircle`) berbasis `position.coords.accuracy`.
      - Kartu mengambang informatif `#userLocationCard` di sisi kanan bawah peta:
        - Breadcrumbs hierarki wilayah (Provinsi, Kabupaten/Kota) dengan nama dan kode resmi Kepmendagri.
        - Nilai koordinat format desimal 6 digit dan tag akurasi GPS ($\pm\text{meter}$).
        - Daftar 3 pulau terdekat dengan jarak (km/NM) dan arah mata angin serta interaksi klik pulau untuk langsung terbang (`map.flyTo`) ke koordinat pulau.
        - Tombol *"Sinkronkan ke Dropdown"* (`#btnSyncDropdown`) untuk mengarahkan dropdown utama dan memuat poligon batas wilayah resmi secara otomatis.
        - Tombol *"Salin Info"* (`#btnCopyLocInfo`) untuk menyalin ringkasan wilayah dan koordinat ke papan klip (*clipboard*).
        - Tombol *"Deteksi Ulang"* (`#btnReLocate`) untuk memperbarui koordinat GPS secara berkala.
      - Dukungan penuh mode terang (Light Mode), mode gelap (Dark Mode), dan tata letak responsif untuk layar ponsel.
    - **Otomatisasi Pengujian & Kualitas Kode**:
      - Test suite PHPUnit baru [`tests/apps/inc/GeoLocateTest.php`](tests/apps/inc/GeoLocateTest.php) (5 unit test, 36 asersi) dengan kelulusan 100%.
      - Test suite Jest diperluas pada [`tests/apps/inc/geo_js.test.js`](tests/apps/inc/geo_js.test.js) (total 88 unit test Jest lulus 100%) untuk pengujian daur hidup kartu lokasi, rendering data & breadcrumbs, integrasi clipboard, dan integrasi `navigator.geolocation`.
- [2026-11-25]
  - **Fitur Analisis Radius & Pengukuran Spasial Maritim (Spatial Buffer & Distance Measurement Tool - P8)**:
    - **Backend Mesin Kedekatan Spasial (`apps/inc/geo_proximity.php`)**:
      - Menyajikan endpoint kalkulasi kedekatan spasial (`lat`, `lng`, `radius`, `limit`, `target`, `format`) dengan filter awal *Bounding Box* berbasis indeks SQL untuk memangkas pencarian data hingga $< 5\text{ ms}$.
      - Algoritma geodesik presisi: Formula Haversine ($R = 6371.0\text{ km}$), konversi Mil Laut ($1\text{ NM} = 1.852\text{ km}$), perhitungan sudut kompas/bearing ($0^\circ - 360^\circ$), dan arah mata angin 16 titik kompas (U, TL, T, TG, S, BD, B, BL, dst.).
      - Pengaman keamanan (*safety limits*): pembatasan radius maksimal $500\text{ km}$ dan batas hasil per kueri maksimal $200$ entitas.
      - Dukungan ekspor streaming CSV dengan UTF-8 BOM untuk kompatibilitas Microsoft Excel.
    - **Toolbar Pengukuran Mengambang & Bilah Kontrol (`apps/index.php`, `.measure-floating-bar`)**:
      - Tombol peluncur `#btnToggleMeasure` pada overlay bar peta Leaflet.
      - Bilah kontrol mengambang dengan mode ganda:
        1. **Mode Penggaris / Jarak**: Pengukuran jarak antar-titik/pulau interaktif dengan garis ukur putus-putus beranimasi semut berjalan (*marching ants style*), label jarak & arah azimuth pada titik tengah segmen, serta kartu statistik total jarak dan jumlah titik.
        2. **Mode Radius / Buffer**: Klik titik pusat di daratan/perairan peta dengan lingkaran buffer visual semi-transparan (`L.circle`), slider interaktif (1–200 km) dan input angka presisi (0.1–500 km).
      - Sakelar pemilih satuan: **Kilometer (km)** dan **Mil Laut (Nautical Miles / NM)**.
      - Panel hasil analisis buffer (`#measureResultsPanel`) menampilkan jumlah entitas terdeteksi, kartu daftar pulau/wilayah terdekat dengan jarak dan arah kompas, interaksi klik kartu untuk terbang ke lokasi (`map.flyTo`), serta tombol unduh CSV hasil analisis.
    - **Logika Klien Interaktif (`apps/inc/geo_js.php`)**:
      - Penanganan klik peta cerdas yang mengalihkan fungsi reverse geocoding ke alat ukur saat mode aktif, pembersihan memori layer geometri saat reset, dan sinkronisasi preferensi satuan.
    - **Penataan Gaya Modern & Responsif (`apps/css/styles.css`, `apps/css/styles.min.css`)**:
      - Desain responsif, animasi `measureFloatUp` dan `marchingAnts`, dukungan tema gelap (Dark Mode) dan terang (Light Mode).
    - **Otomatisasi Pengujian (`tests/apps/inc/GeoProximityTest.php`, `tests/apps/inc/geo_js.test.js`)**:
      - 10 unit test PHPUnit baru (53 asersi) menguji validasi parameter, pembatasan nilai, presisi trigonometri Haversine & bearing, filter target, dan format CSV dengan BOM.
      - 12 unit test Jest baru menguji konversi satuan geodesik, kalkulasi arah, penambahan titik ruler, manipulasi buffer slider, dan siklus hidup pembersihan layer.
- [2026-11-23] 🆕
  - **Fitur Linimasa Histori Pemekaran Wilayah (Historical Regional Evolution Timeline 2016-2025 - P7)**:
    - **Agregasi Data & Pre-compiled Snapshot Cache (`tools/build_timeline_snapshot.php`, `apps/cache/timeline_snapshot.json`)**:
      - Memproses dan mengagregasi 6 periode regulasi resmi: 2016 (Permendagri 56/2015), 2018 (Permendagri 137/2017), 2020 (Permendagri 72/2019), 2022 (Permendagri 58/2021 & Kepmendagri 050-145/2022), 2023 (UU 14, 15, 16, 29 / 2022 & Kepmendagri 100.1.1-6117/2022 - Pemekaran 4 DOB Papua), dan 2025 (Kepmendagri 300.2.2-2430/2025).
      - Menghasilkan berkas snapshot terkompilasi `timeline_snapshot.json` berkinerja instan tanpa beban kueri SQL berat antar tabel arsip.
    - **Backend API Linimasa (`apps/inc/geo_timeline.php`)**:
      - Menyajikan endpoint linimasa dengan aksi: `overview`, `detail` per tahun, `dob` (metadata 4 provinsi baru Tanah Papua), dan `paths` (batas poligon pra-pemekaran 2022 untuk Papua dan Papua Barat).
      - Dilengkapi caching header HTTP 24 jam dan validasi parameter ketat.
    - **Komponen UI Floating Timeline Control (`apps/index.php`, `apps/css/styles.css`, `apps/css/styles.min.css`)**:
      - Bilah kontrol linimasa mengambang (`#timelineFloatingBar`) dengan penanda tahun (ticks), slider interaktif, tombol Play/Pause untuk animasi otomatis (interval 3 detik), serta kartu info milestone regulasi lengkap dengan statistik wilayah dan status badge.
      - Callout interaktif DOB Papua (`#timelineDobCallout`) dengan tombol *"Fokus Peta ke Papua"* dan tautan rujukan resmi regulasi.
    - **Logika Klien JavaScript & Diff Layer Swapping (`apps/inc/geo_js.php`)**:
      - Penggantian poligon batas wilayah dinamis: memuat batas historis pra-pemekaran (Papua & Papua Barat bersatu) saat memilih tahun $\le 2022$, dan menyorot 4 DOB baru (`93`, `94`, `95`, `96`) dengan animasi *pulse/glow effect* saat memilih tahun $\ge 2023$.
    - **Pengujian Unit & Kualitas Kode**:
      - Menambahkan test suite PHPUnit [`tests/apps/inc/GeoTimelineTest.php`](tests/apps/inc/GeoTimelineTest.php) (8 pengujian, 60 asersi) dengan kelulusan 100% (total 154 pengujian PHPUnit lulus).
      - Memperluas test suite Jest [`tests/apps/inc/geo_js.test.js`](tests/apps/inc/geo_js.test.js) (total 72 pengujian Jest lulus 100%).
- [2026-11-20] 
  - **Fitur Perbandingan Wilayah Multidimensi (Side-by-Side Region Comparison Tool - P6)**:
    - **Backend Comparison Engine (`apps/inc/geo_compare.php`)**:
      - Endpoint komparasi *head-to-head* dua wilayah administrasi (antar-provinsi atau antar-kabupaten/kota) mencakup profil demografi, luas wilayah, kepadatan penduduk, rasio jenis kelamin, dan beban hierarki administratif.
      - Generator ringkasan CSV on-the-fly (`action=export_csv`) dan validasi input ketat dengan penanganan fallback otomatis.
    - **Antarmuka Pengguna & Dialog Modal (`apps/index.php`, `apps/css/styles.css`, `apps/css/styles.min.css`)**:
      - Dialog modal komparasi komprehensif (`#compareModal`) dengan switcher tab level (Provinsi vs Kab/Kota), pemilih dua wilayah berdampingan, visual proportional bar dengan persentase komparatif, dan kartu delta metrik.
      - Dukungan penuh tema terang dan gelap (*dark/light mode*), responsif mobile, dan integrasi tautan berbagi via parameter URL `?compare=kode1,kode2`.
    - **Pengujian Unit & Kualitas Kode**:
      - Menambahkan test suite PHPUnit [`tests/apps/inc/GeoCompareTest.php`](tests/apps/inc/GeoCompareTest.php) (9 pengujian, 92 asersi) dengan kelulusan 100%.
      - Memperluas test suite Jest [`tests/apps/inc/geo_js.test.js`](tests/apps/inc/geo_js.test.js) (13 pengujian perbandingan lulus 100%).
- [2026-11-19]
  - **Fitur Cluster Marker Seluruh Pulau (Island Marker Clustering - P5)**:
    - **Visualisasi Spasial Masif & Integrasi Leaflet.markercluster (`apps/index.php`, `apps/inc/geo_js.php`)**:
      - Integrasi pustaka `Leaflet.markercluster` versi 1.5.3 dengan konfigurasi performa tinggi: `chunkedLoading: true`, `chunkInterval: 100`, `chunkDelay: 50`, `maxClusterRadius: 50`, `spiderfyOnMaxZoom: true`, `showCoverageOnHover: false`, dan `zoomToBoundsOnClick: true` untuk merender ribuan pulau tanpa lag browser.
      - Penambahan kontrol sakelar toggle UI *"Sebarkan di peta"* (`#toggleShowAllIslands` & `#islandClusterToggleWrapper`) pada panel daftar pulau (`#islandPanel`) dengan penyimpanan preferensi di `localStorage` (`wilayahShowAllIslands`).
      - Pengelolaan layer dinamis (`populateIslandClusters`, `clearIslandClusters`) dengan siklus hidup bersih saat berpindah provinsi / kabupaten / kota.
      - Sinkronisasi dua arah instan: mengklik marker cluster di peta menyorot (*is-active*) dan menggulir otomatis (*smooth scroll*) item terkait di sidebar kanan; mengklik item pulau di sidebar kanan memicu `islandClusterGroup.zoomToShowLayer` untuk membuka cluster dan menampilkan popup secara langsung.
      - Desain template popup pulau seragam (`.island-popup`) dengan informasi kode, status, luas daratan, koordinat, dan sanitasi ketat anti-XSS via `escapeHtml()`.
    - **Penataan Gaya Adaptif & Minifikasi (`apps/css/styles.css`, `apps/css/styles.min.css`)**:
      - Styling kustom marker cluster (`.marker-cluster`, `.marker-cluster-small`, `.marker-cluster-medium`, `.marker-cluster-large`) dengan palet warna elegan adaptif mode terang dan mode gelap (*theme-aware CSS variables*).
      - Sakelar toggle switch bergaya iOS/Material (`.switch`, `.slider.round`) yang serasi dengan layout header panel pulau.
    - **Pengujian Unit & Kualitas Kode**:
      - Memperluas test suite Jest [`tests/apps/inc/geo_js.test.js`](tests/apps/inc/geo_js.test.js) (52 pengujian Jest lulus 100%) mencakup siklus hidup cluster, XSS sanitization pada popup, integrasi localStorage, auto-populate, dan fallback marker tunggal.
      - Seluruh test suite PHPUnit (137 pengujian, 726 asersi) tetap lulus 100%.
- [2026-11-13] 
  - **Fitur Unduh Poligon & Data Spasial (Spatial Data Export - P4)**:
    - **Backend Generator & Export Engine (`apps/inc/geo_export.php`)**:
      - Endpoint ekspor geospasial dan tabular on-the-fly yang mendukung format **GeoJSON** (RFC 7946), **KML 2.2** (Google Earth / GIS), dan **CSV** (Comma-Separated Values dengan UTF-8 BOM).
      - Target ekspor fleksibel: batas wilayah (`target=boundary`), daftar pulau (`target=islands`), dan statistik demografi wilayah (`target=stats`).
      - Validasi parameter ketat (`kode`, `format`, `target`) dengan proteksi sanitasi regex dan penanganan kode nasional `all`/`0`.
      - Konversi koordinat standar RFC 7946 (`[lat, lng]` database ke `[lng, lat]` GeoJSON) dengan penutupan otomatis linear ring dan dukungan `Polygon` maupun `MultiPolygon`.
      - Streaming output memori efisien menggunakan `php://output` dan `fputcsv()`.
      - Keamanan header unduhan: sanitasi nama berkas anti-CRLF/path-traversal via `preg_replace('/[^a-zA-Z0-9_\-]/', '_', ...)`, `Content-Disposition`, dan `X-Content-Type-Options: nosniff`.
    - **Antarmuka Pengguna & Integrasi Peta (`apps/index.php`, `apps/inc/geo_js.php`, `apps/css/styles.css`, `apps/css/styles.min.css`)**:
      - Menambahkan tombol menu dropdown ekspor (*Unduh Data*) pada overlay info peta (`#infoStrip`): GeoJSON batas wilayah, KML Google Earth, dan CSV statistik demografi.
      - Menambahkan tombol unduh CSV pulau (`#btnExportIslands`) pada bagian atas panel daftar pulau (`#islandPanel`).
      - Integrasi status wilayah aktif (`getActiveRegionCode` & `#n_kode`) dan integrasi notifikasi toast saat proses unduhan dimulai.
      - Desain responsif dengan tema adaptif (dark & light mode) dan event listener dropdown ramah aksesibilitas (*click outside & escape key*).
    - **Pengujian Unit & Kualitas Kode**:
      - Menambahkan test suite PHPUnit [`tests/apps/inc/GeoExportTest.php`](tests/apps/inc/GeoExportTest.php) (8 pengujian, 84 asersi) mencakup validasi input, GeoJSON RFC 7946, KML Placemarks, MultiPolygon, ekspor nasional, pulau CSV, dan stats CSV dengan kelulusan 100% (total 137 pengujian PHPUnit lulus).
      - Memperluas test suite Jest [`tests/apps/inc/geo_js.test.js`](tests/apps/inc/geo_js.test.js) (total 37 pengujian Jest lulus 100%) untuk fungsi `getExportUrl`, resolusi kode aktif, dan inisialisasi kontrol ekspor.
- [2026-11-12] 
  - **Fitur Choropleth Map & Peta Tematik Demografi (Choropleth Map - P3)**:
    - **Backend Agregasi Data Geospasial & Demografi (`apps/inc/geo_thematic.php`)**:
      - Menambahkan endpoint GeoJSON FeatureCollection untuk agregasi data poligon batas wilayah tingkat nasional (seluruh 38 provinsi) maupun tingkat provinsi (seluruh kabupaten/kota di bawahnya).
      - Menghitung metrik turunan secara dinamis: Kepadatan Penduduk (`kepadatan` = jiwa/km²) dan Rasio Jenis Kelamin (`sex_ratio` = pria / 100 wanita) dengan proteksi pembagian nol (`luas <= 0`).
      - Konverter koordinat standar RFC 7946 (`[lat, lng]` basis data ke `[lng, lat]` GeoJSON) untuk tipe geometry `Polygon` dan `MultiPolygon`.
      - Sistem *server-side caching* berbasis JSON di `apps/cache/thematic_{prov}_{metric}.json` dengan masa berlaku (TTL) 7 hari dan HTTP Cache Headers.
    - **Visualisasi Peta Tematik & Kontrol Interaktif (`apps/inc/geo_js.php`, `apps/css/styles.css`, `apps/css/styles.min.css`)**:
      - Menambahkan kontrol pemilih mode tematik Leaflet di pojok kanan atas peta (*Standar | Kepadatan Penduduk | Rasio Gender*).
      - Menerapkan palet warna ColorBrewer 5-kelas untuk kepadatan penduduk (skala kuning ke merah pekat) dan rasio gender (diverging biru-kuning-merah) yang adaptif terhadap tema terang/gelap (*dark/light mode*).
      - Menambahkan kartu legenda dinamis di pojok kiri bawah peta (`L.control({ position: 'bottomleft' })`) dengan indikator warna dan rentang nilai yang diperbarui otomatis.
      - Interaksi hover interaktif: penyorotan batas poligon wilayah (`weight: 3.5`, `color: '#38bdf8'`), pengembalian gaya saat mouseout, dan kartu tooltip mengambang dengan informasi detail statistik wilayah.
      - Interaksi klik poligon tematik yang tersinkronisasi langsung dengan dropdown hierarki wilayah dan panel pulau.
      - Sinkronisasi parameter URL peramban (`&thematic=density` atau `&thematic=sex_ratio`).
    - **Pengujian Unit & Kualitas Kode**:
      - Menambahkan test suite PHPUnit [`tests/apps/inc/GeoThematicTest.php`](tests/apps/inc/GeoThematicTest.php) (5 pengujian, 279 asersi) dengan kelulusan 100% (total 129 pengujian PHPUnit lulus).
      - Memperluas test suite Jest [`tests/apps/inc/geo_js.test.js`](tests/apps/inc/geo_js.test.js) (total 28 pengujian Jest lulus 100%) untuk pengujian gradasi warna tematik, styling fitur GeoJSON, dan parsing parameter URL tematik.
- [2026-11-11] 
  - **Fitur Tautan Berbagi & Deep Linking (Shareable URL & Deep Linking - P2)**:
    - **Sinkronisasi Status URL Dua Arah (`apps/inc/geo_js.php`, `apps/js/wilayah.js`)**:
      - Sinkronisasi instan parameter URL peramban (`kode`, `pulau`, `theme`, `zoom`, `lat`, `lng`) menggunakan `history.replaceState` dan `history.pushState` tanpa me-reload halaman.
      - Integrasi otomatis saat pengguna memilih wilayah hierarki, memilih pulau dari panel samping, mencari via autocomplete, menggeser tema (dark/light), atau menavigasi klik peta.
    - **Cold-Start Hydration & Riwayat Navigasi Browser**:
      - Modul `hydrateFromUrl()` secara otomatis merekonstruksi rantai hierarki wilayah (`buildChainFromKode` & `applyReverseSelection`), membuka dropdown terkait, menggambar batas poligon wilayah, menempatkan marker, dan memfokuskan kamera peta.
      - Dukungan penuh tombol *Back* & *Forward* peramban pengguna melalui event listener `popstate`.
    - **Antarmuka Pengguna Berbagi & Notifikasi Toast (`apps/index.php`, `apps/css/styles.css`, `apps/css/styles.min.css`)**:
      - Menambahkan tombol "Bagikan" (`#btnShareLink`) pada navigasi utama dan tombol salin koordinat (`#btnCopyLocation`) pada overlay info geospasial peta.
      - Integrasi Web Share API (`navigator.share`) untuk perangkat seluler modern dengan fallback otomatis ke Clipboard API (`navigator.clipboard.writeText`) dan textarea fallback.
      - Komponen toast notifikasi ringan (`#toastNotification`) dengan animasi halus tanpa dependensi pustaka luar.
    - **Keamanan & Validasi Parameter (XSS Prevention)**:
      - Sanitasi regex ketat pada level server PHP (`apps/index.php`) dan klien JavaScript (`getUrlParams`) untuk mencegah injeksi skrip atau parameter ilegal.
    - **Pengujian Unit & Kualitas Kode**:
      - Menambahkan test suite PHPUnit [`tests/apps/IndexDeepLinkTest.php`](tests/apps/IndexDeepLinkTest.php) (3 pengujian, 15 asersi) dengan 100% kelulusan (total 124 pengujian PHPUnit lulus).
      - Memperluas test suite Jest [`tests/apps/inc/geo_js.test.js`](tests/apps/inc/geo_js.test.js) (total 20 pengujian Jest lulus 100%) untuk validasi sanitasi query parameter, rekonstruksi rantai kode wilayah, dan notifikasi toast.
- [2026-11-10] 
  - **Fitur Pencarian Global Instan (Global Search Autocomplete - P1)**:
    - **Backend Search Engine (`apps/inc/geo_search.php`)**:
      - Menambahkan endpoint pencarian cepat untuk seluruh tingkatan wilayah administrasi (Provinsi, Kab/Kota, Kecamatan, Desa/Kelurahan) dan pulau Indonesia.
      - Mengoptimalkan kueri basis data dengan pencarian prefix berbasis indeks B-Tree (`wilayah_name_idx` & `pulau_nama_idx`) serta fallback pencarian substring dengan waktu respon < 50ms.
      - Resolusi hierarki satu langkah (*batch query*) untuk menghasilkan nama induk (*parent*) serta struktur rantai seleksi (*chain*).
      - Sanitasi input ketat (regex whitelist, 2–50 karakter) dan caching respon server-side 24 jam berbasis SHA-256 (`apps/cache/search_cache_*`).
    - **Antarmuka Pengguna & Interaktivitas Peta (`apps/index.php`, `apps/inc/geo_js.php`, `apps/css/styles.css`, `apps/css/styles.min.css`)**:
      - Menambahkan input pencarian cepat pada panel selector dengan debounce 250ms, tombol clear, loading spinner, dan dropdown kartu hasil (*flyout card*).
      - Menambahkan badge kategori warna dinamis untuk setiap tingkatan wilayah dan pulau dengan dukungan penuh tema terang dan gelap (*dark/light mode*).
      - Navigasi keyboard aksesibel (`ArrowUp`, `ArrowDown`, `Enter`, `Escape`).
      - Integrasi otomatis dengan dropdown hierarki (`applyReverseSelection`), pergerakan kamera peta Leaflet (`map.flyTo`), penggambaran batas poligon, serta penempatan marker pulau (`onSelectIsland`).
    - **Peningkatan Pengujian Unit**:
      - Menambahkan test suite PHPUnit [`tests/apps/inc/GeoSearchTest.php`](tests/apps/inc/GeoSearchTest.php) (8 pengujian: validasi karakter, kueri nama wilayah, kueri kode, kueri pulau, batasan limit, penanganan eror) dengan 100% kelulusan (total 121 pengujian PHPUnit).
      - Memperluas test suite Jest [`tests/apps/inc/geo_js.test.js`](tests/apps/inc/geo_js.test.js) untuk pengujian rendering elemen hasil pencarian, interaksi seleksi, dan penutupan flyout (total 9 pengujian Jest 100% lulus).
    - **Metadata Berkas**:
      - Memperbarui timestamp `last edit` pada seluruh berkas yang dimodifikasi.
- [2026-11-10] RELEASE v2026.11

> Riwayat perubahan selengkapnya dapat dilihat pada [change_log.md](change_log.md).

## INFORMASI
- data kode wilayah pemerintahan diperoleh dari https://drive.google.com/file/d/1o_m621D00TtwCwQMLn8XUnV3nolamPDm/view?usp=sharing
- data polygon diperoleh dari website BIG(Badan Informasi Geospatial) di https://tanahair.indonesia.go.id
- data latitude/longitude dari google maps

## DONASI
- untuk donasi via transfer
    - Bank BCA Digital (Blu) (501) 000 576 776 186
    - Bank Jago (542) 5003 5796 1022
    - Bank Sinarmas (153) 005 462 4719
    - Bank Syariah Indonesia (BSI) 821-342-5550
- untuk donasi via PayPal [https://paypal.me/cahyadwiana]
- untuk donasi via QRIS CAHYADSN ID1022183125288 :

![screenshot](https://github.com/cahyadsn/wilayah/blob/master/docs/qr_code.cahyadsn.png?raw=true 'Donasi via QRIS CAHYADSN')

[di sini]: https://wilayah.cahyadsn.com/
