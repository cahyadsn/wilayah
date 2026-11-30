<?php
/*
BISMILLAAHIRRAHMAANIRRAHIIM - In the Name of Allah, Most Gracious, Most Merciful
================================================================================
filename : GeoDocsTest.php
purpose  : PHPUnit test suite for geo_docs.php (Feature P10 Developer Hub Metadata)
create   : 2026-11-30
last edit: 2026-11-30 11:10:00
author   : cahya dsn
================================================================================
MIT License
copyright (c) 2017-2026 by cahya dsn; cahyadsn@gmail.com
================================================================================*/

declare(strict_types=1);

namespace Tests\Apps\Inc;

use PHPUnit\Framework\TestCase;

class GeoDocsTest extends TestCase
{
    private string $geoDocsFile;

    protected function setUp(): void
    {
        $this->geoDocsFile = realpath(__DIR__ . '/../../../apps/inc/geo_docs.php');
        $_GET = [];
        $_SERVER['REQUEST_METHOD'] = 'GET';
        $_SERVER['HTTP_HOST'] = 'localhost:8000';
    }

    protected function tearDown(): void
    {
        $_GET = [];
        $_SERVER['REQUEST_METHOD'] = 'GET';
    }

    private function executeDocs(array $params = [], string $method = 'GET'): array
    {
        $_GET = $params;
        $_SERVER['REQUEST_METHOD'] = $method;

        ob_start();
        $code = file_get_contents($this->geoDocsFile);
        $code = preg_replace('/declare\s*\(\s*strict_types\s*=\s*1\s*\)\s*;/', '', $code);
        $appsInc = str_replace('\\', '/', dirname($this->geoDocsFile));
        $code = str_replace('__DIR__', "'" . $appsInc . "'", $code);
        $code = str_replace('header(', '@header(', $code);
        $code = preg_replace('/http_response_code\(([0-9]+)\);/', '$http_code = $1;', $code);
        $code = str_replace('exit;', 'return;', $code);
        $http_code = 200;

        $oldCwd = getcwd();
        chdir(dirname($this->geoDocsFile));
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

    public function testDocsEndpointReturns200AndValidJson(): void
    {
        $res = $this->executeDocs();
        $this->assertEquals(200, $res['code']);
        $this->assertIsArray($res['json']);
        $this->assertArrayHasKey('title', $res['json']);
        $this->assertArrayHasKey('version', $res['json']);
        $this->assertArrayHasKey('base_url', $res['json']);
        $this->assertArrayHasKey('endpoints', $res['json']);
        $this->assertArrayHasKey('total_endpoints', $res['json']);
        $this->assertGreaterThanOrEqual(8, $res['json']['total_endpoints']);
    }

    public function testDocsContainsAllCoreEndpoints(): void
    {
        $res = $this->executeDocs();
        $endpoints = $res['json']['endpoints'];

        $requiredKeys = [
            'geo_search',
            'geo_ajax',
            'geo_export',
            'geo_thematic',
            'geo_compare',
            'geo_timeline',
            'geo_proximity',
            'geo_locate'
        ];

        foreach ($requiredKeys as $key) {
            $this->assertArrayHasKey($key, $endpoints, "Endpoint key {$key} must be documented");
        }
    }

    public function testDocsEndpointSchemaCompleteness(): void
    {
        $res = $this->executeDocs();
        $endpoints = $res['json']['endpoints'];

        foreach ($endpoints as $key => $spec) {
            $this->assertArrayHasKey('name', $spec, "Endpoint {$key} missing name");
            $this->assertArrayHasKey('description', $spec, "Endpoint {$key} missing description");
            $this->assertArrayHasKey('path', $spec, "Endpoint {$key} missing path");
            $this->assertArrayHasKey('url', $spec, "Endpoint {$key} missing url");
            $this->assertArrayHasKey('method', $spec, "Endpoint {$key} missing method");
            $this->assertEquals('GET', $spec['method'], "Endpoint {$key} method must be GET");
            $this->assertArrayHasKey('parameters', $spec, "Endpoint {$key} missing parameters");
            $this->assertArrayHasKey('example_request', $spec, "Endpoint {$key} missing example_request");
            $this->assertArrayHasKey('example_response', $spec, "Endpoint {$key} missing example_response");
        }
    }

    public function testDocsSpecificEndpointFiltering(): void
    {
        $res = $this->executeDocs(['endpoint' => 'geo_search']);
        $this->assertEquals(200, $res['code']);
        $this->assertEquals('success', $res['json']['status']);
        $this->assertArrayHasKey('endpoint', $res['json']);
        $this->assertEquals('geo_search.php', $res['json']['endpoint']['path']);
    }

    public function testDocsUnknownEndpointReturns404(): void
    {
        $res = $this->executeDocs(['endpoint' => 'unknown_endpoint_xyz']);
        $this->assertEquals(404, $res['code']);
        $this->assertEquals('error', $res['json']['status']);
        $this->assertStringContainsString('tidak ditemukan', $res['json']['message']);
    }

    public function testDocsOptionsPreflightReturns204(): void
    {
        $res = $this->executeDocs([], 'OPTIONS');
        $this->assertEquals(204, $res['code']);
    }
}
