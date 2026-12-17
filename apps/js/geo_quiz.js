/*
BISMILLAAHIRRAHMAANIRRAHIIM - In the Name of Allah, Most Gracious, Most Merciful
================================================================================
filename : geo_quiz.js
purpose  : Nusantara GeoQuiz & Interactive Learning Mode client engine (P13)
create   : 2026-12-17
last edit: 2026-12-17 21:50:00
author   : cahya dsn
================================================================================
MIT License
copyright (c) 2017-2026 by cahya dsn; cahyadsn@gmail.com
================================================================================*/

(function (root) {
  'use strict';

  var QUIZ_STORAGE_KEY = 'wilayahQuizStats';

  function esc(str) {
    if (typeof escapeHtml === 'function') {
      return escapeHtml(str);
    }
    return String(str == null ? '' : str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function haversineKm(lat1, lng1, lat2, lng2) {
    var R = 6371;
    var toRad = function (deg) { return (deg * Math.PI) / 180; };
    var dLat = toRad(lat2 - lat1);
    var dLng = toRad(lng2 - lng1);
    var a =
      Math.sin(dLat / 2) * Math.sin(dLat / 2) +
      Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) *
      Math.sin(dLng / 2) * Math.sin(dLng / 2);
    var c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    return R * c;
  }

  function calculateMapPinScore(distanceKm) {
    if (typeof distanceKm !== 'number' || isNaN(distanceKm) || distanceKm < 0) {
      return 0;
    }
    if (distanceKm <= 15) {
      return 1000;
    }
    return Math.max(0, Math.round(1000 * Math.exp(-distanceKm / 250)));
  }

  function loadQuizStats() {
    var defaults = { totalPlayed: 0, bestScore: 0, byMode: {} };
    try {
      if (typeof localStorage === 'undefined') {
        return defaults;
      }
      var raw = localStorage.getItem(QUIZ_STORAGE_KEY);
      if (!raw) {
        return defaults;
      }
      var parsed = JSON.parse(raw);
      return {
        totalPlayed: Number(parsed.totalPlayed) || 0,
        bestScore: Number(parsed.bestScore) || 0,
        byMode: parsed.byMode && typeof parsed.byMode === 'object' ? parsed.byMode : {}
      };
    } catch (e) {
      return defaults;
    }
  }

  function saveQuizStats(mode, score, correctCount, totalCount) {
    var stats = loadQuizStats();
    stats.totalPlayed += 1;
    if (score > stats.bestScore) {
      stats.bestScore = score;
    }
    if (!stats.byMode[mode]) {
      stats.byMode[mode] = { played: 0, bestScore: 0, lastAccuracy: 0 };
    }
    stats.byMode[mode].played += 1;
    if (score > stats.byMode[mode].bestScore) {
      stats.byMode[mode].bestScore = score;
    }
    stats.byMode[mode].lastAccuracy = totalCount > 0 ? Math.round((correctCount / totalCount) * 100) : 0;

    try {
      if (typeof localStorage !== 'undefined') {
        localStorage.setItem(QUIZ_STORAGE_KEY, JSON.stringify(stats));
      }
    } catch (e) {
      // Ignore storage quota errors
    }
    return stats;
  }

  var state = {
    phase: 'LOBBY', // LOBBY | PLAYING | FEEDBACK | SUMMARY
    mode: 'map_pin',
    region: 'all',
    count: 10,
    questions: [],
    currentIndex: 0,
    score: 0,
    correctCount: 0,
    history: [],
    quizLayerGroup: null,
    noLabelTileLayer: null,
    mapClickHandler: null
  };

  function getMapInstance() {
    return typeof map !== 'undefined' ? map : (root.map || null);
  }

  function ensureQuizLayers() {
    var m = getMapInstance();
    if (!m || typeof L === 'undefined') {
      return null;
    }
    if (!state.quizLayerGroup) {
      state.quizLayerGroup = L.layerGroup().addTo(m);
    }
    return state.quizLayerGroup;
  }

  function enableNoLabelBasemap() {
    var m = getMapInstance();
    if (!m || typeof L === 'undefined') {
      return;
    }
    if (!state.noLabelTileLayer) {
      state.noLabelTileLayer = L.tileLayer(
        'https://{s}.basemaps.cartocdn.com/light_nolabels/{z}/{x}/{y}{r}.png',
        {
          attribution: '&copy; OpenStreetMap &copy; CARTO',
          subdomains: 'abcd',
          maxZoom: 18
        }
      );
    }
    if (!m.hasLayer(state.noLabelTileLayer)) {
      state.noLabelTileLayer.addTo(m);
    }
  }

  function disableNoLabelBasemap() {
    var m = getMapInstance();
    if (m && state.noLabelTileLayer && m.hasLayer(state.noLabelTileLayer)) {
      m.removeLayer(state.noLabelTileLayer);
    }
  }

  function clearQuizMapObjects() {
    var m = getMapInstance();
    if (state.quizLayerGroup) {
      state.quizLayerGroup.clearLayers();
    }
    if (m && state.mapClickHandler) {
      m.off('click', state.mapClickHandler);
      state.mapClickHandler = null;
    }
  }

  function openQuizLobby() {
    state.phase = 'LOBBY';
    var modal = document.getElementById('quizLobbyModal');
    if (modal) {
      modal.classList.add('is-open');
      renderLobbyStats();
    }
  }

  function closeQuizLobby() {
    var modal = document.getElementById('quizLobbyModal');
    if (modal) {
      modal.classList.remove('is-open');
    }
  }

  function exitQuizMode() {
    clearQuizMapObjects();
    disableNoLabelBasemap();
    state.phase = 'LOBBY';
    var hud = document.getElementById('quizHud');
    var summary = document.getElementById('quizSummaryModal');
    if (hud) hud.classList.remove('is-open');
    if (summary) summary.classList.remove('is-open');
  }

  function renderLobbyStats() {
    var el = document.getElementById('quizLobbyStats');
    if (!el) return;
    var stats = loadQuizStats();
    el.innerHTML =
      '<div class="quiz-stat-pill"><span>Dimainkan</span><strong>' + stats.totalPlayed + 'x</strong></div>' +
      '<div class="quiz-stat-pill"><span>Skor Tertinggi</span><strong>' + stats.bestScore + '</strong></div>';
  }

  function startQuizSession() {
    var modeEl = document.getElementById('quizModeSelect');
    var regionEl = document.getElementById('quizRegionSelect');
    var countEl = document.getElementById('quizCountSelect');

    state.mode = modeEl ? modeEl.value : 'map_pin';
    state.region = regionEl ? regionEl.value : 'all';
    state.count = countEl ? parseInt(countEl.value, 10) || 10 : 10;

    var url = 'inc/geo_quiz.php?mode=' + encodeURIComponent(state.mode) +
      '&region=' + encodeURIComponent(state.region) +
      '&count=' + encodeURIComponent(state.count);

    fetch(url)
      .then(function (res) { return res.json(); })
      .then(function (data) {
        if (!data || data.status !== 'success' || !Array.isArray(data.questions) || data.questions.length === 0) {
          if (typeof showToast === 'function') {
            showToast('Gagal memuat soal kuis. Coba pilih filter lain.', 'error');
          }
          return;
        }
        state.questions = data.questions;
        state.currentIndex = 0;
        state.score = 0;
        state.correctCount = 0;
        state.history = [];
        closeQuizLobby();

        var hud = document.getElementById('quizHud');
        if (hud) hud.classList.add('is-open');

        if (state.mode === 'map_pin') {
          enableNoLabelBasemap();
          var m = getMapInstance();
          if (m) m.setView([-2.5, 118.0], 5);
        } else {
          disableNoLabelBasemap();
        }

        renderCurrentQuestion();
      })
      .catch(function () {
        if (typeof showToast === 'function') {
          showToast('Terjadi kesalahan jaringan saat memuat kuis.', 'error');
        }
      });
  }

  function renderCurrentQuestion() {
    state.phase = 'PLAYING';
    clearQuizMapObjects();

    var q = state.questions[state.currentIndex];
    var progressEl = document.getElementById('quizProgressText');
    var scoreEl = document.getElementById('quizScoreText');
    var promptEl = document.getElementById('quizPromptText');
    var optionsEl = document.getElementById('quizOptionsContainer');
    var feedbackEl = document.getElementById('quizFeedbackBox');
    var nextBtn = document.getElementById('btnQuizNext');

    if (progressEl) progressEl.textContent = 'Soal ' + (state.currentIndex + 1) + ' / ' + state.questions.length;
    if (scoreEl) scoreEl.textContent = 'Skor: ' + state.score;
    if (promptEl) promptEl.textContent = q.prompt;
    if (feedbackEl) {
      feedbackEl.style.display = 'none';
      feedbackEl.innerHTML = '';
    }
    if (nextBtn) nextBtn.style.display = 'none';

    if (optionsEl) {
      optionsEl.innerHTML = '';
      if (state.mode === 'map_pin') {
        optionsEl.innerHTML = '<div class="quiz-map-hint">Klik langsung pada peta untuk menandai lokasi target!</div>';
        bindMapPinClick(q);
      } else if (Array.isArray(q.options)) {
        if (state.mode === 'silhouette' && q.geometry) {
          renderSilhouetteOnMap(q.geometry);
        }
        q.options.forEach(function (opt) {
          var btn = document.createElement('button');
          btn.type = 'button';
          btn.className = 'quiz-option-btn';
          btn.textContent = opt.label;
          btn.setAttribute('data-kode', opt.kode);
          btn.addEventListener('click', function () {
            handleOptionAnswer(q, opt.kode, btn);
          });
          optionsEl.appendChild(btn);
        });
      }
    }
  }

  function renderSilhouetteOnMap(geometry) {
    var m = getMapInstance();
    var lg = ensureQuizLayers();
    if (!m || !lg || typeof L === 'undefined') return;
    var layer = L.geoJSON(geometry, {
      style: { color: '#38bdf8', weight: 2.5, fillColor: '#0284c7', fillOpacity: 0.45 }
    }).addTo(lg);
    if (layer.getBounds && layer.getBounds().isValid()) {
      m.fitBounds(layer.getBounds(), { padding: [40, 40] });
    }
  }

  function bindMapPinClick(q) {
    var m = getMapInstance();
    if (!m) return;
    state.mapClickHandler = function (e) {
      if (state.phase !== 'PLAYING') return;
      state.phase = 'FEEDBACK';
      m.off('click', state.mapClickHandler);
      state.mapClickHandler = null;

      var distKm = haversineKm(e.latlng.lat, e.latlng.lng, q.lat, q.lng);
      var pts = calculateMapPinScore(distKm);
      var isCorrect = distKm <= 100;
      if (isCorrect) state.correctCount += 1;
      state.score += pts;

      var lg = ensureQuizLayers();
      if (lg && typeof L !== 'undefined') {
        L.circleMarker([e.latlng.lat, e.latlng.lng], {
          radius: 7, color: '#ef4444', fillColor: '#ef4444', fillOpacity: 0.9
        }).addTo(lg).bindPopup('Tebakan Anda');

        L.circleMarker([q.lat, q.lng], {
          radius: 8, color: '#22c55e', fillColor: '#22c55e', fillOpacity: 0.9
        }).addTo(lg).bindPopup(esc(q.target_nama || 'Target'));

        L.polyline([[e.latlng.lat, e.latlng.lng], [q.lat, q.lng]], {
          color: '#f59e0b', weight: 2, dashArray: '6, 6'
        }).addTo(lg);

        if (q.geometry) {
          L.geoJSON(q.geometry, {
            style: { color: '#22c55e', weight: 2, fillOpacity: 0.25 }
          }).addTo(lg);
        }
      }

      state.history.push({
        prompt: q.prompt,
        correct: isCorrect,
        points: pts,
        targetKode: q.target_kode || null,
        detail: 'Jarak: ' + distKm.toFixed(1) + ' km (+' + pts + ' poin)'
      });

      showQuestionFeedback(
        isCorrect,
        'Jarak tebakan Anda: <strong>' + distKm.toFixed(1) + ' km</strong> (+' + pts + ' poin).<br>' + esc(q.fun_fact || '')
      );
    };
    m.on('click', state.mapClickHandler);
  }

  function handleOptionAnswer(q, selectedKode, clickedBtn) {
    if (state.phase !== 'PLAYING') return;
    state.phase = 'FEEDBACK';

    var isCorrect = selectedKode === q.answer_kode;
    var pts = isCorrect ? 1000 : 0;
    if (isCorrect) state.correctCount += 1;
    state.score += pts;

    var optionsEl = document.getElementById('quizOptionsContainer');
    if (optionsEl) {
      var btns = optionsEl.querySelectorAll('.quiz-option-btn');
      btns.forEach(function (b) {
        b.disabled = true;
        var k = b.getAttribute('data-kode');
        if (k === q.answer_kode) {
          b.classList.add('is-correct');
        } else if (b === clickedBtn && !isCorrect) {
          b.classList.add('is-wrong');
        }
      });
    }

    state.history.push({
      prompt: q.prompt,
      correct: isCorrect,
      points: pts,
      targetKode: q.target_kode || q.answer_kode || null,
      detail: isCorrect ? 'Benar (+1000 poin)' : 'Salah (0 poin)'
    });

    showQuestionFeedback(
      isCorrect,
      (isCorrect ? '<strong>Benar!</strong> (+1000 poin)' : '<strong>Kurang tepat.</strong>') +
      '<br>' + esc(q.fun_fact || '')
    );
  }

  function showQuestionFeedback(isCorrect, htmlMsg) {
    var scoreEl = document.getElementById('quizScoreText');
    var feedbackEl = document.getElementById('quizFeedbackBox');
    var nextBtn = document.getElementById('btnQuizNext');

    if (scoreEl) scoreEl.textContent = 'Skor: ' + state.score;
    if (feedbackEl) {
      feedbackEl.className = 'quiz-feedback-box ' + (isCorrect ? 'is-correct' : 'is-wrong');
      feedbackEl.innerHTML = htmlMsg;
      feedbackEl.style.display = 'block';
    }
    if (nextBtn) {
      nextBtn.textContent = state.currentIndex + 1 >= state.questions.length ? 'Lihat Hasil' : 'Soal Berikutnya →';
      nextBtn.style.display = 'inline-block';
    }
  }

  function nextQuestion() {
    if (state.currentIndex + 1 >= state.questions.length) {
      finishQuizSession();
    } else {
      state.currentIndex += 1;
      renderCurrentQuestion();
    }
  }

  function finishQuizSession() {
    state.phase = 'SUMMARY';
    clearQuizMapObjects();
    disableNoLabelBasemap();

    var hud = document.getElementById('quizHud');
    if (hud) hud.classList.remove('is-open');

    saveQuizStats(state.mode, state.score, state.correctCount, state.questions.length);

    var summaryModal = document.getElementById('quizSummaryModal');
    var summaryBody = document.getElementById('quizSummaryBody');
    if (summaryBody) {
      var listHtml = state.history.map(function (item, idx) {
        return '<li class="quiz-summary-item ' + (item.correct ? 'is-correct' : 'is-wrong') + '">' +
          '<span>' + (idx + 1) + '. ' + esc(item.prompt) + '</span>' +
          '<strong>' + esc(item.detail) + '</strong>' +
          '</li>';
      }).join('');

      summaryBody.innerHTML =
        '<div class="quiz-summary-score">Total Skor: <strong>' + state.score + '</strong> (' +
        state.correctCount + '/' + state.questions.length + ' benar)</div>' +
        '<ul class="quiz-summary-list">' + listHtml + '</ul>';
    }
    if (summaryModal) summaryModal.classList.add('is-open');
  }

  function initGeoQuiz() {
    var btnOpen = document.getElementById('btnGeoQuiz');
    var btnCloseLobby = document.getElementById('btnCloseQuizLobby');
    var btnStart = document.getElementById('btnStartQuiz');
    var btnNext = document.getElementById('btnQuizNext');
    var btnExit = document.getElementById('btnQuizExit');
    var btnCloseSummary = document.getElementById('btnCloseQuizSummary');

    if (btnOpen) btnOpen.addEventListener('click', openQuizLobby);
    if (btnCloseLobby) btnCloseLobby.addEventListener('click', closeQuizLobby);
    if (btnStart) btnStart.addEventListener('click', startQuizSession);
    if (btnNext) btnNext.addEventListener('click', nextQuestion);
    if (btnExit) btnExit.addEventListener('click', exitQuizMode);
    if (btnCloseSummary) btnCloseSummary.addEventListener('click', exitQuizMode);
  }

  if (typeof document !== 'undefined') {
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', initGeoQuiz);
    } else {
      initGeoQuiz();
    }
  }

  var api = {
    haversineKm: haversineKm,
    calculateMapPinScore: calculateMapPinScore,
    loadQuizStats: loadQuizStats,
    saveQuizStats: saveQuizStats,
    initGeoQuiz: initGeoQuiz
  };

  if (typeof module !== 'undefined' && module.exports) {
    module.exports = api;
  } else {
    root.GeoQuiz = api;
  }
})(typeof window !== 'undefined' ? window : global);
