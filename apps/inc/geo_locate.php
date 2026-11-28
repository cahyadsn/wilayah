<?php
/*
BISMILLAAHIRRAHMAANIRRAHIIM - In the Name of Allah, Most Gracious, Most Merciful
================================================================================
filename : geo_locate.php
purpose  : Real-time Geolocation Reverse-Lookup and Nearest Islands Finder (P9)
create   : 2026-11-28
last edit: 2026-11-28 22:05:00
author   : cahya dsn
================================================================================
MIT License
copyright (c) 2017-2026 by cahya dsn; cahyadsn@gmail.com
================================================================================*/

declare(strict_types=1);

global $db, $tbl_wilayah, $tbl_pulau;
if (!isset($db) && isset($GLOBALS['db'])) {
    $db = $GLOBALS['db'];
}
if (!isset($db) || !($db instanceof PDO)) {
    require_once __DIR__ . '/db.php';
}

if (!headers_sent()) {
    header('Content-Type: application/json; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
}

/**
 * Calculates Great-Circle distance using Haversine formula
 */
if (!function_exists('haversineLocateDistance')) {
    function haversineLocateDistance(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadiusKm = 6371.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLng / 2) * sin($dLng / 2);
        $c = 2 * atan2(sqrt($a), sqrt(max(0.0, 1.0 - $a)));
        return $earthRadiusKm * $c;
    }
}

/**
 * Calculates initial bearing (azimuth) from point 1 to point 2 in degrees (0..360)
 */
if (!function_exists('bearingLocateAzimuth')) {
    function bearingLocateAzimuth(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $phi1 = deg2rad($lat1);
        $phi2 = deg2rad($lat2);
        $dLambda = deg2rad($lng2 - $lng1);
        $y = sin($dLambda) * cos($phi2);
        $x = cos($phi1) * sin($phi2) - sin($phi1) * cos($phi2) * cos($dLambda);
        $theta = atan2($y, $x);
        $bearing = fmod((rad2deg($theta) + 360.0), 360.0);
        return round($bearing, 1);
    }
}

/**
 * Converts degree bearing into 16-point compass rose direction
 */
if (!function_exists('compassLocateDirection')) {
    function compassLocateDirection(float $deg): string
    {
        $sectors = [
            'N', 'NNE', 'NE', 'ENE',
            'E', 'ESE', 'SE', 'SSE',
            'S', 'SSW', 'SW', 'WSW',
            'W', 'WNW', 'NW', 'NNW'
        ];
        $norm = fmod(($deg + 360.0), 360.0);
        $idx = (int)round($norm / 22.5) % 16;
        return $sectors[$idx];
    }
}

/**
 * Point in polygon ring using Ray-Casting algorithm
 */
if (!function_exists('pointInRingLocate')) {
    function pointInRingLocate(float $lat, float $lng, array $ring): bool
    {
        $inside = false;
        $count = count($ring);
        if ($count < 3) return false;
        if (!is_array($ring[0]) || !isset($ring[0][0], $ring[0][1])) return false;

        for ($i = 0, $j = $count - 1; $i < $count; $j = $i++) {
            $yi = (float)$ring[$i][0];
            $xi = (float)$ring[$i][1];
            $yj = (float)$ring[$j][0];
            $xj = (float)$ring[$j][1];

            $intersect = (($yi > $lat) !== ($yj > $lat))
                && ($lng < ($xj - $xi) * ($lat - $yi) / (($yj - $yi) ?: 1e-12) + $xi);
            if ($intersect) $inside = !$inside;
        }

        return $inside;
    }
}

/**
 * Point in polygon or multi-polygon paths
 */
if (!function_exists('pointInPathLocate')) {
    function pointInPathLocate(float $lat, float $lng, array $coords): bool
    {
        if (empty($coords)) return false;

        // Single ring: [[lat, lng], [lat, lng], ...]
        if (isset($coords[0][0]) && is_numeric($coords[0][0])) {
            return pointInRingLocate($lat, $lng, $coords);
        }

        // Polygon with rings or MultiPolygon
        foreach ($coords as $part) {
            if (!is_array($part) || empty($part)) continue;
            // Nested multi-polygon ring
            if (isset($part[0][0]) && is_numeric($part[0][0])) {
                if (pointInRingLocate($lat, $lng, $part)) return true;
            } elseif (is_array($part[0])) {
                foreach ($part as $subRing) {
                    if (is_array($subRing) && pointInRingLocate($lat, $lng, $subRing)) return true;
                }
            }
        }

        return false;
    }
}

