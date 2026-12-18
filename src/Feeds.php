<?php
declare(strict_types=1);

final class Feeds
{
    public static function childEl(DOMElement $el, string $local): ?DOMElement
    {
        foreach ($el->childNodes as $child) {
            if ($child instanceof DOMElement && strtolower($child->localName) === strtolower($local)) {
                return $child;
            }
        }
        return null;
    }

    public static function childText(DOMElement $el, string $local): string
    {
        $node = self::childEl($el, $local);
        return $node ? trim($node->textContent) : '';
    }

    public static function richFrom(DOMElement $el): string
    {
        $type = strtolower($el->getAttribute('type'));
        if ($type === 'xhtml' || cove_has_element_child($el)) {
            return cove_inner_html($el);
        }
        return $el->textContent;
    }

    public static function parse(string $body, string $url): array
    {
        $body = preg_replace('/^\xEF\xBB\xBF/', '', $body) ?? $body;
        $trim = ltrim($body);
        if ($trim === '') {
            throw new CoveException('The feed was empty.');
        }
        if ($trim[0] === '{') {
            return self::parseJson($body, $url);
        }
        $dom = cove_dom($body, false);
        if (!$dom->documentElement) {
            throw new CoveException('That did not look like an RSS, Atom, or JSON feed.');
        }
        $root = strtolower($dom->documentElement->localName);
        if (!in_array($root, ['rss', 'feed', 'rdf'], true)) {
            throw new CoveException('That did not look like an RSS or Atom feed.');
        }
        $title = '';
        $site = '';
        $description = '';
        $language = '';
        $channel = self::childEl($dom->documentElement, 'channel') ?: $dom->documentElement;
        $title = self::childText($channel, 'title');
        $description = self::childText($channel, 'subtitle') ?: self::childText($channel, 'description');
        $language = self::childText($channel, 'language');
        $site = self::childText($channel, 'link');
        foreach ($channel->childNodes as $child) {
            if (!$child instanceof DOMElement) {
                continue;
            }
            if (strtolower($child->localName) === 'link' && $child->hasAttribute('href')) {
                $rel = $child->getAttribute('rel') ?: 'alternate';
                if ($rel === 'alternate' && $site === '') {
                    $site = $child->getAttribute('href');
                }
            }
        }
        if ($language === '') {
            $language = $dom->documentElement->getAttribute('xml:lang') ?: $channel->getAttribute('xml:lang');
        }
        $icon = self::channelIcon($channel, $url);
        $items = [];
        foreach ($dom->getElementsByTagName('*') as $el) {
            if (!$el instanceof DOMElement) {
                continue;
            }
            $local = strtolower($el->localName);
            if ($local !== 'item' && $local !== 'entry') {
                continue;
            }
            $items[] = self::parseEntry($el, $url, $language);
            if (count($items) >= 60) {
                break;
            }
        }
        if ($title === '') {
            $title = parse_url($url, PHP_URL_HOST) ?: 'Untitled feed';
        }
        return [
            'title' => cove_plain($title, 240),
            'site_url' => $site,
            'description' => cove_plain($description, 500),
            'language' => substr($language, 0, 32),
            'icon' => $icon,
            'items' => $items,
        ];
    }

    private static function channelIcon(DOMElement $channel, string $feedUrl): string
    {
        foreach ($channel->childNodes as $child) {
            if (!$child instanceof DOMElement) {
                continue;
            }
            $local = strtolower($child->localName);
            if ($local === 'icon' || $local === 'logo') {
                $abs = cove_resolve_url($feedUrl, trim($child->textContent));
                if (cove_http_url($abs)) {
                    return $abs;
                }
            }
            if ($local === 'image') {
                $abs = cove_resolve_url($feedUrl, self::childText($child, 'url'));
                if (cove_http_url($abs)) {
                    return $abs;
                }
            }
            if ($local === 'link' && $child->hasAttribute('href')) {
                $rel = strtolower($child->getAttribute('rel'));
                if (str_contains($rel, 'icon')) {
                    $abs = cove_resolve_url($feedUrl, $child->getAttribute('href'));
                    if (cove_http_url($abs)) {
                        return $abs;
                    }
                }
            }
        }
        return '';
    }

    public static function faviconGuess(string $url): string
    {
        $url = trim($url);
        if (!cove_http_url($url)) {
            return '';
        }
        $parts = parse_url($url);
        $host = (string)($parts['host'] ?? '');
        if ($host === '') {
            return '';
        }
        $scheme = strtolower((string)($parts['scheme'] ?? 'https'));
        $port = isset($parts['port']) ? ':' . (int)$parts['port'] : '';
        return $scheme . '://' . $host . $port . '/favicon.ico';
    }

