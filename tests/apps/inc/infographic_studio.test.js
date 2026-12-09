import studio from '../../../apps/js/infographic_studio.js';

describe('Infographic Studio (P12)', () => {
  test('projectPolygonToSvgPaths handles Polygon and MultiPolygon', () => {
    const poly = {
      type: 'Polygon',
      coordinates: [[[107.5, -6.9], [107.7, -6.9], [107.7, -6.8], [107.5, -6.8], [107.5, -6.9]]]
    };
    const paths = studio.projectPolygonToSvgPaths(poly, 400, 400, 20);
    expect(paths.length).toBe(1);
    expect(paths[0]).toContain('M ');
    expect(paths[0]).toContain('Z');

    const multi = {
      type: 'MultiPolygon',
      coordinates: [poly.coordinates, poly.coordinates]
    };
    const multiPaths = studio.projectPolygonToSvgPaths(multi, 400, 400, 20);
    expect(multiPaths.length).toBe(2);
  });

  test('projectPolygonToSvgPaths handles zero dimensions and single point', () => {
    const poly = {
      type: 'Polygon',
      coordinates: [[[107.5, -6.9], [107.5, -6.9]]]
    };
    expect(studio.projectPolygonToSvgPaths(poly, 0, 400, 10)).toEqual([]);
    const single = studio.projectPolygonToSvgPaths(poly, 200, 200, 10);
    expect(single.length).toBe(1);
  });

  test('buildInfographicSvg escapes XSS and sets aspect ratio dimensions', () => {
    const svg = studio.buildInfographicSvg(
      { kode: '32.73', nama: '<script>alert(1)</script>', parentName: 'Jawa Barat' },
      { ratio: '16:9', theme: 'blueprint', customNote: 'Note & "Test"' }
    );
    expect(svg).toContain('width="1920" height="1080"');
    expect(svg).not.toContain('<script>');
    expect(svg).toContain('&lt;script&gt;alert(1)&lt;/script&gt;');
    expect(svg).toContain('Note &amp; &quot;Test&quot;');

    const story = studio.buildInfographicSvg({ kode: '32.73', nama: 'Bandung' }, { ratio: '9:16' });
    expect(story).toContain('width="1080" height="1920"');
  });
});
