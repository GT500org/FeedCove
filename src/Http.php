<?php
declare(strict_types=1);

function cove_cidr4(string $ip, string $network, int $bits): bool
{
    $ipL = ip2long($ip);
    $net = ip2long($network);
    if ($ipL === false || $net === false) {
        return false;
    }
    $mask = $bits === 0 ? 0 : (-1 << (32 - $bits));
    return (($ipL & $mask) === ($net & $mask));
}

function cove_ip_blocked(string $ip, bool $allowPrivate): bool
{
    if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
        if (cove_cidr4($ip, '0.0.0.0', 8) || cove_cidr4($ip, '169.254.0.0', 16)) {
            return true;
        }
        if ($allowPrivate) {
            return false;
        }
        return cove_cidr4($ip, '10.0.0.0', 8)
            || cove_cidr4($ip, '172.16.0.0', 12)
            || cove_cidr4($ip, '192.168.0.0', 16)
            || cove_cidr4($ip, '127.0.0.0', 8);
    }
    if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6)) {
        return true;
    }
    $n = strtolower($ip);
    if (str_starts_with($n, 'fe80:') || $n === '::') {
        return true;
    }
    if ($allowPrivate) {
        return false;
    }
    return $n === '::1' || str_starts_with($n, 'fc') || str_starts_with($n, 'fd');
}

function cove_allow_private(): bool
{
    if (!cove_installed()) {
        return false;
    }
    try {
        return Settings::get('allow_private_feeds', '0') === '1';
    } catch (Throwable) {
        return false;
    }
}

function cove_public_ips(string $url): array
{
    $parts = parse_url($url);
    if (!$parts || empty($parts['scheme']) || !in_array(strtolower((string)$parts['scheme']), ['http', 'https'], true)) {
        throw new CoveException('Use a normal web address that starts with http:// or https://.');
    }
    $host = strtolower(trim((string)($parts['host'] ?? ''), '[]'));
    if ($host === '' || $host === 'localhost' || $host === 'metadata.google.internal') {
        throw new CoveException('FeedCove will not download from that address.');
    }
    $allow = cove_allow_private();
    $ips = [];
    if (filter_var($host, FILTER_VALIDATE_IP)) {
        $ips[] = $host;
    } else {
        $v4 = @gethostbynamel($host);
        if (is_array($v4)) {
            $ips = array_merge($ips, $v4);
        }
        if (function_exists('dns_get_record')) {
            $aaaa = @dns_get_record($host, DNS_AAAA);
            if (is_array($aaaa)) {
                foreach ($aaaa as $rec) {
                    if (!empty($rec['ipv6'])) {
                        $ips[] = $rec['ipv6'];
                    }
                }
            }
        }
    }
    $ips = array_values(array_unique($ips));
    if (!$ips) {
        throw new CoveException('Could not find that website. Check the spelling and try again.');
    }
    foreach ($ips as $ip) {
        if (cove_ip_blocked($ip, $allow)) {
            throw new CoveException('FeedCove will not download from a private or local-only address. An administrator can allow home-network feeds in settings.');
        }
    }
    usort($ips, static function (string $a, string $b): int {
        $av = filter_var($a, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) ? 0 : 1;
        $bv = filter_var($b, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) ? 0 : 1;
        return $av <=> $bv;
    });
    return $ips;
}