    private static function parseEntry(DOMElement $el, string $feedUrl, string $feedLang): array
    {
        $title = self::childText($el, 'title');
        $link = '';
        $guid = self::childText($el, 'guid');
        if ($guid === '') {
            $guid = self::childText($el, 'id');
        }
        foreach ($el->childNodes as $child) {
            if (!$child instanceof DOMElement) {
                continue;
            }
            $local = strtolower($child->localName);
            if ($local === 'link') {
                if ($child->hasAttribute('href')) {
                    $rel = $child->getAttribute('rel') ?: 'alternate';
                    if ($rel === 'alternate' && $link === '') {
                        $link = $child->getAttribute('href');
                    }
                } elseif ($link === '') {
                    $link = trim($child->textContent);
                }
            }
            if ($local === 'enclosure' || $local === 'content') {
                // handled below
            }
        }
        if ($link === '' && filter_var($guid, FILTER_VALIDATE_URL)) {
            $link = $guid;
        }
        $link = $link !== '' ? cove_resolve_url($feedUrl, $link) : '';
        $author = self::childText($el, 'creator');
        if ($author === '') {
            $author = self::childText($el, 'author');
            $authorEl = self::childEl($el, 'author');
            if ($authorEl && self::childText($authorEl, 'name') !== '') {
                $author = self::childText($authorEl, 'name');
            }
        }
        $content = '';
        $encoded = self::childEl($el, 'encoded');
        if ($encoded) {
            $content = self::richFrom($encoded);
        }
        if ($content === '') {
            $contentEl = self::childEl($el, 'content');
            if ($contentEl && strtolower($contentEl->localName) === 'content' && !$contentEl->hasAttribute('url')) {
                $content = self::richFrom($contentEl);
            }
        }
        $summary = '';
        $summaryEl = self::childEl($el, 'summary') ?: self::childEl($el, 'description');
        if ($summaryEl) {
            $summary = self::richFrom($summaryEl);
        }
        if ($content === '') {
            $content = $summary;
        }
        $image = '';
        $audio = ['', ''];
        $video = ['', ''];
        foreach ($el->getElementsByTagName('*') as $node) {
            if (!$node instanceof DOMElement) {
                continue;
            }
            $local = strtolower($node->localName);
            if ($local === 'thumbnail' && $image === '' && $node->getAttribute('url') !== '') {
                $image = $node->getAttribute('url');
            }
            if ($local === 'content' && $node->getAttribute('url') !== '') {
                $medium = strtolower($node->getAttribute('medium'));
                $type = strtolower($node->getAttribute('type'));
                $u = $node->getAttribute('url');
                if ($image === '' && ($medium === 'image' || str_starts_with($type, 'image/'))) {
                    $image = $u;
                }
                if ($medium === 'audio' || str_starts_with($type, 'audio/')) {
                    $audio = [$u, $type];
                }
                if ($medium === 'video' || str_starts_with($type, 'video/') || ($video[0] === '' && self::looksLikeVideo($u))) {
                    $video = [$u, $type !== '' ? $type : 'video/mp4'];
                }
            }
            if ($local === 'enclosure') {
                $type = strtolower($node->getAttribute('type'));
                $u = $node->getAttribute('url');
                if (str_starts_with($type, 'audio/')) {
                    $audio = [$u, $type];
                } elseif (str_starts_with($type, 'video/') || ($video[0] === '' && self::looksLikeVideo($u))) {
                    $video = [$u, $type !== '' ? $type : 'video/mp4'];
                } elseif ($image === '' && str_starts_with($type, 'image/')) {
                    $image = $u;
                }
            }
            if ($local === 'link' && strtolower($node->getAttribute('rel')) === 'enclosure' && $video[0] === '') {
                $type = strtolower($node->getAttribute('type'));
                $u = $node->getAttribute('href');
                if ($u !== '' && (str_starts_with($type, 'video/') || self::looksLikeVideo($u))) {
                    $video = [$u, $type !== '' ? $type : 'video/mp4'];
                }
            }
            if ($local === 'videoid' && $video[0] === '') {
                $id = trim($node->textContent);
                if ($id !== '') {
                    $video = ['https://www.youtube.com/watch?v=' . $id, 'video/youtube'];
                }
            }
            if ($local === 'image' && $image === '' && $node->getAttribute('href') !== '') {
                $image = $node->getAttribute('href');
            }
        }
        if ($image === '') {
            $image = cove_first_image($content);
        }
        if ($image !== '') {
            $image = cove_resolve_url($link !== '' ? $link : $feedUrl, $image);
        }
        $when = self::childText($el, 'published') ?: self::childText($el, 'pubdate') ?: self::childText($el, 'updated') ?: self::childText($el, 'date');
        $published = self::normalizeDate($when);
        $lang = $el->getAttribute('xml:lang') ?: $feedLang;
        if ($video[0] === '' && preg_match('#(?:youtube\.com/watch\?v=|youtu\.be/)([A-Za-z0-9_-]{6,})#', $link, $m)) {
            $video = [$link, 'video/youtube'];
        }
        if ($video[0] === '') {
            $found = self::videoInHtml($content . ' ' . $summary);
            if ($found !== '') {
                $video = [$found, 'video/mp4'];
            }
        }
        if ($guid === '') {
            $guid = $link !== '' ? $link : hash('sha256', $title . '|' . $published);
        }
        return self::normalizeItem([
            'guid' => $guid,
            'url' => $link,
            'title' => $title !== '' ? $title : '(untitled)',
            'author' => $author,
            'summary' => $summary,
            'content' => $content,
            'image' => $image,
            'published_at' => $published,
            'language' => substr($lang, 0, 32),
            'audio_url' => $audio[0],
            'audio_type' => $audio[1],
            'video_url' => $video[0],
            'video_type' => $video[1],
        ], $link !== '' ? $link : $feedUrl);
    }

    public static function parseJson(string $body, string $url): array
    {
        $data = json_decode($body, true);
        if (!is_array($data) || empty($data['items']) || !is_array($data['items'])) {
            throw new CoveException('That did not look like a JSON Feed.');
        }
        $items = [];
        foreach ($data['items'] as $item) {
            if (!is_array($item)) {
                continue;
            }
            $content = (string)($item['content_html'] ?? '');
            if ($content === '' && isset($item['content_text'])) {
                $content = (string)$item['content_text'];
            }
            $authors = $item['authors'] ?? [];
            $author = '';
            if (is_array($authors) && isset($authors[0]['name'])) {
                $author = (string)$authors[0]['name'];
            } elseif (isset($item['author']['name'])) {
                $author = (string)$item['author']['name'];
            }
            $audio = ['', ''];
            $video = ['', ''];
            foreach ($item['attachments'] ?? [] as $att) {
                if (!is_array($att)) {
                    continue;
                }
                $type = strtolower((string)($att['mime_type'] ?? ''));
                $u = (string)($att['url'] ?? '');
                if ($u === '') {
                    continue;
                }
                if (str_starts_with($type, 'audio/') && $audio[0] === '') {
                    $audio = [$u, $type];
                }
                if (str_starts_with($type, 'video/') && $video[0] === '') {
                    $video = [$u, $type];
                } elseif ($video[0] === '' && self::looksLikeVideo($u)) {
                    $video = [$u, 'video/mp4'];
                }
            }
            $link = (string)($item['url'] ?? $item['external_url'] ?? '');
            $image = (string)($item['image'] ?? $item['banner_image'] ?? '');
            if ($image === '') {
                $image = cove_first_image($content);
            }
            $items[] = self::normalizeItem([
                'guid' => (string)($item['id'] ?? $link),
                'url' => $link,
                'title' => (string)($item['title'] ?? '(untitled)'),
                'author' => $author,
                'summary' => (string)($item['summary'] ?? ''),
                'content' => $content,
                'image' => $image,
                'published_at' => self::normalizeDate((string)($item['date_published'] ?? $item['date_modified'] ?? '')),
                'language' => (string)($item['language'] ?? ($data['language'] ?? '')),
                'audio_url' => $audio[0],
                'audio_type' => $audio[1],
                'video_url' => $video[0],
                'video_type' => $video[1],
            ], $link !== '' ? $link : $url);
            if (count($items) >= 60) {
                break;
            }
        }
        return [
            'title' => cove_plain((string)($data['title'] ?? 'Untitled feed'), 240),
            'site_url' => (string)($data['home_page_url'] ?? ''),
            'description' => cove_plain((string)($data['description'] ?? ''), 500),
            'language' => substr((string)($data['language'] ?? ''), 0, 32),
            'icon' => (string)($data['favicon'] ?? $data['icon'] ?? ''),
            'items' => $items,
        ];
    }

    private static function normalizeItem(array $item, string $base): array
    {
        $content = cove_rich((string)$item['content']);
        if (strlen($content) > 350000) {
            $content = substr($content, 0, 350000);
        }
        $summarySrc = (string)$item['summary'] !== '' ? (string)$item['summary'] : $content;
        $item['content'] = $content;
        $item['summary'] = cove_plain($summarySrc, 360);
        $item['title'] = cove_plain((string)$item['title'], 300);
        if ($item['title'] === '') {
            $item['title'] = '(untitled)';
        }
        $item['author'] = cove_plain((string)$item['author'], 180);
        if ($item['image'] !== '') {
            $item['image'] = cove_resolve_url($base, (string)$item['image']);
        }
        if ($item['audio_url'] !== '') {
            $item['audio_url'] = cove_resolve_url($base, (string)$item['audio_url']);
        }
        if ($item['video_url'] !== '' && !str_contains((string)$item['video_url'], 'youtube.com') && !str_contains((string)$item['video_url'], 'youtu.be')) {
            $item['video_url'] = cove_resolve_url($base, (string)$item['video_url']);
        }
        $item['language'] = substr((string)$item['language'], 0, 32);
        return $item;
    }

