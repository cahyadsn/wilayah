/*
BISMILLAAHIRRAHMAANIRRAHIIM - In the Name of Allah, Most Gracious, Most Merciful
================================================================================
filename : infographic_studio.js
purpose  : Client-side Exportable Region Fact-Card & Infographic Studio (P12)
create   : 2026-12-09
last edit: 2026-12-09 13:42:00
author   : cahya dsn
================================================================================
MIT License
copyright (c) 2017-2026 by cahya dsn; cahyadsn@gmail.com
================================================================================*/
(function (root) {
  'use strict';

  function escapeXml(str) {
    if (str === null || str === undefined) return '';
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function getDimensionsForRatio(ratio) {
    if (ratio === '16:9') return { width: 1920, height: 1080 };
    if (ratio === '9:16') return { width: 1080, height: 1920 };
    return { width: 1080, height: 1080 }; // default 1:1
  }

  function getThemePalette(theme) {
    if (theme === 'dark') {
      return {
        bg: '#0f172a',
        cardBg: '#1e293b',
        border: '#334155',
        text: '#f8fafc',
        muted: '#94a3b8',
        accent: '#38bdf8',
        polyFill: 'rgba(56, 189, 248, 0.25)',
        polyStroke: '#38bdf8',
        qrFg: '#f8fafc',
        qrBg: '#0f172a'
      };
    }
    if (theme === 'blueprint') {
      return {
        bg: '#0a2540',
        cardBg: '#103456',
        border: '#2563eb',
        text: '#e0f2fe',
        muted: '#93c5fd',
        accent: '#60a5fa',
        polyFill: 'rgba(96, 165, 250, 0.22)',
        polyStroke: '#93c5fd',
        qrFg: '#e0f2fe',
        qrBg: '#0a2540'
      };
    }
    return {
      bg: '#f8fafc',
      cardBg: '#ffffff',
      border: '#e2e8f0',
      text: '#0f172a',
      muted: '#64748b',
      accent: '#2563eb',
      polyFill: 'rgba(37, 99, 235, 0.18)',
      polyStroke: '#2563eb',
      qrFg: '#0f172a',
      qrBg: '#ffffff'
    };
  }

  function extractRings(geometry) {
    if (!geometry || !geometry.type || !geometry.coordinates) return [];
    if (geometry.type === 'Polygon') {
      return [geometry.coordinates];
    }
    if (geometry.type === 'MultiPolygon') {
      return geometry.coordinates;
    }
    return [];
  }

  function projectPolygonToSvgPaths(geometry, boxWidth, boxHeight, padding) {
    var w = Number(boxWidth) || 0;
    var h = Number(boxHeight) || 0;
    var p = Number(padding) || 0;
    if (w <= 0 || h <= 0) return [];

    var polygons = extractRings(geometry);
    if (!polygons.length) return [];

    var minLng = Infinity, maxLng = -Infinity;
    var minLat = Infinity, maxLat = -Infinity;
    var pointCount = 0;

    polygons.forEach(function (poly) {
      poly.forEach(function (ring) {
        ring.forEach(function (pt) {
          if (!Array.isArray(pt) || pt.length < 2) return;
          var lng = Number(pt[0]);
          var lat = Number(pt[1]);
          if (isNaN(lng) || isNaN(lat)) return;
          if (lng < minLng) minLng = lng;
          if (lng > maxLng) maxLng = lng;
          if (lat < minLat) minLat = lat;
          if (lat > maxLat) maxLat = lat;
          pointCount++;
        });
      });
    });

    if (pointCount === 0 || !isFinite(minLng)) return [];

    var midLat = (minLat + maxLat) / 2;
    var kx = Math.cos((midLat * Math.PI) / 180);
    if (kx <= 0.01) kx = 0.01;

    var dx = (maxLng - minLng) * kx;
    var dy = maxLat - minLat;

    var innerW = Math.max(1, w - 2 * p);
    var innerH = Math.max(1, h - 2 * p);

    if (dx === 0 && dy === 0) {
      // Single point fallback
      return ['M ' + (w / 2).toFixed(2) + ' ' + (h / 2).toFixed(2) + ' Z'];
    }

    var scale = Math.min(
      dx > 0 ? innerW / dx : innerH / dy,
      dy > 0 ? innerH / dy : innerW / dx
    );

    var renderedW = dx * scale;
    var renderedH = dy * scale;
    var offsetX = (w - renderedW) / 2;
    var offsetY = (h - renderedH) / 2;

    var paths = [];
    polygons.forEach(function (poly) {
      var dParts = [];
      poly.forEach(function (ring) {
        var cmds = [];
        ring.forEach(function (pt, idx) {
          var lng = Number(pt[0]);
          var lat = Number(pt[1]);
          if (isNaN(lng) || isNaN(lat)) return;
          var px = offsetX + (lng - minLng) * kx * scale;
          var py = offsetY + (maxLat - lat) * scale;
          cmds.push((idx === 0 ? 'M ' : 'L ') + px.toFixed(2) + ' ' + py.toFixed(2));
        });
        if (cmds.length) {
          cmds.push('Z');
          dParts.push(cmds.join(' '));
        }
      });
      if (dParts.length) {
        paths.push(dParts.join(' '));
      }
    });

    return paths;
  }

  // Lightweight deterministic QR-style matrix generator for deep-link visual badge
  function buildQrMatrixSvg(text, x, y, size, fg, bg) {
    var cells = 21;
    var cellSize = size / cells;
    var hash = 2166136261;
    var str = String(text || '');
    for (var i = 0; i < str.length; i++) {
      hash ^= str.charCodeAt(i);
      hash = Math.imul(hash, 16777619);
    }

    var rects = ['<rect x="' + x + '" y="' + y + '" width="' + size + '" height="' + size + '" fill="' + bg + '" rx="4"/>'];

    function drawFinder(fx, fy) {
      rects.push('<rect x="' + (x + fx * cellSize) + '" y="' + (y + fy * cellSize) + '" width="' + (7 * cellSize) + '" height="' + (7 * cellSize) + '" fill="' + fg + '"/>');
      rects.push('<rect x="' + (x + (fx + 1) * cellSize) + '" y="' + (y + (fy + 1) * cellSize) + '" width="' + (5 * cellSize) + '" height="' + (5 * cellSize) + '" fill="' + bg + '"/>');
      rects.push('<rect x="' + (x + (fx + 2) * cellSize) + '" y="' + (y + (fy + 2) * cellSize) + '" width="' + (3 * cellSize) + '" height="' + (3 * cellSize) + '" fill="' + fg + '"/>');
    }

    drawFinder(0, 0);
    drawFinder(cells - 7, 0);
    drawFinder(0, cells - 7);

    var seed = hash >>> 0;
    for (var r = 0; r < cells; r++) {
      for (var c = 0; c < cells; c++) {
        var inTopLeft = r < 8 && c < 8;
        var inTopRight = r < 8 && c >= cells - 8;
        var inBotLeft = r >= cells - 8 && c < 8;
        if (inTopLeft || inTopRight || inBotLeft) continue;
        seed = (Math.imul(seed, 1664525) + 1013904223) >>> 0;
        if ((seed & 1) === 1) {
          rects.push('<rect x="' + (x + c * cellSize).toFixed(2) + '" y="' + (y + r * cellSize).toFixed(2) + '" width="' + cellSize.toFixed(2) + '" height="' + cellSize.toFixed(2) + '" fill="' + fg + '"/>');
        }
      }
    }

    return rects.join('');
  }

  function buildInfographicSvg(regionData, options) {
    var data = regionData || {};
    var opts = options || {};
    var dims = getDimensionsForRatio(opts.ratio || '1:1');
    var W = dims.width;
    var H = dims.height;
    var pal = getThemePalette(opts.theme || 'light');

    var kode = escapeXml(data.kode || '—');
    var nama = escapeXml(data.nama || 'Wilayah Indonesia');
    var subtitle = escapeXml(opts.customNote || data.parentName || 'Republik Indonesia');

    var stats = [
      { label: 'LUAS WILAYAH', val: data.luas ? (data.luas + ' km²') : '—' },
      { label: 'PENDUDUK', val: data.penduduk ? String(data.penduduk) : '—' },
      { label: 'KEPADATAN', val: data.kepadatan ? (data.kepadatan + '/km²') : '—' },
      { label: 'ELEVASI', val: data.elv !== null && data.elv !== undefined ? (data.elv + ' m dpl') : '—' },
      { label: 'ZONA WAKTU', val: data.tzLabel || '—' }
    ];
    if (opts.showIslands !== false && data.pulau !== undefined) {
      stats.push({ label: 'JUMLAH PULAU', val: String(data.pulau) });
    }

    var pad = 56;
    var isVertical = (opts.ratio === '9:16');
    var polyBoxW = isVertical ? (W - pad * 2) : Math.round((W - pad * 2) * 0.46);
    var polyBoxH = isVertical ? 520 : (H - 360);
    var polyX = pad;
    var polyY = 210;

    var paths = projectPolygonToSvgPaths(data.geometry, polyBoxW, polyBoxH, 24);
    var polySvg = '';
    if (paths.length) {
      polySvg = '<g transform="translate(' + polyX + ',' + polyY + ')">' +
        '<rect x="0" y="0" width="' + polyBoxW + '" height="' + polyBoxH + '" rx="16" fill="' + pal.cardBg + '" stroke="' + pal.border + '" stroke-width="2"/>' +
        paths.map(function (d) {
          return '<path d="' + d + '" fill="' + pal.polyFill + '" stroke="' + pal.polyStroke + '" stroke-width="3" fill-rule="evenodd"/>';
        }).join('') +
        '</g>';
    } else {
      polySvg = '<g transform="translate(' + polyX + ',' + polyY + ')">' +
        '<rect x="0" y="0" width="' + polyBoxW + '" height="' + polyBoxH + '" rx="16" fill="' + pal.cardBg + '" stroke="' + pal.border + '" stroke-width="2"/>' +
        '<text x="' + (polyBoxW / 2) + '" y="' + (polyBoxH / 2) + '" text-anchor="middle" fill="' + pal.muted + '" font-size="22" font-family="system-ui, sans-serif">Poligon tidak tersedia</text>' +
        '</g>';
    }

    var statsX = isVertical ? pad : (pad + polyBoxW + 36);
    var statsY = isVertical ? (polyY + polyBoxH + 36) : polyY;
    var statsW = isVertical ? (W - pad * 2) : (W - statsX - pad);
    var rowH = 72;

    var statsSvg = stats.map(function (st, idx) {
      var ry = statsY + idx * (rowH + 14);
      return '<g transform="translate(' + statsX + ',' + ry + ')">' +
        '<rect x="0" y="0" width="' + statsW + '" height="' + rowH + '" rx="12" fill="' + pal.cardBg + '" stroke="' + pal.border + '" stroke-width="1.5"/>' +
        '<text x="20" y="28" fill="' + pal.muted + '" font-size="15" font-weight="600" font-family="system-ui, sans-serif">' + escapeXml(st.label) + '</text>' +
        '<text x="20" y="56" fill="' + pal.text + '" font-size="24" font-weight="700" font-family="system-ui, sans-serif">' + escapeXml(st.val) + '</text>' +
        '</g>';
    }).join('');

    var qrSvg = '';
    if (opts.showQr !== false) {
      var qrSize = 96;
      var qrUrl = 'https://wilayah.cahyadsn.com/apps/?kode=' + encodeURIComponent(data.kode || '');
      qrSvg = buildQrMatrixSvg(qrUrl, W - pad - qrSize, H - pad - qrSize + 8, qrSize, pal.qrFg, pal.qrBg);
    }

    var coordSvg = '';
    if (opts.showCoords !== false && data.lat && data.lng) {
      coordSvg = '<text x="' + pad + '" y="' + (H - pad - 34) + '" fill="' + pal.muted + '" font-size="18" font-family="system-ui, sans-serif">Koordinat: ' + escapeXml(data.lat + ', ' + data.lng) + '</text>';
    }

    var sourceSvg = '';
    if (opts.showSource !== false) {
      sourceSvg = '<text x="' + pad + '" y="' + (H - pad) + '" fill="' + pal.muted + '" font-size="16" font-family="system-ui, sans-serif">Sumber: Kepmendagri No. 300.2.2-2430 Tahun 2025 · wilayah.cahyadsn.com</text>';
    }

    return '<svg xmlns="http://www.w3.org/2000/svg" width="' + W + '" height="' + H + '" viewBox="0 0 ' + W + ' ' + H + '">' +
      '<rect x="0" y="0" width="' + W + '" height="' + H + '" fill="' + pal.bg + '"/>' +
      '<text x="' + pad + '" y="76" fill="' + pal.accent + '" font-size="22" font-weight="700" font-family="system-ui, sans-serif">KODE WILAYAH: ' + kode + '</text>' +
      '<text x="' + (W - pad) + '" y="76" text-anchor="end" fill="' + pal.muted + '" font-size="18" font-weight="600" font-family="system-ui, sans-serif">KEPMENDAGRI 2025</text>' +
      '<text x="' + pad + '" y="132" fill="' + pal.text + '" font-size="44" font-weight="800" font-family="system-ui, sans-serif">' + nama + '</text>' +
      '<text x="' + pad + '" y="172" fill="' + pal.muted + '" font-size="24" font-family="system-ui, sans-serif">' + subtitle + '</text>' +
      '<line x1="' + pad + '" y1="190" x2="' + (W - pad) + '" y2="190" stroke="' + pal.border + '" stroke-width="2"/>' +
      polySvg +
      statsSvg +
      coordSvg +
      sourceSvg +
      qrSvg +
      '</svg>';
  }

  function exportSvgFile(svgString, filename) {
    var blob = new Blob([svgString], { type: 'image/svg+xml;charset=utf-8' });
    var url = URL.createObjectURL(blob);
    var a = document.createElement('a');
    a.href = url;
    a.download = filename || 'wilayah-infografis.svg';
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    setTimeout(function () { URL.revokeObjectURL(url); }, 1000);
  }

  function exportSvgToPng(svgString, width, height, filename) {
    var svgBlob = new Blob([svgString], { type: 'image/svg+xml;charset=utf-8' });
    var url = URL.createObjectURL(svgBlob);
    var img = new Image();
    img.onload = function () {
      var canvas = document.createElement('canvas');
      canvas.width = width;
      canvas.height = height;
      var ctx = canvas.getContext('2d');
      ctx.drawImage(img, 0, 0, width, height);
      URL.revokeObjectURL(url);
      canvas.toBlob(function (pngBlob) {
        if (!pngBlob) return;
        var pngUrl = URL.createObjectURL(pngBlob);
        var a = document.createElement('a');
        a.href = pngUrl;
        a.download = filename || 'wilayah-infografis.png';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        setTimeout(function () { URL.revokeObjectURL(pngUrl); }, 1000);
      }, 'image/png');
    };
    img.onerror = function () {
      URL.revokeObjectURL(url);
    };
    img.src = url;
  }

  function collectActiveRegionData() {
    var kodeEl = document.getElementById('n_kode');
    var latEl = document.getElementById('n_lat');
    var lngEl = document.getElementById('n_lng');
    var kode = kodeEl ? kodeEl.textContent.trim() : '—';
    var lat = latEl ? latEl.textContent.trim() : '';
    var lng = lngEl ? lngEl.textContent.trim() : '';

    var provEl = document.getElementById('prov');
    var kabEl = document.getElementById('kab');
    var nama = 'Indonesia';
    var parentName = 'Republik Indonesia';
    if (kabEl && kabEl.value && kabEl.selectedIndex >= 0) {
      nama = kabEl.options[kabEl.selectedIndex].text;
      if (provEl && provEl.selectedIndex >= 0) parentName = provEl.options[provEl.selectedIndex].text;
    } else if (provEl && provEl.value && provEl.selectedIndex >= 0) {
      nama = provEl.options[provEl.selectedIndex].text;
    }

    var geometry = null;
    if (root.currentGeoJson && root.currentGeoJson.geometry) {
      geometry = root.currentGeoJson.geometry;
    }

    return {
      kode: kode,
      nama: nama,
      parentName: parentName,
      lat: lat !== '—' ? lat : '',
      lng: lng !== '—' ? lng : '',
      geometry: geometry
    };
  }

  function renderStudioPreview() {
    var previewEl = document.getElementById('infographicPreview');
    if (!previewEl) return;
    var ratioEl = document.getElementById('infographicRatio');
    var themeEl = document.getElementById('infographicTheme');
    var noteEl = document.getElementById('infographicCustomNote');
    var qrEl = document.getElementById('infographicShowQr');
    var coordsEl = document.getElementById('infographicShowCoords');
    var sourceEl = document.getElementById('infographicShowSource');

    var options = {
      ratio: ratioEl ? ratioEl.value : '1:1',
      theme: themeEl ? themeEl.value : 'light',
      customNote: noteEl ? noteEl.value : '',
      showQr: qrEl ? qrEl.checked : true,
      showCoords: coordsEl ? coordsEl.checked : true,
      showSource: sourceEl ? sourceEl.checked : true
    };

    var regionData = collectActiveRegionData();
    var svg = buildInfographicSvg(regionData, options);
    previewEl.innerHTML = svg;
    previewEl.setAttribute('data-current-svg', svg);
  }

  function openInfographicModal() {
    var modal = document.getElementById('infographicModal');
    if (!modal) return;
    modal.style.display = 'flex';
    renderStudioPreview();
  }

  function closeInfographicModal() {
    var modal = document.getElementById('infographicModal');
    if (modal) modal.style.display = 'none';
  }

  function initInfographicStudio() {
    var closeBtn = document.getElementById('closeInfographicModal');
    var backdrop = document.getElementById('infographicModalBackdrop');
    if (closeBtn) closeBtn.addEventListener('click', closeInfographicModal);
    if (backdrop) backdrop.addEventListener('click', closeInfographicModal);

    ['infographicRatio', 'infographicTheme', 'infographicCustomNote', 'infographicShowQr', 'infographicShowCoords', 'infographicShowSource'].forEach(function (id) {
      var el = document.getElementById(id);
      if (el) {
        el.addEventListener('change', renderStudioPreview);
        el.addEventListener('input', renderStudioPreview);
      }
    });

    var btnPng = document.getElementById('btnDownloadInfographicPng');
    if (btnPng) {
      btnPng.addEventListener('click', function () {
        var previewEl = document.getElementById('infographicPreview');
        var ratioEl = document.getElementById('infographicRatio');
        var svg = previewEl ? previewEl.getAttribute('data-current-svg') : '';
        if (!svg) return;
        var dims = getDimensionsForRatio(ratioEl ? ratioEl.value : '1:1');
        exportSvgToPng(svg, dims.width, dims.height, 'wilayah-infografis.png');
      });
    }

    var btnSvg = document.getElementById('btnDownloadInfographicSvg');
    if (btnSvg) {
      btnSvg.addEventListener('click', function () {
        var previewEl = document.getElementById('infographicPreview');
        var svg = previewEl ? previewEl.getAttribute('data-current-svg') : '';
        if (!svg) return;
        exportSvgFile(svg, 'wilayah-infografis.svg');
      });
    }
  }

  if (typeof module !== 'undefined' && module.exports) {
    module.exports = {
      escapeXml: escapeXml,
      getDimensionsForRatio: getDimensionsForRatio,
      getThemePalette: getThemePalette,
      projectPolygonToSvgPaths: projectPolygonToSvgPaths,
      buildInfographicSvg: buildInfographicSvg,
      exportSvgToPng: exportSvgToPng,
      exportSvgFile: exportSvgFile
    };
  }

  if (typeof window !== 'undefined') {
    window.InfographicStudio = {
      open: openInfographicModal,
      close: closeInfographicModal,
      render: renderStudioPreview,
      init: initInfographicStudio,
      buildInfographicSvg: buildInfographicSvg,
      projectPolygonToSvgPaths: projectPolygonToSvgPaths,
      escapeXml: escapeXml,
      getDimensionsForRatio: getDimensionsForRatio
    };
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', initInfographicStudio);
    } else {
      initInfographicStudio();
    }
  }
})(typeof window !== 'undefined' ? window : globalThis);