function cove_resolve_url(string $base, string $rel): string
{
    $rel = trim($rel);
    if ($rel === '' || str_starts_with(strtolower($rel), 'javascript:') || str_starts_with($rel, 'data:')) {
        return '';
    }
    if (preg_match('#^[a-z][a-z0-9+.-]*:#i', $rel)) {
        return $rel;
    }
    $b = parse_url($base);
    if (!$b || empty($b['scheme']) || empty($b['host'])) {
        return $rel;
    }
    $scheme = $b['scheme'];
    $host = $b['host'];
    $port = isset($b['port']) ? ':' . $b['port'] : '';
    if (str_starts_with($rel, '//')) {
        return $scheme . ':' . $rel;
    }
    if (str_starts_with($rel, '/')) {
        return $scheme . '://' . $host . $port . $rel;
    }
    $path = $b['path'] ?? '/';
    $dir = str_ends_with($path, '/') ? $path : (preg_replace('#/[^/]*$#', '/', $path) ?? '/');
    $parts = [];
    foreach (explode('/', $dir . $rel) as $piece) {
        if ($piece === '' || $piece === '.') {
            continue;
        }
        if ($piece === '..') {
            array_pop($parts);
            continue;
        }
        $parts[] = $piece;
    }
    return $scheme . '://' . $host . $port . '/' . implode('/', $parts);
}

function cove_canonical_url(string $url): string
{
    $url = trim($url);
    $p = parse_url($url);
    if (!$p || empty($p['host'])) {
        return $url;
    }
    $host = strtolower($p['host']);
    $path = $p['path'] ?? '/';
    if ($path === '') {
        $path = '/';
    } elseif ($path !== '/') {
        $path = rtrim($path, '/');
    }
    $query = [];
    if (!empty($p['query'])) {
        parse_str($p['query'], $q);
        foreach ($q as $k => $v) {
            $lk = strtolower((string)$k);
            if (str_starts_with($lk, 'utm_') || in_array($lk, ['fbclid', 'gclid', 'mc_cid', 'mc_eid'], true)) {
                continue;
            }
            $query[$k] = $v;
        }
        ksort($query);
    }
    $qs = $query ? ('?' . http_build_query($query)) : '';
    return strtolower((string)($p['scheme'] ?? 'https')) . '://' . $host . $path . $qs;
}

function cove_parse_headers(string $raw): array
{
    $out = [];
    foreach (preg_split("/\r\n|\n|\r/", $raw) ?: [] as $line) {
        if (!str_contains($line, ':')) {
            continue;
        }
        [$k, $v] = explode(':', $line, 2);
        $out[strtolower(trim($k))] = trim($v);
    }
    return $out;
}

function cove_fetch(string $url, array $extraHeaders = [], int $timeout = 12): array
{
    if (!function_exists('curl_init')) {
        throw new CoveException('This PHP install is missing curl, so FeedCove cannot download feeds.');
    }
    $current = $url;
    for ($hop = 0; $hop < 5; $hop++) {
        $ips = cove_public_ips($current);
        $parts = parse_url($current);
        $host = (string)($parts['host'] ?? '');
        $scheme = strtolower((string)($parts['scheme'] ?? 'https'));
        $port = (int)($parts['port'] ?? ($scheme === 'https' ? 443 : 80));
        $ip = $ips[0];
        $resolveIp = filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6) ? '[' . $ip . ']' : $ip;
        $ch = curl_init($current);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER => true,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_TIMEOUT => $timeout,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_USERAGENT => 'FeedCove/' . COVE_VERSION . ' (web RSS reader)',
            CURLOPT_HTTPHEADER => $extraHeaders,
            CURLOPT_ENCODING => '',
            CURLOPT_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS,
            CURLOPT_REDIR_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS,
            CURLOPT_RESOLVE => [$host . ':' . $port . ':' . $resolveIp],
        ]);
        $raw = curl_exec($ch);
        if ($raw === false) {
            $err = curl_error($ch);
            curl_close($ch);
            return ['ok' => false, 'status' => 0, 'error' => $err !== '' ? 'Could not download that page. ' . $err : 'Could not download that page.', 'body' => '', 'headers' => [], 'url' => $current];
        }
        $status = (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        $hsize = (int)curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        curl_close($ch);
        $headerText = substr((string)$raw, 0, $hsize);
        $body = substr((string)$raw, $hsize);
        if (strlen($body) > 2000000) {
            $body = substr($body, 0, 2000000);
        }
        $hdrs = cove_parse_headers($headerText);
        if (in_array($status, [301, 302, 303, 307, 308], true) && !empty($hdrs['location'])) {
            $next = cove_resolve_url($current, $hdrs['location']);
            if ($next === '') {
                return ['ok' => false, 'status' => $status, 'error' => 'The site redirected somewhere FeedCove will not follow.', 'body' => '', 'headers' => $hdrs, 'url' => $current];
            }
            $current = $next;
            continue;
        }
        $ok = ($status >= 200 && $status < 300) || $status === 304;
        $error = $ok ? '' : 'The site answered with an error (' . $status . ').';
        return ['ok' => $ok, 'status' => $status, 'error' => $error, 'body' => $body, 'headers' => $hdrs, 'url' => $current];
    }
    return ['ok' => false, 'status' => 0, 'error' => 'The site redirected too many times.', 'body' => '', 'headers' => [], 'url' => $current];
}