    private static function normalizeDate(string $raw): string
    {
        $raw = trim($raw);
        if ($raw === '') {
            return cove_now();
        }
        $ts = strtotime($raw);
        if ($ts === false) {
            return cove_now();
        }
        return gmdate('Y-m-d H:i:s', $ts);
    }

    public static function scrape(string $pageUrl, array $cfg): array
    {
        $res = cove_fetch($pageUrl, [], 15);
        if (!$res['ok']) {
            throw new CoveException($res['error'] !== '' ? $res['error'] : 'Could not open that page.');
        }
        $dom = cove_dom($res['body'], true);
        $xp = new DOMXPath($dom);
        $itemSel = (string)($cfg['item'] ?? 'article');
        $xpath = cove_css_to_xpath($itemSel);
        $nodes = $xp->query($xpath);
        if (!$nodes || $nodes->length === 0) {
            throw new CoveException('No stories matched that item selector. Try a simpler one, such as article or .post.');
        }
        $items = [];
        foreach ($nodes as $node) {
            if (!$node instanceof DOMElement) {
                continue;
            }
            $title = self::scrapeText($xp, $node, (string)($cfg['title'] ?? 'h2'));
            $link = self::scrapeLink($xp, $node, (string)($cfg['link'] ?? 'a'), $res['url']);
            $content = self::scrapeHtml($xp, $node, (string)($cfg['content'] ?? ''));
            if ($content === '') {
                $content = '<p>' . htmlspecialchars($title, ENT_QUOTES | ENT_HTML5, 'UTF-8') . '</p>';
            }
            $date = self::scrapeText($xp, $node, (string)($cfg['date'] ?? ''));
            $image = self::scrapeAttr($xp, $node, (string)($cfg['image'] ?? 'img'), 'src', $res['url']);
            $author = self::scrapeText($xp, $node, (string)($cfg['author'] ?? ''));
            if ($title === '' && $link === '') {
                continue;
            }
            $items[] = self::normalizeItem([
                'guid' => $link !== '' ? $link : $title,
                'url' => $link,
                'title' => $title !== '' ? $title : $link,
                'author' => $author,
                'summary' => '',
                'content' => $content,
                'image' => $image,
                'published_at' => self::normalizeDate($date),
                'language' => '',
                'audio_url' => '',
                'audio_type' => '',
                'video_url' => '',
                'video_type' => '',
            ], $res['url']);
            if (count($items) >= 40) {
                break;
            }
        }
        if (!$items) {
            throw new CoveException('The selectors found boxes on the page, but not titles or links inside them.');
        }
        $pageTitle = '';
        $t = $dom->getElementsByTagName('title')->item(0);
        if ($t) {
            $pageTitle = cove_plain($t->textContent, 180);
        }
        return [
            'title' => $pageTitle !== '' ? $pageTitle : (parse_url($pageUrl, PHP_URL_HOST) ?: 'Scraped page'),
            'site_url' => $pageUrl,
            'description' => 'Collected from the page with selectors.',
            'language' => '',
            'items' => $items,
        ];
    }

    private static function scrapeText(DOMXPath $xp, DOMElement $ctx, string $sel): string
    {
        if ($sel === '') {
            return '';
        }
        $node = self::scrapeNode($xp, $ctx, $sel);
        return $node ? trim(preg_replace('/\s+/u', ' ', $node->textContent) ?? '') : '';
    }

    private static function scrapeHtml(DOMXPath $xp, DOMElement $ctx, string $sel): string
    {
        if ($sel === '') {
            return '';
        }
        $node = self::scrapeNode($xp, $ctx, $sel);
        return $node ? cove_inner_html($node) : '';
    }

    private static function scrapeLink(DOMXPath $xp, DOMElement $ctx, string $sel, string $base): string
    {
        $node = self::scrapeNode($xp, $ctx, $sel !== '' ? $sel : 'a');
        if (!$node instanceof DOMElement) {
            return '';
        }
        $href = $node->getAttribute('href');
        if ($href === '' && strtolower($node->nodeName) !== 'a') {
            $a = $node->getElementsByTagName('a')->item(0);
            if ($a instanceof DOMElement) {
                $href = $a->getAttribute('href');
            }
        }
        return $href !== '' ? cove_resolve_url($base, $href) : '';
    }

    private static function scrapeAttr(DOMXPath $xp, DOMElement $ctx, string $sel, string $attr, string $base): string
    {
        if ($sel === '') {
            return '';
        }
        $node = self::scrapeNode($xp, $ctx, $sel);
        if (!$node instanceof DOMElement) {
            return '';
        }
        $v = $node->getAttribute($attr);
        if ($v === '' && $attr === 'src') {
            $img = $node->getElementsByTagName('img')->item(0);
            if ($img instanceof DOMElement) {
                $v = $img->getAttribute('src');
            }
        }
        return $v !== '' ? cove_resolve_url($base, $v) : '';
    }

    private static function scrapeNode(DOMXPath $xp, DOMElement $ctx, string $sel): ?DOMNode
    {
        $xpath = cove_css_to_xpath($sel);
        $context = str_starts_with($xpath, '/') && !str_starts_with($xpath, './/') ? null : $ctx;
        $nodes = @$xp->query($xpath, $context);
        if (!$nodes || $nodes->length === 0) {
            return null;
        }
        return $nodes->item(0);
    }

