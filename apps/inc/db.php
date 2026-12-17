<?php
/*
BISMILLAAHIRRAHMAANIRRAHIIM - In the Name of Allah, Most Gracious, Most Merciful
================================================================================
filename : db.php
purpose  : configuration of database connection
create   : 170912
last edit: 2026-12-17 22:31:00
author   : cahya dsn
================================================================================
This program is free software; you can redistribute it and/or modify it under the
terms of the MIT License.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.

See the MIT License for more details

copyright (c) 2015-2026 by cahya dsn; cahyadsn@gmail.com
================================================================================*/
// Defense-in-depth against PHP2Shell (CVE-2026-109618 & CVE-2026-109619) &
// Brotli Decoder Buffer Overflow / Node2Shell (CVE-2026-111497):
@ini_set('session.upload_progress.enabled', '0');
@ini_set('file_uploads', '0');

if (!function_exists('is_php2shell_request')) {
    /**
     * Detect anomalous upload progress, multipart payloads, or compressed bodies
     * to mitigate PHP2Shell (CVE-2026-109618 & CVE-2026-109619) and
     * Brotli decoder buffer overflow (CVE-2026-111497) vulnerability vectors.
     */
    function is_php2shell_request(): bool {
        if (!empty($_FILES)) {
            return true;
        }

        $contentType = $_SERVER['CONTENT_TYPE'] ?? $_SERVER['HTTP_CONTENT_TYPE'] ?? '';
        if (is_string($contentType) && stripos($contentType, 'multipart/form-data') !== false) {
            return true;
        }

        // Mitigate Brotli / compressed payload buffer overflow (CVE-2026-111497 / Node2Shell)
        $contentEncoding = $_SERVER['HTTP_CONTENT_ENCODING'] ?? $_SERVER['CONTENT_ENCODING'] ?? '';
        if (is_string($contentEncoding) && preg_match('/(?:br|brotli)/i', $contentEncoding)) {
            return true;
        }

        foreach ([$_POST, $_GET, $_COOKIE, $_REQUEST] as $bag) {
            if (!is_array($bag)) {
                continue;
            }
            if (isset($bag['PHP_SESSION_UPLOAD_PROGRESS'])) {
                return true;
            }
            foreach ($bag as $key => $value) {
                if (is_string($key) && stripos($key, 'upload_progress') !== false) {
                    return true;
                }
            }
        }

        return false;
    }
}

if (is_php2shell_request()) {
    if (!headers_sent()) {
        http_response_code(400);
    }
    exit('Bad Request');
}
$env_file = file_exists(__DIR__ . '/../.env') ? __DIR__ . '/../.env' : (file_exists(__DIR__ . '/../../.env') ? __DIR__ . '/../../.env' : null);
if ($env_file && is_readable($env_file)) {
    $env_lines = file($env_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($env_lines as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#') {
            continue;
        }
        if (strpos($line, '=') !== false) {
            list($key, $val) = explode('=', $line, 2);
            $key = trim($key);
            $val = trim($val);
            $len = strlen($val);
            if ($len >= 2 && (($val[0] === '"' && $val[$len - 1] === '"') || ($val[0] === "'" && $val[$len - 1] === "'"))) {
                $val = substr($val, 1, -1);
            }
            if (getenv($key) === false && !isset($_SERVER[$key]) && !isset($_ENV[$key])) {
                putenv("$key=$val");
                $_ENV[$key] = $val;
                $_SERVER[$key] = $val;
            }
        }
    }
}
$dbhost = getenv('DB_HOST') !== false ? getenv('DB_HOST') : 'localhost';
$dbuser = getenv('DB_USER') !== false ? getenv('DB_USER') : '';
$dbpass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
$dbname = getenv('DB_NAME') !== false ? getenv('DB_NAME') : 'wilayah';
$db_dsn = "mysql:dbname=$dbname;host=$dbhost";
$tbl_wilayah = getenv('TBL_WILAYAH') !== false ? getenv('TBL_WILAYAH') : 'wilayah_level_1_2';
$tbl_pulau = getenv('TBL_PULAU') !== false ? getenv('TBL_PULAU') : 'wilayah_pulau';
if (!isset($db) || !($db instanceof PDO)) {
    try {
        $db = new PDO($db_dsn, $dbuser, $dbpass);
    } catch (PDOException $e) {
        error_log('Connection failed: ' . $e->getMessage());
        echo 'Connection failed: Database error occurred.';
    }
}