function cove_stream(string $url, array $extraHeaders = []): never
{
    if (!function_exists('curl_init')) {
        throw new CoveException('This PHP install is missing curl.');
    }
    $allowed = strtolower((string)parse_url($url, PHP_URL_HOST));
    $current = $url;
    for ($hop = 0; $hop < 4; $hop++) {
        $host = strtolower((string)parse_url($current, PHP_URL_HOST));
        if ($host === '' || $host !== $allowed) {
            throw new CoveException('That video redirected somewhere FeedCove will not follow.');
        }
        $ips = cove_public_ips($current);
        $parts = parse_url($current);
        $scheme = strtolower((string)($parts['scheme'] ?? 'https'));
        $port = (int)($parts['port'] ?? ($scheme === 'https' ? 443 : 80));
        $ip = $ips[0];
        $resolveIp = filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6) ? '[' . $ip . ']' : $ip;
        $headers = array_merge(['User-Agent: Mozilla/5.0'], $extraHeaders);
        $range = (string)($_SERVER['HTTP_RANGE'] ?? '');
        if (preg_match('/^bytes=\d*-\d*(,\d*-\d*)*$/', $range)) {
            $headers[] = 'Range: ' . $range;
        }
        $status = 0;
        $location = '';
        $pass = [];
        $sent = false;
        $ch = curl_init($current);
        curl_setopt_array($ch, [
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_TIMEOUT => 60,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS,
            CURLOPT_RESOLVE => [$host . ':' . $port . ':' . $resolveIp],
            CURLOPT_HEADERFUNCTION => static function ($ch, string $line) use (&$status, &$location, &$pass): int {
                if (preg_match('#^HTTP/\S+\s+(\d+)#', $line, $m)) {
                    $status = (int)$m[1];
                }
                if (str_contains($line, ':')) {
                    [$name, $value] = explode(':', $line, 2);
                    $key = strtolower(trim($name));
                    $value = trim($value);
                    if ($key === 'location') {
                        $location = $value;
                    } elseif (in_array($key, ['content-type', 'content-length', 'content-range', 'accept-ranges'], true)) {
                        $pass[$key] = $value;
                    }
                }
                return strlen($line);
            },
            CURLOPT_WRITEFUNCTION => static function ($ch, string $data) use (&$status, &$pass, &$sent): int {
                if (in_array($status, [301, 302, 303, 307, 308], true)) {
                    return strlen($data);
                }
                if (!$sent) {
                    http_response_code($status >= 200 && $status < 300 ? $status : 502);
                    foreach ($pass as $key => $value) {
                        header($key . ': ' . $value);
                    }
                    $sent = true;
                }
                echo $data;
                return strlen($data);
            },
        ]);
        $ok = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);
        if (in_array($status, [301, 302, 303, 307, 308], true) && $location !== '') {
            $next = cove_resolve_url($current, $location);
            if ($next === '') {
                throw new CoveException('That video redirected somewhere FeedCove will not follow.');
            }
            $current = $next;
            continue;
        }
        if ($ok === false && !$sent) {
            throw new CoveException($err !== '' ? 'Could not load that video. ' . $err : 'Could not load that video.');
        }
        exit;
    }
    throw new CoveException('That video redirected too many times.');
}