    public static function extractMain(string $html, string $base): string
    {
        $dom = cove_dom($html, true);
        $drop = ['script', 'style', 'noscript', 'nav', 'footer', 'form', 'svg', 'aside', 'iframe'];
        foreach ($drop as $tag) {
            $list = [];
            foreach ($dom->getElementsByTagName($tag) as $n) {
                $list[] = $n;
            }
            foreach ($list as $n) {
                $n->parentNode?->removeChild($n);
            }
        }
        $best = null;
        $bestScore = 0;
        foreach ($dom->getElementsByTagName('*') as $el) {
            if (!$el instanceof DOMElement) {
                continue;
            }
            $tag = strtolower($el->nodeName);
            if (!in_array($tag, ['article', 'main', 'div', 'section'], true)) {
                continue;
            }
            $text = trim($el->textContent);
            $len = mb_strlen($text);
            if ($len < 280) {
                continue;
            }
            $p = $el->getElementsByTagName('p')->length;
            $links = $el->getElementsByTagName('a')->length;
            $score = $len + ($p * 90) - ($links * 40);
            if ($tag === 'article' || $tag === 'main') {
                $score = (int)($score * 1.35);
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $el;
            }
        }
        if (!$best) {
            return '';
        }
        $htmlOut = cove_sanitize_html(cove_inner_html($best));
        $htmlOut = preg_replace_callback('/\ssrc=(["\'])([^"\']+)\1/i', static function ($m) use ($base) {
            $abs = cove_resolve_url($base, html_entity_decode($m[2], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            $safe = cove_safe_url($abs, true);
            return $safe === '' ? '' : ' src="' . htmlspecialchars($safe, ENT_QUOTES | ENT_HTML5, 'UTF-8') . '"';
        }, $htmlOut) ?? $htmlOut;
        return $htmlOut;
    }

    public static function feedTitle(string $url): string
    {
        if (!cove_http_url($url)) {
            throw new CoveException('That address is not one FeedCove can read.');
        }
        $res = cove_fetch($url, ['Accept: application/rss+xml, application/atom+xml, application/xml, text/xml, */*'], 12);
        if (!$res['ok'] || $res['body'] === '') {
            throw new CoveException($res['error'] !== '' ? $res['error'] : 'Could not download that feed.');
        }
        $parsed = self::parse($res['body'], $res['url']);
        $title = trim((string)($parsed['title'] ?? ''));
        if ($title === '' || $title === '(untitled)') {
            throw new CoveException('That feed did not include a title.');
        }
        return $title;
    }

    private static function looksLikeVideo(string $url): bool
    {
        $path = strtolower((string)parse_url($url, PHP_URL_PATH));
        return (bool)preg_match('/\.(mp4|webm|m4v|mov|ogv)$/', $path);
    }

    private static function videoInHtml(string $html): string
    {
        if (preg_match('#<(?:video|source)\b[^>]*\bsrc=["\']([^"\']+)["\']#i', $html, $m)) {
            $url = html_entity_decode($m[1], ENT_QUOTES | ENT_HTML5, 'UTF-8');
            if (self::looksLikeVideo($url) || str_contains(strtolower($url), 'video.twimg.com')) {
                return $url;
            }
        }
        if (preg_match_all('#href=["\']([^"\']+)["\']#i', $html, $all)) {
            foreach ($all[1] as $href) {
                $url = html_entity_decode($href, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                if (self::looksLikeVideo($url)) {
                    return $url;
                }
            }
        }
        return '';
    }

    public static function refreshFeed(int $userId, int $feedId, bool $force = true): array
    {
        $feed = cove_db()->one('SELECT * FROM feeds WHERE id = :id AND user_id = :u', ['id' => $feedId, 'u' => $userId]);
        if (!$feed || $feed['deleted_at'] !== null) {
            throw new CoveException('That subscription was not found.', 404);
        }
        if (!$force && !self::isDue($feed)) {
            return ['feed_id' => $feedId, 'added' => 0, 'skipped' => 0, 'error' => '', 'skipped_due' => true];
        }
        try {
            if ($feed['kind'] === 'scrape') {
                $cfg = json_decode((string)$feed['scrape_json'], true);
                if (!is_array($cfg)) {
                    throw new CoveException('This scraped subscription is missing its selectors.');
                }
                $parsed = self::scrape((string)$feed['url'], $cfg);
            } else {
                $headers = [];
                if (!empty($feed['etag'])) {
                    $headers[] = 'If-None-Match: ' . $feed['etag'];
                }
                if (!empty($feed['last_modified'])) {
                    $headers[] = 'If-Modified-Since: ' . $feed['last_modified'];
                }
                $res = cove_fetch((string)$feed['url'], $headers, 12);
                if (!$res['ok']) {
                    throw new CoveException($res['error'] !== '' ? $res['error'] : 'Could not download the feed.');
                }
                if ((int)$res['status'] === 304) {
                    $patch = [
                        'last_fetched_at' => cove_now(),
                        'last_error' => null,
                    ];
                    if (empty($feed['icon_url'])) {
                        $guess = self::faviconGuess((string)($feed['site_url'] ?: $feed['url']));
                        if ($guess !== '') {
                            $patch['icon_url'] = $guess;
                        }
                    }
                    cove_db()->update('feeds', $patch, ['id' => $feedId]);
                    return ['feed_id' => $feedId, 'added' => 0, 'skipped' => 0, 'error' => '', 'not_modified' => true];
                }
                $parsed = self::parse($res['body'], $res['url']);
                $feed['etag'] = substr((string)($res['headers']['etag'] ?? ''), 0, 250);
                $feed['last_modified'] = substr((string)($res['headers']['last-modified'] ?? ''), 0, 250);
            }
            $result = self::ingest($userId, $feed, $parsed);
            $site = $feed['site_url'] ?: ($parsed['site_url'] ?: null);
            $icon = '';
            if (!empty($parsed['icon']) && cove_http_url((string)$parsed['icon'])) {
                $icon = (string)$parsed['icon'];
            } elseif (empty($feed['icon_url'])) {
                $icon = self::faviconGuess((string)($site ?: $feed['url']));
            }
            $saved = [
                'last_fetched_at' => cove_now(),
                'last_error' => null,
                'etag' => $feed['etag'] ?? null,
                'last_modified' => $feed['last_modified'] ?? null,
                'site_url' => $site,
                'description' => $feed['description'] ?: ($parsed['description'] ?: null),
            ];
            if ($icon !== '') {
                $saved['icon_url'] = $icon;
            }
            cove_db()->update('feeds', $saved, ['id' => $feedId]);
            if (trim((string)$feed['title']) === '' || (string)$feed['title'] === 'New feed') {
                cove_db()->update('feeds', ['title' => $parsed['title']], ['id' => $feedId]);
            }
            return $result;
        } catch (Throwable $e) {
            $message = $e instanceof CoveException ? $e->getMessage() : 'Something went wrong while reading that feed.';
            cove_log('feed ' . $feedId . ' ' . $e->getMessage());
            cove_db()->update('feeds', [
                'last_fetched_at' => cove_now(),
                'last_error' => $message,
            ], ['id' => $feedId]);
            return ['feed_id' => $feedId, 'added' => 0, 'skipped' => 0, 'error' => $message];
        }
    }

    public static function isDue(array $feed): bool
    {
        if ($feed['last_fetched_at'] === null || $feed['last_fetched_at'] === '') {
            return true;
        }
        $minutes = $feed['update_minutes'] !== null && $feed['update_minutes'] !== ''
            ? (int)$feed['update_minutes']
            : (int)(Settings::get('default_update_minutes', '60') ?? 60);
        $minutes = max(5, $minutes);
        $ts = strtotime((string)$feed['last_fetched_at'] . ' UTC');
        if ($ts === false) {
            return true;
        }
        return ($ts + ($minutes * 60)) <= time();
    }

    public static function refreshUser(int $userId, int $limit, bool $onlyDue): array
    {
        $feeds = cove_db()->all('SELECT * FROM feeds WHERE user_id = :u AND deleted_at IS NULL', ['u' => $userId]);
        usort($feeds, static function (array $a, array $b): int {
            $ae = $a['last_fetched_at'] === null || $a['last_fetched_at'] === '';
            $be = $b['last_fetched_at'] === null || $b['last_fetched_at'] === '';
            if ($ae !== $be) {
                return $ae ? -1 : 1;
            }
            return strcmp((string)$a['last_fetched_at'], (string)$b['last_fetched_at']);
        });
        $added = 0;
        $done = 0;
        $errors = 0;
        foreach ($feeds as $feed) {
            if ($onlyDue && !self::isDue($feed)) {
                continue;
            }
            if ($done >= $limit) {
                break;
            }
            $res = self::refreshFeed($userId, (int)$feed['id'], true);
            $done++;
            $added += (int)($res['added'] ?? 0);
            if (!empty($res['error'])) {
                $errors++;
            }
        }
        $remaining = 0;
        foreach ($feeds as $feed) {
            if ($onlyDue && !self::isDue($feed)) {
                continue;
            }
            $remaining++;
        }
        return ['feeds' => $done, 'added' => $added, 'errors' => $errors, 'remaining' => max(0, $remaining - $done)];
    }

    public static function refreshAllDue(int $limit): array
    {
        $feeds = cove_db()->all('SELECT id, user_id, update_minutes, last_fetched_at, deleted_at FROM feeds WHERE deleted_at IS NULL');
        $picked = [];
        foreach ($feeds as $feed) {
            if (self::isDue($feed)) {
                $picked[] = $feed;
            }
        }
        $added = 0;
        $done = 0;
        foreach ($picked as $feed) {
            if ($done >= $limit) {
                break;
            }
            $res = self::refreshFeed((int)$feed['user_id'], (int)$feed['id'], true);
            $done++;
            $added += (int)($res['added'] ?? 0);
        }
        return ['feeds' => $done, 'added' => $added];
    }

    public static function ingest(int $userId, array $feed, array $parsed): array
    {
        $user = cove_db()->one('SELECT * FROM users WHERE id = :id', ['id' => $userId]);
        $rules = cove_db()->all('SELECT * FROM rules WHERE user_id = :u AND enabled = 1 ORDER BY position, id', ['u' => $userId]);
        $filters = cove_db()->all('SELECT * FROM filters WHERE user_id = :u AND enabled = 1', ['u' => $userId]);
        $fulltext = (int)$feed['fulltext'] === 1;
        $limit = self::keepLimit($feed);
        $items = $parsed['items'];
        if ($limit > 0 && count($items) > $limit) {
            usort($items, static function (array $a, array $b): int {
                return strcmp((string)($b['published_at'] ?? ''), (string)($a['published_at'] ?? ''));
            });
            $items = array_slice($items, 0, $limit);
        }
        $prepared = [];
        $fulltextBudget = 5;
        foreach ($items as $item) {
            if ($fulltext && $fulltextBudget > 0 && $item['url'] && mb_strlen(strip_tags($item['content'])) < 420) {
                $filled = self::tryFulltext((string)$item['url']);
                if ($filled !== '') {
                    $item['content'] = $filled;
                    if ($item['summary'] === '' || mb_strlen($item['summary']) < 40) {
                        $item['summary'] = cove_plain($filled, 360);
                    }
                    if ($item['image'] === '') {
                        $item['image'] = cove_first_image($filled);
                    }
                    $fulltextBudget--;
                }
            }
            $prepared[] = $item;
        }
        $added = 0;
        $skipped = 0;
        $forwards = [];
        cove_db()->transaction(function (Database $db) use ($userId, $feed, $user, $rules, $filters, $prepared, &$added, &$skipped, &$forwards) {
            foreach ($prepared as $item) {
                $item['content'] = cove_rich((string)($item['content'] ?? ''));
                if (trim((string)($item['summary'] ?? '')) === '') {
                    $item['summary'] = cove_plain((string)$item['content'], 360);
                }
                $decision = self::decide($userId, $feed, $user, $rules, $filters, $item);
                if ($decision['drop']) {
                    $skipped++;
                    continue;
                }
                $url = (string)$item['url'];
                $urlHash = $url !== '' ? hash('sha256', cove_canonical_url($url)) : null;
                $titleHash = hash('sha256', mb_strtolower(preg_replace('/\s+/', ' ', (string)$item['title']) ?? ''));
                $guid = cove_guid((string)$item['guid']);
                if ($guid === '') {
                    $guid = substr($titleHash, 0, 40);
                }
                $exists = $db->one(
                    'SELECT id FROM articles WHERE user_id = :u AND feed_id = :f AND guid = :g',
                    ['u' => $userId, 'f' => (int)$feed['id'], 'g' => $guid]
                );
                if ($exists) {
                    $skipped++;
                    continue;
                }
                $duplicate = false;
                if ((int)$user['skip_duplicates'] === 1) {
                    if ($urlHash) {
                        $dup = $db->one(
                            'SELECT a.id FROM articles a JOIN feeds f ON f.id = a.feed_id WHERE a.user_id = :u AND a.url_hash = :h AND a.deleted_at IS NULL AND f.deleted_at IS NULL',
                            ['u' => $userId, 'h' => $urlHash]
                        );
                        if ($dup) {
                            $skipped++;
                            continue;
                        }
                    }
                    $dupTitle = $db->one(
                        'SELECT id FROM articles WHERE user_id = :u AND feed_id = :f AND title_hash = :h AND deleted_at IS NULL',
                        ['u' => $userId, 'f' => (int)$feed['id'], 'h' => $titleHash]
                    );
                    if ($dupTitle) {
                        $skipped++;
                        continue;
                    }
                } elseif ($urlHash) {
                    $dup = $db->one(
                        'SELECT a.id FROM articles a JOIN feeds f ON f.id = a.feed_id WHERE a.user_id = :u AND a.url_hash = :h AND a.deleted_at IS NULL AND f.deleted_at IS NULL',
                        ['u' => $userId, 'h' => $urlHash]
                    );
                    $duplicate = (bool)$dup;
                }
                $flags = $decision['flags'];
                $id = $db->insert('articles', [
                    'user_id' => $userId,
                    'feed_id' => (int)$feed['id'],
                    'guid' => $guid,
                    'url' => $url !== '' ? $url : null,
                    'url_hash' => $urlHash,
                    'title_hash' => $titleHash,
                    'title' => $item['title'],
                    'author' => $item['author'] !== '' ? $item['author'] : null,
                    'summary' => $item['summary'],
                    'content' => $item['content'],
                    'image' => $item['image'] !== '' ? $item['image'] : null,
                    'published_at' => $item['published_at'],
                    'fetched_at' => cove_now(),
                    'language' => $item['language'] !== '' ? $item['language'] : null,
                    'is_read' => $flags['read'] ? 1 : 0,
                    'is_starred' => $flags['star'] ? 1 : 0,
                    'is_later' => $flags['later'] ? 1 : 0,
                    'is_duplicate' => $duplicate ? 1 : 0,
                    'audio_url' => $item['audio_url'] !== '' ? $item['audio_url'] : null,
                    'audio_type' => $item['audio_type'] !== '' ? $item['audio_type'] : null,
                    'video_url' => $item['video_url'] !== '' ? $item['video_url'] : null,
                    'video_type' => $item['video_type'] !== '' ? $item['video_type'] : null,
                    'deleted_at' => $flags['trash'] ? cove_now() : null,
                ]);
                foreach ($decision['tags'] as $tagId) {
                    $db->insert('article_tags', ['article_id' => $id, 'tag_id' => $tagId], false);
                }
                foreach ($decision['notices'] as $message) {
                    $db->insert('notifications', [
                        'user_id' => $userId,
                        'article_id' => $id,
                        'message' => $message,
                        'is_read' => 0,
                        'created_at' => cove_now(),
                    ]);
                }
                if ($flags['forward']) {
                    $forwards[] = ['email' => $user['email'], 'item' => $item];
                }
                $added++;
            }
            self::pruneFeed($db, $userId, (int)$feed['id'], self::keepLimit($feed));
        });
        foreach ($forwards as $job) {
            $item = $job['item'];
            $body = $item['title'] . "\n\n" . ($item['url'] ?: '') . "\n\n" . $item['summary'] . "\n";
            $sent = cove_mail((string)$job['email'], '[FeedCove] ' . $item['title'], $body);
            if (!$sent) {
                cove_db()->insert('notifications', [
                    'user_id' => $userId,
                    'article_id' => null,
                    'message' => 'FeedCove could not email "' . $item['title'] . '". The server may not be set up to send mail.',
                    'is_read' => 0,
                    'created_at' => cove_now(),
                ]);
            }
        }
        return ['feed_id' => (int)$feed['id'], 'added' => $added, 'skipped' => $skipped, 'error' => ''];
    }

    public static function keepLimit(array $feed): int
    {
        if (array_key_exists('keep_count', $feed) && $feed['keep_count'] !== null && $feed['keep_count'] !== '') {
            return max(0, (int)$feed['keep_count']);
        }
        return max(0, (int)(Settings::get('keep_articles', '40') ?? 40));
    }

    private static function pruneFeed(Database $db, int $userId, int $feedId, int $limit): void
    {
        if ($limit <= 0) {
            return;
        }
        $rows = $db->all(
            'SELECT id FROM articles WHERE user_id = :u AND feed_id = :f AND deleted_at IS NULL AND is_starred = 0 AND is_later = 0 ORDER BY published_at DESC, id DESC',
            ['u' => $userId, 'f' => $feedId]
        );
        if (count($rows) <= $limit) {
            return;
        }
        $ids = array_map(static fn(array $row): int => (int)$row['id'], array_slice($rows, $limit));
        foreach (array_chunk($ids, 200) as $chunk) {
            $in = implode(',', $chunk);
            $db->exec('DELETE FROM article_tags WHERE article_id IN (' . $in . ')');
            $db->exec('DELETE FROM articles WHERE user_id = :u AND id IN (' . $in . ')', ['u' => $userId]);
        }
    }

    public static function resolveSubscriptionUrl(string $url): string
    {
        $url = trim($url);
        $parts = parse_url($url);
        if (!$parts || empty($parts['host'])) {
            return $url;
        }
        $host = strtolower((string)$parts['host']);
        if (str_starts_with($host, 'www.')) {
            $host = substr($host, 4);
        }
        if (!in_array($host, ['youtube.com', 'm.youtube.com', 'music.youtube.com'], true)) {
            return $url;
        }
        $path = (string)($parts['path'] ?? '/');
        if (str_contains($path, '/feeds/videos.xml')) {
            return $url;
        }
        if (preg_match('#/channel/(UC[0-9A-Za-z_-]{20,})#', $path, $m)) {
            return 'https://www.youtube.com/feeds/videos.xml?channel_id=' . $m[1];
        }
        if (preg_match('#^/(@[^/]+)#', $path) || preg_match('#^/(?:c|user)/[^/]+#', $path)) {
            return self::youtubeChannelFeed($url);
        }
        return $url;
    }

    public static function youtubeChannelIdFromHtml(string $html): string
    {
        $patterns = [
            '#feeds/videos\.xml\?channel_id=(UC[0-9A-Za-z_-]{20,})#',
            '#"channelId":"(UC[0-9A-Za-z_-]{20,})"#',
            '#"externalId":"(UC[0-9A-Za-z_-]{20,})"#',
            '#/channel/(UC[0-9A-Za-z_-]{20,})#',
        ];
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $html, $m)) {
                return $m[1];
            }
        }
        return '';
    }

