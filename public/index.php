<?php
declare(strict_types=1);

require dirname(__DIR__) . '/src/bootstrap.php';

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if ($path !== '/' && str_ends_with($path, '/')) {
    $path = rtrim($path, '/') ?: '/';
}

if ($path === '/cron') {
    if (!cove_installed()) {
        http_response_code(503);
        header('Content-Type: text/plain; charset=utf-8');
        echo "FeedCove is not installed yet.\n";
        exit;
    }
    $key = (string)($_GET['key'] ?? '');
    $expect = (string)(Settings::get('cron_key', '') ?? '');
    if ($expect === '' || !hash_equals($expect, $key)) {
        http_response_code(403);
        header('Content-Type: text/plain; charset=utf-8');
        echo "The update key was not right.\n";
        exit;
    }
    $res = Feeds::refreshAllDue(25);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Updated ' . $res['feeds'] . ' feeds, ' . $res['added'] . " new stories.\n";
    exit;
}

if (str_starts_with($path, '/api')) {
    $GLOBALS['cove_api'] = true;
    if ($path !== '/api/media') {
        ob_start();
    }
    (new Api())->handle($path);
    exit;
}

try {
    if (cove_preview() && !cove_installed()) {
        Installer::preview();
    }
    if (cove_preview() && cove_installed() && empty($_COOKIE['cove_sid']) && empty($_COOKIE['cove_skip_auto'])) {
        $demo = cove_db()->one("SELECT id FROM users WHERE username = 'demo'");
        if ($demo) {
            Auth::startSession((int)$demo['id']);
        }
    }
} catch (Throwable $e) {
    cove_log($e->getMessage());
    http_response_code(500);
    echo '<!DOCTYPE html><meta charset="utf-8"><title>FeedCove</title><body style="font-family:sans-serif;padding:32px"><h1>FeedCove could not start</h1><p>' . htmlspecialchars($e->getMessage()) . '</p></body>';
    exit;
}

$css = @filemtime(__DIR__ . '/assets/app.css') ?: time();
$js = @filemtime(__DIR__ . '/assets/app.js') ?: time();
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="en" data-theme="harbor">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>FeedCove</title>
<meta name="description" content="FeedCove is a calm, multi-user web reader for RSS, Atom, and JSON feeds.">
<link rel="icon" href="/assets/favicon.svg" type="image/svg+xml">
<link rel="stylesheet" href="/assets/app.css?v=<?= (int)$css ?>">
<script>
try {
  var t = localStorage.getItem('cove-theme');
  if (t) document.documentElement.setAttribute('data-theme', t);
  if (t === 'custom') {
    var colors = JSON.parse(localStorage.getItem('cove-custom') || 'null');
    var map = {canvas:'--canvas',shell:'--shell',sidebar:'--sidebar',list:'--list',reader:'--reader',ink:'--ink',muted:'--muted',faint:'--faint',line:'--line',line_strong:'--line-strong',accent:'--accent',on_accent:'--on-accent',accent_soft:'--accent-soft',accent_soft_ink:'--accent-soft-ink',danger:'--danger',on_danger:'--on-danger',input:'--input',code:'--code',thumb:'--thumb'};
    if (colors) {
      var css = '[data-theme="custom"]{', k;
      for (k in map) if (/^#[0-9a-fA-F]{6}$/.test(colors[k] || '')) css += map[k] + ':' + colors[k] + ';';
      css += '}';
      var s = document.createElement('style');
      s.id = 'cove-custom-style';
      s.textContent = css;
      document.head.appendChild(s);
    }
  }
} catch (e) {}
</script>
</head>
<body>
<div id="app">
  <div class="boot">
    <div class="mark" aria-hidden="true"></div>
    <p>Opening FeedCove…</p>
  </div>
</div>
<div id="toasts"></div>
<div id="modal-root"></div>
<script type="module" src="/assets/app.js?v=<?= (int)$js ?>"></script>
</body>
</html>
