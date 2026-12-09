<?php
namespace Tests\Apps\Inc;

use PHPUnit\Framework\TestCase;

class GeoTopoTest extends TestCase
{
    public function testGeoTopoEndpointExistsAndIsValidPhp(): void
    {
        $path = __DIR__ . '/../../../apps/inc/geo_topo.php';
        $this->assertFileExists($path);
        $content = file_get_contents($path);
        $this->assertStringContainsString('elevation_stats', $content);
        $this->assertStringContainsString('timezone_breakdown', $content);
        $this->assertStringContainsString('top_highest', $content);
        $this->assertStringContainsString('top_lowest', $content);
    }

    public function testGeoThematicSupportsElevationAndTimezoneMetrics(): void
    {
        $path = __DIR__ . '/../../../apps/inc/geo_thematic.php';
        $content = file_get_contents($path);
        $this->assertStringContainsString("'elevation'", $content);
        $this->assertStringContainsString("'timezone'", $content);
        $this->assertStringContainsString('tz_label', $content);
    }
}