    private static function youtubeChannelFeed(string $url): string
    {
        $res = cove_fetch($url, [], 10);
        if (!$res['ok'] || $res['body'] === '') {
            $why = $res['error'] !== '' ? $res['error'] : 'The channel page did not answer.';
            throw new CoveException('That looks like a YouTube channel, but FeedCove could not find its feed. ' . $why);
        }
        $id = self::youtubeChannelIdFromHtml($res['body']);
        if ($id === '') {
            throw new CoveException('That looks like a YouTube channel, but FeedCove could not find its feed within 10 seconds. Try the channel page again, or paste the feed address. It looks like youtube.com/feeds/videos.xml?channel_id=…');
        }
        return 'https://www.youtube.com/feeds/videos.xml?channel_id=' . $id;
    }

    private static function tryFulltext(string $url): string
    {
        try {
            $res = cove_fetch($url, [], 10);
            if (!$res['ok'] || $res['body'] === '') {
                return '';
            }
            return self::extractMain($res['body'], $res['url']);
        } catch (Throwable $e) {
            cove_log('fulltext ' . $e->getMessage());
            return '';
        }
    }

    public static function fillFulltext(int $userId, int $feedId, int $limit = 8): int
    {
        $rows = cove_db()->all(
            'SELECT id, url, content FROM articles WHERE user_id = :u AND feed_id = :f AND deleted_at IS NULL AND url IS NOT NULL ORDER BY published_at DESC',
            ['u' => $userId, 'f' => $feedId]
        );
        $n = 0;
        foreach ($rows as $row) {
            if ($n >= $limit) {
                break;
            }
            if (mb_strlen(strip_tags((string)$row['content'])) >= 500) {
                continue;
            }
            $html = self::tryFulltext((string)$row['url']);
            if ($html === '') {
                continue;
            }
            cove_db()->update('articles', [
                'content' => $html,
                'summary' => cove_plain($html, 360),
                'image' => cove_first_image($html) ?: null,
            ], ['id' => (int)$row['id']]);
            $n++;
        }
        return $n;
    }

