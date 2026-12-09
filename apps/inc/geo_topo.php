<?php
/*
BISMILLAAHIRRAHMAANIRRAHIIM - In the Name of Allah, Most Gracious, Most Merciful
================================================================================
filename : geo_topo.php
purpose  : Topographic, elevation & timezone analytics endpoint (P11)
create   : 2026-12-09
last edit: 2026-12-09 12:25:00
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

$raw_prov = isset($_GET['prov']) && is_string($_GET['prov']) ? trim($_GET['prov']) : '';
$is_national = ($raw_prov === '' || $raw_prov === '0' || strtolower($raw_prov) === 'all');
if (!$is_national && !preg_match('/^[0-9]{2}$/', $raw_prov)) {
    http_response_code(400);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['status' => 'error', 'error' => 'Invalid province code'], JSON_UNESCAPED_UNICODE);
    exit;
}

$prov_kode = $is_national ? '0' : $raw_prov;
$cache_dir = dirname(__DIR__) . '/cache';
if (!is_dir($cache_dir)) {
    @mkdir($cache_dir, 0755, true);
}

$cache_file = $cache_dir . '/topo_' . ($is_national ? 'national' : $prov_kode) . '.json';
$cache_ttl = 604800; // 7 days

if (file_exists($cache_file) && (time() - filemtime($cache_file) < $cache_ttl) && empty($_GET['nocache'])) {
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: public, max-age=86400');
    readfile($cache_file);
    exit;
}

if (!isset($db) || !$db) {
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['status' => 'error', 'error' => 'Database connection unavailable'], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($is_national) {
    $stmt = $db->prepare("
        SELECT kode, nama, lat, lng, elv, tz
        FROM wilayah_level_1_2
        WHERE CHAR_LENGTH(kode) = 5
        ORDER BY kode ASC
    ");
    $stmt->execute();
} else {
    $stmt = $db->prepare("
        SELECT kode, nama, lat, lng, elv, tz
        FROM wilayah_level_1_2
        WHERE kode LIKE :prefix AND CHAR_LENGTH(kode) = 5
        ORDER BY kode ASC
    ");
    $stmt->execute([':prefix' => $prov_kode . '.%']);
}

$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$elv_items = [];
$distribution = [
    '0-50'     => 0,
    '51-200'   => 0,
    '201-600'  => 0,
    '601-1200' => 0,
    '>1200'    => 0,
];

$tz_regencies = [7 => 0, 8 => 0, 9 => 0];

foreach ($rows as $r) {
    $tz = isset($r['tz']) && is_numeric($r['tz']) ? (int)$r['tz'] : null;
    if ($tz !== null && isset($tz_regencies[$tz])) {
        $tz_regencies[$tz]++;
    }

    if (isset($r['elv']) && is_numeric($r['elv'])) {
        $elv = (float)$r['elv'];
        $elv_items[] = [
            'kode' => $r['kode'],
            'nama' => $r['nama'],
            'elv'  => $elv,
            'tz'   => $tz,
            'lat'  => isset($r['lat']) && is_numeric($r['lat']) ? (float)$r['lat'] : null,
            'lng'  => isset($r['lng']) && is_numeric($r['lng']) ? (float)$r['lng'] : null,
        ];

        if ($elv <= 50) {
            $distribution['0-50']++;
        } elseif ($elv <= 200) {
            $distribution['51-200']++;
        } elseif ($elv <= 600) {
            $distribution['201-600']++;
        } elseif ($elv <= 1200) {
            $distribution['601-1200']++;
        } else {
            $distribution['>1200']++;
        }
    }
}

$top_highest = $elv_items;
usort($top_highest, function ($a, $b) {
    return $b['elv'] <=> $a['elv'];
});
$top_highest = array_slice($top_highest, 0, 10);

$top_lowest = $elv_items;
usort($top_lowest, function ($a, $b) {
    return $a['elv'] <=> $b['elv'];
});
$top_lowest = array_slice($top_lowest, 0, 10);

$min_item = !empty($top_lowest) ? $top_lowest[0] : null;
$max_item = !empty($top_highest) ? $top_highest[0] : null;
$avg_elv = 0.0;
if (!empty($elv_items)) {
    $sum_elv = array_sum(array_column($elv_items, 'elv'));
    $avg_elv = round($sum_elv / count($elv_items), 1);
}

// Count provinces per timezone
$tz_provinces = [7 => 0, 8 => 0, 9 => 0];
if ($is_national) {
    $stmt_p = $db->prepare("SELECT tz, COUNT(*) AS cnt FROM wilayah_level_1_2 WHERE CHAR_LENGTH(kode) = 2 GROUP BY tz");
    $stmt_p->execute();
    foreach ($stmt_p->fetchAll(PDO::FETCH_ASSOC) as $pr) {
        $ptz = isset($pr['tz']) && is_numeric($pr['tz']) ? (int)$pr['tz'] : null;
        if ($ptz !== null && isset($tz_provinces[$ptz])) {
            $tz_provinces[$ptz] = (int)$pr['cnt'];
        }
    }
} else {
    $stmt_p = $db->prepare("SELECT tz FROM wilayah_level_1_2 WHERE kode = :kode LIMIT 1");
    $stmt_p->execute([':kode' => $prov_kode]);
    $pr = $stmt_p->fetch(PDO::FETCH_ASSOC);
    $ptz = ($pr && isset($pr['tz']) && is_numeric($pr['tz'])) ? (int)$pr['tz'] : null;
    if ($ptz !== null && isset($tz_provinces[$ptz])) {
        $tz_provinces[$ptz] = 1;
    }
}

$response = [
    'status'          => 'success',
    'scope'           => $is_national ? 'national' : 'provincial',
    'prov_kode'       => $prov_kode,
    'elevation_stats' => [
        'min'          => $min_item,
        'max'          => $max_item,
        'avg_elv'      => $avg_elv,
        'top_highest'  => $top_highest,
        'top_lowest'   => $top_lowest,
        'distribution' => $distribution,
    ],
    'timezone_breakdown' => [
        'WIB'  => ['offset' => 7, 'provinces' => $tz_provinces[7], 'regencies_cities' => $tz_regencies[7]],
        'WITA' => ['offset' => 8, 'provinces' => $tz_provinces[8], 'regencies_cities' => $tz_regencies[8]],
        'WIT'  => ['offset' => 9, 'provinces' => $tz_provinces[9], 'regencies_cities' => $tz_regencies[9]],
    ],
];

$output = json_encode($response, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
@file_put_contents($cache_file, $output);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: public, max-age=86400');
echo $output;