function cove_xpath_literal(string $s): string
{
    if (!str_contains($s, "'")) {
        return "'" . $s . "'";
    }
    $bits = explode("'", $s);
    $parts = [];
    $last = count($bits) - 1;
    foreach ($bits as $i => $bit) {
        if ($bit !== '') {
            $parts[] = "'" . $bit . "'";
        }
        if ($i !== $last) {
            $parts[] = "\"'\"";
        }
    }
    return 'concat(' . implode(',', $parts) . ')';
}

function cove_css_compound(string $c): string
{
    if (!preg_match('/^(\*|[a-zA-Z][a-zA-Z0-9_-]*)?(#[A-Za-z_][\w-]*)?((?:\.[\w-]+)+)?$/', $c, $m)) {
        throw new CoveException('FeedCove does not understand the selector "' . $c . '". Use a tag, a class like .post, an id like #main, or an XPath that starts with //.');
    }
    $tag = ($m[1] ?? '') !== '' ? $m[1] : '*';
    $pred = [];
    if (!empty($m[2])) {
        $pred[] = '@id=' . cove_xpath_literal(substr($m[2], 1));
    }
    if (!empty($m[3])) {
        foreach (explode('.', substr($m[3], 1)) as $class) {
            if ($class === '') {
                continue;
            }
            $pred[] = "contains(concat(' ', normalize-space(@class), ' '), " . cove_xpath_literal(' ' . $class . ' ') . ')';
        }
    }
    return $pred ? $tag . '[' . implode(' and ', $pred) . ']' : $tag;
}

function cove_css_to_xpath(string $css): string
{
    $css = trim($css);
    if ($css === '') {
        throw new CoveException('The selector is empty.');
    }
    if (str_starts_with($css, '/') || str_starts_with($css, '(/') || str_starts_with($css, './/')) {
        return $css;
    }
    $tokens = [];
    $buf = '';
    $len = strlen($css);
    for ($i = 0; $i < $len; $i++) {
        $ch = $css[$i];
        if ($ch === '>' || $ch === '+') {
            if (trim($buf) !== '') {
                $tokens[] = trim($buf);
                $buf = '';
            }
            $tokens[] = $ch;
            continue;
        }
        if (ctype_space($ch)) {
            if (trim($buf) !== '') {
                $tokens[] = trim($buf);
                $buf = '';
            }
            if ($tokens && !in_array(end($tokens), [' ', '>', '+'], true)) {
                $tokens[] = ' ';
            }
            continue;
        }
        $buf .= $ch;
    }
    if (trim($buf) !== '') {
        $tokens[] = trim($buf);
    }
    $xpath = '';
    $first = true;
    $comb = null;
    foreach ($tokens as $tok) {
        if ($tok === ' ' || $tok === '>' || $tok === '+') {
            $comb = $tok;
            continue;
        }
        $piece = cove_css_compound($tok);
        if ($first) {
            $xpath = './/' . $piece;
            $first = false;
            continue;
        }
        if ($comb === '>') {
            $xpath .= '/' . $piece;
        } elseif ($comb === '+') {
            $xpath .= '/following-sibling::*[1][self::' . $piece . ']';
        } else {
            $xpath .= '//' . $piece;
        }
    }
    return $xpath === '' ? './/*' : $xpath;
}

function cove_http_url(string $url): bool
{
    $url = trim($url);
    if ($url === '' || strlen($url) > 2000) {
        return false;
    }
    if (preg_match('/[\x00-\x1F\x7F]/', $url)) {
        return false;
    }
    $parts = parse_url($url);
    if (!$parts || empty($parts['scheme']) || empty($parts['host']) || isset($parts['user']) || isset($parts['pass'])) {
        return false;
    }
    return in_array(strtolower((string)$parts['scheme']), ['http', 'https'], true);
}

