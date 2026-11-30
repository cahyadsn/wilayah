/**
 * BISMILLAAHIRRAHMAANIRRAHIIM - In the Name of Allah, Most Gracious, Most Merciful
 * ================================================================================
 * filename : api_generator.test.js
 * purpose  : Jest unit tests for apps/js/api_generator.js (Feature P10 Developer Hub)
 * create   : 2026-11-30
 * last edit: 2026-11-30 11:10:00
 * author   : cahya dsn
 * ================================================================================
 * MIT License
 * copyright (c) 2017-2026 by cahya dsn; cahyadsn@gmail.com
 * ================================================================================
 */

const {
    escapeHtml,
    ENDPOINT_SPECS,
    buildQueryString,
    generateSnippet,
    generateDropdownScaffolder,
    openDevHubModal,
    closeDevHubModal,
    switchDevHubTab
} = require('../../../apps/js/api_generator.js');

describe('api_generator.js Unit Tests (P10 Developer Hub)', () => {

    describe('escapeHtml utility', () => {
        test('escapes special HTML characters', () => {
            expect(escapeHtml('<script>alert("XSS & test")</script>')).toBe(
                '&lt;script&gt;alert(&quot;XSS &amp; test&quot;)&lt;/script&gt;'
            );
            expect(escapeHtml("Tom's test")).toBe('Tom&#039;s test');
        });

        test('handles null and undefined gracefully', () => {
            expect(escapeHtml(null)).toBe('');
            expect(escapeHtml(undefined)).toBe('');
            expect(escapeHtml('')).toBe('');
        });
    });

    describe('buildQueryString utility', () => {
        test('constructs URL encoded query string', () => {
            const qs = buildQueryString({ q: 'bandung barat', limit: 10 });
            expect(qs).toBe('?q=bandung%20barat&limit=10');
        });

        test('skips empty, null, or undefined parameters', () => {
            const qs = buildQueryString({ a: '1', b: null, c: undefined, d: '' });
            expect(qs).toBe('?a=1');
        });

        test('returns empty string for empty object or invalid input', () => {
            expect(buildQueryString({})).toBe('');
            expect(buildQueryString(null)).toBe('');
        });
    });

    describe('generateSnippet code generator', () => {
        const dummyBaseUrl = 'https://api.example.com/apps/inc/';

        test('generates valid cURL commands', () => {
            const snippet = generateSnippet('curl', 'geo_search', { q: 'jakarta' }, dummyBaseUrl);
            expect(snippet).toContain('curl -X GET');
            expect(snippet).toContain('https://api.example.com/apps/inc/geo_search.php?q=jakarta&limit=10');
            expect(snippet).toContain('-H "Accept: application/json"');
        });

        test('generates valid JavaScript Fetch async/await snippets', () => {
            const snippet = generateSnippet('javascript', 'geo_ajax', { id: '31' }, dummyBaseUrl);
            expect(snippet).toContain('async function fetchWilayahData()');
            expect(snippet).toContain('const response = await fetch(');
            expect(snippet).toContain('const data = await response.json();');
            expect(snippet).toContain('https://api.example.com/apps/inc/geo_ajax.php?id=31');
        });

        test('generates valid PHP cURL snippets', () => {
            const snippet = generateSnippet('php', 'geo_export', { target: 'islands', format: 'csv' }, dummyBaseUrl);
            expect(snippet).toContain('<?php');
            expect(snippet).toContain('curl_init($url);');
            expect(snippet).toContain('curl_setopt_array');
            expect(snippet).toContain('json_decode($response, true)');
            expect(snippet).toContain('curl_close($ch);');
        });

        test('generates valid Python requests snippets', () => {
            const snippet = generateSnippet('python', 'geo_thematic', { metric: 'sex_ratio' }, dummyBaseUrl);
            expect(snippet).toContain('import requests');
            expect(snippet).toContain('requests.get(url, params=params');
            expect(snippet).toContain('response.raise_for_status()');
            expect(snippet).toContain('data = response.json()');
            expect(snippet).toContain('"metric": "sex_ratio"');
        });

        test('generates valid Dart/Flutter http snippets', () => {
            const snippet = generateSnippet('dart', 'geo_locate', { lat: '-6.18', lng: '106.83' }, dummyBaseUrl);
            expect(snippet).toContain("import 'package:http/http.dart' as http;");
            expect(snippet).toContain('Future<void> fetchWilayahData() async');
            expect(snippet).toContain('http.get(uri');
            expect(snippet).toContain('jsonDecode(response.body)');
        });

        test('defaults to curl when language is unknown', () => {
            const snippet = generateSnippet('unknown', 'geo_search', { q: 'medan' }, dummyBaseUrl);
            expect(snippet).toContain('https://api.example.com/apps/inc/geo_search.php');
        });
    });

    describe('generateDropdownScaffolder generator', () => {
        test('generates 2-level dropdown (Provinsi + Kab/Kota)', () => {
            const code = generateDropdownScaffolder({ depth: 2, css: 'minimal' });
            expect(code).toContain('id="sel_prov"');
            expect(code).toContain('id="sel_kab"');
            expect(code).not.toContain('id="sel_kec"');
            expect(code).not.toContain('id="sel_desa"');
            expect(code).toContain('<style>');
            expect(code).toContain('.wilayah-select');
        });

        test('generates 3-level dropdown (Provinsi + Kab/Kota + Kecamatan)', () => {
            const code = generateDropdownScaffolder({ depth: 3, css: 'bootstrap' });
            expect(code).toContain('id="sel_prov"');
            expect(code).toContain('id="sel_kab"');
            expect(code).toContain('id="sel_kec"');
            expect(code).not.toContain('id="sel_desa"');
            expect(code).toContain('class="form-select"');
            expect(code).toContain('class="row g-3"');
        });

        test('generates full 4-level dropdown with Tailwind CSS', () => {
            const code = generateDropdownScaffolder({ depth: 4, css: 'tailwind' });
            expect(code).toContain('id="sel_prov"');
            expect(code).toContain('id="sel_kab"');
            expect(code).toContain('id="sel_kec"');
            expect(code).toContain('id="sel_desa"');
            expect(code).toContain('grid grid-cols-1 md:grid-cols-2');
            expect(code).toContain('rounded-lg shadow-sm');
        });

        test('includes self-contained async JavaScript logic', () => {
            const code = generateDropdownScaffolder({ depth: 4, apiUrl: 'https://example.com/geo_ajax.php' });
            expect(code).toContain('const API_URL = "https://example.com/geo_ajax.php";');
            expect(code).toContain('async function loadRegions');
            expect(code).toContain('selProv.addEventListener("change"');
            expect(code).toContain('selKab.addEventListener("change"');
            expect(code).toContain('selKec.addEventListener("change"');
        });
    });

    describe('Modal Lifecycle & Tab Navigation in DOM', () => {
        let modalEl, tabSandbox, tabCode, tabScaffolder, paneSandbox, paneCode, paneScaffolder;

        beforeAll(async () => {
            const { JSDOM } = await import('jsdom');
            const dom = new JSDOM(`<!DOCTYPE html><html><body></body></html>`, { url: "http://localhost" });
            global.window = dom.window;
            global.document = dom.window.document;
        });

        beforeEach(() => {
            document.body.innerHTML = `
                <div id="devHubModal" style="display:none;" aria-hidden="true">
                    <button id="tabDevSandbox" class="devhub-tab-btn is-active"></button>
                    <button id="tabDevCode" class="devhub-tab-btn"></button>
                    <button id="tabDevScaffolder" class="devhub-tab-btn"></button>
                    <div id="devPaneSandbox" style="display:block;"></div>
                    <div id="devPaneCode" style="display:none;"></div>
                    <div id="devPaneScaffolder" style="display:none;"></div>
                </div>
            `;
            modalEl = document.getElementById('devHubModal');
            tabSandbox = document.getElementById('tabDevSandbox');
            tabCode = document.getElementById('tabDevCode');
            tabScaffolder = document.getElementById('tabDevScaffolder');
            paneSandbox = document.getElementById('devPaneSandbox');
            paneCode = document.getElementById('devPaneCode');
            paneScaffolder = document.getElementById('devPaneScaffolder');
        });

        test('openDevHubModal and closeDevHubModal manage modal state', () => {
            openDevHubModal('sandbox');
            expect(modalEl.style.display).toBe('flex');
            expect(modalEl.getAttribute('aria-hidden')).toBe('false');
            expect(document.body.style.overflow).toBe('hidden');

            closeDevHubModal();
            expect(modalEl.style.display).toBe('none');
            expect(modalEl.getAttribute('aria-hidden')).toBe('true');
            expect(document.body.style.overflow).toBe('');
        });

        test('switchDevHubTab switches active tab and pane', () => {
            switchDevHubTab('code');
            expect(tabCode.classList.contains('is-active')).toBe(true);
            expect(tabSandbox.classList.contains('is-active')).toBe(false);
            expect(paneCode.style.display).toBe('block');
            expect(paneSandbox.style.display).toBe('none');

            switchDevHubTab('scaffolder');
            expect(tabScaffolder.classList.contains('is-active')).toBe(true);
            expect(paneScaffolder.style.display).toBe('block');
            expect(paneCode.style.display).toBe('none');
        });
    });

});
