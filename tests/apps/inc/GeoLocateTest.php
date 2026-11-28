<?php
/*
BISMILLAAHIRRAHMAANIRRAHIIM - In the Name of Allah, Most Gracious, Most Merciful
================================================================================
filename : GeoLocateTest.php
purpose  : PHPUnit test suite for geo_locate.php (Feature P9 Real-time Geolocation)
create   : 2026-11-28
last edit: 2026-11-28 22:05:00
author   : cahya dsn
================================================================================
MIT License
copyright (c) 2017-2026 by cahya dsn; cahyadsn@gmail.com
================================================================================*/

declare(strict_types=1);

namespace Tests\Apps\Inc;

use PHPUnit\Framework\TestCase;
use PDO;

class MockLocateStatement
{
    private string $query;
    private array $islands;
    private array $regions;
    private ?array $params = null;
    private ?array $filteredRows = null;

    public function __construct(string $query, array $islands, array $regions)
    {
        $this->query = $query;
        $this->islands = $islands;
        $this->regions = $regions;
    }

    public function execute($params = null): bool
    {
        if ($params !== null) {
            $this->params = $params;
        } elseif ($this->params === null) {
            $this->params = [];
        }
        $this->filteredRows = null;
        return true;
    }

    public function bindValue($param, $value, $type = PDO::PARAM_STR): bool
    {
        if ($this->params === null) {
            $this->params = [];
        }
        $this->params[$param] = $value;
        return true;
    }

    public function fetch($mode = PDO::FETCH_ASSOC)
    {
        if ($this->filteredRows === null) {
            $this->filteredRows = $this->fetchAll($mode);
        }
        return array_shift($this->filteredRows) ?: false;
    }

    public function fetchAll($mode = PDO::FETCH_ASSOC): array
    {
        if (strpos($this->query, 'wilayah_pulau') !== false) {
            $latMin = (float)($this->params[':lat_min'] ?? -90);
            $latMax = (float)($this->params[':lat_max'] ?? 90);
            $lngMin = (float)($this->params[':lng_min'] ?? -180);
            $lngMax = (float)($this->params[':lng_max'] ?? 180);

            $filtered = [];
            foreach ($this->islands as $island) {
                $lat = (float)$island['lat'];
                $lng = (float)$island['lng'];
                if ($lat >= $latMin && $lat <= $latMax && $lng >= $lngMin && $lng <= $lngMax) {
                    $filtered[] = $island;
                }
            }
            return $filtered;
        }

        if (strpos($this->query, 'wilayah_level_1_2') !== false) {
            $latMin = (float)($this->params[':minLat'] ?? -90);
            $latMax = (float)($this->params[':maxLat'] ?? 90);
            $lngMin = (float)($this->params[':minLng'] ?? -180);
            $lngMax = (float)($this->params[':maxLng'] ?? 180);
            $centerLat = (float)($this->params[':lat'] ?? 0);
            $centerLng = (float)($this->params[':lng'] ?? 0);

            $filtered = [];
            foreach ($this->regions as $reg) {
                $lat = (float)$reg['lat'];
                $lng = (float)$reg['lng'];
                if ($lat >= $latMin && $lat <= $latMax && $lng >= $lngMin && $lng <= $lngMax) {
                    $r = $reg;
                    $r['distance_km'] = 6371.0 * acos(
                        min(1.0, max(-1.0,
                            cos(deg2rad($centerLat)) * cos(deg2rad($lat)) * cos(deg2rad($lng) - deg2rad($centerLng)) +
                            sin(deg2rad($centerLat)) * sin(deg2rad($lat))
                        ))
                    );
                    $filtered[] = $r;
                }
            }
            usort($filtered, function(array $a, array $b): int {
                return ($a['distance_km'] < $b['distance_km']) ? -1 : 1;
            });
            return array_slice($filtered, 0, 30);
        }

        if (strpos($this->query, 'WHERE kode IN') !== false) {
            $codes = $this->params;
            $filtered = [];
            foreach ($this->regions as $reg) {
                if (in_array((string)$reg['kode'], $codes, true)) {
                    $filtered[] = [
                        'kode' => $reg['kode'],
                        'nama' => $reg['nama']
                    ];
                }
            }
            return $filtered;
        }

        return [];
    }
}

