<?php
/*
BISMILLAAHIRRAHMAANIRRAHIIM - In the Name of Allah, Most Gracious, Most Merciful
================================================================================
filename : geo_docs.php
purpose  : Standardized API Metadata & Schema Definitions for Developer Hub (P10)
create   : 2026-11-30
last edit: 2026-11-30 11:10:00
author   : cahya dsn
================================================================================
MIT License
copyright (c) 2017-2026 by cahya dsn; cahyadsn@gmail.com
================================================================================*/

declare(strict_types=1);

if (!headers_sent()) {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Accept');
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: public, max-age=86400');
}

if (isset($_SERVER['REQUEST_METHOD']) && strtoupper($_SERVER['REQUEST_METHOD']) === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$baseUrl = $protocol . $host . '/apps/inc/';

$endpoints = [
    'geo_search' => [
        'name'        => 'Pencarian Global Instan (Autocomplete)',
        'description' => 'Mencari data wilayah (Provinsi, Kab/Kota, Kecamatan, Desa/Kelurahan) dan pulau berdasarkan nama atau kode wilayah.',
        'path'        => 'geo_search.php',
        'url'         => $baseUrl . 'geo_search.php',
        'method'      => 'GET',
        'parameters'  => [
            'q' => [
                'type'        => 'string',
                'required'    => true,
                'default'     => 'bandung',
                'description' => 'Kata kunci nama atau kode wilayah/pulau (minimal 2 karakter).'
            ],
            'limit' => [
                'type'        => 'integer',
                'required'    => false,
                'default'     => 10,
                'description' => 'Batas maksimum jumlah hasil (maksimal 20).'
            ]
        ],
        'example_request' => [
            'q'     => 'bandung',
            'limit' => 5
        ],
        'example_response' => [
            'status' => 'success',
            'query'  => 'bandung',
            'total'  => 2,
            'data'   => [
                [
                    'kode'     => '32.04',
                    'nama'     => 'KABUPATEN BANDUNG',
                    'kategori' => 'kabupaten',
                    'parent'   => 'JAWA BARAT',
                    'chain'    => ['prop' => '32', 'kota' => '32.04']
                ],
                [
                    'kode'     => '32.73',
                    'nama'     => 'KOTA BANDUNG',
                    'kategori' => 'kota',
                    'parent'   => 'JAWA BARAT',
                    'chain'    => ['prop' => '32', 'kota' => '32.73']
                ]
            ]
        ]
    ],
    'geo_ajax' => [
        'name'        => 'Hierarki & Poligon Wilayah (AJAX Core)',
        'description' => 'Mengambil koordinat centroid, batas poligon wilayah, dan opsi dropdown untuk tingkat turunan (kabupaten, kecamatan, kelurahan).',
        'path'        => 'geo_ajax.php',
        'url'         => $baseUrl . 'geo_ajax.php',
        'method'      => 'GET',
        'parameters'  => [
            'id' => [
                'type'        => 'string',
                'required'    => true,
                'default'     => '32',
                'description' => 'Kode wilayah (2 digit provinsi, 4/5 karakter kab/kota, 6/8 karakter kecamatan).'
            ]
        ],
        'example_request' => [
            'id' => '32'
        ],
        'example_response' => [
            'kode'       => '32',
            'nama'       => 'JAWA BARAT',
            'lat'        => -6.88917,
            'lng'        => 107.64047,
            'path'       => '[[[-6.5, 107.1], [-6.5, 107.9], ...]]',
            'opt'        => '<option value="32.01">KABUPATEN BOGOR</option>...',
            'islands'    => []
        ]
    ],
    'geo_export' => [
        'name'        => 'Ekspor Data Spasial & Tabular',
        'description' => 'Mengekspor batas poligon batas wilayah (GeoJSON RFC 7946, KML 2.2) atau data tabular pulau dan demografi (CSV).',
        'path'        => 'geo_export.php',
        'url'         => $baseUrl . 'geo_export.php',
        'method'      => 'GET',
        'parameters'  => [
            'target' => [
                'type'        => 'string',
                'required'    => false,
                'default'     => 'boundary',
                'options'     => ['boundary', 'islands', 'stats'],
                'description' => 'Target data ekspor: boundary (poligon), islands (pulau), stats (profil demografi).'
            ],
            'kode' => [
                'type'        => 'string',
                'required'    => false,
                'default'     => '32',
                'description' => 'Kode wilayah atau all untuk cakupan nasional.'
            ],
            'format' => [
                'type'        => 'string',
                'required'    => false,
                'default'     => 'geojson',
                'options'     => ['geojson', 'kml', 'csv'],
                'description' => 'Format berkas unduhan.'
            ]
        ],
        'example_request' => [
            'target' => 'boundary',
            'kode'   => '32',
            'format' => 'geojson'
        ],
        'example_response' => [
            'type'        => 'FeatureCollection',
            'name'        => 'Batas Wilayah Jawa Barat',
            'features'    => [
                [
                    'type'       => 'Feature',
                    'properties' => ['kode' => '32', 'nama' => 'JAWA BARAT'],
                    'geometry'   => ['type' => 'Polygon', 'coordinates' => [[[107.1, -6.5], [107.9, -6.5]]]]
                ]
            ]
        ]
    ],
    'geo_thematic' => [
        'name'        => 'Peta Tematik & Choropleth Demografi',
        'description' => 'Mengambil FeatureCollection GeoJSON tematik dengan perhitungan kepadatan penduduk atau rasio gender.',
        'path'        => 'geo_thematic.php',
        'url'         => $baseUrl . 'geo_thematic.php',
        'method'      => 'GET',
        'parameters'  => [
            'prov' => [
                'type'        => 'string',
                'required'    => false,
                'default'     => '0',
                'description' => 'Kode provinsi (0 untuk agregasi nasional 38 provinsi).'
            ],
            'metric' => [
                'type'        => 'string',
                'required'    => false,
                'default'     => 'density',
                'options'     => ['density', 'sex_ratio'],
                'description' => 'Metrik analisis: density (kepadatan penduduk) atau sex_ratio (rasio gender).'
            ]
        ],
        'example_request' => [
            'prov'   => '0',
            'metric' => 'density'
        ],
        'example_response' => [
            'type'     => 'FeatureCollection',
            'metric'   => 'density',
            'features' => [
                [
                    'type'       => 'Feature',
                    'properties' => [
                        'kode'      => '31',
                        'nama'      => 'DKI JAKARTA',
                        'penduduk'  => 10609681,
                        'luas'      => 661.5,
                        'kepadatan' => 16038.82
                    ],
                    'geometry'   => ['type' => 'MultiPolygon', 'coordinates' => []]
                ]
            ]
        ]
    ],
    'geo_compare' => [
        'name'        => 'Komparasi Wilayah Multidimensi',
        'description' => 'Membandingkan metrik geografis dan statistik demografi dua wilayah secara berdampingan (head-to-head).',
        'path'        => 'geo_compare.php',
        'url'         => $baseUrl . 'geo_compare.php',
        'method'      => 'GET',
        'parameters'  => [
            'level' => [
                'type'        => 'string',
                'required'    => false,
                'default'     => 'provinsi',
                'options'     => ['provinsi', 'kabkota'],
                'description' => 'Tingkatan wilayah yang dibandingkan.'
            ],
            'kode1' => [
                'type'        => 'string',
                'required'    => true,
                'default'     => '31',
                'description' => 'Kode wilayah entitas pertama.'
            ],
            'kode2' => [
                'type'        => 'string',
                'required'    => true,
                'default'     => '32',
                'description' => 'Kode wilayah entitas kedua.'
            ],
            'action' => [
                'type'        => 'string',
                'required'    => false,
                'default'     => 'compare',
                'options'     => ['compare', 'export_csv'],
                'description' => 'Format aksi: compare (JSON) atau export_csv.'
            ]
        ],
        'example_request' => [
            'level' => 'provinsi',
            'kode1' => '31',
            'kode2' => '32'
        ],
        'example_response' => [
            'status'  => 'success',
            'level'   => 'provinsi',
            'entity1' => ['kode' => '31', 'nama' => 'DKI JAKARTA', 'luas' => 661.5, 'penduduk' => 10609681],
            'entity2' => ['kode' => '32', 'nama' => 'JAWA BARAT', 'luas' => 37053.3, 'penduduk' => 51316378],
            'metrics' => [
                'luas' => ['entity1' => 661.5, 'entity2' => 37053.3, 'ratio1' => 1.8, 'ratio2' => 98.2]
            ]
        ]
    ],
    'geo_timeline' => [
        'name'        => 'Linimasa Historis Pemekaran Wilayah',
        'description' => 'Mengakses data kronologis regulasi wilayah Indonesia dari tahun 2016 hingga 2025.',
        'path'        => 'geo_timeline.php',
        'url'         => $baseUrl . 'geo_timeline.php',
        'method'      => 'GET',
        'parameters'  => [
            'action' => [
                'type'        => 'string',
                'required'    => false,
                'default'     => 'overview',
                'options'     => ['overview', 'detail', 'dob', 'paths'],
                'description' => 'Jenis kueri linimasa.'
            ],
            'year' => [
                'type'        => 'integer',
                'required'    => false,
                'default'     => 2025,
                'description' => 'Tahun regulasi yang diminta (2016, 2018, 2020, 2022, 2023, 2025).'
            ]
        ],
        'example_request' => [
            'action' => 'overview'
        ],
        'example_response' => [
            'status'     => 'success',
            'milestones' => [
                ['year' => 2016, 'regulasi' => 'Permendagri No. 56 Tahun 2015', 'total_prov' => 34],
                ['year' => 2023, 'regulasi' => 'Kepmendagri No. 100.1.1-6117 Tahun 2022', 'total_prov' => 38],
                ['year' => 2025, 'regulasi' => 'Kepmendagri No. 300.2.2-2430 Tahun 2025', 'total_prov' => 38]
            ]
        ]
    ],
    'geo_proximity' => [
        'name'        => 'Analisis Radius & Pengukuran Spasial Maritim',
        'description' => 'Memindai pulau dan entitas wilayah di dalam radius lingkaran (buffer zone) dan menghitung jarak geodesik Haversine.',
        'path'        => 'geo_proximity.php',
        'url'         => $baseUrl . 'geo_proximity.php',
        'method'      => 'GET',
        'parameters'  => [
            'lat' => [
                'type'        => 'float',
                'required'    => true,
                'default'     => 5.88969,
                'description' => 'Lintang titik pusat pencarian.'
            ],
            'lng' => [
                'type'        => 'float',
                'required'    => true,
                'default'     => 95.31644,
                'description' => 'Bujur titik pusat pencarian.'
            ],
            'radius' => [
                'type'        => 'float',
                'required'    => false,
                'default'     => 25.0,
                'description' => 'Radius lingkaran analisis dalam kilometer (0.1 - 500 km).'
            ],
            'target' => [
                'type'        => 'string',
                'required'    => false,
                'default'     => 'both',
                'options'     => ['both', 'islands', 'regions'],
                'description' => 'Sasaran entitas: both, islands, atau regions.'
            ]
        ],
        'example_request' => [
            'lat'    => 5.88969,
            'lng'    => 95.31644,
            'radius' => 25.0,
            'target' => 'both'
        ],
        'example_response' => [
            'status'        => 'success',
            'center'        => ['lat' => 5.88969, 'lng' => 95.31644],
            'radius_km'     => 25.0,
            'total_results' => 3,
            'results'       => [
                [
                    'kode'        => '11.01.40001',
                    'nama'        => 'Pulau Rondo',
                    'type'        => 'island',
                    'distance_km' => 28.34,
                    'distance_nm' => 15.30,
                    'bearing_deg' => 315.4,
                    'direction'   => 'NW'
                ]
            ]
        ]
    ],
    'geo_locate' => [
        'name'        => 'Deteksi GPS "Wilayah di Sekitar Saya" & Pulau Terdekat',
        'description' => 'Mengidentifikasi batas hierarki wilayah resmi tempat pengguna berada dengan Ray-Casting dan menemukan 3 pulau terdekat.',
        'path'        => 'geo_locate.php',
        'url'         => $baseUrl . 'geo_locate.php',
        'method'      => 'GET',
        'parameters'  => [
            'lat' => [
                'type'        => 'float',
                'required'    => true,
                'default'     => -6.1864,
                'description' => 'Lintang GPS pengguna (dalam batas Indonesia: -11.5 .. 6.5).'
            ],
            'lng' => [
                'type'        => 'float',
                'required'    => true,
                'default'     => 106.8340,
                'description' => 'Bujur GPS pengguna (dalam batas Indonesia: 94.5 .. 141.5).'
            ],
            'accuracy' => [
                'type'        => 'float',
                'required'    => false,
                'default'     => 15.0,
                'description' => 'Estimasi akurasi posisi dalam meter.'
            ]
        ],
        'example_request' => [
            'lat'      => -6.1864,
            'lng'      => 106.8340,
            'accuracy' => 15.0
        ],
        'example_response' => [
            'status'          => 'success',
            'coordinates'     => ['lat' => -6.1864, 'lng' => 106.834],
            'accuracy_m'      => 15.0,
            'region'          => ['kode' => '31.71', 'nama' => 'KOTA JAKARTA PUSAT', 'match_type' => 'polygon'],
            'hierarchy'       => [
                'provinsi'  => ['kode' => '31', 'nama' => 'DKI JAKARTA'],
                'kabupaten' => ['kode' => '31.71', 'nama' => 'KOTA JAKARTA PUSAT']
            ],
            'nearest_islands' => [
                [
                    'kode'        => '31.01.40001',
                    'nama'        => 'Pulau Pramuka',
                    'distance_km' => 48.5,
                    'distance_nm' => 26.19,
                    'bearing_deg' => 345.2,
                    'direction'   => 'NNW'
                ]
            ]
        ]
    ]
];

// Single endpoint inspection
if (isset($_GET['endpoint']) && is_string($_GET['endpoint']) && trim($_GET['endpoint']) !== '') {
    $requested = strtolower(trim($_GET['endpoint']));
    if (!isset($endpoints[$requested])) {
        http_response_code(404);
        echo json_encode([
            'status'  => 'error',
            'message' => "Endpoint '{$requested}' tidak ditemukan dalam katalog dokumentasi API."
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    echo json_encode([
        'status'   => 'success',
        'endpoint' => $endpoints[$requested]
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    exit;
}

// Complete catalog documentation
$output = [
    'title'           => 'Dokumentasi & Katalog API Data Wilayah Indonesia',
    'version'         => '3.3.4',
    'description'     => 'Spesifikasi resmi endpoint REST API untuk data wilayah administrasi pemerintahan dan pulau Indonesia berdasarkan Kepmendagri No 300.2.2-2430 Tahun 2025.',
    'base_url'        => $baseUrl,
    'total_endpoints' => count($endpoints),
    'endpoints'       => $endpoints
];

echo json_encode($output, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
