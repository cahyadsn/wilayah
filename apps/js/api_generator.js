/**
 * BISMILLAAHIRRAHMAANIRRAHIIM - In the Name of Allah, Most Gracious, Most Merciful
 * ================================================================================
 * filename : api_generator.js
 * purpose  : Multi-language Code Snippet Generator & Dropdown Scaffolder (P10)
 * create   : 2026-11-30
 * last edit: 2026-11-30 11:10:00
 * author   : cahya dsn
 * ================================================================================
 * MIT License
 * copyright (c) 2017-2026 by cahya dsn; cahyadsn@gmail.com
 * ================================================================================
 */

(function(global, factory) {
    if (typeof exports === 'object' && typeof module !== 'undefined') {
        module.exports = factory();
    } else {
        var exported = factory();
        for (var key in exported) {
            global[key] = exported[key];
        }
    }
})(typeof window !== 'undefined' ? window : this, function() {
    'use strict';

    function escapeHtml(str) {
        if (str === null || str === undefined) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    var ENDPOINT_SPECS = {
        'geo_search': {
            name: 'Pencarian Global Instan (Autocomplete)',
            file: 'geo_search.php',
            defaultParams: { q: 'bandung', limit: '10' }
        },
        'geo_ajax': {
            name: 'Hierarki & Poligon Wilayah (AJAX Core)',
            file: 'geo_ajax.php',
            defaultParams: { id: '32' }
        },
        'geo_export': {
            name: 'Ekspor Data Spasial & Tabular',
            file: 'geo_export.php',
            defaultParams: { target: 'boundary', kode: '32', format: 'geojson' }
        },
        'geo_thematic': {
            name: 'Peta Tematik & Choropleth Demografi',
            file: 'geo_thematic.php',
            defaultParams: { prov: '0', metric: 'density' }
        },
        'geo_compare': {
            name: 'Komparasi Wilayah Multidimensi',
            file: 'geo_compare.php',
            defaultParams: { level: 'provinsi', kode1: '31', kode2: '32' }
        },
        'geo_timeline': {
            name: 'Linimasa Historis Pemekaran Wilayah',
            file: 'geo_timeline.php',
            defaultParams: { action: 'overview' }
        },
        'geo_proximity': {
            name: 'Analisis Radius & Pengukuran Spasial Maritim',
            file: 'geo_proximity.php',
            defaultParams: { lat: '-6.18', lng: '106.83', radius: '25' }
        },
        'geo_locate': {
            name: 'Deteksi GPS & Pulau Terdekat',
            file: 'geo_locate.php',
            defaultParams: { lat: '-6.1864', lng: '106.8340' }
        }
    };

    function getDefaultBaseUrl() {
        if (typeof window !== 'undefined' && window.location) {
            var origin = window.location.origin;
            var pathname = window.location.pathname;
            var idx = pathname.lastIndexOf('/apps/');
            if (idx !== -1) {
                return origin + pathname.substring(0, idx + 6) + 'inc/';
            }
            return origin + '/apps/inc/';
        }
        return 'https://wilayah.cahyadsn.com/apps/inc/';
    }

    function buildQueryString(params) {
        if (!params || typeof params !== 'object') return '';
        var parts = [];
        for (var key in params) {
            if (Object.prototype.hasOwnProperty.call(params, key)) {
                var val = params[key];
                if (val !== null && val !== undefined && val !== '') {
                    parts.push(encodeURIComponent(key) + '=' + encodeURIComponent(val));
                }
            }
        }
        return parts.length > 0 ? '?' + parts.join('&') : '';
    }

    function generateSnippet(language, endpointKey, params, baseUrl) {
        var base = baseUrl || getDefaultBaseUrl();
        var spec = ENDPOINT_SPECS[endpointKey] || { file: endpointKey + '.php' };
        var mergedParams = Object.assign({}, spec.defaultParams || {}, params || {});
        var qs = buildQueryString(mergedParams);
        var fullUrl = base + spec.file + qs;
        var lang = (language || 'curl').toLowerCase();

        switch (lang) {
            case 'curl':
                return '# Perintah cURL Terminal\n' +
                       'curl -X GET "' + fullUrl + '" \\\n' +
                       '     -H "Accept: application/json"';

            case 'javascript':
            case 'js':
                return '// Pemanggilan API Wilayah Menggunakan JavaScript (Fetch Async/Await)\n' +
                       'async function fetchWilayahData() {\n' +
                       '    const url = "' + fullUrl + '";\n' +
                       '    try {\n' +
                       '        const response = await fetch(url, {\n' +
                       '            headers: { "Accept": "application/json" }\n' +
                       '        });\n' +
                       '        if (!response.ok) {\n' +
                       '            throw new Error(`HTTP error! status: ${response.status}`);\n' +
                       '        }\n' +
                       '        const data = await response.json();\n' +
                       '        console.log("Data Wilayah:", data);\n' +
                       '        return data;\n' +
                       '    } catch (error) {\n' +
                       '        console.error("Gagal mengambil data wilayah:", error);\n' +
                       '    }\n' +
                       '}\n\n' +
                       'fetchWilayahData();';

            case 'php':
                return '<?php\n' +
                       '// Pemanggilan API Wilayah Menggunakan PHP cURL\n' +
                       '$url = "' + fullUrl + '";\n\n' +
                       '$ch = curl_init($url);\n' +
                       'curl_setopt_array($ch, [\n' +
                       '    CURLOPT_RETURNTRANSFER => true,\n' +
                       '    CURLOPT_HTTPHEADER     => ["Accept: application/json"],\n' +
                       '    CURLOPT_TIMEOUT        => 10\n' +
                       ']);\n\n' +
                       '$response = curl_exec($ch);\n' +
                       'if (curl_errno($ch)) {\n' +
                       '    echo "cURL Error: " . curl_error($ch);\n' +
                       '} else {\n' +
                       '    $data = json_decode($response, true);\n' +
                       '    print_r($data);\n' +
                       '}\n' +
                       'curl_close($ch);\n' +
                       '?>';

            case 'python':
            case 'py':
                var pyParamsList = [];
                for (var pk in mergedParams) {
                    if (Object.prototype.hasOwnProperty.call(mergedParams, pk)) {
                        pyParamsList.push('    "' + pk + '": "' + mergedParams[pk] + '"');
                    }
                }
                var pyParamsStr = pyParamsList.length > 0 ? 'params = {\n' + pyParamsList.join(',\n') + '\n}\n' : 'params = {}\n';

                return '# Pemanggilan API Wilayah Menggunakan Python (requests)\n' +
                       'import requests\n\n' +
                       'url = "' + base + spec.file + '"\n' +
                       pyParamsStr + '\n' +
                       'try:\n' +
                       '    response = requests.get(url, params=params, headers={"Accept": "application/json"}, timeout=10)\n' +
                       '    response.raise_for_status()\n' +
                       '    data = response.json()\n' +
                       '    print("Data Wilayah:", data)\n' +
                       'except requests.exceptions.RequestException as e:\n' +
                       '    print(f"Gagal mengambil data wilayah: {e}")';

            case 'dart':
            case 'flutter':
                return '// Pemanggilan API Wilayah Menggunakan Dart / Flutter (http package)\n' +
                       'import \'dart:convert\';\n' +
                       'import \'package:http/http.dart\' as http;\n\n' +
                       'Future<void> fetchWilayahData() async {\n' +
                       '  final uri = Uri.parse(\'' + fullUrl + '\');\n' +
                       '  try {\n' +
                       '    final response = await http.get(uri, headers: {\'Accept\': \'application/json\'});\n' +
                       '    if (response.statusCode == 200) {\n' +
                       '      final data = jsonDecode(response.body);\n' +
                       '      print(\'Data Wilayah: $data\');\n' +
                       '    } else {\n' +
                       '      print(\'HTTP Request failed with status: ${response.statusCode}\');\n' +
                       '    }\n' +
                       '  } catch (e) {\n' +
                       '    print(\'Error fetching data: $e\');\n' +
                       '  }\n' +
                       '}\n\n' +
                       '// Panggil fungsi: fetchWilayahData();';

            default:
                return fullUrl;
        }
    }

    function generateDropdownScaffolder(config) {
        var cfg = config || {};
        var depth = parseInt(cfg.depth, 10) || 4;
        if (depth < 2) depth = 2;
        if (depth > 4) depth = 4;
        var style = cfg.css || 'minimal';
        var apiUrl = cfg.apiUrl || (getDefaultBaseUrl() + 'geo_ajax.php');

        var formHtml = '';
        var cssStyle = '';

        if (style === 'bootstrap') {
            formHtml = '<div class="row g-3">\n' +
                       '  <div class="col-md-6">\n' +
                       '    <label for="sel_prov" class="form-label">Provinsi</label>\n' +
                       '    <select id="sel_prov" class="form-select">\n' +
                       '      <option value="">-- Pilih Provinsi --</option>\n' +
                       '    </select>\n' +
                       '  </div>\n' +
                       '  <div class="col-md-6">\n' +
                       '    <label for="sel_kab" class="form-label">Kabupaten / Kota</label>\n' +
                       '    <select id="sel_kab" class="form-select" disabled>\n' +
                       '      <option value="">-- Pilih Kota/Kabupaten --</option>\n' +
                       '    </select>\n' +
                       '  </div>\n';

            if (depth >= 3) {
                formHtml += '  <div class="col-md-6">\n' +
                            '    <label for="sel_kec" class="form-label">Kecamatan</label>\n' +
                            '    <select id="sel_kec" class="form-select" disabled>\n' +
                            '      <option value="">-- Pilih Kecamatan --</option>\n' +
                            '    </select>\n' +
                            '  </div>\n';
            }
            if (depth >= 4) {
                formHtml += '  <div class="col-md-6">\n' +
                            '    <label for="sel_desa" class="form-label">Kelurahan / Desa</label>\n' +
                            '    <select id="sel_desa" class="form-select" disabled>\n' +
                            '      <option value="">-- Pilih Kelurahan/Desa --</option>\n' +
                            '    </select>\n' +
                            '  </div>\n';
            }
            formHtml += '</div>';
        } else if (style === 'tailwind') {
            formHtml = '<div class="grid grid-cols-1 md:grid-cols-2 gap-4 max-w-2xl">\n' +
                       '  <div>\n' +
                       '    <label for="sel_prov" class="block text-sm font-medium text-gray-700 mb-1">Provinsi</label>\n' +
                       '    <select id="sel_prov" class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500">\n' +
                       '      <option value="">-- Pilih Provinsi --</option>\n' +
                       '    </select>\n' +
                       '  </div>\n' +
                       '  <div>\n' +
                       '    <label for="sel_kab" class="block text-sm font-medium text-gray-700 mb-1">Kabupaten / Kota</label>\n' +
                       '    <select id="sel_kab" class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-gray-100" disabled>\n' +
                       '      <option value="">-- Pilih Kota/Kabupaten --</option>\n' +
                       '    </select>\n' +
                       '  </div>\n';

            if (depth >= 3) {
                formHtml += '  <div>\n' +
                            '    <label for="sel_kec" class="block text-sm font-medium text-gray-700 mb-1">Kecamatan</label>\n' +
                            '    <select id="sel_kec" class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-gray-100" disabled>\n' +
                            '      <option value="">-- Pilih Kecamatan --</option>\n' +
                            '    </select>\n' +
                            '  </div>\n';
            }
            if (depth >= 4) {
                formHtml += '  <div>\n' +
                            '    <label for="sel_desa" class="block text-sm font-medium text-gray-700 mb-1">Kelurahan / Desa</label>\n' +
                            '    <select id="sel_desa" class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-gray-100" disabled>\n' +
                            '      <option value="">-- Pilih Kelurahan/Desa --</option>\n' +
                            '    </select>\n' +
                            '  </div>\n';
            }
            formHtml += '</div>';
        } else {
            // Minimalist Standalone CSS
            cssStyle = '<style>\n' +
                       '  .wilayah-form-group { display: flex; flex-direction: column; gap: 6px; margin-bottom: 12px; }\n' +
                       '  .wilayah-label { font-size: 13px; font-weight: 600; color: #334155; font-family: sans-serif; }\n' +
                       '  .wilayah-select { padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; outline: none; background: #fff; width: 100%; box-sizing: border-box; }\n' +
                       '  .wilayah-select:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.15); }\n' +
                       '  .wilayah-select:disabled { background: #f1f5f9; cursor: not-allowed; opacity: 0.7; }\n' +
                       '</style>\n';

            formHtml = '<div class="wilayah-cascading-container" style="max-width:480px;">\n' +
                       '  <div class="wilayah-form-group">\n' +
                       '    <label for="sel_prov" class="wilayah-label">Provinsi</label>\n' +
                       '    <select id="sel_prov" class="wilayah-select">\n' +
                       '      <option value="">-- Pilih Provinsi --</option>\n' +
                       '    </select>\n' +
                       '  </div>\n' +
                       '  <div class="wilayah-form-group">\n' +
                       '    <label for="sel_kab" class="wilayah-label">Kabupaten / Kota</label>\n' +
                       '    <select id="sel_kab" class="wilayah-select" disabled>\n' +
                       '      <option value="">-- Pilih Kota/Kabupaten --</option>\n' +
                       '    </select>\n' +
                       '  </div>\n';

            if (depth >= 3) {
                formHtml += '  <div class="wilayah-form-group">\n' +
                            '    <label for="sel_kec" class="wilayah-label">Kecamatan</label>\n' +
                            '    <select id="sel_kec" class="wilayah-select" disabled>\n' +
                            '      <option value="">-- Pilih Kecamatan --</option>\n' +
                            '    </select>\n' +
                            '  </div>\n';
            }
            if (depth >= 4) {
                formHtml += '  <div class="wilayah-form-group">\n' +
                            '    <label for="sel_desa" class="wilayah-label">Kelurahan / Desa</label>\n' +
                            '    <select id="sel_desa" class="wilayah-select" disabled>\n' +
                            '      <option value="">-- Pilih Kelurahan/Desa --</option>\n' +
                            '    </select>\n' +
                            '  </div>\n';
            }
            formHtml += '</div>';
        }

        var jsScript = '<script>\n' +
                       '(function() {\n' +
                       '  const API_URL = "' + apiUrl + '";\n\n' +
                       '  const selProv = document.getElementById("sel_prov");\n' +
                       '  const selKab = document.getElementById("sel_kab");\n' +
                       (depth >= 3 ? '  const selKec = document.getElementById("sel_kec");\n' : '') +
                       (depth >= 4 ? '  const selDesa = document.getElementById("sel_desa");\n' : '') +
                       '\n' +
                       '  function setOptions(selectEl, defaultText, optionsHtml) {\n' +
                       '    selectEl.innerHTML = `<option value="">${defaultText}</option>` + (optionsHtml || "");\n' +
                       '    selectEl.disabled = !optionsHtml;\n' +
                       '  }\n\n' +
                       '  async function loadRegions(parentId, defaultText, targetSelect) {\n' +
                       '    try {\n' +
                       '      targetSelect.disabled = true;\n' +
                       '      targetSelect.innerHTML = `<option value="">Memuat...</option>`;\n' +
                       '      const res = await fetch(`${API_URL}?id=${encodeURIComponent(parentId)}`);\n' +
                       '      if (!res.ok) throw new Error("Gagal mengambil data");\n' +
                       '      const data = await res.json();\n' +
                       '      setOptions(targetSelect, defaultText, data.opt || "");\n' +
                       '    } catch (err) {\n' +
                       '      console.error(err);\n' +
                       '      setOptions(targetSelect, "Gagal memuat data", "");\n' +
                       '    }\n' +
                       '  }\n\n' +
                       '  selProv.addEventListener("change", function() {\n' +
                       '    const provId = this.value;\n' +
                       '    setOptions(selKab, "-- Pilih Kota/Kabupaten --", "");\n' +
                       (depth >= 3 ? '    setOptions(selKec, "-- Pilih Kecamatan --", "");\n' : '') +
                       (depth >= 4 ? '    setOptions(selDesa, "-- Pilih Kelurahan/Desa --", "");\n' : '') +
                       '    if (provId) loadRegions(provId, "-- Pilih Kota/Kabupaten --", selKab);\n' +
                       '  });\n\n' +
                       '  selKab.addEventListener("change", function() {\n' +
                       '    const kabId = this.value;\n' +
                       (depth >= 3 ? '    setOptions(selKec, "-- Pilih Kecamatan --", "");\n' : '') +
                       (depth >= 4 ? '    setOptions(selDesa, "-- Pilih Kelurahan/Desa --", "");\n' : '') +
                       (depth >= 3 ? '    if (kabId) loadRegions(kabId, "-- Pilih Kecamatan --", selKec);\n' : '') +
                       '  });\n' +
                       (depth >= 3 ? '\n  selKec.addEventListener("change", function() {\n' +
                                     '    const kecId = this.value;\n' +
                                     (depth >= 4 ? '    setOptions(selDesa, "-- Pilih Kelurahan/Desa --", "");\n' +
                                                   '    if (kecId) loadRegions(kecId, "-- Pilih Kelurahan/Desa --", selDesa);\n' : '') +
                                     '  });\n' : '') +
                       '\n  // Memuat daftar provinsi saat halaman siap\n' +
                       '  // Catatan: Pastikan endpoint mendukung request provinsi awal (contoh: id=0 atau parameter provinsi)\n' +
                       '  // loadRegions("0", "-- Pilih Provinsi --", selProv);\n' +
                       '})();\n' +
                       '</script>';

        return (cssStyle ? cssStyle + '\n' : '') + formHtml + '\n\n' + jsScript;
    }

    // Modal and interactive DOM bindings
    var currentDevHubTab = 'sandbox';
    var currentSnippetLang = 'curl';

    function openDevHubModal(initialTab) {
        var modal = document.getElementById('devHubModal');
        if (modal) {
            modal.style.display = 'flex';
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            if (initialTab) {
                switchDevHubTab(initialTab);
            } else {
                switchDevHubTab('sandbox');
            }
        }
    }

    function closeDevHubModal() {
        var modal = document.getElementById('devHubModal');
        if (modal) {
            modal.style.display = 'none';
            modal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }
    }

    function switchDevHubTab(tabName) {
        currentDevHubTab = tabName || 'sandbox';
        var tabs = ['sandbox', 'code', 'scaffolder'];
        tabs.forEach(function(t) {
            var btn = document.getElementById('tabDev' + t.charAt(0).toUpperCase() + t.slice(1));
            var pane = document.getElementById('devPane' + t.charAt(0).toUpperCase() + t.slice(1));
            if (btn) {
                var isActive = (t === currentDevHubTab);
                btn.classList.toggle('is-active', isActive);
                btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
            }
            if (pane) {
                pane.style.display = (t === currentDevHubTab) ? 'block' : 'none';
            }
        });

        if (currentDevHubTab === 'code') {
            updateSnippetPreview();
        } else if (currentDevHubTab === 'scaffolder') {
            updateScaffolderPreview();
        }
    }

    function updateSnippetPreview() {
        var epSelect = document.getElementById('devSnippetEndpoint');
        var epKey = epSelect ? epSelect.value : 'geo_search';
        var preEl = document.getElementById('devSnippetOutput');
        if (preEl) {
            var snippet = generateSnippet(currentSnippetLang, epKey);
            preEl.textContent = snippet;
        }
    }

    function updateScaffolderPreview() {
        var depthEl = document.getElementById('scaffolderDepth');
        var cssEl = document.getElementById('scaffolderCss');
        var depth = depthEl ? depthEl.value : '4';
        var css = cssEl ? cssEl.value : 'minimal';

        var code = generateDropdownScaffolder({ depth: depth, css: css });
        var preEl = document.getElementById('scaffolderCodeOutput');
        if (preEl) {
            preEl.textContent = code;
        }

        // Live sandbox interactive container
        var previewBox = document.getElementById('scaffolderInteractiveSandbox');
        if (previewBox) {
            var selKab = previewBox.querySelector('#sandbox_sel_kab');
            var selKec = previewBox.querySelector('#sandbox_sel_kec');
            var selDesa = previewBox.querySelector('#sandbox_sel_desa');

            if (selKec) {
                var parentKec = selKec.closest('.sandbox-input-col') || selKec.parentElement;
                if (parentKec) parentKec.style.display = (parseInt(depth, 10) >= 3) ? 'block' : 'none';
            }
            if (selDesa) {
                var parentDesa = selDesa.closest('.sandbox-input-col') || selDesa.parentElement;
                if (parentDesa) parentDesa.style.display = (parseInt(depth, 10) >= 4) ? 'block' : 'none';
            }
        }
    }

    function executeSandboxQuery() {
        var epSelect = document.getElementById('sandboxEndpointSelect');
        var epKey = epSelect ? epSelect.value : 'geo_search';
        var spec = ENDPOINT_SPECS[epKey] || { file: 'geo_search.php' };

        var params = {};
        var paramInputs = document.querySelectorAll('#sandboxParamsGrid [data-param-key]');
        paramInputs.forEach(function(inp) {
            var k = inp.getAttribute('data-param-key');
            if (k) params[k] = inp.value;
        });

        var base = getDefaultBaseUrl();
        var qs = buildQueryString(params);
        var targetUrl = base + spec.file + qs;

        var urlDisplay = document.getElementById('sandboxRequestUrl');
        if (urlDisplay) urlDisplay.textContent = targetUrl;

        var statusPill = document.getElementById('sandboxStatusPill');
        var timePill = document.getElementById('sandboxTimePill');
        var outputEl = document.getElementById('sandboxResponseOutput');

        if (statusPill) {
            statusPill.textContent = 'Memuat...';
            statusPill.className = 'status-pill status-loading';
        }
        if (outputEl) outputEl.textContent = 'Menghubungkan ke endpoint ' + spec.file + '...';

        var startTime = performance.now();
        fetch(targetUrl)
            .then(function(res) {
                var elapsed = Math.round(performance.now() - startTime);
                if (timePill) timePill.textContent = elapsed + ' ms';
                if (statusPill) {
                    statusPill.textContent = res.status + ' ' + (res.ok ? 'OK' : 'Error');
                    statusPill.className = 'status-pill ' + (res.ok ? 'status-ok' : 'status-err');
                }
                var contentType = res.headers.get('content-type') || '';
                if (contentType.includes('application/json')) {
                    return res.json().then(function(data) {
                        if (outputEl) outputEl.textContent = JSON.stringify(data, null, 2);
                    });
                }
                return res.text().then(function(text) {
                    if (outputEl) outputEl.textContent = text;
                });
            })
            .catch(function(err) {
                var elapsed = Math.round(performance.now() - startTime);
                if (timePill) timePill.textContent = elapsed + ' ms';
                if (statusPill) {
                    statusPill.textContent = 'Network Error';
                    statusPill.className = 'status-pill status-err';
                }
                if (outputEl) outputEl.textContent = 'Gagal menghubungi server: ' + err.message;
            });
    }

    function initDevHubControls() {
        var btnOpen = document.getElementById('btnDevHub');
        if (btnOpen) {
            btnOpen.addEventListener('click', function(e) {
                e.preventDefault();
                openDevHubModal('sandbox');
            });
        }

        var btnClose = document.getElementById('btnDevHubClose');
        if (btnClose) {
            btnClose.addEventListener('click', function(e) {
                e.preventDefault();
                closeDevHubModal();
            });
        }

        // Close on backdrop click
        var modal = document.getElementById('devHubModal');
        if (modal) {
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    closeDevHubModal();
                }
            });
        }

        // Tab switching
        var tabButtons = document.querySelectorAll('.devhub-tab-btn');
        tabButtons.forEach(function(btn) {
            btn.addEventListener('click', function() {
                var tab = this.getAttribute('data-tab');
                if (tab) switchDevHubTab(tab);
            });
        });

        // Endpoint change in Sandbox
        var epSelect = document.getElementById('sandboxEndpointSelect');
        if (epSelect) {
            epSelect.addEventListener('change', function() {
                var epKey = this.value;
                var spec = ENDPOINT_SPECS[epKey];
                var grid = document.getElementById('sandboxParamsGrid');
                if (grid && spec) {
                    var inputsHtml = '';
                    for (var pk in spec.defaultParams) {
                        inputsHtml += '<div class="sandbox-input-col">' +
                                      '  <label class="sandbox-param-label">' + escapeHtml(pk) + '</label>' +
                                      '  <input type="text" class="sandbox-input" data-param-key="' + escapeHtml(pk) + '" value="' + escapeHtml(spec.defaultParams[pk]) + '" />' +
                                      '</div>';
                    }
                    grid.innerHTML = inputsHtml;

                    var urlDisplay = document.getElementById('sandboxRequestUrl');
                    if (urlDisplay) {
                        urlDisplay.textContent = getDefaultBaseUrl() + spec.file + buildQueryString(spec.defaultParams);
                    }
                }
            });
        }

        // Execute query button
        var btnRun = document.getElementById('btnExecuteSandbox');
        if (btnRun) {
            btnRun.addEventListener('click', function(e) {
                e.preventDefault();
                executeSandboxQuery();
            });
        }

        // Snippet language buttons
        var langButtons = document.querySelectorAll('.dev-lang-btn');
        langButtons.forEach(function(btn) {
            btn.addEventListener('click', function() {
                langButtons.forEach(function(b) { b.classList.remove('is-active'); });
                this.classList.add('is-active');
                currentSnippetLang = this.getAttribute('data-lang') || 'curl';
                updateSnippetPreview();
            });
        });

        var snippetEpSelect = document.getElementById('devSnippetEndpoint');
        if (snippetEpSelect) {
            snippetEpSelect.addEventListener('change', function() {
                updateSnippetPreview();
            });
        }

        // Copy buttons
        var btnCopySnippet = document.getElementById('btnCopySnippet');
        if (btnCopySnippet) {
            btnCopySnippet.addEventListener('click', function() {
                var pre = document.getElementById('devSnippetOutput');
                if (pre && navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(pre.textContent).then(function() {
                        if (typeof showToast === 'function') showToast('Cuplikan kode berhasil disalin!');
                    });
                }
            });
        }

        var btnCopyScaffolder = document.getElementById('btnCopyScaffolderCode');
        if (btnCopyScaffolder) {
            btnCopyScaffolder.addEventListener('click', function() {
                var pre = document.getElementById('scaffolderCodeOutput');
                if (pre && navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(pre.textContent).then(function() {
                        if (typeof showToast === 'function') showToast('Kode dropdown scaffolder berhasil disalin!');
                    });
                }
            });
        }

        // Scaffolder options change
        var scaffolderDepth = document.getElementById('scaffolderDepth');
        if (scaffolderDepth) {
            scaffolderDepth.addEventListener('change', function() {
                updateScaffolderPreview();
            });
        }

        var scaffolderCss = document.getElementById('scaffolderCss');
        if (scaffolderCss) {
            scaffolderCss.addEventListener('change', function() {
                updateScaffolderPreview();
            });
        }

        // Escape key to close
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' || e.keyCode === 27) {
                closeDevHubModal();
            }
        });
    }

    return {
        escapeHtml: escapeHtml,
        ENDPOINT_SPECS: ENDPOINT_SPECS,
        getDefaultBaseUrl: getDefaultBaseUrl,
        buildQueryString: buildQueryString,
        generateSnippet: generateSnippet,
        generateDropdownScaffolder: generateDropdownScaffolder,
        openDevHubModal: openDevHubModal,
        closeDevHubModal: closeDevHubModal,
        switchDevHubTab: switchDevHubTab,
        updateSnippetPreview: updateSnippetPreview,
        updateScaffolderPreview: updateScaffolderPreview,
        executeSandboxQuery: executeSandboxQuery,
        initDevHubControls: initDevHubControls
    };
});