class MockLocatePDO extends PDO
{
    private array $islands;
    private array $regions;

    public function __construct(array $islands, array $regions)
    {
        $this->islands = $islands;
        $this->regions = $regions;
    }

    #[\ReturnTypeWillChange]
    public function prepare($query, $options = [])
    {
        return new MockLocateStatement($query, $this->islands, $this->regions);
    }
}

class GeoLocateTest extends TestCase
{
    private string $geoLocateFile;
    private MockLocatePDO $mockPdo;

    protected function setUp(): void
    {
        $this->geoLocateFile = realpath(__DIR__ . '/../../../apps/inc/geo_locate.php');
        $_GET = [];

        $islands = [
            [
                'kode'   => '31.01.40001',
                'nama'   => 'Pulau Pramuka',
                'lat'    => -5.74611,
                'lng'    => 106.61444,
                'status' => 'BP',
                'luas'   => 0.16
            ],
            [
                'kode'   => '31.01.40002',
                'nama'   => 'Pulau Ayer',
                'lat'    => -5.76500,
                'lng'    => 106.62000,
                'status' => 'BP',
                'luas'   => 0.10
            ],
            [
                'kode'   => '31.01.40003',
                'nama'   => 'Pulau Pari',
                'lat'    => -5.85694,
                'lng'    => 106.61861,
                'status' => 'BP',
                'luas'   => 0.42
            ],
            [
                'kode'   => '31.01.40004',
                'nama'   => 'Pulau Harapan',
                'lat'    => -5.65472,
                'lng'    => 106.57722,
                'status' => 'BP',
                'luas'   => 0.15
            ]
        ];

        $regions = [
            [
                'kode'     => '31',
                'nama'     => 'DKI JAKARTA',
                'lat'      => -6.2088,
                'lng'      => 106.8456,
                'path'     => '[]',
                'luas'     => 661.5,
                'penduduk' => 10609681
            ],
            [
                'kode'     => '31.71',
                'nama'     => 'KOTA JAKARTA PUSAT',
                'lat'      => -6.1864,
                'lng'      => 106.8340,
                'path'     => json_encode([[
                    [-6.15, 106.80],
                    [-6.15, 106.87],
                    [-6.22, 106.87],
                    [-6.22, 106.80],
                    [-6.15, 106.80]
                ]]),
                'luas'     => 48.13,
                'penduduk' => 1056896
            ]
        ];

        $this->mockPdo = new MockLocatePDO($islands, $regions);
    }

    protected function tearDown(): void
    {
        $_GET = [];
        unset($GLOBALS['db']);
        global $db;
        $db = null;
    }

    private function executeLocate(array $params = []): array
    {
        global $db;
        $db = $this->mockPdo;
        $GLOBALS['db'] = $this->mockPdo;
        $_GET = $params;

        ob_start();
        $code = file_get_contents($this->geoLocateFile);
        $code = preg_replace('/declare\s*\(\s*strict_types\s*=\s*1\s*\)\s*;/', '', $code);
        $appsInc = str_replace('\\', '/', dirname($this->geoLocateFile));
        $code = str_replace('__DIR__', "'" . $appsInc . "'", $code);
        $code = str_replace('header(', '@header(', $code);
        $code = preg_replace('/http_response_code\(([0-9]+)\);/', '$http_code = $1;', $code);
        $code = str_replace('exit;', 'return;', $code);
        $http_code = 200;

        $oldCwd = getcwd();
        chdir(dirname($this->geoLocateFile));
        try {
            eval('?>' . $code);
        } finally {
            chdir($oldCwd);
        }
        $raw = ob_get_clean();

        $json = json_decode($raw, true);

        return [
            'code' => $http_code,
            'raw'  => $raw,
            'json' => $json
        ];
    }