    public static function decide(int $userId, array $feed, array $user, array $rules, array $filters, array $item): array
    {
        $flags = ['read' => false, 'star' => false, 'later' => false, 'trash' => false, 'forward' => false];
        $tags = [];
        $notices = [];
        $applicable = array_values(array_filter($filters, static function ($f) use ($feed) {
            return $f['feed_id'] === null || (int)$f['feed_id'] === (int)$feed['id'];
        }));
        $keeps = array_values(array_filter($applicable, static fn($f) => $f['mode'] === 'keep'));
        $removes = array_values(array_filter($applicable, static fn($f) => $f['mode'] === 'remove'));
        foreach ($removes as $filter) {
            if (self::filterMatches($filter, $item, $feed)) {
                return ['drop' => true, 'flags' => $flags, 'tags' => [], 'notices' => []];
            }
        }
        if ($keeps) {
            $ok = false;
            foreach ($keeps as $filter) {
                if (self::filterMatches($filter, $item, $feed)) {
                    $ok = true;
                    break;
                }
            }
            if (!$ok) {
                return ['drop' => true, 'flags' => $flags, 'tags' => [], 'notices' => []];
            }
        }
        foreach ($rules as $rule) {
            $spec = json_decode((string)$rule['spec'], true);
            if (!is_array($spec)) {
                continue;
            }
            if (!self::ruleMatches($spec, $item, $feed)) {
                continue;
            }
            foreach ($spec['actions'] ?? [] as $action) {
                $type = (string)($action['type'] ?? '');
                $value = trim((string)($action['value'] ?? ''));
                if ($type === 'exclude') {
                    return ['drop' => true, 'flags' => $flags, 'tags' => [], 'notices' => []];
                }
                if ($type === 'tag' && $value !== '') {
                    $tags[] = self::tagId($userId, $value);
                } elseif ($type === 'mark_read') {
                    $flags['read'] = true;
                } elseif ($type === 'star') {
                    $flags['star'] = true;
                } elseif ($type === 'later') {
                    $flags['later'] = true;
                } elseif ($type === 'trash' || $type === 'delete') {
                    $flags['trash'] = true;
                } elseif ($type === 'notify') {
                    $notices[] = ($value !== '' ? $value : ('Rule “' . $rule['name'] . '”')) . ': ' . $item['title'];
                } elseif ($type === 'forward') {
                    $flags['forward'] = true;
                }
            }
        }
        return ['drop' => false, 'flags' => $flags, 'tags' => array_values(array_unique($tags)), 'notices' => $notices];
    }

