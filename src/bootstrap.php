<?php
declare(strict_types=1);

const COVE_ROOT = __DIR__ . '/..';
const COVE_VERSION = '1.0.6';

ini_set('display_errors', '0');
ini_set('log_errors', '1');

require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Schema.php';
require_once __DIR__ . '/Http.php';
require_once __DIR__ . '/Settings.php';
require_once __DIR__ . '/Auth.php';
require_once __DIR__ . '/Feeds.php';
require_once __DIR__ . '/Installer.php';
require_once __DIR__ . '/Api.php';

function cove_config_path(): string
{
    return COVE_ROOT . '/config.php';
}

function cove_config(): ?array
{
    static $cfg = false;
    if ($cfg !== false) {
        return $cfg;
    }
    $path = cove_config_path();
    if (!is_file($path)) {
        return null;
    }
    $data = require $path;
    $cfg = is_array($data) ? $data : null;
    return $cfg;
}

function cove_installed(): bool
{
    return is_file(cove_config_path()) && is_file(COVE_ROOT . '/data/installed.lock');
}

function cove_debug(): bool
{
    $cfg = cove_config();
    return (bool)($cfg['debug'] ?? false);
}

function cove_now(): string
{
    return gmdate('Y-m-d H:i:s');
}

function cove_log(string $message): void
{
    $dir = COVE_ROOT . '/data';
    if (!is_dir($dir)) {
        @mkdir($dir, 0775, true);
    }
    @file_put_contents($dir . '/cove.log', gmdate('c') . ' ' . $message . "\n", FILE_APPEND);
}

function cove_utf8(string $s): string
{
    if ($s === '') {
        return '';
    }
    if (function_exists('mb_check_encoding') && mb_check_encoding($s, 'UTF-8')) {
        return $s;
    }
    $clean = @iconv('UTF-8', 'UTF-8//IGNORE', $s);
    return $clean === false ? '' : $clean;
}

function cove_db(): Database
{
    static $db = null;
    if ($db instanceof Database) {
        return $db;
    }
    $cfg = cove_config();
    if (!$cfg || empty($cfg['db']) || !is_array($cfg['db'])) {
        throw new CoveException('FeedCove is not installed yet.', 503);
    }
    $db = Database::connect($cfg['db']);
    if (cove_installed()) {
        Schema::ensure($db);
    }
    return $db;
}

function cove_client_ip(): string
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    return substr((string)$ip, 0, 64);
}

function cove_json_body(): array
{
    $raw = file_get_contents('php://input');
    if ($raw === false || trim($raw) === '') {
        return [];
    }
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

function cove_out(array $data, int $code = 200): never
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function cove_preview(): bool
{
    return getenv('COVE_PREVIEW') === '1';
}
