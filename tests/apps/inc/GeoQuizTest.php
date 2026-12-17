<?php
/*
BISMILLAAHIRRAHMAANIRRAHIIM - In the Name of Allah, Most Gracious, Most Merciful
================================================================================
filename : GeoQuizTest.php
purpose  : Unit tests for apps/inc/geo_quiz.php (P13)
create   : 2026-12-17
last edit: 2026-12-17 21:55:00
author   : cahya dsn
================================================================================
MIT License
copyright (c) 2017-2026 by cahya dsn; cahyadsn@gmail.com
================================================================================*/

use PHPUnit\Framework\TestCase;

class GeoQuizTest extends TestCase
{
    public function testCodeRuleModeReturnsValidQuestions(): void
    {
        $_GET = ['mode' => 'code_rule', 'region' => 'all', 'count' => '5'];

        ob_start();
        include __DIR__ . '/../../../apps/inc/geo_quiz.php';
        $output = ob_get_clean();

        $data = json_decode($output, true);
        $this->assertIsArray($data);
        $this->assertSame('success', $data['status']);
        $this->assertSame('code_rule', $data['mode']);
        $this->assertSame(5, $data['total_questions']);
        $this->assertCount(5, $data['questions']);

        foreach ($data['questions'] as $q) {
            $this->assertArrayHasKey('prompt', $q);
            $this->assertArrayHasKey('options', $q);
            $this->assertArrayHasKey('answer_kode', $q);
            $this->assertCount(4, $q['options']);
            $codes = array_column($q['options'], 'kode');
            $this->assertContains($q['answer_kode'], $codes);
        }
    }

    public function testCountIsClampedToMax20(): void
    {
        $_GET = ['mode' => 'code_rule', 'region' => 'all', 'count' => '99'];

        ob_start();
        include __DIR__ . '/../../../apps/inc/geo_quiz.php';
        $output = ob_get_clean();

        $data = json_decode($output, true);
        $this->assertSame('success', $data['status']);
        $this->assertLessThanOrEqual(20, $data['total_questions']);
    }

    public function testQuizPathToGeometryConvertsPolygon(): void
    {
        $path = json_encode([[[-6.1, 106.8], [-6.2, 106.9], [-6.1, 106.8]]]);
        $geom = quizPathToGeometry($path);
        $this->assertIsArray($geom);
        $this->assertSame('Polygon', $geom['type']);
        $this->assertSame([106.8, -6.1], $geom['coordinates'][0][0]);
    }
}
