<?php
/*
BISMILLAAHIRRAHMAANIRRAHIIM - In the Name of Allah, Most Gracious, Most Merciful
================================================================================
filename : geo_quiz.php
purpose  : Nusantara GeoQuiz question generator endpoint (P13)
create   : 2026-12-17
last edit: 2026-12-17 21:48:00
author   : cahya dsn
================================================================================
MIT License
copyright (c) 2017-2026 by cahya dsn; cahyadsn@gmail.com
================================================================================*/

require_once __DIR__ . '/db.php';

global $db;
if (!isset($db) && isset($GLOBALS['db'])) {
    $db = $GLOBALS['db'];
}

if (!headers_sent()) {
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
}

$allowed_modes = ['map_pin', 'silhouette', 'stat_duel', 'code_rule'];
$mode = isset($_GET['mode']) && is_string($_GET['mode']) ? strtolower(trim($_GET['mode'])) : 'map_pin';
if (!in_array($mode, $allowed_modes, true)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'error' => 'Invalid quiz mode'], JSON_UNESCAPED_UNICODE);
    exit;
}

$region = isset($_GET['region']) && is_string($_GET['region']) ? trim($_GET['region']) : 'all';
if ($region !== 'all' && !preg_match('/^[1-9]$/', $region)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'error' => 'Invalid region filter'], JSON_UNESCAPED_UNICODE);
    exit;
}

$count = isset($_GET['count']) ? (int)$_GET['count'] : 10;
if ($count < 1) {
    $count = 1;
} elseif ($count > 20) {
    $count = 20;
}

// Mode code_rule does not strictly require DB, but DB is used for the other 3 modes
if ($mode !== 'code_rule' && (!isset($db) || !$db)) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'error' => 'Database connection unavailable'], JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * Convert raw path string from wilayah_level_1_2 into GeoJSON geometry.
 */
if (!function_exists('quizPathToGeometry')) {
function quizPathToGeometry(?string $pathStr): ?array {
    if (!$pathStr) {
        return null;
    }
    $decoded = json_decode($pathStr, true);
    if (!is_array($decoded) || empty($decoded)) {
        return null;
    }
    // Determine depth: Polygon [[[lat, lng], ...]] vs MultiPolygon [[[[lat, lng], ...]]]
    $isMulti = isset($decoded[0][0][0]) && is_array($decoded[0][0][0]);
    $flipRing = static function (array $ring): array {
        $out = [];
        foreach ($ring as $pt) {
            if (is_array($pt) && count($pt) >= 2) {
                $out[] = [(float)$pt[1], (float)$pt[0]];
            }
        }
        return $out;
    };

    if ($isMulti) {
        $polys = [];
        foreach ($decoded as $poly) {
            $rings = [];
            foreach ($poly as $ring) {
                $rings[] = $flipRing($ring);
            }
            $polys[] = $rings;
        }
        return ['type' => 'MultiPolygon', 'coordinates' => $polys];
    }

    $rings = [];
    foreach ($decoded as $ring) {
        $rings[] = $flipRing($ring);
    }
    return ['type' => 'Polygon', 'coordinates' => $rings];
}
}

/**
 * Generate code_rule questions based on Kepmendagri 300.2.2-2430 Tahun 2025.
 */