    public function testMissingCoordinatesReturns400(): void
    {
        $res = $this->executeLocate([]);
        $this->assertEquals(400, $res['code']);
        $this->assertEquals('error', $res['json']['status']);
        $this->assertStringContainsString("wajib diisi dengan koordinat", $res['json']['message']);

        $resOnlyLat = $this->executeLocate(['lat' => '-6.18']);
        $this->assertEquals(400, $resOnlyLat['code']);
    }

    public function testInvalidCoordinatesReturns400(): void
    {
        $res = $this->executeLocate(['lat' => 'not_a_number', 'lng' => '106.83']);
        $this->assertEquals(400, $res['code']);
        $this->assertEquals('error', $res['json']['status']);
    }

    public function testOutOfBoundsCoordinatesReturns400WithErrorCode(): void
    {
        // Tokyo coordinates (outside Indonesia)
        $res = $this->executeLocate(['lat' => '35.6895', 'lng' => '139.6917']);
        $this->assertEquals(400, $res['code']);
        $this->assertEquals('error', $res['json']['status']);
        $this->assertEquals('OUT_OF_BOUNDS', $res['json']['error_code']);
        $this->assertStringContainsString('luar batas wilayah administrasi Indonesia', $res['json']['message']);
    }

    public function testSuccessfulLocateWithPolygonAndHierarchy(): void
    {
        // Inside Kota Jakarta Pusat bounding box
        $res = $this->executeLocate([
            'lat'      => '-6.1864',
            'lng'      => '106.8340',
            'accuracy' => '15.5'
        ]);

        $this->assertEquals(200, $res['code']);
        $this->assertEquals('success', $res['json']['status']);
        $this->assertEquals(15.5, $res['json']['accuracy_m']);
        $this->assertEquals('31.71', $res['json']['region']['kode']);
        $this->assertEquals('KOTA JAKARTA PUSAT', $res['json']['region']['nama']);
        $this->assertEquals('polygon', $res['json']['region']['match_type']);

        // Check hierarchy
        $this->assertNotNull($res['json']['hierarchy']['provinsi']);
        $this->assertEquals('31', $res['json']['hierarchy']['provinsi']['kode']);
        $this->assertEquals('DKI JAKARTA', $res['json']['hierarchy']['provinsi']['nama']);
        $this->assertNotNull($res['json']['hierarchy']['kabupaten']);
        $this->assertEquals('31.71', $res['json']['hierarchy']['kabupaten']['kode']);
        $this->assertEquals('KOTA JAKARTA PUSAT', $res['json']['hierarchy']['kabupaten']['nama']);
    }

    public function testNearestIslandsCalculatedCorrectly(): void
    {
        $res = $this->executeLocate([
            'lat' => '-6.1864',
            'lng' => '106.8340'
        ]);

        $this->assertEquals(200, $res['code']);
        $islands = $res['json']['nearest_islands'];
        $this->assertIsArray($islands);
        $this->assertLessThanOrEqual(3, count($islands));
        $this->assertNotEmpty($islands);

        $first = $islands[0];
        $this->assertArrayHasKey('kode', $first);
        $this->assertArrayHasKey('nama', $first);
        $this->assertArrayHasKey('distance_km', $first);
        $this->assertArrayHasKey('distance_nm', $first);
        $this->assertArrayHasKey('bearing_deg', $first);
        $this->assertArrayHasKey('direction', $first);
        $this->assertGreaterThan(0, $first['distance_km']);

        // Distance should be ascending
        if (count($islands) >= 2) {
            $this->assertLessThanOrEqual($islands[1]['distance_km'], $islands[0]['distance_km']);
        }
    }
}
