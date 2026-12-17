/*
 * Unit tests for apps/js/geo_quiz.js (P13)
 */
const GeoQuiz = require('../../../apps/js/geo_quiz.js');

describe('GeoQuiz (P13)', () => {
  beforeEach(() => {
    localStorage.clear();
  });

  test('calculateMapPinScore returns 1000 for <= 15 km', () => {
    expect(GeoQuiz.calculateMapPinScore(0)).toBe(1000);
    expect(GeoQuiz.calculateMapPinScore(15)).toBe(1000);
  });

  test('calculateMapPinScore decays exponentially with distance', () => {
    const score250 = GeoQuiz.calculateMapPinScore(250);
    expect(score250).toBeGreaterThan(300);
    expect(score250).toBeLessThan(400);
    expect(GeoQuiz.calculateMapPinScore(-5)).toBe(0);
  });

  test('haversineKm computes approximate distance between Jakarta and Bandung', () => {
    const dist = GeoQuiz.haversineKm(-6.2, 106.8167, -6.9175, 107.6191);
    expect(dist).toBeGreaterThan(100);
    expect(dist).toBeLessThan(140);
  });

  test('saveQuizStats and loadQuizStats persist to localStorage', () => {
    GeoQuiz.saveQuizStats('map_pin', 4500, 4, 5);
    const stats = GeoQuiz.loadQuizStats();
    expect(stats.totalPlayed).toBe(1);
    expect(stats.bestScore).toBe(4500);
    expect(stats.byMode.map_pin.lastAccuracy).toBe(80);
  });
});