if (!function_exists('generateCodeRuleQuestions')) {
function generateCodeRuleQuestions(int $count): array {
    $bank = [
        [
            'prompt' => 'Kode wilayah "51.03.01.3001" menunjukkan jenis wilayah administrasi apa?',
            'options' => [
                ['kode' => 'desa_adat', 'label' => 'Desa Adat (digit ke-7 dimulai angka 3)'],
                ['kode' => 'kelurahan', 'label' => 'Kelurahan (digit ke-7 dimulai angka 1)'],
                ['kode' => 'desa', 'label' => 'Desa (digit ke-7 dimulai angka 2)'],
                ['kode' => 'pulau', 'label' => 'Pulau (kode 9 digit dimulai angka 4)'],
            ],
            'answer_kode' => 'desa_adat',
            'fun_fact' => 'Sesuai Permendagri 58/2021 & Kepmendagri 2025, digit pertama dari 4 digit kode desa/kelurahan menggunakan 1=Kelurahan, 2=Desa, 3=Desa Adat.',
        ],
        [
            'prompt' => 'Kode "32.73" memiliki dua digit terakhir "73" (rentang 71–99). Apa arti rentang kode tersebut?',
            'options' => [
                ['kode' => 'kota', 'label' => 'Kota Administratif / Pemerintah Kota'],
                ['kode' => 'kabupaten', 'label' => 'Kabupaten'],
                ['kode' => 'kecamatan', 'label' => 'Kecamatan'],
                ['kode' => 'pulau', 'label' => 'Pulau Berpenduduk'],
            ],
            'answer_kode' => 'kota',
            'fun_fact' => 'Pada kode Kab/Kota (4 digit), angka 01–69 digunakan untuk Kabupaten, sedangkan 71–99 digunakan untuk Kota (contoh: 32.73 = Kota Bandung).',
        ],
        [
            'prompt' => 'Berapa jumlah digit pada Kode Pulau resmi menurut Kepmendagri?',
            'options' => [
                ['kode' => '9_digit', 'label' => '9 digit (2 prov + 2 kab/kota + 5 kode pulau)'],
                ['kode' => '10_digit', 'label' => '10 digit (sama dengan kode desa/kelurahan)'],
                ['kode' => '6_digit', 'label' => '6 digit (sama dengan kode kecamatan)'],
                ['kode' => '12_digit', 'label' => '12 digit'],
            ],
            'answer_kode' => '9_digit',
            'fun_fact' => 'Kode Pulau terdiri dari 9 digit dengan 5 digit terakhir selalu diawali angka 4 (misal: 11.01.40001).',
        ],
        [
            'prompt' => 'Digit pertama pada Kode Provinsi (misal "1" pada 11 Aceh, "3" pada 32 Jawa Barat, "9" pada 91 Papua) menunjukkan apa?',
            'options' => [
                ['kode' => 'geografis', 'label' => 'Letak geografis pulau/kepulauan dari barat ke timur'],
                ['kode' => 'populasi', 'label' => 'Urutan jumlah penduduk terbanyak'],
                ['kode' => 'luas', 'label' => 'Urutan luas wilayah provinsi'],
                ['kode' => 'alfabet', 'label' => 'Urutan abjad nama provinsi'],
            ],
            'answer_kode' => 'geografis',
            'fun_fact' => 'Digit pertama kode provinsi disusun secara geografis dari barat ke timur: 1–2 Sumatra, 3 Jawa, 5 Bali/Nusa Tenggara, 6 Kalimantan, 7 Sulawesi, 8 Maluku, 9 Papua.',
        ],
        [
            'prompt' => 'Kode wilayah "11.01.01.2001" memiliki panjang 10 digit dengan segmen terakhir "2001". Wilayah tingkat apakah ini?',
            'options' => [
                ['kode' => 'desa', 'label' => 'Desa (Tingkat 4)'],
                ['kode' => 'kelurahan', 'label' => 'Kelurahan (Tingkat 4)'],
                ['kode' => 'kecamatan', 'label' => 'Kecamatan (Tingkat 3)'],
                ['kode' => 'pulau', 'label' => 'Pulau (9 digit)'],
            ],
            'answer_kode' => 'desa',
            'fun_fact' => 'Kode 10 digit adalah tingkat 4 (Desa/Kelurahan). Awalan "2" pada 4 digit terakhir menandakan Desa.',
        ],
        [
            'prompt' => 'Berapa jumlah total provinsi di Indonesia sesuai Kepmendagri No. 300.2.2-2430 Tahun 2025?',
            'options' => [
                ['kode' => '38', 'label' => '38 Provinsi'],
                ['kode' => '34', 'label' => '34 Provinsi'],
                ['kode' => '36', 'label' => '36 Provinsi'],
                ['kode' => '39', 'label' => '39 Provinsi'],
            ],
            'answer_kode' => '38',
            'fun_fact' => 'Sejak pemekaran 4 Provinsi DOB di Papua (2022), Indonesia memiliki 38 provinsi, 416 kabupaten, dan 98 kota.',
        ],
        [
            'prompt' => 'Provinsi dengan kode "96" adalah provinsi termuda di Indonesia. Provinsi apakah itu?',
            'options' => [
                ['kode' => '96', 'label' => 'Papua Barat Daya'],
                ['kode' => '93', 'label' => 'Papua Selatan'],
                ['kode' => '94', 'label' => 'Papua Tengah'],
                ['kode' => '95', 'label' => 'Papua Pegunungan'],
            ],
            'answer_kode' => '96',
            'fun_fact' => 'Papua Barat Daya (kode 96) dibentuk melalui UU No. 29 Tahun 2022 dengan ibu kota di Sorong.',
        ],
        [
            'prompt' => 'Kode "31.71.01" terdiri dari 6 digit. Tingkat wilayah administrasi apakah kode ini?',
            'options' => [
                ['kode' => 'kecamatan', 'label' => 'Kecamatan (Tingkat 3)'],
                ['kode' => 'kabkota', 'label' => 'Kabupaten/Kota (Tingkat 2)'],
                ['kode' => 'kelurahan', 'label' => 'Kelurahan (Tingkat 4)'],
                ['kode' => 'provinsi', 'label' => 'Provinsi (Tingkat 1)'],
            ],
            'answer_kode' => 'kecamatan',
            'fun_fact' => 'Hierarki kode wilayah: 2 digit (Provinsi), 4 digit (Kab/Kota), 6 digit (Kecamatan), dan 10 digit (Desa/Kelurahan).',
        ],
    ];

    shuffle($bank);
    $selected = array_slice($bank, 0, min($count, count($bank)));
    $questions = [];
    foreach ($selected as $idx => $item) {
        $opts = $item['options'];
        shuffle($opts);
        $questions[] = [
            'id' => 'q' . ($idx + 1),
            'prompt' => $item['prompt'],
            'options' => $opts,
            'answer_kode' => $item['answer_kode'],
            'fun_fact' => $item['fun_fact'],
        ];
    }
    return $questions;
}
}