    public static function tagId(int $userId, string $name): int
    {
        $name = trim(mb_substr($name, 0, 60));
        $existing = cove_db()->one('SELECT id FROM tags WHERE user_id = :u AND name = :n', ['u' => $userId, 'n' => $name]);
        if ($existing) {
            return (int)$existing['id'];
        }
        $palette = ['#1f6feb', '#52627a', '#5b4dff', '#0f766e', '#7c3aed', '#be123c', '#167a45', '#1c2836'];
        $n = (int)cove_db()->value('SELECT COUNT(*) FROM tags WHERE user_id = :u', ['u' => $userId]);
        return cove_db()->insert('tags', [
            'user_id' => $userId,
            'name' => $name,
            'color' => $palette[$n % count($palette)],
            'position' => $n,
        ]);
    }

    private static function fieldValue(array $item, array $feed, string $field): string
    {
        return match ($field) {
            'title' => (string)$item['title'],
            'content' => strip_tags((string)$item['content'] . ' ' . (string)$item['summary']),
            'author' => (string)$item['author'],
            'url' => (string)$item['url'],
            'language' => (string)$item['language'],
            'feed' => (string)$feed['title'],
            default => (string)$item['title'],
        };
    }

    private static function filterMatches(array $filter, array $item, array $feed): bool
    {
        $field = (string)$filter['field'];
        $hay = self::fieldValue($item, $feed, $field);
        if ($field === 'language') {
            $want = strtolower((string)$filter['pattern']);
            $have = strtolower($hay);
            return $have === $want || str_starts_with($have, $want . '-') || str_starts_with($have, $want . '_');
        }
        return cove_match_text((int)$filter['use_regex'] === 1, 'contains', $hay, (string)$filter['pattern']);
    }

    private static function ruleMatches(array $spec, array $item, array $feed): bool
    {
        $conditions = $spec['conditions'] ?? [];
        if (!$conditions) {
            return false;
        }
        $regex = !empty($spec['regex']);
        $mode = ($spec['match'] ?? 'all') === 'any' ? 'any' : 'all';
        $hits = 0;
        foreach ($conditions as $cond) {
            $field = (string)($cond['field'] ?? 'title');
            $op = (string)($cond['op'] ?? 'contains');
            $hay = self::fieldValue($item, $feed, $field);
            $ok = cove_match_text($regex, $op, $hay, (string)($cond['value'] ?? ''));
            if ($field === 'language' && !$regex) {
                $want = strtolower((string)($cond['value'] ?? ''));
                $have = strtolower($hay);
                $ok = $want === '' || $have === $want || str_starts_with($have, $want);
            }
            if ($ok) {
                $hits++;
            } elseif ($mode === 'all') {
                return false;
            }
        }
        return $mode === 'any' ? $hits > 0 : true;
    }

    public static function validateSpec(array $spec): array
    {
        $match = ($spec['match'] ?? 'all') === 'any' ? 'any' : 'all';
        $regex = !empty($spec['regex']);
        $conditions = [];
        foreach ($spec['conditions'] ?? [] as $cond) {
            if (!is_array($cond)) {
                continue;
            }
            $field = (string)($cond['field'] ?? 'title');
            if (!in_array($field, ['title', 'content', 'author', 'url', 'language', 'feed'], true)) {
                $field = 'title';
            }
            $op = (string)($cond['op'] ?? 'contains');
            if (!in_array($op, ['contains', 'not_contains', 'equals', 'starts', 'ends'], true)) {
                $op = 'contains';
            }
            $value = trim((string)($cond['value'] ?? ''));
            if ($value === '') {
                continue;
            }
            if (mb_strlen($value) > ($regex ? 200 : 400)) {
                throw new CoveException('A rule condition is too long.');
            }
            if ($regex) {
                cove_check_regex($value);
            }
            $conditions[] = ['field' => $field, 'op' => $op, 'value' => $value];
        }
        if (!$conditions) {
            throw new CoveException('Add at least one condition.');
        }
        $actions = [];
        foreach ($spec['actions'] ?? [] as $action) {
            if (!is_array($action)) {
                continue;
            }
            $type = (string)($action['type'] ?? '');
            if (!in_array($type, ['tag', 'mark_read', 'star', 'later', 'trash', 'delete', 'notify', 'forward', 'exclude'], true)) {
                continue;
            }
            $value = trim((string)($action['value'] ?? ''));
            if ($type === 'tag' && $value === '') {
                throw new CoveException('A tag action needs a tag name.');
            }
            $actions[] = ['type' => $type, 'value' => mb_substr($value, 0, 200)];
        }
        if (!$actions) {
            throw new CoveException('Add at least one action.');
        }
        return ['match' => $match, 'regex' => $regex, 'conditions' => $conditions, 'actions' => $actions];
    }