// 1. Validate mandatory input coordinates (lat, lng)
if (!isset($_GET['lat']) || !isset($_GET['lng']) || !is_numeric($_GET['lat']) || !is_numeric($_GET['lng'])) {
    http_response_code(400);
    echo json_encode([
        'status'  => 'error',
        'message' => "Parameter 'lat' dan 'lng' wajib diisi dengan koordinat numerik yang valid."
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$lat = (float)$_GET['lat'];
$lng = (float)$_GET['lng'];
$accuracy = (isset($_GET['accuracy']) && is_numeric($_GET['accuracy'])) ? (float)$_GET['accuracy'] : null;

// 2. National Bounding Box Validation for Indonesia: Lat -11.5 .. 6.5, Lng 94.5 .. 141.5
if ($lat < -11.5 || $lat > 6.5 || $lng < 94.5 || $lng > 141.5) {
    http_response_code(400);
    echo json_encode([
        'status'     => 'error',
        'error_code' => 'OUT_OF_BOUNDS',
        'message'    => 'Koordinat berada di luar batas wilayah administrasi Indonesia.'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    // 3. Query candidate regions around lat/lng (within ~2 degrees bounding box)
    $deg = 2.0;
    $minLat = $lat - $deg;
    $maxLat = $lat + $deg;
    $minLng = $lng - $deg;
    $maxLng = $lng + $deg;

    $stmt = $db->prepare("
        SELECT kode, nama, lat, lng, path,
               (6371 * ACOS(
                   LEAST(1.0, GREATEST(-1.0,
                       COS(RADIANS(:lat)) * COS(RADIANS(lat)) * COS(RADIANS(lng) - RADIANS(:lng)) +
                       SIN(RADIANS(:lat)) * SIN(RADIANS(lat))
                   ))
               )) AS distance_km
        FROM wilayah_level_1_2
        WHERE lat IS NOT NULL AND lng IS NOT NULL
          AND lat BETWEEN :minLat AND :maxLat
          AND lng BETWEEN :minLng AND :maxLng
        ORDER BY distance_km ASC
        LIMIT 30
    ");

    $stmt->execute([
        ':lat'    => $lat,
        ':lng'    => $lng,
        ':minLat' => $minLat,
        ':maxLat' => $maxLat,
        ':minLng' => $minLng,
        ':maxLng' => $maxLng
    ]);

    $candidates = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($candidates)) {
        echo json_encode([
            'status'  => 'error',
            'message' => 'Wilayah administrasi tidak ditemukan untuk koordinat ini.'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // 4. Ray-Casting Point-in-Polygon check on candidates
    $matched = null;
    $nearest = $candidates[0];

    foreach ($candidates as $candidate) {
        if (!empty($candidate['path']) && is_string($candidate['path'])) {
            $pathData = json_decode($candidate['path'], true);
            if (is_array($pathData) && pointInPathLocate($lat, $lng, $pathData)) {
                $matched = $candidate;
                break;
            }
        }
    }

    $picked = $matched ?: $nearest;
    $pickedKode = (string)$picked['kode'];

    // 5. Construct hierarchy (provinsi, kabupaten)
    $provCode = substr($pickedKode, 0, 2);
    $kabCode = (strlen($pickedKode) >= 4) ? substr($pickedKode, 0, 5) : null;

    $lookupCodes = array_filter([$provCode, $kabCode]);
    $names = [];

    if (!empty($lookupCodes)) {
        $tableWilayah = !empty($tbl_wilayah) ? $tbl_wilayah : 'wilayah';
        $placeholders = implode(',', array_fill(0, count($lookupCodes), '?'));
        $nameStmt = $db->prepare("SELECT kode, nama FROM {$tableWilayah} WHERE kode IN ({$placeholders})");
        $nameStmt->execute(array_values($lookupCodes));
        while ($row = $nameStmt->fetch(PDO::FETCH_ASSOC)) {
            $names[(string)$row['kode']] = (string)$row['nama'];
        }
    }

    $provName = $names[$provCode] ?? ($provCode === $pickedKode ? $picked['nama'] : null);
    $kabName = ($kabCode && isset($names[$kabCode])) ? $names[$kabCode] : ($kabCode === $pickedKode ? $picked['nama'] : null);

    // 6. Query nearest 3 islands
    $nearestIslands = [];
    $tablePulau = !empty($tbl_pulau) ? $tbl_pulau : 'wilayah_pulau';

    try {
        $islandDeg = 2.5; // ~275 km radius for nearby islands
        $iMinLat = $lat - $islandDeg;
        $iMaxLat = $lat + $islandDeg;
        $iMinLng = $lng - $islandDeg;
        $iMaxLng = $lng + $islandDeg;

        $stmtIslands = $db->prepare("
            SELECT kode, nama, lat, lng, status, luas
            FROM {$tablePulau}
            WHERE lat IS NOT NULL AND lng IS NOT NULL
              AND lat BETWEEN :lat_min AND :lat_max
              AND lng BETWEEN :lng_min AND :lng_max
        ");
        $stmtIslands->execute([
            ':lat_min' => $iMinLat,
            ':lat_max' => $iMaxLat,
            ':lng_min' => $iMinLng,
            ':lng_max' => $iMaxLng
        ]);

        $candidateIslands = [];
        while ($row = $stmtIslands->fetch(PDO::FETCH_ASSOC)) {
            $iLat = (float)$row['lat'];
            $iLng = (float)$row['lng'];
            $distKm = haversineLocateDistance($lat, $lng, $iLat, $iLng);
            $bearing = bearingLocateAzimuth($lat, $lng, $iLat, $iLng);
            $dir = compassLocateDirection($bearing);

            $candidateIslands[] = [
                'kode'        => (string)$row['kode'],
                'nama'        => (string)$row['nama'],
                'lat'         => round($iLat, 5),
                'lng'         => round($iLng, 5),
                'status'      => $row['status'] ?? null,
                'luas_km2'    => $row['luas'] !== null ? round((float)$row['luas'], 4) : null,
                'distance_km' => round($distKm, 2),
                'distance_nm' => round($distKm / 1.852, 2),
                'bearing_deg' => $bearing,
                'direction'   => $dir
            ];
        }

        // Sort islands by distance ascending and pick top 3
        usort($candidateIslands, function(array $a, array $b): int {
            return ($a['distance_km'] < $b['distance_km']) ? -1 : 1;
        });

        $nearestIslands = array_slice($candidateIslands, 0, 3);
    } catch (\Throwable $e) {
        // Island query fallback
        $nearestIslands = [];
    }

    // 7. Output formatted JSON response
    $output = [
        'status'          => 'success',
        'coordinates'     => [
            'lat' => round($lat, 6),
            'lng' => round($lng, 6)
        ],
        'accuracy_m'      => ($accuracy !== null) ? round($accuracy, 1) : null,
        'region'          => [
            'kode'        => $picked['kode'],
            'nama'        => $picked['nama'],
            'lat'         => (float)$picked['lat'],
            'lng'         => (float)$picked['lng'],
            'distance_km' => isset($picked['distance_km']) ? round((float)$picked['distance_km'], 3) : 0.0,
            'match_type'  => $matched ? 'polygon' : 'centroid'
        ],
        'hierarchy'       => [
            'provinsi'    => [
                'kode'    => $provCode,
                'nama'    => $provName
            ],
            'kabupaten'   => $kabCode ? [
                'kode'    => $kabCode,
                'nama'    => $kabName
            ] : null,
            'kecamatan'   => null,
            'desa'        => null
        ],
        'nearest_islands' => $nearestIslands
    ];

    echo json_encode($output, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;

} catch (\Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'status'  => 'error',
        'message' => 'Terjadi kesalahan server saat memproses geolokasi: ' . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
    exit;
}