function cove_uploaded_text(string $field, int $maxBytes, string $tooBig = 'That file is too large.'): string
{
    if (!isset($_FILES[$field]) || !is_array($_FILES[$field])) {
        return '';
    }
    $file = $_FILES[$field];
    foreach (['name', 'type', 'tmp_name', 'error', 'size'] as $key) {
        if (isset($file[$key]) && is_array($file[$key])) {
            throw new CoveException('Upload one file at a time.');
        }
    }
    $err = (int)($file['error'] ?? UPLOAD_ERR_NO_FILE);
    if ($err === UPLOAD_ERR_NO_FILE) {
        return '';
    }
    if ($err === UPLOAD_ERR_INI_SIZE || $err === UPLOAD_ERR_FORM_SIZE) {
        throw new CoveException($tooBig);
    }
    if ($err !== UPLOAD_ERR_OK) {
        throw new CoveException('The upload did not finish. Try it again.');
    }
    $tmp = (string)($file['tmp_name'] ?? '');
    $name = (string)($file['name'] ?? '');
    if ($tmp === '' || str_contains($tmp, "\0") || str_contains($name, "\0") || !is_uploaded_file($tmp)) {
        throw new CoveException('That upload was not accepted.');
    }
    $size = filesize($tmp);
    if ($size === false || $size > $maxBytes) {
        throw new CoveException($tooBig);
    }
    if ($size < 1) {
        throw new CoveException('That file is empty.');
    }
    $raw = file_get_contents($tmp, false, null, 0, $maxBytes + 1);
    if (!is_string($raw) || strlen($raw) > $maxBytes) {
        throw new CoveException($tooBig);
    }
    if (str_contains($raw, "\0")) {
        throw new CoveException('That file is not a text file FeedCove can read.');
    }
    return $raw;
}

function cove_collect_parts(int $userId, string $kind, array $body, int $maxBytes): ?string
{
    $token = (string)($body['token'] ?? '');
    $part = (int)($body['part'] ?? 0);
    $parts = (int)($body['parts'] ?? 0);
    $chunk = (string)($body['chunk'] ?? '');
    if (!preg_match('/^[a-f0-9]{16}$/', $token)) {
        throw new CoveException('The import id was not valid.');
    }
    if ($part < 1 || $parts < 1 || $part > $parts || $parts > 4000) {
        throw new CoveException('The import was sent out of order.');
    }
    if (strlen($chunk) > 8000) {
        throw new CoveException('One piece of the import was too large.');
    }
    if ($kind !== 'opml' && $kind !== 'rules') {
        throw new CoveException('Unknown import.');
    }
    $base = COVE_ROOT . '/data/imports';
    if (!is_dir($base) && !@mkdir($base, 0775, true)) {
        $why = error_get_last()['message'] ?? 'the data folder is not writable';
        throw new CoveException('FeedCove could not prepare the import. ' . $why);
    }
    foreach (glob($base . '/*', GLOB_ONLYDIR) ?: [] as $old) {
        $mtime = @filemtime($old);
        if ($mtime !== false && $mtime < time() - 3600) {
            cove_wipe_import_dir($old);
        }
    }
    $dir = $base . '/' . $userId . '-' . $kind . '-' . $token;
    if (!is_dir($dir) && !@mkdir($dir, 0775, true)) {
        $why = error_get_last()['message'] ?? 'the data folder is not writable';
        throw new CoveException('FeedCove could not prepare the import. ' . $why);
    }
    if (file_put_contents($dir . '/' . $part, $chunk, LOCK_EX) === false) {
        $why = error_get_last()['message'] ?? 'the data folder is not writable';
        throw new CoveException('FeedCove could not store one piece of the import. ' . $why);
    }
    if ($part < $parts) {
        return null;
    }
    $all = '';
    try {
        for ($i = 1; $i <= $parts; $i++) {
            $piece = @file_get_contents($dir . '/' . $i);
            if (!is_string($piece)) {
                throw new CoveException('A piece of the import did not arrive. Try the file again.');
            }
            $all .= $piece;
            if (strlen($all) > $maxBytes) {
                throw new CoveException('That file is too large.');
            }
        }
    } finally {
        cove_wipe_import_dir($dir);
    }
    return $all;
}