    public static function exportOpml(int $userId): string
    {
        $folders = cove_db()->all('SELECT * FROM folders WHERE user_id = :u ORDER BY position, id', ['u' => $userId]);
        $feeds = cove_db()->all('SELECT * FROM feeds WHERE user_id = :u AND deleted_at IS NULL ORDER BY position, id', ['u' => $userId]);
        $xml = new DOMDocument('1.0', 'UTF-8');
        $xml->formatOutput = true;
        $opml = $xml->createElement('opml');
        $opml->setAttribute('version', '2.0');
        $xml->appendChild($opml);
        $head = $xml->createElement('head');
        $title = $xml->createElement('title');
        $title->appendChild($xml->createTextNode(Settings::get('site_name', 'FeedCove') . ' subscriptions'));
        $head->appendChild($title);
        $opml->appendChild($head);
        $body = $xml->createElement('body');
        $opml->appendChild($body);
        $byParent = [];
        foreach ($folders as $folder) {
            $pid = $folder['parent_id'] === null ? 0 : (int)$folder['parent_id'];
            $byParent[$pid][] = $folder;
        }
        $feedsByFolder = [];
        foreach ($feeds as $feed) {
            $fid = $feed['folder_id'] === null ? 0 : (int)$feed['folder_id'];
            $feedsByFolder[$fid][] = $feed;
        }
        $walk = function (int $parent, DOMElement $into) use (&$walk, $byParent, $feedsByFolder, $xml): void {
            foreach ($byParent[$parent] ?? [] as $folder) {
                $ol = $xml->createElement('outline');
                $ol->setAttribute('text', (string)$folder['name']);
                $ol->setAttribute('title', (string)$folder['name']);
                $into->appendChild($ol);
                $walk((int)$folder['id'], $ol);
            }
            foreach ($feedsByFolder[$parent] ?? [] as $feed) {
                $ol = $xml->createElement('outline');
                $ol->setAttribute('type', 'rss');
                $ol->setAttribute('text', (string)$feed['title']);
                $ol->setAttribute('title', (string)$feed['title']);
                $ol->setAttribute('xmlUrl', (string)$feed['url']);
                if (!empty($feed['site_url'])) {
                    $ol->setAttribute('htmlUrl', (string)$feed['site_url']);
                }
                $into->appendChild($ol);
            }
        };
        $walk(0, $body);
        return $xml->saveXML() ?: '';
    }

    public static function importOpml(int $userId, string $xml): array
    {
        $dom = cove_xml_document($xml);
        if (strtolower($dom->documentElement->nodeName) !== 'opml') {
            throw new CoveException('That file is not an OPML subscription list.');
        }
        $createdFeeds = 0;
        $createdFolders = 0;
        $body = null;
        foreach ($dom->documentElement->childNodes as $child) {
            if ($child instanceof DOMElement && strtolower($child->nodeName) === 'body') {
                $body = $child;
            }
        }
        if (!$body) {
            throw new CoveException('That OPML file has no subscriptions in it.');
        }
        $newIds = [];
        $walk = function (DOMElement $node, ?int $folderId, int $depth) use (&$walk, $userId, &$createdFeeds, &$createdFolders, &$newIds): void {
            if ($depth > 12) {
                return;
            }
            foreach ($node->childNodes as $child) {
                if (!$child instanceof DOMElement || strtolower($child->nodeName) !== 'outline') {
                    continue;
                }
                $xmlUrl = trim($child->getAttribute('xmlUrl'));
                if ($xmlUrl === '') {
                    if ($createdFolders >= 400) {
                        continue;
                    }
                    $name = $child->getAttribute('title') ?: $child->getAttribute('text') ?: 'Folder';
                    $pos = (int)cove_db()->value('SELECT COALESCE(MAX(position), -1) FROM folders WHERE user_id = :u', ['u' => $userId]) + 1;
                    $id = cove_db()->insert('folders', [
                        'user_id' => $userId,
                        'parent_id' => $folderId,
                        'name' => mb_substr($name, 0, 120),
                        'position' => $pos,
                        'created_at' => cove_now(),
                    ]);
                    $createdFolders++;
                    $walk($child, $id, $depth + 1);
                    continue;
                }
                if ($createdFeeds >= 2000 || !cove_http_url($xmlUrl)) {
                    continue;
                }
                $exists = cove_db()->one('SELECT id FROM feeds WHERE user_id = :u AND url = :url AND deleted_at IS NULL', ['u' => $userId, 'url' => $xmlUrl]);
                if ($exists) {
                    continue;
                }
                $title = $child->getAttribute('title') ?: $child->getAttribute('text') ?: 'New feed';
                $site = trim($child->getAttribute('htmlUrl'));
                $pos = (int)cove_db()->value('SELECT COALESCE(MAX(position), -1) FROM feeds WHERE user_id = :u', ['u' => $userId]) + 1;
                $id = cove_db()->insert('feeds', [
                    'user_id' => $userId,
                    'folder_id' => $folderId,
                    'title' => mb_substr($title, 0, 300),
                    'url' => $xmlUrl,
                    'site_url' => cove_http_url($site) ? $site : null,
                    'kind' => 'auto',
                    'description' => null,
                    'update_minutes' => null,
                    'position' => $pos,
                    'last_fetched_at' => null,
                    'last_error' => null,
                    'etag' => null,
                    'last_modified' => null,
                    'scrape_json' => null,
                    'fulltext' => 0,
                    'created_at' => cove_now(),
                    'deleted_at' => null,
                ]);
                $newIds[] = $id;
                $createdFeeds++;
            }
        };
        return cove_db()->transaction(function () use ($walk, $body, &$createdFeeds, &$createdFolders) {
            $walk($body, null, 0);
            return ['feeds' => $createdFeeds, 'folders' => $createdFolders, 'refreshed' => 0];
        });
    }

    public static function counts(int $userId): array
    {
        $db = cove_db();
        $base = 'FROM articles a JOIN feeds f ON f.id = a.feed_id WHERE a.user_id = :u AND f.deleted_at IS NULL AND a.deleted_at IS NULL';
        $counts = [
            'all' => (int)$db->value("SELECT COUNT(*) $base", ['u' => $userId]),
            'unread' => (int)$db->value("SELECT COUNT(*) $base AND a.is_read = 0", ['u' => $userId]),
            'starred' => (int)$db->value("SELECT COUNT(*) $base AND a.is_starred = 1", ['u' => $userId]),
            'later' => (int)$db->value("SELECT COUNT(*) $base AND a.is_later = 1", ['u' => $userId]),
            'trash' => (int)$db->value('SELECT COUNT(*) FROM articles WHERE user_id = :u AND deleted_at IS NOT NULL', ['u' => $userId]),
        ];
        $feedUnread = [];
        foreach ($db->all("SELECT a.feed_id, COUNT(*) c $base AND a.is_read = 0 GROUP BY a.feed_id", ['u' => $userId]) as $row) {
            $feedUnread[(int)$row['feed_id']] = (int)$row['c'];
        }
        $tagCounts = [];
        foreach ($db->all(
            "SELECT at.tag_id, COUNT(*) c FROM article_tags at JOIN articles a ON a.id = at.article_id JOIN feeds f ON f.id = a.feed_id WHERE a.user_id = :u AND a.deleted_at IS NULL AND f.deleted_at IS NULL GROUP BY at.tag_id",
            ['u' => $userId]
        ) as $row) {
            $tagCounts[(int)$row['tag_id']] = (int)$row['c'];
        }
        $notes = (int)$db->value('SELECT COUNT(*) FROM notifications WHERE user_id = :u AND is_read = 0', ['u' => $userId]);
        return ['counts' => $counts, 'feed_unread' => $feedUnread, 'tag_counts' => $tagCounts, 'notifications' => $notes];
    }
}
