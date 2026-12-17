<?php
/*
BISMILLAAHIRRAHMAANIRRAHIIM - In the Name of Allah, Most Gracious, Most Merciful
================================================================================
filename    : index.php
purpose     : main application page
create      : 150702
last edit: 2026-12-17 22:12:00
author  	: cahya dsn
demo site 	: https://wilayah.cahyadsn.com/apps
source code : https://github.com/cahyadsn/wilayah/apps
================================================================================
MIT License
copyright (c) 2015-2026 by cahya dsn; cahyadsn@gmail.com
================================================================================*/
require_once __DIR__ . '/inc/session.php';
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$raw_theme = $_SESSION['theme'] ?? $_GET['theme'] ?? 'light';
$theme = ($raw_theme === 'dark' || $raw_theme === 'light') ? $raw_theme : 'light';
$initial_kode = null;
if (!empty($_GET['kode']) && is_string($_GET['kode']) && preg_match('/^[0-9]+(\.[0-9]+)*$/', $_GET['kode']) && strlen($_GET['kode']) <= 13) {
    $initial_kode = $_GET['kode'];
}
$initial_pulau = null;
if (!empty($_GET['pulau']) && is_string($_GET['pulau']) && preg_match('/^[0-9]{2}\.[0-9]{2}\.[0-9]{5}$/', $_GET['pulau'])) {
    $initial_pulau = $_GET['pulau'];
}
$initial_compare = null;
if (!empty($_GET['compare']) && is_string($_GET['compare']) && preg_match('/^[0-9]{2}(\.[0-9]{2})?,[0-9]{2}(\.[0-9]{2})?$/', $_GET['compare'])) {
    $initial_compare = $_GET['compare'];
}
define("_AUTHOR","cahyadsn");
require_once 'inc/db.php';
require_once 'inc/geo_helpers.php';
$version=getenv('APP_VER') !== false ? getenv('APP_VER') : '3.2.0';
$safe_version = htmlspecialchars($version, ENT_QUOTES, 'UTF-8');
header('Expires: '.gmdate('D, d M Y H:i:s \G\M\T', time() - 3600));
header('Cache-Control: private, no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
  <meta name="viewport" content="width=device-width,initial-scale=1,user-scalable=no" />
  <title>Data Wilayah v<?php echo $safe_version;?></title>
  <meta name="description" content="Data wilayah administrasi Indonesia sesuai Kepmendagri No 300.2.2-2430 Tahun 2025" />
  <meta name="author" content="Cahya DSN" />
  <meta name="keywords" content="php, mysql, data, administrasi, wilayah, indonesia, kepmendagri,300.2.2-2430,2025, cahyadsn" />
  <link rel="icon" type="image/x-icon" href="img/favicon.ico" />

  <meta name="csrf-token" content="<?php echo get_csrf_token_html(); ?>"><?php if ($initial_kode): ?>
  <meta name="geo-kode" content="<?php echo htmlspecialchars($initial_kode, ENT_QUOTES, 'UTF-8'); ?>"><?php endif; ?><?php if ($initial_pulau): ?>
  <meta name="geo-pulau" content="<?php echo htmlspecialchars($initial_pulau, ENT_QUOTES, 'UTF-8'); ?>"><?php endif; ?><?php if ($initial_compare): ?>
  <meta name="geo-compare" content="<?php echo htmlspecialchars($initial_compare, ENT_QUOTES, 'UTF-8'); ?>"><?php endif; ?>

  <!-- Preconnect -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="preconnect" href="https://unpkg.com">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

  <!-- Leaflet -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
  <link rel="stylesheet" href="https://unpkg.com/leaflet-draw@0.4.13/dist/leaflet.draw.css" />

  <!-- Leaflet MarkerCluster (P5) -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css" />
  <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css" />

  <link rel="stylesheet" href="css/styles.min.css?v=<?php echo $safe_version;?>" />
</head>
<body class="theme-<?php echo $theme==='light'?'light':'dark'; ?>">

  <!-- ======== NAVBAR ======== -->
  <nav class="navbar">
    <div class="navbar-brand">Wilayah</div>
    <div class="navbar-meta">
      <span class="navbar-version">v<?php echo $safe_version;?></span>
      <span class="navbar-separator">|</span>
      <span class="navbar-copyright">
        copyright &copy; 2017<?php echo (date('Y')>2017?date('-Y'):'');?>
        by <a href="mailto:cahyadsn@gmail.com">cahya dsn</a>
        <span class="navbar-separator">|</span>
        <a href="https://github.com/cahyadsn/wilayah">source</a>
      </span>
    </div>
    <div class="navbar-actions" id="themeBar">
      <button
        class="devhub-btn"
        id="btnGeoQuiz"
        type="button"
        aria-label="Kuis Edukasi Geografi Nusantara (P13)"
        title="Kuis Nusantara"
      >
        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <circle cx="12" cy="12" r="10"></circle>
          <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
          <line x1="12" y1="17" x2="12.01" y2="17"></line>
        </svg>
        <span class="devhub-btn-text">Kuis</span>
      </button>
      <button
        class="devhub-btn"
        id="btnDevHub"
        type="button"
        aria-label="Developer Playground &amp; API Docs (P10)"
        title="Developer Playground &amp; API Docs"
      >
        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <polyline points="16 18 22 12 16 6"></polyline>
          <polyline points="8 6 2 12 8 18"></polyline>
        </svg>
        <span class="devhub-btn-text">API &amp; Dev</span>
      </button>
      <button
        class="share-btn"
        id="btnShareLink"
        type="button"
        aria-label="Bagikan tautan wilayah"
        title="Bagikan tautan wilayah"
      >
        <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <circle cx="18" cy="5" r="3"></circle>
          <circle cx="6" cy="12" r="3"></circle>
          <circle cx="18" cy="19" r="3"></circle>
          <line x1="8.59" y1="13.51" x2="15.42" y2="17.49"></line>
          <line x1="15.41" y1="6.51" x2="8.59" y2="10.49"></line>
        </svg>
        <span class="share-btn-text">Bagikan</span>
      </button>
      <button
        class="theme-toggle"
        id="themeToggle"
        type="button"
        aria-label="Toggle dark/light theme"
        title="Toggle dark/light theme"
      >
        <svg class="theme-icon-sun" viewBox="0 0 24 24" aria-hidden="true">
          <circle cx="12" cy="12" r="4"></circle>
          <path d="M12 2v2"></path>
          <path d="M12 20v2"></path>
          <path d="M4.93 4.93l1.41 1.41"></path>
          <path d="M17.66 17.66l1.41 1.41"></path>
          <path d="M2 12h2"></path>
          <path d="M20 12h2"></path>
          <path d="M4.93 19.07l1.41-1.41"></path>
          <path d="M17.66 6.34l1.41-1.41"></path>
        </svg>
        <svg class="theme-icon-moon" viewBox="0 0 24 24" aria-hidden="true">
          <path d="M21 12.79A9 9 0 1 1 11.21 3c0.5 0 0.79 0.57 0.47 0.96A7 7 0 0 0 20.04 12.3c0.39-0.32 0.96-0.03 0.96 0.49z"></path>
        </svg>
      </button>
    </div>
  </nav>

  <!-- ======== MAIN ======== -->
  <div class="app-wrapper">
    <div class="app-main">

      <div class="layout-grid">
        <div class="sidebar-panel">
          <div class="card">
            <div class="card-header">
              <div class="sidebar-header-row">
                <div>
                  <div class="card-title">
                    Data Wilayah Administrasi Indonesia
                    <small>Sesuai Kepmendagri No 300.2.2-2430 Tahun 2025</small>
                  </div>
                </div>
                <button type="button" class="sidebar-toggle" id="sidebarToggle" aria-label="Tutup panel selector" title="Tutup panel selector" aria-expanded="true">
                  <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M14.5 6.5L9 12l5.5 5.5"></path>
                  </svg>
                </button>
              </div>
            </div>

            <div class="card-body">
              <!-- Preload indicator -->
              <div id="preload" role="status" aria-live="polite">
                <div class="spinner"></div>
                <span>Loading...</span>
              </div>

              <!-- Global Search Autocomplete (P1) -->
              <div class="global-search-wrapper" id="globalSearchWrapper">
                <label for="globalSearchInput" class="global-search-label">Pencarian Cepat</label>
                <div class="global-search-input-group">
                  <span class="global-search-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2">
                      <circle cx="11" cy="11" r="8"></circle>
                      <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                  </span>
                  <input
                    type="text"
                    id="globalSearchInput"
                    class="global-search-input"
                    placeholder="Cari wilayah, kode, atau pulau..."
                    autocomplete="off"
                    spellcheck="false"
                    aria-label="Cari wilayah atau pulau"
                    aria-autocomplete="list"
                    aria-controls="globalSearchResults"
                    aria-expanded="false"
                  />
                  <button type="button" id="globalSearchClear" class="global-search-clear" aria-label="Hapus pencarian" title="Hapus pencarian" style="display:none;">&times;</button>
                  <span id="globalSearchSpinner" class="global-search-spinner" style="display:none;" aria-hidden="true"></span>
                </div>
                <div id="globalSearchResults" class="global-search-results" style="display:none;" role="listbox"></div>
              </div>

              <div class="global-search-divider"><span>atau pilih hierarki</span></div>

              <!-- Province -->
              <div class="form-row">
                <div class="form-group">
                  <label for="prop">Provinsi</label>
                  <select name="prop" id="prop" class="form-select" onchange="ajax(this.value)">
                    <option value="">Pilih Provinsi</option>
                    <?php echo getProvinceOptionsHTML($db, $tbl_wilayah, __DIR__ . '/cache/provinsi_cache.html'); ?>
                  </select>
                </div>
              </div>

              <div class="form-row">
                <div class="form-group" id="kab_box" style="display:none;">
                  <label for="kota">Kota / Kabupaten</label>
                  <select name="kota" id="kota" class="form-select" onchange="ajax(this.value)">
                    <option value="">Pilih Kota</option>
                  </select>
                </div>
              </div>

              <div class="form-row">
                <div class="form-group" id="kec_box" style="display:none;">
                  <label for="kec">Kecamatan</label>
                  <select name="kec" id="kec" class="form-select" onchange="ajax(this.value)">
                    <option value="">Pilih Kecamatan</option>
                  </select>
                </div>
              </div>

              <div class="form-row">
                <div class="form-group" id="kel_box" style="display:none;">
                  <label for="kel">Desa / Kelurahan</label>
                  <select name="kel" id="kel" class="form-select" onchange="geo(this.value)">
                    <option value="">Pilih Desa</option>
                  </select>
                </div>
              </div>


            </div>
          </div>
        </div>

        <div class="map-panel">
          <div id="map-canvas"></div>
          <div class="map-overlay-bar" id="infoStrip">
            <div class="map-overlay-item"><span class="map-overlay-label">Kode</span><span class="map-overlay-value" id="n_kode">—</span></div>
            <div class="map-overlay-item"><span class="map-overlay-label">Lat</span><span class="map-overlay-value" id="n_lat">—</span></div>
            <div class="map-overlay-item"><span class="map-overlay-label">Lng</span><span class="map-overlay-value" id="n_lng">—</span></div>
            <div class="map-overlay-item region-clock-item" id="regionClockItem" style="display:none;" title="Waktu lokal wilayah aktif">
              <span class="map-overlay-label" id="regionClockZone">WIB</span>
              <span class="map-overlay-value" id="regionClockTime">--:--:--</span>
              <span class="region-clock-diff" id="regionClockDiff"></span>
            </div>
            <button type="button" class="map-overlay-copy" id="btnCopyLocation" aria-label="Salin tautan wilayah ini" title="Salin tautan wilayah">
              <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path>
                <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>
              </svg>
            </button>
            <div class="map-overlay-export" id="exportDropdownWrapper">
              <button type="button" class="map-overlay-export-btn" id="btnExportMenu" aria-label="Unduh data wilayah" title="Unduh data spasial & profil" aria-haspopup="true" aria-expanded="false">
                <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                  <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                  <polyline points="7 10 12 15 17 10"></polyline>
                  <line x1="12" y1="15" x2="12" y2="3"></line>
                </svg>
                <span class="export-btn-text">Unduh</span>
              </button>
              <div class="export-dropdown-menu" id="exportDropdownMenu" role="menu" style="display:none;">
                <button type="button" class="export-dropdown-item" id="exportGeoJsonBtn" role="menuitem" data-format="geojson" data-target="boundary">
                  <span class="export-badge badge-geojson">GeoJSON</span>
                  <span class="export-item-title">Batas Poligon (.geojson)</span>
                </button>
                <button type="button" class="export-dropdown-item" id="exportKmlBtn" role="menuitem" data-format="kml" data-target="boundary">
                  <span class="export-badge badge-kml">KML</span>
                  <span class="export-item-title">Batas Wilayah (.kml)</span>
                </button>
                <button type="button" class="export-dropdown-item" id="exportCsvStatsBtn" role="menuitem" data-format="csv" data-target="stats">
                  <span class="export-badge badge-csv">CSV</span>
                  <span class="export-item-title">Profil Wilayah (.csv)</span>
                </button>
                <button type="button" class="export-dropdown-item" id="btnInfographic" role="menuitem">
                  <span class="export-badge badge-svg">SVG/PNG</span>
                  <span class="export-item-title">Buat Infografis (P12)</span>
                </button>
              </div>
            </div>
            <button type="button" class="map-overlay-compare-btn" id="btnOpenCompare" aria-label="Bandingkan wilayah" title="Bandingkan dua wilayah (P6)" aria-haspopup="dialog">
              <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <rect x="2" y="3" width="8" height="18" rx="1"></rect>
                <rect x="14" y="3" width="8" height="18" rx="1"></rect>
                <line x1="6" y1="8" x2="6" y2="8.01"></line>
                <line x1="18" y1="8" x2="18" y2="8.01"></line>
              </svg>
              <span class="compare-btn-text">Bandingkan</span>
            </button>
            <button type="button" class="map-overlay-topo-btn" id="btnOpenTopo" aria-label="Profil Topografi & Zona Waktu" title="Profil Topografi & Zona Waktu (P11)" aria-haspopup="dialog">
              <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M3 20h18L14 6l-4 7-3-4-4 11z"></path>
              </svg>
              <span class="topo-btn-text">Topografi</span>
            </button>
            <button type="button" class="map-overlay-timeline-btn" id="btnToggleTimeline" aria-label="Linimasa Historis Pemekaran Wilayah" title="Linimasa Historis Pemekaran Wilayah (P7)" aria-expanded="false">
              <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <circle cx="12" cy="12" r="10"></circle>
                <polyline points="12 6 12 12 16 14"></polyline>
              </svg>
              <span class="timeline-btn-text">Linimasa</span>
            </button>
            <button type="button" class="map-overlay-measure-btn" id="btnToggleMeasure" aria-label="Ukur Jarak & Radius Spasial" title="Ukur Jarak & Radius Spasial (P8)" aria-expanded="false">
              <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M2 12h20M7 8v8M12 10v4M17 8v8"></path>
              </svg>
              <span class="measure-btn-text">Ukur</span>
            </button>
            <button type="button" class="map-overlay-locate-btn" id="btnLocateUser" aria-label="Deteksi Lokasi GPS Saya" title="Deteksi Lokasi GPS Saya (P9)" aria-expanded="false">
              <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <circle cx="12" cy="12" r="7"></circle>
                <circle cx="12" cy="12" r="2"></circle>
                <line x1="12" y1="2" x2="12" y2="5"></line>
                <line x1="12" y1="19" x2="12" y2="22"></line>
                <line x1="2" y1="12" x2="5" y2="12"></line>
                <line x1="19" y1="12" x2="22" y2="12"></line>
              </svg>
              <span class="locate-btn-text">Lokasi Saya</span>
            </button>
          </div>

          <!-- Floating Timeline Control Bar (P7) -->
          <div class="timeline-floating-bar" id="timelineFloatingBar" role="region" aria-label="Linimasa Regulasi Wilayah Indonesia" style="display:none;">
            <div class="timeline-inner">
              <div class="timeline-header-bar">
                <div class="timeline-title-wrap">
                  <span class="timeline-badge">P7</span>
                  <span class="timeline-title">Linimasa Regulasi Wilayah</span>
                  <span class="timeline-year-tag" id="timelineCurrentYearTag">2025</span>
                </div>
                <div class="timeline-action-btns">
                  <button type="button" class="timeline-control-btn timeline-minimize-btn" id="btnCloseTimeline" aria-label="Tutup linimasa" title="Tutup linimasa">&times;</button>
                </div>
              </div>

              <!-- Controls row: Play/Pause, Slider with Ticks, Step prev/next -->
              <div class="timeline-controls-row">
                <button type="button" class="timeline-play-btn" id="btnTimelinePlay" aria-label="Putar linimasa" title="Mulai / Jeda Animasi Linimasa">
                  <svg class="icon-play" viewBox="0 0 24 24" width="13" height="13" fill="currentColor" aria-hidden="true">
                    <polygon points="5 3 19 12 5 21 5 3"></polygon>
                  </svg>
                  <svg class="icon-pause" viewBox="0 0 24 24" width="13" height="13" fill="currentColor" aria-hidden="true" style="display:none;">
                    <rect x="6" y="4" width="4" height="16"></rect>
                    <rect x="14" y="4" width="4" height="16"></rect>
                  </svg>
                </button>

                <div class="timeline-slider-track-wrap">
                  <input type="range" class="timeline-slider-input" id="timelineSlider" min="0" max="5" step="1" value="5" aria-label="Pilih tahun linimasa" />
                  <div class="timeline-ticks" id="timelineTicks">
                    <div class="timeline-tick" data-index="0" data-year="2016"><span class="tick-dot"></span><span class="tick-label">2016</span></div>
                    <div class="timeline-tick" data-index="1" data-year="2018"><span class="tick-dot"></span><span class="tick-label">2018</span></div>
                    <div class="timeline-tick" data-index="2" data-year="2020"><span class="tick-dot"></span><span class="tick-label">2020</span></div>
                    <div class="timeline-tick" data-index="3" data-year="2022"><span class="tick-dot"></span><span class="tick-label">2022</span></div>
                    <div class="timeline-tick" data-index="4" data-year="2023"><span class="tick-dot"></span><span class="tick-label">2023</span></div>
                    <div class="timeline-tick is-active" data-index="5" data-year="2025"><span class="tick-dot"></span><span class="tick-label">2025</span></div>
                  </div>
                </div>

                <div class="timeline-nav-btns">
                  <button type="button" class="timeline-nav-btn" id="btnTimelinePrev" aria-label="Tahun sebelumnya" title="Tahun sebelumnya">◀</button>
                  <button type="button" class="timeline-nav-btn" id="btnTimelineNext" aria-label="Tahun berikutnya" title="Tahun berikutnya">▶</button>
                </div>
              </div>

              <!-- Milestone Details Card -->
              <div class="timeline-milestone-box" id="timelineMilestoneBox">
                <div class="milestone-headline-row">
                  <div class="milestone-reg-title" id="timelineRegTitle">Kepmendagri No 300.2.2-2430 Tahun 2025</div>
                  <span class="milestone-status-pill" id="timelineStatusPill">Terkini</span>
                </div>
                <div class="milestone-desc-text" id="timelineDescText">
                  Pemutakhiran pulau rujukan BIG Gazeter 2024 dan penyesuaian batas administrasi terkini.
                </div>
                <div class="milestone-chips-row" id="timelineChipsRow">
                  <span class="milestone-chip" id="chipTimelineProv"><strong>38</strong> Prov</span>
                  <span class="milestone-chip" id="chipTimelineKab"><strong>514</strong> Kab/Kota</span>
                  <span class="milestone-chip" id="chipTimelineKec"><strong>7.285</strong> Kec</span>
                  <span class="milestone-chip" id="chipTimelineDesa"><strong>83.762</strong> Desa</span>
                  <span class="milestone-chip" id="chipTimelinePulau"><strong>17.380</strong> Pulau</span>
                </div>
                <!-- Papua DOB Highlight Callout (shown on year 2023) -->
                <div class="timeline-dob-callout" id="timelineDobCallout" style="display:none;">
                  <div class="dob-callout-header">
                    <span class="dob-sparkle">✨</span>
                    <strong>Pemekaran 4 Daerah Otonomi Baru (DOB) Tanah Papua</strong>
                  </div>
                  <div class="dob-callout-body">
                    Terbentuk 4 provinsi baru hasil pemekaran Papua &amp; Papua Barat:
                    <div class="dob-badges-list">
                      <span class="dob-province-badge" title="Ibukota: Merauke">Papua Selatan (93)</span>
                      <span class="dob-province-badge" title="Ibukota: Nabire">Papua Tengah (94)</span>
                      <span class="dob-province-badge" title="Ibukota: Wamena">Papua Pegunungan (95)</span>
                      <span class="dob-province-badge" title="Ibukota: Sorong">Papua Barat Daya (96)</span>
                    </div>
                  </div>
                  <div class="dob-callout-footer">
                    <button type="button" class="dob-zoom-action-btn" id="btnFocusDobPapua">
                      <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                      </svg>
                      Fokus Peta ke Papua
                    </button>
                    <a href="https://github.com/cahyadsn/wilayah_ref" target="_blank" rel="noopener noreferrer" class="dob-ref-link" id="timelineRefLink">
                      Rujukan Regulasi &rarr;
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Floating Measurement & Buffer Tool Bar (P8) -->
          <div class="measure-floating-bar" id="measureFloatingBar" role="region" aria-label="Pengukuran Jarak & Radius Maritim" style="display:none;">
            <div class="measure-inner">
              <div class="measure-header-bar">
                <div class="measure-title-wrap">
                  <span class="measure-badge">P8</span>
                  <span class="measure-title">Pengukuran &amp; Radius Spasial</span>
                </div>
                <div class="measure-action-btns">
                  <button type="button" class="measure-control-btn" id="btnCloseMeasure" aria-label="Tutup menu pengukuran" title="Tutup menu pengukuran">&times;</button>
                </div>
              </div>

              <!-- Mode Selection Row -->
              <div class="measure-mode-row">
                <button type="button" class="measure-mode-btn is-active" id="btnMeasureModeRuler" data-mode="ruler" title="Ukur jarak garis lurus / polyline antarpulau atau wilayah">
                  <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <line x1="2" y1="21" x2="22" y2="3"></line>
                    <line x1="5" y1="18" x2="8" y2="15"></line>
                    <line x1="9" y1="14" x2="12" y2="11"></line>
                    <line x1="13" y1="10" x2="16" y2="7"></line>
                    <line x1="17" y1="6" x2="20" y2="3"></line>
                  </svg>
                  <span>Garis / Jarak</span>
                </button>
                <button type="button" class="measure-mode-btn" id="btnMeasureModeBuffer" data-mode="buffer" title="Analisis radius lingkaran / deteksi pulau terdekat">
                  <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <circle cx="12" cy="12" r="9"></circle>
                    <circle cx="12" cy="12" r="3"></circle>
                  </svg>
                  <span>Radius / Buffer</span>
                </button>
                <button type="button" class="measure-mode-btn measure-reset-btn" id="btnMeasureClear" title="Hapus seluruh pengukuran dan reset peta">
                  <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <polyline points="3 6 5 6 21 6"></polyline>
                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                  </svg>
                  <span>Reset</span>
                </button>
              </div>

              <!-- Mode Ruler Controls -->
              <div class="measure-controls-ruler" id="measureControlsRuler">
                <div class="measure-unit-row">
                  <span class="measure-sublabel">Satuan:</span>
                  <div class="measure-unit-toggle" id="measureUnitToggle">
                    <button type="button" class="measure-unit-btn is-active" data-unit="km" id="btnUnitKm">Kilometer (km)</button>
                    <button type="button" class="measure-unit-btn" data-unit="nm" id="btnUnitNm">Mil Laut (NM)</button>
                  </div>
                </div>
                <div class="measure-hint-row" id="measureRulerHint">
                  Klik titik awal di peta, lalu klik titik berikutnya untuk mengukur jarak.
                </div>
                <div class="measure-stats-row" id="measureRulerStats" style="display:none;">
                  <div class="measure-stat-item">
                    <span class="measure-stat-label">Total Jarak:</span>
                    <span class="measure-stat-val" id="measureTotalDistance">0.00 km</span>
                  </div>
                  <div class="measure-stat-item">
                    <span class="measure-stat-label">Titik:</span>
                    <span class="measure-stat-val" id="measurePointsCount">0</span>
                  </div>
                  <div class="measure-stat-item" id="measureAzimuthItem" style="display:none;">
                    <span class="measure-stat-label">Arah/Azimuth:</span>
                    <span class="measure-stat-val" id="measureAzimuthVal">-</span>
                  </div>
                </div>
              </div>

              <!-- Mode Buffer Controls -->
              <div class="measure-controls-buffer" id="measureControlsBuffer" style="display:none;">
                <div class="measure-buffer-config-row">
                  <label for="measureRadiusSlider" class="measure-sublabel">Radius:</label>
                  <input type="range" class="measure-slider-input" id="measureRadiusSlider" min="1" max="200" step="1" value="25" aria-label="Radius analisis" />
                  <div class="measure-radius-display">
                    <input type="number" class="measure-number-input" id="measureRadiusInput" min="0.1" max="500" step="1" value="25" aria-label="Input radius km" />
                    <span class="measure-unit-label">km</span>
                  </div>
                </div>
                <div class="measure-hint-row" id="measureBufferHint">
                  Klik sembarang titik di perairan/daratan peta untuk memindai pulau dan wilayah di sekitarnya.
                </div>
              </div>

              <!-- Buffer Results Panel -->
              <div class="measure-results-panel" id="measureResultsPanel" style="display:none;">
                <div class="measure-results-header">
                  <div class="measure-results-title">
                    <span id="measureResultsCount">0</span> entitas terdeteksi dalam radius <span id="measureResultsRadiusTag">25 km</span>
                  </div>
                  <button type="button" class="measure-export-csv-btn" id="btnExportMeasureCsv" title="Unduh CSV hasil analisis buffer">
                    <svg viewBox="0 0 24 24" width="11" height="11" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                      <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                      <polyline points="7 10 12 15 17 10"></polyline>
                      <line x1="12" y1="15" x2="12" y2="3"></line>
                    </svg>
                    CSV
                  </button>
                </div>
                <div class="measure-results-list" id="measureResultsList"></div>
              </div>
            </div>
          </div>

          <!-- Floating GPS / User Location Card (P9) -->
          <div class="user-location-card" id="userLocationCard" role="region" aria-label="Informasi Wilayah Lokasi Saya" style="display:none;">
            <div class="user-location-inner">
              <div class="user-location-header">
                <div class="user-location-title-wrap">
                  <span class="user-location-badge">P9</span>
                  <span class="user-location-title">Wilayah di Sekitar Saya</span>
                  <span class="user-location-accuracy-tag" id="userLocationAccuracy">Akurasi &plusmn;-- m</span>
                </div>
                <div class="user-location-actions">
                  <button type="button" class="user-location-control-btn" id="btnCloseLocationCard" aria-label="Tutup kartu lokasi" title="Tutup kartu lokasi">&times;</button>
                </div>
              </div>

              <div class="user-location-body">
                <!-- Loading State -->
                <div class="user-location-loading" id="userLocationLoading" style="display:none;">
                  <span class="spinner" aria-hidden="true"></span>
                  <span>Mendeteksi koordinat GPS dan mengidentifikasi batas administrasi...</span>
                </div>

                <!-- Error Alert -->
                <div class="user-location-error" id="userLocationError" style="display:none;">
                  <span class="error-icon" aria-hidden="true">⚠️</span>
                  <span id="userLocationErrorMessage">Gagal mendeteksi lokasi.</span>
                </div>

                <!-- Content Details -->
                <div class="user-location-content" id="userLocationContent">
                  <div class="user-location-hierarchy">
                    <div class="location-crumb-item" id="crumbProv">
                      <span class="crumb-label">Provinsi:</span>
                      <strong class="crumb-val" id="userLocProv">-</strong>
                      <span class="crumb-code" id="userLocProvCode"></span>
                    </div>
                    <div class="location-crumb-item" id="crumbKab">
                      <span class="crumb-label">Kab / Kota:</span>
                      <strong class="crumb-val" id="userLocKab">-</strong>
                      <span class="crumb-code" id="userLocKabCode"></span>
                    </div>
                    <div class="location-crumb-item" id="crumbKec" style="display:none;">
                      <span class="crumb-label">Kecamatan:</span>
                      <strong class="crumb-val" id="userLocKec">-</strong>
                      <span class="crumb-code" id="userLocKecCode"></span>
                    </div>
                    <div class="location-crumb-item" id="crumbDesa" style="display:none;">
                      <span class="crumb-label">Desa / Kel:</span>
                      <strong class="crumb-val" id="userLocDesa">-</strong>
                      <span class="crumb-code" id="userLocDesaCode"></span>
                    </div>
                  </div>

                  <div class="user-location-coords-row">
                    <span class="coords-label">Koordinat:</span>
                    <code class="coords-val" id="userLocCoords">0.000000, 0.000000</code>
                    <button type="button" class="user-loc-copy-btn" id="btnCopyLocInfo" title="Salin info wilayah &amp; koordinat">
                      <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                        <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                      </svg>
                      Salin
                    </button>
                  </div>

                  <!-- Nearest Islands Section -->
                  <div class="user-location-islands" id="userLocationIslandsSection">
                    <div class="islands-section-title">Pulau Terdekat di Sekitar Anda:</div>
                    <div class="nearest-islands-list" id="nearestIslandsList"></div>
                  </div>

                  <!-- Action Buttons -->
                  <div class="user-location-footer-actions">
                    <button type="button" class="btn-sync-dropdown" id="btnSyncDropdown">
                      <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <polyline points="9 11 12 14 22 4"></polyline>
                        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                      </svg>
                      Pilih Wilayah Ini di Dropdown
                    </button>
                    <button type="button" class="btn-re-locate" id="btnReLocate" title="Pindai ulang posisi GPS">
                      <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <polyline points="23 4 23 10 17 10"></polyline>
                        <polyline points="1 20 1 14 7 14"></polyline>
                        <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path>
                      </svg>
                      Pindai Ulang
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
          </div>
        </div>

        <div class="island-panel" id="islandPanel">
          <div class="card">
            <div class="card-header">
              <div class="island-header-row">
                <div>
                  <div class="card-title">
                    Daftar Pulau
                    <small id="islandCount">0 pulau</small>
                  </div>
                </div>
                                <button type="button" class="island-export-btn" id="btnExportIslands" aria-label="Unduh daftar pulau CSV" title="Unduh daftar pulau CSV">
                  <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                    <polyline points="7 10 12 15 17 10"></polyline>
                    <line x1="12" y1="15" x2="12" y2="3"></line>
                  </svg>
                  <span>CSV Pulau</span>
                </button>
                <button type="button" class="island-toggle" id="islandToggle" aria-label="Tutup panel pulau" title="Tutup panel pulau" aria-expanded="true">
                  <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M9.5 6.5L15 12l-5.5 5.5"></path>
                  </svg>
                </button>
              </div>
            </div>

            <div class="card-body">
              <div class="island-location-badge" id="islandLocationBadge">
                <span class="island-loc-icon" aria-hidden="true">🏝️</span>
                <span class="island-loc-text" id="islandLocationName">Pilih Provinsi / Kab / Kota</span>
              </div>

              <!-- Cluster Toggle (P5) -->
              <div class="island-cluster-toggle" id="islandClusterToggleWrapper" style="display:none;">
                <label class="switch" for="toggleShowAllIslands">
                  <input type="checkbox" id="toggleShowAllIslands" aria-label="Sebarkan seluruh pulau di peta" />
                  <span class="slider round"></span>
                </label>
                <span class="toggle-label" id="islandClusterToggleLabel">Sebarkan di peta</span>
              </div>

              <div class="island-search-wrapper" id="islandSearchWrapper" style="display:none;">
                <input type="text" id="islandSearch" class="island-search-input" placeholder="Cari nama atau kode pulau..." aria-label="Cari pulau" oninput="filterIslands(this.value)" />
              </div>

              <div class="island-list-wrapper">
                <div class="island-empty-state" id="islandEmptyState">
                  Pilih provinsi atau kabupaten/kota untuk melihat daftar pulau
                </div>
                <div class="island-list" id="islandList" style="display:none;" role="list"></div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Footer -->
      <div class="app-footer">
        Wilayah v<?php echo $safe_version;?> copyright &copy; 2017<?php echo (date('Y')>2017?date('-Y'):'');?>
        by <a href="mailto:cahyadsn@gmail.com">cahya dsn</a> &mdash;
        source: <a href="https://github.com/cahyadsn/wilayah">github.com/cahyadsn/wilayah</a>
      </div>

    </div>
  </div>

  <!-- ======== SCRIPTS ======== -->
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
    integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
  <script src="https://unpkg.com/leaflet-draw@0.4.13/dist/leaflet.draw.js" defer></script>
  <!-- Leaflet MarkerCluster (P5) -->
  <script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js" defer></script>
  <script src="js/ajax.js" defer></script>
  <script src="inc/geo_js.php?v=<?php echo $safe_version;?>" defer></script>
  <script src="js/wilayah.min.js?v=<?php echo $safe_version;?>" defer></script>
  <script src="js/api_generator.js?v=<?php echo $safe_version;?>" defer></script>

  <!-- ======== COMPARE MODAL (P6) ======== -->
  <div class="compare-modal-backdrop" id="compareModal" role="dialog" aria-modal="true" aria-labelledby="compareModalTitle" style="display:none;">
    <div class="compare-modal-dialog">
      <div class="compare-modal-header">
        <div class="compare-modal-title-group">
          <span class="compare-modal-badge">P6</span>
          <h2 class="compare-modal-title" id="compareModalTitle">Perbandingan Wilayah Multidimensi</h2>
        </div>
        <button type="button" class="compare-modal-close" id="btnCompareClose" aria-label="Tutup dialog perbandingan">&times;</button>
      </div>

      <div class="compare-modal-body">
        <!-- Level Tabs -->
        <div class="compare-level-tabs" role="tablist">
          <button type="button" class="compare-level-tab is-active" id="tabCompareProv" data-level="provinsi" role="tab" aria-selected="true">
            Antar Provinsi
          </button>
          <button type="button" class="compare-level-tab" id="tabCompareKab" data-level="kabkota" role="tab" aria-selected="false">
            Antar Kabupaten / Kota
          </button>
        </div>

        <!-- Selector Row -->
        <div class="compare-selector-bar">
          <div class="compare-select-col">
            <label for="compareSelect1" class="compare-select-label">
              <span class="compare-legend-dot dot-entity1" aria-hidden="true"></span>
              Wilayah 1 (Biru)
            </label>
            <select id="compareSelect1" class="compare-select">
              <option value="">Pilih Wilayah 1...</option>
            </select>
          </div>

          <div class="compare-vs-badge" aria-hidden="true">VS</div>

          <div class="compare-select-col">
            <label for="compareSelect2" class="compare-select-label">
              <span class="compare-legend-dot dot-entity2" aria-hidden="true"></span>
              Wilayah 2 (Jingga)
            </label>
            <select id="compareSelect2" class="compare-select">
              <option value="">Pilih Wilayah 2...</option>
            </select>
          </div>

          <div class="compare-action-col">
            <button type="button" id="btnRunCompare" class="compare-run-btn" disabled>
              <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <circle cx="11" cy="11" r="8"></circle>
                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
              </svg>
              <span>Bandingkan</span>
            </button>
          </div>
        </div>

        <!-- Spinner & Loading State -->
        <div id="compareSpinner" class="compare-spinner-wrapper" style="display:none;" role="status" aria-live="polite">
          <div class="spinner"></div>
          <span>Memuat data perbandingan wilayah...</span>
        </div>

        <!-- Error State -->
        <div id="compareError" class="compare-error-alert" style="display:none;" role="alert"></div>

        <!-- Comparison Results Area -->
        <div id="compareResults" class="compare-results" style="display:none;"></div>

        <!-- Empty State -->
        <div id="compareEmptyState" class="compare-empty-state">
          <div class="compare-empty-icon">📊</div>
          <h3>Pilih Dua Wilayah untuk Memulai Komparasi</h3>
          <p>Bandingkan profil demografi, luas wilayah, kepadatan penduduk, rasio jenis kelamin, dan beban administratif secara komparatif berdampingan.</p>
        </div>
      </div>
    </div>
  </div>

  <!-- ======== DEVELOPER HUB / API SANDBOX MODAL (P10) ======== -->
  <div class="devhub-modal-backdrop" id="devHubModal" role="dialog" aria-modal="true" aria-labelledby="devHubModalTitle" style="display:none;">
    <div class="devhub-modal-dialog">
      <div class="devhub-modal-header">
        <div class="devhub-modal-title-group">
          <span class="devhub-modal-badge">P10</span>
          <h2 class="devhub-modal-title" id="devHubModalTitle">Developer Playground, API Sandbox &amp; Scaffolder</h2>
        </div>
        <button type="button" class="devhub-modal-close" id="btnDevHubClose" aria-label="Tutup dialog Developer Hub">&times;</button>
      </div>

      <!-- Tab Navigation -->
      <div class="devhub-tab-nav" role="tablist">
        <button type="button" class="devhub-tab-btn is-active" id="tabDevSandbox" data-tab="sandbox" role="tab" aria-selected="true">
          <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
          API Explorer &amp; Sandbox
        </button>
        <button type="button" class="devhub-tab-btn" id="tabDevCode" data-tab="code" role="tab" aria-selected="false">
          <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="16 18 22 12 16 6"></polyline><polyline points="8 6 2 12 8 18"></polyline></svg>
          Code Generator
        </button>
        <button type="button" class="devhub-tab-btn" id="tabDevScaffolder" data-tab="scaffolder" role="tab" aria-selected="false">
          <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><line x1="3" y1="9" x2="21" y2="9"></line><line x1="9" y1="21" x2="9" y2="9"></line></svg>
          Dropdown Scaffolder
        </button>
      </div>

      <div class="devhub-modal-body">
        <!-- PANE 1: API Explorer & Sandbox -->
        <div class="devhub-pane" id="devPaneSandbox" style="display:block;">
          <div class="sandbox-control-card">
            <div class="sandbox-row">
              <div class="sandbox-col-main">
                <label for="sandboxEndpointSelect" class="sandbox-label">Pilih Endpoint API:</label>
                <select id="sandboxEndpointSelect" class="devhub-select">
                  <option value="geo_search">geo_search.php - Pencarian Autocomplete Instan</option>
                  <option value="geo_ajax">geo_ajax.php - Hierarki &amp; Poligon Wilayah</option>
                  <option value="geo_export">geo_export.php - Ekspor Spasial GeoJSON/KML/CSV</option>
                  <option value="geo_thematic">geo_thematic.php - Peta Tematik Choropleth</option>
                  <option value="geo_compare">geo_compare.php - Komparasi Multidimensi</option>
                  <option value="geo_timeline">geo_timeline.php - Linimasa Regulasi Historis</option>
                  <option value="geo_proximity">geo_proximity.php - Analisis Radius &amp; Jarak</option>
                  <option value="geo_locate">geo_locate.php - Deteksi GPS &amp; Pulau Terdekat</option>
                </select>
              </div>
              <div class="sandbox-col-action">
                <button type="button" class="devhub-primary-btn" id="btnExecuteSandbox">
                  <svg viewBox="0 0 24 24" width="13" height="13" fill="currentColor" aria-hidden="true"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>
                  Jalankan Kueri
                </button>
              </div>
            </div>

            <!-- Parameters Grid -->
            <div class="sandbox-params-box">
              <div class="sandbox-sublabel">Parameter Kueri (Query Parameters):</div>
              <div class="sandbox-params-grid" id="sandboxParamsGrid">
                <div class="sandbox-input-col">
                  <label class="sandbox-param-label">q</label>
                  <input type="text" class="sandbox-input" data-param-key="q" value="bandung" />
                </div>
                <div class="sandbox-input-col">
                  <label class="sandbox-param-label">limit</label>
                  <input type="text" class="sandbox-input" data-param-key="limit" value="10" />
                </div>
              </div>
            </div>

            <!-- Request URL Preview -->
            <div class="sandbox-url-preview">
              <span class="sandbox-method-badge">GET</span>
              <code class="sandbox-url-text" id="sandboxRequestUrl">...</code>
            </div>
          </div>

          <!-- Response Inspector -->
          <div class="sandbox-response-card">
            <div class="sandbox-response-header">
              <div class="sandbox-response-status">
                <span class="status-pill status-ready" id="sandboxStatusPill">Siap</span>
                <span class="time-pill" id="sandboxTimePill">-</span>
              </div>
              <span class="response-note">Respons Langsung JSON (Live Response Inspector)</span>
            </div>
            <pre class="code-pre" id="sandboxResponseOutput">Klik "Jalankan Kueri" untuk menguji pemanggilan API secara langsung...</pre>
          </div>
        </div>

        <!-- PANE 2: Multi-Language Code Generator -->
        <div class="devhub-pane" id="devPaneCode" style="display:none;">
          <div class="code-gen-card">
            <div class="code-gen-header-row">
              <div class="code-gen-picker">
                <label for="devSnippetEndpoint" class="sandbox-label">Pilih Endpoint:</label>
                <select id="devSnippetEndpoint" class="devhub-select">
                  <option value="geo_search">geo_search.php - Autocomplete Search</option>
                  <option value="geo_ajax">geo_ajax.php - Hierarki &amp; Polygon</option>
                  <option value="geo_export">geo_export.php - Export Spasial</option>
                  <option value="geo_thematic">geo_thematic.php - Thematic GeoJSON</option>
                  <option value="geo_compare">geo_compare.php - Region Comparison</option>
                  <option value="geo_timeline">geo_timeline.php - Timeline Overview</option>
                  <option value="geo_proximity">geo_proximity.php - Spatial Buffer</option>
                  <option value="geo_locate">geo_locate.php - GPS Geolocation</option>
                </select>
              </div>

              <!-- Language Selector -->
              <div class="dev-lang-tabs" role="tablist">
                <button type="button" class="dev-lang-btn is-active" data-lang="curl">cURL</button>
                <button type="button" class="dev-lang-btn" data-lang="javascript">JavaScript</button>
                <button type="button" class="dev-lang-btn" data-lang="php">PHP</button>
                <button type="button" class="dev-lang-btn" data-lang="python">Python</button>
                <button type="button" class="dev-lang-btn" data-lang="dart">Dart / Flutter</button>
              </div>
            </div>

            <!-- Snippet Code Block with Copy Button -->
            <div class="code-block-wrapper">
              <div class="code-block-header">
                <span class="code-block-lang-label">Cuplikan Kode Siap Pakai</span>
                <button type="button" class="code-copy-btn" id="btnCopySnippet">
                  <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
                  Salin Kode
                </button>
              </div>
              <pre class="code-pre code-snippet-pre" id="devSnippetOutput"></pre>
            </div>
          </div>
        </div>

        <!-- PANE 3: Dropdown Scaffolder -->
        <div class="devhub-pane" id="devPaneScaffolder" style="display:none;">
          <div class="scaffolder-card">
            <div class="scaffolder-config-bar">
              <div class="scaffolder-col">
                <label for="scaffolderDepth" class="sandbox-label">Kedalaman Tingkat:</label>
                <select id="scaffolderDepth" class="devhub-select">
                  <option value="2">2 Tingkat (Provinsi &rarr; Kab/Kota)</option>
                  <option value="3">3 Tingkat (Provinsi &rarr; Kab/Kota &rarr; Kecamatan)</option>
                  <option value="4" selected>4 Tingkat (Lengkap s/d Kelurahan/Desa)</option>
                </select>
              </div>
              <div class="scaffolder-col">
                <label for="scaffolderCss" class="sandbox-label">Tema / Desain CSS:</label>
                <select id="scaffolderCss" class="devhub-select">
                  <option value="minimal" selected>Standar Minimalis (Zero-Dependency)</option>
                  <option value="bootstrap">Bootstrap 5 Form-Select</option>
                  <option value="tailwind">Tailwind CSS Utility Classes</option>
                </select>
              </div>
            </div>

            <!-- Live Sandbox Preview -->
            <div class="scaffolder-live-section">
              <div class="scaffolder-preview-heading">Pratinjau Interaktif Langsung (Live Sandbox Preview):</div>
              <div class="scaffolder-interactive-sandbox" id="scaffolderInteractiveSandbox">
                <div class="sandbox-interactive-grid">
                  <div class="sandbox-input-col">
                    <label class="sandbox-param-label">Provinsi</label>
                    <select id="sandbox_sel_prov" class="devhub-select">
                      <option value="">-- Pilih Provinsi --</option>
                      <option value="31">DKI JAKARTA</option>
                      <option value="32" selected>JAWA BARAT</option>
                      <option value="33">JAWA TENGAH</option>
                      <option value="35">JAWA TIMUR</option>
                    </select>
                  </div>
                  <div class="sandbox-input-col">
                    <label class="sandbox-param-label">Kabupaten / Kota</label>
                    <select id="sandbox_sel_kab" class="devhub-select">
                      <option value="">-- Pilih Kota/Kabupaten --</option>
                      <option value="32.04">KABUPATEN BANDUNG</option>
                      <option value="32.73" selected>KOTA BANDUNG</option>
                    </select>
                  </div>
                  <div class="sandbox-input-col">
                    <label class="sandbox-param-label">Kecamatan</label>
                    <select id="sandbox_sel_kec" class="devhub-select">
                      <option value="">-- Pilih Kecamatan --</option>
                      <option value="32.73.01" selected>SUKASARI</option>
                    </select>
                  </div>
                  <div class="sandbox-input-col">
                    <label class="sandbox-param-label">Kelurahan / Desa</label>
                    <select id="sandbox_sel_desa" class="devhub-select">
                      <option value="">-- Pilih Kelurahan/Desa --</option>
                      <option value="32.73.01.1001" selected>GEGERKALONG</option>
                    </select>
                  </div>
                </div>
              </div>
            </div>

            <!-- Embed Code Output -->
            <div class="code-block-wrapper">
              <div class="code-block-header">
                <span class="code-block-lang-label">Kode Mandiri (Salin &amp; Tempel ke Proyek Anda)</span>
                <button type="button" class="code-copy-btn" id="btnCopyScaffolderCode">
                  <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
                  Salin Kode HTML+JS
                </button>
              </div>
              <pre class="code-pre code-snippet-pre" id="scaffolderCodeOutput"></pre>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Topographic & Timezone Explorer Modal (P11) -->
  <div id="topoModal" class="topo-modal" role="dialog" aria-modal="true" aria-labelledby="topoModalTitle" style="display:none;">
    <div class="topo-modal-backdrop" id="topoModalBackdrop"></div>
    <div class="topo-modal-dialog">
      <div class="topo-modal-header">
        <div>
          <h3 id="topoModalTitle" class="topo-modal-title">Profil Topografi &amp; Zona Waktu</h3>
          <p id="topoScopeLabel" class="topo-modal-subtitle">Cakupan: Nasional (Indonesia)</p>
        </div>
        <button type="button" class="topo-modal-close" id="closeTopoModal" aria-label="Tutup modal">×</button>
      </div>
      <div class="topo-modal-body">
        <div class="topo-summary-grid" id="topoSummaryGrid">
          <div class="topo-stat-card">
            <span class="topo-stat-label">Rata-rata Elevasi</span>
            <strong class="topo-stat-val" id="topoAvgElv">—</strong>
          </div>
          <div class="topo-stat-card">
            <span class="topo-stat-label">Tertinggi</span>
            <strong class="topo-stat-val" id="topoMaxElv">—</strong>
          </div>
          <div class="topo-stat-card">
            <span class="topo-stat-label">Terendah</span>
            <strong class="topo-stat-val" id="topoMinElv">—</strong>
          </div>
        </div>

        <div class="topo-dist-section">
          <h4 class="topo-section-title">Distribusi Kelas Elevasi (m dpl)</h4>
          <div class="topo-dist-chart" id="topoDistributionChart"></div>
        </div>

        <div class="topo-tabs" role="tablist">
          <button type="button" class="topo-tab is-active" data-topo-tab="highest" role="tab" aria-selected="true">Top 10 Tertinggi</button>
          <button type="button" class="topo-tab" data-topo-tab="lowest" role="tab" aria-selected="false">Top 10 Terendah</button>
          <button type="button" class="topo-tab" data-topo-tab="timezone" role="tab" aria-selected="false">Konverter Zona Waktu</button>
        </div>

        <div class="topo-tab-panel is-active" id="topoPanelHighest">
          <ul class="topo-rank-list" id="topoListHighest"></ul>
        </div>
        <div class="topo-tab-panel" id="topoPanelLowest" style="display:none;">
          <ul class="topo-rank-list" id="topoListLowest"></ul>
        </div>
        <div class="topo-tab-panel" id="topoPanelTimezone" style="display:none;">
          <div class="topo-tz-grid" id="topoTimezoneGrid"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Infographic Studio Modal (P12) -->
  <div id="infographicModal" class="infographic-modal" role="dialog" aria-modal="true" aria-labelledby="infographicModalTitle" style="display:none;">
    <div class="infographic-modal-backdrop" id="infographicModalBackdrop"></div>
    <div class="infographic-modal-dialog">
      <div class="infographic-modal-header">
        <div>
          <h3 id="infographicModalTitle" class="infographic-modal-title">Studio Kartu Infografis Wilayah</h3>
          <p class="infographic-modal-subtitle">Ekspor kartu fakta wilayah beresolusi tinggi (PNG / SVG)</p>
        </div>
        <button type="button" class="infographic-modal-close" id="closeInfographicModal" aria-label="Tutup studio">×</button>
      </div>
      <div class="infographic-studio-layout">
        <div class="infographic-controls">
          <div class="infographic-field">
            <label for="infographicRatio">Rasio Kanvas</label>
            <select id="infographicRatio">
              <option value="1:1">1:1 Persegi (1080×1080)</option>
              <option value="16:9">16:9 Presentasi (1920×1080)</option>
              <option value="9:16">9:16 Story (1080×1920)</option>
            </select>
          </div>
          <div class="infographic-field">
            <label for="infographicTheme">Tema Kartu</label>
            <select id="infographicTheme">
              <option value="light">Modern Terang</option>
              <option value="dark">Mode Gelap</option>
              <option value="blueprint">Kartografi Blueprint</option>
            </select>
          </div>
          <div class="infographic-field">
            <label for="infographicCustomNote">Subjudul / Catatan Kustom</label>
            <input type="text" id="infographicCustomNote" placeholder="Opsional (mis. Profil Daerah 2025)" maxlength="80">
          </div>
          <div class="infographic-toggles">
            <label><input type="checkbox" id="infographicShowQr" checked> Tampilkan QR Code</label>
            <label><input type="checkbox" id="infographicShowCoords" checked> Tampilkan Koordinat</label>
            <label><input type="checkbox" id="infographicShowSource" checked> Tampilkan Catatan Sumber</label>
          </div>
          <div class="infographic-actions">
            <button type="button" class="infographic-btn-primary" id="btnDownloadInfographicPng">Unduh PNG (Hi-Res)</button>
            <button type="button" class="infographic-btn-secondary" id="btnDownloadInfographicSvg">Unduh SVG (Vektor)</button>
          </div>
        </div>
        <div class="infographic-preview-wrap">
          <div id="infographicPreview" class="infographic-preview"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Nusantara GeoQuiz Lobby Modal (P13) -->
  <div id="quizLobbyModal" class="quiz-modal" role="dialog" aria-modal="true" aria-labelledby="quizLobbyTitle">
    <div class="quiz-modal-card">
      <div class="quiz-modal-header">
        <h3 id="quizLobbyTitle">Kuis Edukasi Geografi Nusantara</h3>
        <button type="button" class="quiz-close-btn" id="btnCloseQuizLobby" aria-label="Tutup">&times;</button>
      </div>
      <div class="quiz-modal-body">
        <div id="quizLobbyStats" class="quiz-lobby-stats"></div>
        <div class="quiz-form-group">
          <label for="quizModeSelect">Mode Permainan</label>
          <select id="quizModeSelect" class="devhub-select">
            <option value="map_pin">Tunjuk Lokasi di Peta Buta (Map Pin)</option>
            <option value="silhouette">Tebak Siluet Batas Wilayah</option>
            <option value="stat_duel">Duel Statistik (Luas / Penduduk / Elevasi)</option>
            <option value="code_rule">Kuis Kodefikasi Kepmendagri 2025</option>
          </select>
        </div>
        <div class="quiz-form-group">
          <label for="quizRegionSelect">Cakupan Wilayah</label>
          <select id="quizRegionSelect" class="devhub-select">
            <option value="all">Seluruh Indonesia</option>
            <option value="1">Sumatra (1x)</option>
            <option value="3">Jawa (3x)</option>
            <option value="5">Bali &amp; Nusa Tenggara (5x)</option>
            <option value="6">Kalimantan (6x)</option>
            <option value="7">Sulawesi (7x)</option>
            <option value="8">Maluku (8x)</option>
            <option value="9">Papua (9x)</option>
          </select>
        </div>
        <div class="quiz-form-group">
          <label for="quizCountSelect">Jumlah Soal</label>
          <select id="quizCountSelect" class="devhub-select">
            <option value="5">5 Soal</option>
            <option value="10" selected>10 Soal</option>
            <option value="15">15 Soal</option>
          </select>
        </div>
        <button type="button" id="btnStartQuiz" class="quiz-primary-btn">Mulai Kuis</button>
      </div>
    </div>
  </div>

  <!-- Nusantara GeoQuiz Floating HUD (P13) -->
  <div id="quizHud" class="quiz-hud" role="region" aria-label="Panel Kuis Aktif">
    <div class="quiz-hud-top">
      <span id="quizProgressText" class="quiz-progress">Soal 1 / 10</span>
      <span id="quizScoreText" class="quiz-score">Skor: 0</span>
      <button type="button" id="btnQuizExit" class="quiz-exit-btn">Keluar</button>
    </div>
    <div id="quizPromptText" class="quiz-prompt">Memuat soal...</div>
    <div id="quizOptionsContainer" class="quiz-options"></div>
    <div id="quizFeedbackBox" class="quiz-feedback-box" style="display:none;"></div>
    <div class="quiz-hud-actions">
      <button type="button" id="btnQuizNext" class="quiz-primary-btn" style="display:none;">Soal Berikutnya &rarr;</button>
    </div>
  </div>

  <!-- Nusantara GeoQuiz Summary Modal (P13) -->
  <div id="quizSummaryModal" class="quiz-modal" role="dialog" aria-modal="true" aria-labelledby="quizSummaryTitle">
    <div class="quiz-modal-card">
      <div class="quiz-modal-header">
        <h3 id="quizSummaryTitle">Hasil Kuis Nusantara</h3>
        <button type="button" class="quiz-close-btn" id="btnCloseQuizSummary" aria-label="Tutup">&times;</button>
      </div>
      <div id="quizSummaryBody" class="quiz-modal-body"></div>
    </div>
  </div>

  <!-- Toast Notification (P2) -->
  <div id="toastNotification" class="toast-notification" role="status" aria-live="polite">
    <span class="toast-icon">✓</span>
    <span id="toastMessage" class="toast-message">Tautan berhasil disalin ke clipboard!</span>
  </div>

  <script src="js/geo_quiz.js?v=<?php echo $safe_version; ?>" defer></script>
</body>
</html>