function cove_wipe_import_dir(string $dir): void
{
    $base = realpath(COVE_ROOT . '/data/imports');
    $target = realpath($dir);
    if ($base === false || $target === false || !str_starts_with($target, $base . DIRECTORY_SEPARATOR)) {
        return;
    }
    foreach (scandir($target) ?: [] as $name) {
        if (preg_match('/^\d+$/', $name)) {
            @unlink($target . DIRECTORY_SEPARATOR . $name);
        }
    }
    @rmdir($target);
}

function cove_check_regex(string $pattern): void
{
    if (mb_strlen($pattern) > 200) {
        throw new CoveException('That regular expression is too long.');
    }
    if (preg_match('/(?:\*|\+)\s*(?:\*|\+|\{)/', $pattern) || preg_match('/\([^()]{0,80}[+*][^()]{0,80}\)[+*{]/', $pattern)) {
        throw new CoveException('That regular expression is too open-ended. Use a simpler pattern.');
    }
    if (@preg_match('#' . str_replace('#', '\#', $pattern) . '#iu', '') === false) {
        throw new CoveException('That regular expression is not valid.');
    }
}
function cove_block_external_entities(): void
{
    libxml_set_external_entity_loader(static function (?string $public, string $system, array $context) {
        return null;
    });
}

function cove_xml_document(string $xml, int $maxBytes = 5000000): DOMDocument
{
    if (strlen($xml) > $maxBytes) {
        throw new CoveException('That file is too large.');
    }
    $xml = preg_replace('/^\xEF\xBB\xBF/', '', $xml) ?? $xml;
    if (preg_match('/<!DOCTYPE|<!ENTITY/i', $xml)) {
        throw new CoveException('That file is not a plain OPML subscription list.');
    }
    cove_block_external_entities();
    $dom = new DOMDocument();
    $prev = libxml_use_internal_errors(true);
    $ok = $dom->loadXML($xml, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
    libxml_clear_errors();
    libxml_use_internal_errors($prev);
    if (!$ok || !$dom->documentElement) {
        throw new CoveException('That file is not a plain OPML subscription list.');
    }
    return $dom;
}

function cove_dom(string $markup, bool $html): DOMDocument
{
    cove_block_external_entities();
    $dom = new DOMDocument();
    $prev = libxml_use_internal_errors(true);
    if ($html) {
        $dom->loadHTML('<?xml encoding="UTF-8">' . $markup, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
    } else {
        $dom->loadXML($markup, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
    }
    libxml_clear_errors();
    libxml_use_internal_errors($prev);
    return $dom;
}

function cove_inner_html(DOMNode $node): string
{
    $html = '';
    foreach ($node->childNodes as $child) {
        $html .= $node->ownerDocument->saveHTML($child);
    }
    return $html;
}

function cove_has_element_child(DOMNode $node): bool
{
    foreach ($node->childNodes as $child) {
        if ($child instanceof DOMElement) {
            return true;
        }
    }
    return false;
}

const COVE_ALLOWED = [
    'p' => [], 'br' => [], 'h1' => [], 'h2' => [], 'h3' => [], 'h4' => [],
    'ul' => [], 'ol' => [], 'li' => [], 'blockquote' => [], 'pre' => [], 'code' => [],
    'a' => ['href', 'title'], 'img' => ['src', 'alt', 'title'],
    'figure' => [], 'figcaption' => [], 'strong' => [], 'em' => [], 'b' => [], 'i' => [],
    'hr' => [], 'table' => [], 'thead' => [], 'tbody' => [], 'tr' => [],
    'th' => ['colspan', 'rowspan'], 'td' => ['colspan', 'rowspan'],
    'audio' => ['src'], 'source' => ['src', 'type'],
    'video' => ['src', 'poster'],
    'iframe' => ['src', 'title', 'allow', 'allowfullscreen'],
    'div' => [], 'span' => [], 'sub' => [], 'sup' => [],
];

function cove_safe_url(string $url, bool $image = false): string
{
    $url = trim($url);
    if ($image && preg_match('#^data:image/(png|jpeg|jpg|gif|webp);base64,[a-z0-9+/=\s]+$#i', $url)) {
        return $url;
    }
    if (preg_match('#^https?://#i', $url)) {
        return $url;
    }
    if (!$image && preg_match('#^mailto:#i', $url)) {
        return $url;
    }
    return '';
}

function cove_iframe_src(string $url): string
{
    $url = cove_safe_url($url);
    if ($url === '') {
        return '';
    }
    $host = strtolower((string)parse_url($url, PHP_URL_HOST));
    $allowed = ['www.youtube.com', 'youtube.com', 'www.youtube-nocookie.com', 'youtube-nocookie.com', 'player.vimeo.com'];
    return in_array($host, $allowed, true) ? $url : '';
}

function cove_append_clean(DOMNode $parent, ?DOMNode $clean): void
{
    if (!$clean) {
        return;
    }
    if ($clean instanceof DOMDocumentFragment && !$clean->hasChildNodes()) {
        return;
    }
    $parent->appendChild($clean);
}

function cove_sanitize_node(DOMNode $node, DOMDocument $out): ?DOMNode
{
    if ($node instanceof DOMText) {
        return $out->createTextNode($node->textContent);
    }
    if (!$node instanceof DOMElement) {
        return null;
    }
    $tag = strtolower($node->nodeName);
    if (in_array($tag, ['script', 'style', 'noscript', 'object', 'embed'], true)) {
        return null;
    }
    if (!isset(COVE_ALLOWED[$tag])) {
        $frag = $out->createDocumentFragment();
        foreach ($node->childNodes as $child) {
            cove_append_clean($frag, cove_sanitize_node($child, $out));
        }
        return $frag->hasChildNodes() ? $frag : null;
    }
    $el = $out->createElement($tag);
    foreach (COVE_ALLOWED[$tag] as $attr) {
        if (!$node->hasAttribute($attr)) {
            continue;
        }
        $val = $node->getAttribute($attr);
        if ($attr === 'href') {
            $val = cove_safe_url($val);
            if ($val === '') {
                continue;
            }
        } elseif ($attr === 'src' && $tag === 'img') {
            $val = cove_safe_url($val, true);
            if ($val === '') {
                continue;
            }
        } elseif ($attr === 'src' && ($tag === 'audio' || $tag === 'source' || $tag === 'video')) {
            $val = cove_safe_url($val);
            if ($val === '') {
                continue;
            }
        } elseif ($attr === 'poster' && $tag === 'video') {
            $val = cove_safe_url($val, true);
            if ($val === '') {
                continue;
            }
        } elseif ($attr === 'src' && $tag === 'iframe') {
            $val = cove_iframe_src($val);
            if ($val === '') {
                return null;
            }
        } elseif (in_array($attr, ['colspan', 'rowspan'], true)) {
            $val = (string)max(1, (int)$val);
        }
        $el->setAttribute($attr, $val);
    }
    if ($tag === 'a') {
        $el->setAttribute('rel', 'noopener noreferrer');
        $el->setAttribute('target', '_blank');
    }
    if ($tag === 'audio' || $tag === 'video') {
        $el->setAttribute('controls', 'controls');
        $el->setAttribute('preload', 'metadata');
        $el->setAttribute('playsinline', 'playsinline');
    }
    if ($tag === 'iframe') {
        $el->setAttribute('allowfullscreen', 'allowfullscreen');
        $el->setAttribute('loading', 'lazy');
    }
    foreach ($node->childNodes as $child) {
        cove_append_clean($el, cove_sanitize_node($child, $out));
    }
    return $el;
}

function cove_sanitize_html(string $html): string
{
    $html = cove_utf8($html);
    if (trim($html) === '') {
        return '';
    }
    if (strlen($html) > 400000) {
        $html = substr($html, 0, 400000);
    }
    $dom = cove_dom($html, true);
    $out = new DOMDocument('1.0', 'UTF-8');
    $root = $out->createElement('div');
    $out->appendChild($root);
    $body = $dom->getElementsByTagName('body')->item(0);
    $source = $body ?: $dom->documentElement;
    if ($source) {
        foreach ($source->childNodes as $child) {
            cove_append_clean($root, cove_sanitize_node($child, $out));
        }
    }
    return trim(cove_inner_html($root));
}

function cove_plain(string $html, int $limit = 280): string
{
    $text = trim(html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    $text = preg_replace('/\s+/u', ' ', $text) ?? $text;
    if (mb_strlen($text) > $limit) {
        $text = rtrim(mb_substr($text, 0, $limit - 1)) . '…';
    }
    return $text;
}

function cove_rich(string $raw): string
{
    $raw = trim(cove_utf8($raw));
    if ($raw === '') {
        return '';
    }
    if (preg_match('/<\/?[a-z][\s\S]*>/i', $raw) !== 1) {
        $chunks = preg_split("/\n{2,}/", $raw) ?: [$raw];
        $html = '';
        foreach ($chunks as $chunk) {
            $chunk = trim($chunk);
            if ($chunk === '') {
                continue;
            }
            $html .= '<p>' . nl2br(htmlspecialchars($chunk, ENT_QUOTES | ENT_HTML5, 'UTF-8')) . '</p>';
        }
        return $html;
    }
    return cove_sanitize_html($raw);
}

function cove_first_image(string $html): string
{
    if (!preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $html, $m)) {
        return '';
    }
    return cove_safe_url(html_entity_decode($m[1], ENT_QUOTES | ENT_HTML5, 'UTF-8'), true);
}

function cove_guid(string $guid): string
{
    $guid = trim($guid);
    if ($guid === '') {
        return '';
    }
    return strlen($guid) <= 180 ? $guid : 'h:' . hash('sha256', $guid);
}

function cove_match_text(bool $regex, string $op, string $haystack, string $needle): bool
{
    if ($regex || $op === 'regex') {
        $ok = @preg_match('#' . str_replace('#', '\#', $needle) . '#iu', $haystack);
        return $ok === 1;
    }
    $hay = mb_strtolower($haystack);
    $n = mb_strtolower($needle);
    return match ($op) {
        'equals', 'is' => $hay === $n,
        'starts' => $n === '' || str_starts_with($hay, $n),
        'ends' => $n === '' || str_ends_with($hay, $n),
        'not_contains' => $n === '' || !str_contains($hay, $n),
        default => $n === '' || str_contains($hay, $n),
    };
}

function cove_like(string $q): string
{
    $q = mb_strtolower($q);
    $q = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q);
    return '%' . $q . '%';
}

function cove_intish(array $row, array $keys): array
{
    foreach ($keys as $key) {
        if (array_key_exists($key, $row) && $row[$key] !== null && $row[$key] !== '') {
            $row[$key] = (int)$row[$key];
        }
    }
    return $row;
}

function cove_mail(string $to, string $subject, string $body): bool
{
    $from = 'cove@localhost';
    $site = 'FeedCove';
    try {
        if (cove_installed()) {
            $from = Settings::get('mail_from', $from) ?: $from;
            $site = Settings::get('site_name', $site) ?: $site;
        }
    } catch (Throwable) {
    }
    $from = str_replace(["\r", "\n"], '', $from);
    $site = str_replace(["\r", "\n"], '', $site);
    $headers = 'From: ' . $site . ' <' . $from . ">\r\nMIME-Version: 1.0\r\nContent-Type: text/plain; charset=UTF-8\r\n";
    return @mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, $headers);
}

function cove_random_password(): string
{
    $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789';
    $out = '';
    $bytes = random_bytes(12);
    $max = strlen($alphabet);
    for ($i = 0; $i < 12; $i++) {
        $out .= $alphabet[ord($bytes[$i]) % $max];
    }
    return $out;
}