$questions = [];

if ($mode === 'code_rule') {
    $questions = generateCodeRuleQuestions($count);
} else {
    $regionWhere = $region !== 'all' ? ' AND kode LIKE :regionPrefix' : '';
    $regionParams = $region !== 'all' ? [':regionPrefix' => $region . '%'] : [];

    if ($mode === 'map_pin') {
        $sql = "SELECT kode, nama, ibukota, lat, lng, luas, penduduk, elv, path
                FROM wilayah_level_1_2
                WHERE CHAR_LENGTH(kode) = 5 AND lat IS NOT NULL AND lng IS NOT NULL {$regionWhere}";
        $stmt = $db->prepare($sql);
        $stmt->execute($regionParams);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        shuffle($rows);
        $picked = array_slice($rows, 0, min($count, count($rows)));

        foreach ($picked as $idx => $row) {
            $questions[] = [
                'id' => 'q' . ($idx + 1),
                'prompt' => 'Tunjukkan letak ' . $row['nama'] . ' di peta!',
                'target_kode' => $row['kode'],
                'target_nama' => $row['nama'],
                'lat' => (float)$row['lat'],
                'lng' => (float)$row['lng'],
                'geometry' => quizPathToGeometry($row['path'] ?? null),
                'fun_fact' => sprintf(
                    'Ibu kota: %s | Luas: %s km² | Penduduk: %s jiwa',
                    $row['ibukota'] ?: '-',
                    number_format((float)$row['luas'], 2, ',', '.'),
                    number_format((int)$row['penduduk'], 0, ',', '.')
                ),
            ];
        }
    } elseif ($mode === 'silhouette') {
        $sql = "SELECT kode, nama, ibukota, luas, penduduk, elv, path
                FROM wilayah_level_1_2
                WHERE CHAR_LENGTH(kode) = 5 AND path IS NOT NULL AND path != '' {$regionWhere}";
        $stmt = $db->prepare($sql);
        $stmt->execute($regionParams);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (count($rows) >= 4) {
            shuffle($rows);
            $picked = array_slice($rows, 0, min($count, count($rows)));
            foreach ($picked as $idx => $target) {
                $geom = quizPathToGeometry($target['path']);
                if (!$geom) {
                    continue;
                }
                $distractors = [];
                foreach ($rows as $cand) {
                    if ($cand['kode'] !== $target['kode']) {
                        $distractors[] = $cand;
                    }
                    if (count($distractors) >= 12) {
                        break;
                    }
                }
                shuffle($distractors);
                $optsRaw = array_merge([$target], array_slice($distractors, 0, 3));
                shuffle($optsRaw);
                $options = array_map(static function ($r) {
                    return ['kode' => $r['kode'], 'label' => $r['nama']];
                }, $optsRaw);

                $questions[] = [
                    'id' => 'q' . (count($questions) + 1),
                    'prompt' => 'Wilayah kabupaten/kota manakah yang memiliki bentuk batas wilayah ini?',
                    'target_kode' => $target['kode'],
                    'geometry' => $geom,
                    'options' => $options,
                    'answer_kode' => $target['kode'],
                    'fun_fact' => sprintf(
                        'Ibu kota: %s | Luas: %s km² | Elevasi: %d m dpl',
                        $target['ibukota'] ?: '-',
                        number_format((float)$target['luas'], 2, ',', '.'),
                        (int)$target['elv']
                    ),
                ];
            }
        }
    } elseif ($mode === 'stat_duel') {
        $sql = "SELECT kode, nama, luas, penduduk, elv
                FROM wilayah_level_1_2
                WHERE CHAR_LENGTH(kode) = 5 AND luas > 0 AND penduduk > 0 {$regionWhere}";
        $stmt = $db->prepare($sql);
        $stmt->execute($regionParams);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (count($rows) >= 2) {
            $metrics = [
                ['key' => 'luas', 'label' => 'luas wilayah lebih besar', 'unit' => 'km²'],
                ['key' => 'penduduk', 'label' => 'jumlah penduduk lebih banyak', 'unit' => 'jiwa'],
                ['key' => 'elv', 'label' => 'elevasi rata-rata lebih tinggi', 'unit' => 'm dpl'],
            ];

            for ($i = 0; $i < $count; $i++) {
                shuffle($rows);
                $a = $rows[0];
                $b = $rows[1];
                $m = $metrics[$i % count($metrics)];
                $valA = (float)$a[$m['key']];
                $valB = (float)$b[$m['key']];
                if ($valA === $valB) {
                    continue;
                }
                $winner = $valA > $valB ? $a : $b;

                $questions[] = [
                    'id' => 'q' . (count($questions) + 1),
                    'prompt' => "Manakah yang memiliki {$m['label']}?",
                    'options' => [
                        ['kode' => $a['kode'], 'label' => $a['nama']],
                        ['kode' => $b['kode'], 'label' => $b['nama']],
                    ],
                    'answer_kode' => $winner['kode'],
                    'fun_fact' => sprintf(
                        '%s (%s %s) vs %s (%s %s)',
                        $a['nama'],
                        number_format($valA, $m['key'] === 'luas' ? 2 : 0, ',', '.'),
                        $m['unit'],
                        $b['nama'],
                        number_format($valB, $m['key'] === 'luas' ? 2 : 0, ',', '.'),
                        $m['unit']
                    ),
                ];
            }
        }
    }
}

echo json_encode([
    'status' => 'success',
    'mode' => $mode,
    'region' => $region,
    'total_questions' => count($questions),
    'questions' => $questions,
], JSON_UNESCAPED_UNICODE);
