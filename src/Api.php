<?php
declare(strict_types=1);

final class Api
{
    private ?array $user = null;

    public function handle(string $path): void
    {
        try {
            Auth::assertOrigin();
            $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
            if (in_array($method, ['POST', 'PATCH', 'DELETE'], true) && !in_array($path, ['/api/login', '/api/register', '/api/setup'], true)) {
                if (cove_installed()) {
                    Auth::checkCsrf();
                }
            }
            if (!in_array($path, ['/api/health', '/api/session', '/api/setup', '/api/login', '/api/register'], true)) {
                $this->user = Auth::userFromRequest();
                if (!$this->user) {
                    throw new CoveException('Please sign in.', 401);
                }
            }
            $this->dispatch($method, $path);
            throw new CoveException('That page does not exist.', 404);
        } catch (CoveException $e) {
            cove_out(['error' => $e->getMessage()], $e->status);
        } catch (PDOException $e) {
            cove_log($e::class . ' ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
            $low = strtolower($e->getMessage());
            $msg = 'FeedCove could not save to the database.';
            if (str_contains($low, 'readonly') || str_contains($low, 'unable to open') || str_contains($low, 'permission denied')) {
                $msg = 'FeedCove can read the database but cannot save. The account that runs PHP must be allowed to write the database file and the folder it sits in.';
            } elseif (str_contains($low, 'locked') || str_contains($low, 'busy')) {
                $msg = 'The database was busy. Wait a moment and try again.';
            } elseif (str_contains($low, 'no active transaction')) {
                $msg = 'The database save did not finish. Reload the page and try again.';
            }
            $detail = cove_brief($e->getMessage());
            if ($detail !== '') {
                $msg .= ' ' . $detail;
            }
            cove_out(['error' => $msg], 400);
        } catch (Throwable $e) {
            cove_log($e::class . ' ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
            $detail = cove_brief($e->getMessage());
            cove_out(['error' => $detail], 400);
        }
    }

    private function dispatch(string $method, string $path): void
    {
        if ($method === 'GET' && $path === '/api/health') {
            cove_out(['ok' => true, 'version' => COVE_VERSION]);
        }
        if ($method === 'GET' && $path === '/api/session') {
            $this->session();
        }
        if ($method === 'POST' && $path === '/api/setup') {
            $this->setup();
        }
        if ($method === 'POST' && $path === '/api/login') {
            $this->login();
        }
        if ($method === 'POST' && $path === '/api/logout') {
            Auth::logout();
            cove_out(['ok' => true]);
        }
        if ($method === 'POST' && $path === '/api/register') {
            $this->register();
        }
        if ($method === 'GET' && $path === '/api/bootstrap') {
            $this->bootstrap();
        }
        if ($method === 'GET' && $path === '/api/articles') {
            $this->articles();
        }
        if ($method === 'GET' && preg_match('#^/api/articles/(\d+)$#', $path, $m)) {
            $this->article((int)$m[1]);
        }
        if ($method === 'POST' && $path === '/api/articles/state') {
            $this->articleState();
        }
        if ($method === 'POST' && $path === '/api/articles/mark-read') {
            $this->markRead();
        }
        if ($method === 'POST' && preg_match('#^/api/articles/(\d+)/tags$#', $path, $m)) {
            $this->articleTag((int)$m[1]);
        }
        if ($method === 'POST' && $path === '/api/feeds/title') {
            $this->feedTitle();
        }
        if ($method === 'GET' && $path === '/api/media') {
            $this->media();
        }
        if ($method === 'POST' && $path === '/api/feeds') {
            $this->createFeed();
        }
        if ($method === 'POST' && $path === '/api/feeds/refresh') {
            $body = cove_json_body();
            $due = !empty($body['due_only']);
            $res = Feeds::refreshUser((int)$this->user['id'], 3, $due);
            cove_out($res + Feeds::counts((int)$this->user['id']));
        }
        if ($method === 'PATCH' && preg_match('#^/api/feeds/(\d+)$#', $path, $m)) {
            $this->patchFeed((int)$m[1]);
        }
        if ($method === 'DELETE' && preg_match('#^/api/feeds/(\d+)$#', $path, $m)) {
            $this->deleteFeed((int)$m[1]);
        }
        if ($method === 'POST' && preg_match('#^/api/feeds/(\d+)/refresh$#', $path, $m)) {
            $res = Feeds::refreshFeed((int)$this->user['id'], (int)$m[1], true);
            cove_out($res + Feeds::counts((int)$this->user['id']) + ['feeds' => $this->feedRows()]);
        }
        if ($method === 'POST' && preg_match('#^/api/feeds/(\d+)/fulltext$#', $path, $m)) {
            $n = Feeds::fillFulltext((int)$this->user['id'], (int)$m[1], 8);
            cove_out(['filled' => $n] + Feeds::counts((int)$this->user['id']));
        }
        if ($method === 'POST' && $path === '/api/folders') {
            $this->createFolder();
        }
        if ($method === 'PATCH' && preg_match('#^/api/folders/(\d+)$#', $path, $m)) {
            $this->patchFolder((int)$m[1]);
        }
        if ($method === 'DELETE' && preg_match('#^/api/folders/(\d+)$#', $path, $m)) {
            $this->deleteFolder((int)$m[1]);
        }
        if ($method === 'POST' && $path === '/api/organize') {
            $this->organize();
        }
        if ($method === 'GET' && $path === '/api/opml') {
            $this->opmlOut();
        }
        if ($method === 'POST' && $path === '/api/opml') {
            $this->opmlIn();
        }
        if ($method === 'GET' && $path === '/api/rules-filters.json') {
            $this->automationOut();
        }
        if ($method === 'POST' && $path === '/api/rules-filters') {
            $this->automationIn();
        }
        if ($method === 'POST' && $path === '/api/library/delete') {
            $this->wipeLibrary();
        }
        if ($method === 'POST' && $path === '/api/tags') {
            $this->saveTag(null);
        }
        if ($method === 'PATCH' && preg_match('#^/api/tags/(\d+)$#', $path, $m)) {
            $this->saveTag((int)$m[1]);
        }
        if ($method === 'DELETE' && preg_match('#^/api/tags/(\d+)$#', $path, $m)) {
            $this->own('tags', (int)$m[1]);
            cove_db()->delete('article_tags', ['tag_id' => (int)$m[1]]);
            cove_db()->delete('tags', ['id' => (int)$m[1]]);
            cove_out(['ok' => true] + Feeds::counts((int)$this->user['id']));
        }
        if ($method === 'POST' && $path === '/api/rules') {
            $this->saveRule(null);
        }
        if ($method === 'PATCH' && preg_match('#^/api/rules/(\d+)$#', $path, $m)) {
            $this->saveRule((int)$m[1]);
        }
        if ($method === 'DELETE' && preg_match('#^/api/rules/(\d+)$#', $path, $m)) {
            $this->own('rules', (int)$m[1]);
            cove_db()->delete('rules', ['id' => (int)$m[1]]);
            cove_out(['ok' => true]);
        }
        if ($method === 'POST' && $path === '/api/rules/apply') {
            cove_out(['updated' => $this->applyRules()] + Feeds::counts((int)$this->user['id']));
        }
        if ($method === 'POST' && $path === '/api/filters') {
            $this->saveFilter(null);
        }
        if ($method === 'PATCH' && preg_match('#^/api/filters/(\d+)$#', $path, $m)) {
            $this->saveFilter((int)$m[1]);
        }
        if ($method === 'DELETE' && preg_match('#^/api/filters/(\d+)$#', $path, $m)) {
            $this->own('filters', (int)$m[1]);
            cove_db()->delete('filters', ['id' => (int)$m[1]]);
            cove_out(['ok' => true]);
        }
        if ($method === 'POST' && $path === '/api/filters/apply') {
            cove_out(['trashed' => $this->applyFilters()] + Feeds::counts((int)$this->user['id']));
        }
        if ($method === 'POST' && $path === '/api/searches') {
            $this->saveSearch(null);
        }
        if ($method === 'DELETE' && preg_match('#^/api/searches/(\d+)$#', $path, $m)) {
            $this->own('saved_searches', (int)$m[1]);
            cove_db()->delete('saved_searches', ['id' => (int)$m[1]]);
            cove_out(['ok' => true]);
        }
        if ($method === 'GET' && $path === '/api/notifications') {
            $rows = cove_db()->all('SELECT * FROM notifications WHERE user_id = :u ORDER BY id DESC', ['u' => $this->user['id']]);
            $rows = array_slice($rows, 0, 30);
            cove_out(['notifications' => array_map(fn($r) => cove_intish($r, ['id', 'user_id', 'article_id', 'is_read']), $rows)]);
        }
        if ($method === 'POST' && $path === '/api/notifications/read') {
            cove_db()->exec('UPDATE notifications SET is_read = 1 WHERE user_id = :u', ['u' => $this->user['id']]);
            cove_out(Feeds::counts((int)$this->user['id']));
        }
        if ($method === 'PATCH' && $path === '/api/me') {
            $this->patchMe();
        }
        if ($method === 'POST' && $path === '/api/me/password') {
            $this->password();
        }
        if ($method === 'GET' && $path === '/api/admin/users') {
            $this->adminUsers();
        }
        if ($method === 'POST' && $path === '/api/admin/users') {
            $this->adminCreate();
        }
        if ($method === 'PATCH' && preg_match('#^/api/admin/users/(\d+)$#', $path, $m)) {
            $this->adminPatch((int)$m[1]);
        }
        if ($method === 'POST' && preg_match('#^/api/admin/users/(\d+)/password$#', $path, $m)) {
            $this->adminPassword((int)$m[1]);
        }
        if ($method === 'DELETE' && preg_match('#^/api/admin/users/(\d+)$#', $path, $m)) {
            $this->adminDelete((int)$m[1]);
        }
        if ($method === 'GET' && $path === '/api/admin/settings') {
            $this->requireAdmin();
            cove_out(['settings' => $this->publicSettings(true)]);
        }
        if ($method === 'PATCH' && $path === '/api/admin/settings') {
            $this->adminSettings();
        }
        if ($method === 'POST' && $path === '/api/admin/cron-key') {
            $this->requireAdmin();
            $key = bin2hex(random_bytes(16));
            Settings::set('cron_key', $key);
            cove_out(['cron_key' => $key]);
        }
    }

    private function session(): void
    {
        if (!cove_installed()) {
            cove_out(['installed' => false, 'version' => COVE_VERSION]);
        }
        $user = Auth::userFromRequest();
        $out = [
            'installed' => true,
            'version' => COVE_VERSION,
            'user' => $user,
            'registration_enabled' => Settings::get('registration_enabled', '0') === '1',
            'site_name' => Settings::get('site_name', 'FeedCove'),
            'preview' => cove_preview(),
        ];
        if ($user) {
            $out['csrf'] = Auth::csrf();
        }
        if (cove_preview()) {
            $out['demo'] = ['username' => 'demo', 'password' => 'cove-demo'];
        }
        cove_out($out);
    }

    private function setup(): void
    {
        if (cove_installed()) {
            throw new CoveException('FeedCove is already installed.');
        }
        $b = cove_json_body();
        Installer::install([
            'driver' => $b['driver'] ?? 'sqlite',
            'path' => trim((string)($b['path'] ?? '')) ?: (COVE_ROOT . '/data/feedcove.sqlite'),
            'host' => $b['host'] ?? '127.0.0.1',
            'port' => (int)($b['port'] ?? 0),
            'database' => $b['database'] ?? '',
            'username' => $b['db_user'] ?? '',
            'password' => $b['db_password'] ?? '',
            'admin_user' => $b['admin_user'] ?? '',
            'admin_email' => $b['admin_email'] ?? '',
            'admin_password' => $b['admin_password'] ?? '',
            'admin_name' => $b['admin_name'] ?? '',
            'site_name' => $b['site_name'] ?? 'FeedCove',
            'sample' => !empty($b['sample']),
        ]);
        $row = cove_db()->one('SELECT id FROM users ORDER BY id ASC');
        $session = Auth::startSession((int)$row['id']);
        cove_out(['ok' => true] + $session);
    }

    private function login(): void
    {
        if (!cove_installed()) {
            throw new CoveException('Set up FeedCove before signing in.', 503);
        }
        $b = cove_json_body();
        if (!empty($b['demo']) && cove_preview()) {
            $row = cove_db()->one("SELECT id FROM users WHERE username = 'demo'");
            if (!$row) {
                throw new CoveException('The demo account is missing.');
            }
            cove_out(['ok' => true] + Auth::startSession((int)$row['id']));
        }
        $session = Auth::login(trim((string)($b['username'] ?? '')), (string)($b['password'] ?? ''));
        cove_out(['ok' => true] + $session);
    }

    private function register(): void
    {
        if (Settings::get('registration_enabled', '0') !== '1') {
            throw new CoveException('New accounts are turned off. Ask an administrator to create one.');
        }
        $b = cove_json_body();
        $username = Auth::validateUsername((string)($b['username'] ?? ''));
        $email = Auth::validateEmail((string)($b['email'] ?? ''));
        $pass = Auth::validatePassword((string)($b['password'] ?? ''));
        $name = trim((string)($b['display_name'] ?? ''));
        if ($name === '') {
            $name = $username;
        }
        $taken = cove_db()->one('SELECT id FROM users WHERE username = :u OR email = :e', ['u' => $username, 'e' => $email]);
        if ($taken) {
            throw new CoveException('That username or email is already in use.');
        }
        $id = cove_db()->insert('users', [
            'username' => $username,
            'email' => $email,
            'password_hash' => password_hash($pass, PASSWORD_DEFAULT),
            'display_name' => mb_substr($name, 0, 80),
            'role' => 'user',
            'theme' => 'harbor',
            'list_mode' => 'list',
            'sort' => 'newest',
            'mark_read_on_open' => 1,
            'skip_duplicates' => 1,
            'is_active' => 1,
            'created_at' => cove_now(),
            'updated_at' => cove_now(),
        ]);
        cove_out(['ok' => true] + Auth::startSession($id));
    }

    private function bootstrap(): void
    {
        $uid = (int)$this->user['id'];
        cove_out([
            'user' => $this->user,
            'csrf' => Auth::csrf(),
            'site_name' => Settings::get('site_name', 'FeedCove'),
            'settings' => $this->publicSettings($this->user['role'] === 'admin'),
            'folders' => $this->rows('folders', 'SELECT * FROM folders WHERE user_id = :u ORDER BY position, id', ['id', 'user_id', 'parent_id', 'position']),
            'feeds' => $this->feedRows(),
            'tags' => $this->rows('tags', 'SELECT * FROM tags WHERE user_id = :u ORDER BY position, id', ['id', 'user_id', 'position']),
            'rules' => $this->ruleRows(),
            'filters' => $this->rows('filters', 'SELECT * FROM filters WHERE user_id = :u ORDER BY id', ['id', 'user_id', 'enabled', 'use_regex', 'feed_id']),
            'searches' => $this->rows('saved_searches', 'SELECT * FROM saved_searches WHERE user_id = :u ORDER BY position, id', ['id', 'user_id', 'feed_id', 'folder_id', 'tag_id', 'position']),
            'removed_feeds' => $this->rows('feeds', 'SELECT id, title, url FROM feeds WHERE user_id = :u AND deleted_at IS NOT NULL ORDER BY deleted_at DESC', ['id', 'user_id']),
        ] + Feeds::counts($uid));
    }

    private function publicSettings(bool $admin): array
    {
        $all = [
            'site_name' => Settings::get('site_name', 'FeedCove'),
            'registration_enabled' => Settings::get('registration_enabled', '0') === '1',
            'default_update_minutes' => (int)Settings::get('default_update_minutes', '60'),
            'keep_articles' => (int)Settings::get('keep_articles', '40'),
            'allow_private_feeds' => Settings::get('allow_private_feeds', '0') === '1',
            'proxy_x_videos' => Settings::get('proxy_x_videos', '1') === '1',
            'mail_from' => Settings::get('mail_from', 'cove@localhost'),
        ];
        if ($admin) {
            $all['cron_key'] = Settings::get('cron_key', '');
        }
        return $all;
    }

    private function feedRows(): array
    {
        $rows = cove_db()->all('SELECT * FROM feeds WHERE user_id = :u AND deleted_at IS NULL ORDER BY position, id', ['u' => $this->user['id']]);
        $out = [];
        foreach ($rows as $row) {
            $out[] = cove_intish([
                'id' => $row['id'],
                'folder_id' => $row['folder_id'],
                'title' => $row['title'],
                'url' => $row['url'],
                'site_url' => $row['site_url'],
                'kind' => $row['kind'],
                'description' => $row['description'],
                'update_minutes' => $row['update_minutes'],
                'position' => $row['position'],
                'last_fetched_at' => $row['last_fetched_at'],
                'last_error' => $row['last_error'],
                'fulltext' => $row['fulltext'],
                'keep_count' => $row['keep_count'],
                'icon_url' => self::feedIcon($row),
                'scrape' => $row['scrape_json'] ? json_decode((string)$row['scrape_json'], true) : null,
            ], ['id', 'folder_id', 'update_minutes', 'position', 'fulltext', 'keep_count']);
        }
        return $out;
    }

    private static function feedIcon(array $row): string
    {
        $saved = trim((string)($row['icon_url'] ?? ''));
        if ($saved !== '' && cove_http_url($saved)) {
            return $saved;
        }
        return Feeds::faviconGuess((string)(($row['site_url'] ?? '') !== '' && $row['site_url'] !== null ? $row['site_url'] : $row['url']));
    }

    private function rows(string $table, string $sql, array $ints): array
    {
        $rows = cove_db()->all($sql, ['u' => $this->user['id']]);
        return array_map(fn($r) => cove_intish($r, $ints), $rows);
    }

    private function ruleRows(): array
    {
        $rows = $this->rows('rules', 'SELECT * FROM rules WHERE user_id = :u ORDER BY position, id', ['id', 'user_id', 'enabled', 'position']);
        foreach ($rows as &$row) {
            $row['spec'] = json_decode((string)$row['spec'], true);
        }
        return $rows;
    }

    private function articles(): void
    {
        [$where, $params] = $this->where($_GET);
        $total = (int)cove_db()->value('SELECT COUNT(*) ' . $where, $params);
        $limit = max(1, min(80, (int)($_GET['limit'] ?? 40)));
        $offset = max(0, (int)($_GET['offset'] ?? 0));
        $sort = (($_GET['sort'] ?? $this->user['sort']) === 'oldest') ? 'ASC' : 'DESC';
        $driver = cove_db()->driver;
        if ($driver === 'sqlsrv') {
            $page = " ORDER BY a.published_at $sort, a.id $sort OFFSET $offset ROWS FETCH NEXT $limit ROWS ONLY";
        } else {
            $page = " ORDER BY a.published_at $sort, a.id $sort LIMIT $limit OFFSET $offset";
        }
        $sql = 'SELECT a.id, a.feed_id, a.title, a.author, a.summary, a.image, a.published_at, a.is_read, a.is_starred, a.is_later, a.is_duplicate, a.audio_url, a.video_url, a.language, f.title AS feed_title ' . $where . $page;
        $rows = cove_db()->all($sql, $params);
        $ids = array_map(static fn($r) => (int)$r['id'], $rows);
        $tags = $this->tagsFor($ids);
        $articles = [];
        foreach ($rows as $row) {
            $id = (int)$row['id'];
            $articles[] = cove_intish([
                'id' => $id,
                'feed_id' => $row['feed_id'],
                'feed_title' => $row['feed_title'],
                'title' => $row['title'],
                'author' => $row['author'],
                'summary' => $row['summary'],
                'image' => $row['image'],
                'published_at' => $row['published_at'],
                'is_read' => $row['is_read'],
                'is_starred' => $row['is_starred'],
                'is_later' => $row['is_later'],
                'is_duplicate' => $row['is_duplicate'],
                'has_audio' => $row['audio_url'] ? 1 : 0,
                'has_video' => $row['video_url'] ? 1 : 0,
                'language' => $row['language'],
                'tags' => $tags[$id] ?? [],
            ], ['id', 'feed_id', 'is_read', 'is_starred', 'is_later', 'is_duplicate', 'has_audio', 'has_video']);
        }
        cove_out(['articles' => $articles, 'total' => $total]);
    }

    private function where(array $q): array
    {
        $uid = (int)$this->user['id'];
        $kind = (string)($q['kind'] ?? 'unread');
        $params = ['u' => $uid];
        $trash = $kind === 'trash';
        $sql = 'FROM articles a JOIN feeds f ON f.id = a.feed_id WHERE a.user_id = :u';
        if ($trash) {
            $sql .= ' AND a.deleted_at IS NOT NULL';
        } else {
            $sql .= ' AND a.deleted_at IS NULL AND f.deleted_at IS NULL';
        }
        if ($kind === 'unread') {
            $sql .= ' AND a.is_read = 0';
        } elseif ($kind === 'starred') {
            $sql .= ' AND a.is_starred = 1';
        } elseif ($kind === 'later') {
            $sql .= ' AND a.is_later = 1';
        } elseif ($kind === 'feed') {
            $sql .= ' AND a.feed_id = :fid';
            $params['fid'] = (int)($q['feed_id'] ?? 0);
        } elseif ($kind === 'folder') {
            $ids = $this->folderFeedIds((int)($q['folder_id'] ?? 0));
            if (!$ids) {
                $sql .= ' AND 1 = 0';
            } else {
                $sql .= ' AND a.feed_id IN (' . implode(',', $ids) . ')';
            }
        } elseif ($kind === 'tag') {
            $sql .= ' AND EXISTS (SELECT 1 FROM article_tags at WHERE at.article_id = a.id AND at.tag_id = :tid)';
            $params['tid'] = (int)($q['tag_id'] ?? 0);
        }
        $query = trim((string)($q['q'] ?? ''));
        if ($query !== '') {
            $like = cove_like(mb_substr($query, 0, 200));
            $sql .= " AND (LOWER(a.title) LIKE :q1 ESCAPE '\\' OR LOWER(a.summary) LIKE :q2 ESCAPE '\\' OR LOWER(a.content) LIKE :q3 ESCAPE '\\' OR LOWER(COALESCE(a.author, '')) LIKE :q4 ESCAPE '\\')";
            $params['q1'] = $like;
            $params['q2'] = $like;
            $params['q3'] = $like;
            $params['q4'] = $like;
        }
        return [$sql, $params];
    }

    private function folderFeedIds(int $folderId): array
    {
        $folders = cove_db()->all('SELECT id, parent_id FROM folders WHERE user_id = :u', ['u' => $this->user['id']]);
        $children = [];
        foreach ($folders as $f) {
            $pid = $f['parent_id'] === null ? 0 : (int)$f['parent_id'];
            $children[$pid][] = (int)$f['id'];
        }
        $wanted = [];
        $stack = [$folderId];
        while ($stack) {
            $id = array_pop($stack);
            if (isset($wanted[$id])) {
                continue;
            }
            $wanted[$id] = true;
            foreach ($children[$id] ?? [] as $child) {
                $stack[] = $child;
            }
        }
        $feeds = cove_db()->all('SELECT id, folder_id FROM feeds WHERE user_id = :u AND deleted_at IS NULL', ['u' => $this->user['id']]);
        $ids = [];
        foreach ($feeds as $feed) {
            $fid = $feed['folder_id'] === null ? 0 : (int)$feed['folder_id'];
            if ($fid !== 0 && isset($wanted[$fid])) {
                $ids[] = (int)$feed['id'];
            }
        }
        return $ids;
    }

    private function tagsFor(array $ids): array
    {
        if (!$ids) {
            return [];
        }
        $in = implode(',', array_map('intval', $ids));
        $rows = cove_db()->all("SELECT at.article_id, t.id, t.name, t.color FROM article_tags at JOIN tags t ON t.id = at.tag_id WHERE at.article_id IN ($in) AND t.user_id = :u", ['u' => $this->user['id']]);
        $out = [];
        foreach ($rows as $row) {
            $out[(int)$row['article_id']][] = [
                'id' => (int)$row['id'],
                'name' => $row['name'],
                'color' => $row['color'],
            ];
        }
        return $out;
    }

    private function article(int $id): void
    {
        $row = cove_db()->one(
            'SELECT a.*, f.title AS feed_title FROM articles a JOIN feeds f ON f.id = a.feed_id WHERE a.id = :id AND a.user_id = :u',
            ['id' => $id, 'u' => $this->user['id']]
        );
        if (!$row) {
            throw new CoveException('That story was not found.', 404);
        }
        $plain = trim(preg_replace('/\s+/', ' ', strip_tags((string)$row['content'])) ?? '');
        $words = str_word_count($plain);
        if ($words < 1) {
            $words = (int)max(1, mb_strlen($plain) / 2);
        }
        $tags = $this->tagsFor([$id]);
        cove_out(['article' => [
            'id' => (int)$row['id'],
            'feed_id' => (int)$row['feed_id'],
            'feed_title' => $row['feed_title'],
            'title' => $row['title'],
            'author' => $row['author'],
            'summary' => $row['summary'],
            'content' => $row['content'],
            'image' => $row['image'],
            'url' => $row['url'],
            'published_at' => $row['published_at'],
            'language' => $row['language'],
            'is_read' => (int)$row['is_read'],
            'is_starred' => (int)$row['is_starred'],
            'is_later' => (int)$row['is_later'],
            'is_duplicate' => (int)$row['is_duplicate'],
            'audio_url' => $row['audio_url'],
            'audio_type' => $row['audio_type'],
            'video_url' => $row['video_url'],
            'video_type' => $row['video_type'],
            'deleted_at' => $row['deleted_at'],
            'minutes' => max(1, (int)round($words / 220)),
            'tags' => $tags[$id] ?? [],
        ]]);
    }

    private function articleState(): void
    {
        $b = cove_json_body();
        $uid = (int)$this->user['id'];
        if (!empty($b['empty_trash'])) {
            $this->emptyTrash();
            cove_out(['ok' => true] + Feeds::counts($uid));
        }
        $ids = array_values(array_filter(array_map('intval', $b['ids'] ?? [])));
        if (!$ids) {
            throw new CoveException('Choose at least one story.');
        }
        $in = implode(',', $ids);
        $uid = (int)$this->user['id'];
        $owned = cove_db()->all("SELECT id FROM articles WHERE user_id = :u AND id IN ($in)", ['u' => $uid]);
        if (count($owned) !== count($ids)) {
            throw new CoveException('One of those stories is not yours.', 403);
        }
        if (!empty($b['purge'])) {
            cove_db()->exec("DELETE FROM article_tags WHERE article_id IN ($in)");
            cove_db()->exec("DELETE FROM articles WHERE user_id = :u AND id IN ($in) AND deleted_at IS NOT NULL", ['u' => $uid]);
            cove_out(['ok' => true] + Feeds::counts($uid));
        }
        $data = [];
        if (array_key_exists('read', $b)) {
            $data['is_read'] = !empty($b['read']) ? 1 : 0;
        }
        if (array_key_exists('star', $b)) {
            $data['is_starred'] = !empty($b['star']) ? 1 : 0;
        }
        if (array_key_exists('later', $b)) {
            $data['is_later'] = !empty($b['later']) ? 1 : 0;
        }
        if (!empty($b['trash'])) {
            $data['deleted_at'] = cove_now();
        }
        if (!empty($b['restore'])) {
            $data['deleted_at'] = null;
        }
        if ($data) {
            foreach ($ids as $id) {
                cove_db()->update('articles', $data, ['id' => $id, 'user_id' => $uid]);
            }
        }
        if (!empty($b['empty_trash'])) {
            $this->emptyTrash();
        }
        cove_out(['ok' => true] + Feeds::counts($uid));
    }

    private function emptyTrash(): void
    {
        $uid = (int)$this->user['id'];
        $gone = cove_db()->all('SELECT id FROM articles WHERE user_id = :u AND deleted_at IS NOT NULL', ['u' => $uid]);
        if ($gone) {
            $in = implode(',', array_map(static fn($r) => (int)$r['id'], $gone));
            cove_db()->exec("DELETE FROM article_tags WHERE article_id IN ($in)");
            cove_db()->exec('DELETE FROM articles WHERE user_id = :u AND deleted_at IS NOT NULL', ['u' => $uid]);
        }
        $feeds = cove_db()->all('SELECT id FROM feeds WHERE user_id = :u AND deleted_at IS NOT NULL', ['u' => $uid]);
        foreach ($feeds as $feed) {
            $this->purgeFeed((int)$feed['id']);
        }
    }

    private function markRead(): void
    {
        [$where, $params] = $this->where(cove_json_body());
        $ids = array_map(static fn($r) => (int)$r['id'], cove_db()->all('SELECT a.id ' . $where . ' AND a.is_read = 0', $params));
        foreach (array_chunk($ids, 200) as $chunk) {
            if (!$chunk) {
                continue;
            }
            $in = implode(',', $chunk);
            cove_db()->exec("UPDATE articles SET is_read = 1 WHERE user_id = :u AND id IN ($in)", ['u' => $this->user['id']]);
        }
        cove_out(['ok' => true] + Feeds::counts((int)$this->user['id']));
    }

    private function articleTag(int $id): void
    {
        $this->ownArticle($id);
        $b = cove_json_body();
        $tagId = (int)($b['tag_id'] ?? 0);
        $this->own('tags', $tagId);
        if (($b['op'] ?? 'add') === 'remove') {
            cove_db()->delete('article_tags', ['article_id' => $id, 'tag_id' => $tagId]);
        } else {
            $exists = cove_db()->one('SELECT article_id FROM article_tags WHERE article_id = :a AND tag_id = :t', ['a' => $id, 't' => $tagId]);
            if (!$exists) {
                cove_db()->insert('article_tags', ['article_id' => $id, 'tag_id' => $tagId], false);
            }
        }
        cove_out(['ok' => true, 'tags' => $this->tagsFor([$id])[$id] ?? []] + Feeds::counts((int)$this->user['id']));
    }

    private function feedTitle(): void
    {
        $b = cove_json_body();
        $url = trim((string)($b['url'] ?? ''));
        if ($url === '') {
            throw new CoveException('Paste a feed address first.');
        }
        $url = Feeds::resolveSubscriptionUrl($url);
        cove_out(['title' => Feeds::feedTitle($url), 'url' => $url]);
    }

    private function media(): void
    {
        if (Settings::get('proxy_x_videos', '1') !== '1') {
            throw new CoveException('Loading X videos through FeedCove is turned off.');
        }
        $url = trim((string)($_GET['u'] ?? ''));
        $host = strtolower((string)parse_url($url, PHP_URL_HOST));
        if (!preg_match('#^https://#i', $url) || $host !== 'video.twimg.com') {
            throw new CoveException('That video address is not allowed.');
        }
        cove_stream($url, ['Referer: https://x.com/', 'Origin: https://x.com']);
    }

    private function createFeed(): void
    {
        $b = cove_json_body();
        $url = trim((string)($b['url'] ?? ''));
        if ($url === '' || str_starts_with($url, 'local:')) {
            throw new CoveException('Paste the address of a feed or a page.');
        }
        $kind = (($b['kind'] ?? 'auto') === 'scrape') ? 'scrape' : 'auto';
        if ($kind !== 'scrape') {
            $url = Feeds::resolveSubscriptionUrl($url);
        }
        $scrape = null;
        if ($kind === 'scrape') {
            $scrape = [
                'item' => trim((string)($b['item'] ?? 'article')),
                'title' => trim((string)($b['title_sel'] ?? 'h2')),
                'link' => trim((string)($b['link_sel'] ?? 'a')),
                'content' => trim((string)($b['content_sel'] ?? '')),
                'date' => trim((string)($b['date_sel'] ?? '')),
                'image' => trim((string)($b['image_sel'] ?? 'img')),
                'author' => trim((string)($b['author_sel'] ?? '')),
            ];
            if ($scrape['item'] === '' || $scrape['title'] === '') {
                throw new CoveException('A scraped page needs an item selector and a title selector.');
            }
            cove_css_to_xpath($scrape['item']);
            cove_css_to_xpath($scrape['title']);
        }
        $uid = (int)$this->user['id'];
        $dup = cove_db()->one('SELECT id FROM feeds WHERE user_id = :u AND url = :url AND deleted_at IS NULL', ['u' => $uid, 'url' => $url]);
        if ($dup) {
            throw new CoveException('You already subscribe to that address.');
        }
        $trashed = cove_db()->all('SELECT id FROM feeds WHERE user_id = :u AND url = :url AND deleted_at IS NOT NULL', ['u' => $uid, 'url' => $url]);
        foreach ($trashed as $old) {
            $this->purgeFeed((int)$old['id']);
        }
        $folder = $this->nullableFolder($b['folder_id'] ?? null);
        $pos = (int)cove_db()->value('SELECT COALESCE(MAX(position), -1) FROM feeds WHERE user_id = :u', ['u' => $uid]) + 1;
        $minutes = $this->minutes($b['update_minutes'] ?? null);
        $id = cove_db()->insert('feeds', [
            'user_id' => $uid,
            'folder_id' => $folder,
            'title' => trim((string)($b['title'] ?? '')) !== '' ? mb_substr(trim((string)$b['title']), 0, 300) : 'New feed',
            'url' => $url,
            'site_url' => null,
            'kind' => $kind,
            'description' => null,
            'update_minutes' => $minutes,
            'position' => $pos,
            'last_fetched_at' => null,
            'last_error' => null,
            'etag' => null,
            'last_modified' => null,
            'scrape_json' => $scrape ? json_encode($scrape) : null,
            'fulltext' => !empty($b['fulltext']) ? 1 : 0,
            'keep_count' => $this->keepCount($b['keep_count'] ?? null),
            'created_at' => cove_now(),
            'deleted_at' => null,
        ]);
        $refresh = Feeds::refreshFeed($uid, $id, true);
        cove_out(['ok' => true, 'id' => $id, 'url' => $url, 'refresh' => $refresh, 'feeds' => $this->feedRows()] + Feeds::counts($uid));
    }

    private function patchFeed(int $id): void
    {
        $this->own('feeds', $id);
        $b = cove_json_body();
        $data = [];
        if (isset($b['title'])) {
            $data['title'] = mb_substr(trim((string)$b['title']), 0, 300);
        }
        if (array_key_exists('folder_id', $b)) {
            $data['folder_id'] = $this->nullableFolder($b['folder_id']);
        }
        if (array_key_exists('update_minutes', $b)) {
            $data['update_minutes'] = $this->minutes($b['update_minutes']);
        }
        if (array_key_exists('fulltext', $b)) {
            $data['fulltext'] = !empty($b['fulltext']) ? 1 : 0;
        }
        if (array_key_exists('keep_count', $b)) {
            $data['keep_count'] = $this->keepCount($b['keep_count']);
        }
        if (isset($b['url'])) {
            $url = trim((string)$b['url']);
            if ($url === '') {
                throw new CoveException('The address cannot be empty.');
            }
            $data['url'] = $url;
        }
        if ($data) {
            cove_db()->update('feeds', $data, ['id' => $id]);
        }
        if (!empty($b['restore'])) {
            cove_db()->update('feeds', ['deleted_at' => null], ['id' => $id]);
        }
        cove_out(['ok' => true, 'feeds' => $this->feedRows(), 'removed_feeds' => $this->rows('feeds', 'SELECT id, title, url FROM feeds WHERE user_id = :u AND deleted_at IS NOT NULL', ['id'])] + Feeds::counts((int)$this->user['id']));
    }

    private function deleteFeed(int $id): void
    {
        $this->own('feeds', $id);
        if (($_GET['purge'] ?? '') === '1') {
            $this->purgeFeed($id);
        } else {
            cove_db()->update('feeds', ['deleted_at' => cove_now()], ['id' => $id]);
        }
        cove_out(['ok' => true, 'feeds' => $this->feedRows()] + Feeds::counts((int)$this->user['id']));
    }

    private function purgeFeed(int $id): void
    {
        $uid = (int)$this->user['id'];
        $arts = cove_db()->all('SELECT id FROM articles WHERE feed_id = :f AND user_id = :u', ['f' => $id, 'u' => $uid]);
        if ($arts) {
            $in = implode(',', array_map(static fn($r) => (int)$r['id'], $arts));
            cove_db()->exec("DELETE FROM article_tags WHERE article_id IN ($in)");
            cove_db()->exec("DELETE FROM notifications WHERE article_id IN ($in)");
            cove_db()->exec('DELETE FROM articles WHERE feed_id = :f AND user_id = :u', ['f' => $id, 'u' => $uid]);
        }
        cove_db()->delete('feeds', ['id' => $id, 'user_id' => $uid]);
    }

    private function createFolder(): void
    {
        $b = cove_json_body();
        $name = trim((string)($b['name'] ?? ''));
        if ($name === '') {
            throw new CoveException('Give the folder a name.');
        }
        $uid = (int)$this->user['id'];
        $pos = (int)cove_db()->value('SELECT COALESCE(MAX(position), -1) FROM folders WHERE user_id = :u', ['u' => $uid]) + 1;
        $id = cove_db()->insert('folders', [
            'user_id' => $uid,
            'parent_id' => $this->nullableFolder($b['parent_id'] ?? null),
            'name' => mb_substr($name, 0, 120),
            'position' => $pos,
            'created_at' => cove_now(),
        ]);
        cove_out(['ok' => true, 'id' => $id]);
    }

    private function patchFolder(int $id): void
    {
        $this->own('folders', $id);
        $b = cove_json_body();
        $data = [];
        if (isset($b['name'])) {
            $name = trim((string)$b['name']);
            if ($name === '') {
                throw new CoveException('The folder needs a name.');
            }
            $data['name'] = mb_substr($name, 0, 120);
        }
        if (array_key_exists('parent_id', $b)) {
            $parent = $this->nullableFolder($b['parent_id']);
            if ($parent === $id) {
                throw new CoveException('A folder cannot sit inside itself.');
            }
            $data['parent_id'] = $parent;
        }
        if ($data) {
            cove_db()->update('folders', $data, ['id' => $id]);
        }
        cove_out(['ok' => true]);
    }

    private function deleteFolder(int $id): void
    {
        $this->own('folders', $id);
        $row = cove_db()->one('SELECT parent_id FROM folders WHERE id = :id', ['id' => $id]);
        $parent = $row['parent_id'] === null ? null : (int)$row['parent_id'];
        $uid = (int)$this->user['id'];
        cove_db()->exec('UPDATE folders SET parent_id = :p WHERE parent_id = :id AND user_id = :u', ['p' => $parent, 'id' => $id, 'u' => $uid]);
        cove_db()->exec('UPDATE feeds SET folder_id = :p WHERE folder_id = :id AND user_id = :u', ['p' => $parent, 'id' => $id, 'u' => $uid]);
        cove_db()->exec('UPDATE saved_searches SET folder_id = NULL WHERE folder_id = :id AND user_id = :u', ['id' => $id, 'u' => $uid]);
        cove_db()->delete('folders', ['id' => $id]);
        cove_out(['ok' => true]);
    }

    private function organize(): void
    {
        $b = cove_json_body();
        $uid = (int)$this->user['id'];
        cove_db()->transaction(function () use ($b, $uid) {
            foreach ($b['folders'] ?? [] as $i => $row) {
                $id = (int)($row['id'] ?? 0);
                $this->own('folders', $id);
                $parent = $this->nullableFolder($row['parent_id'] ?? null);
                cove_db()->update('folders', [
                    'parent_id' => $parent,
                    'position' => (int)($row['position'] ?? $i),
                ], ['id' => $id]);
            }
            foreach ($b['feeds'] ?? [] as $i => $row) {
                $id = (int)($row['id'] ?? 0);
                $this->own('feeds', $id);
                cove_db()->update('feeds', [
                    'folder_id' => $this->nullableFolder($row['folder_id'] ?? null),
                    'position' => (int)($row['position'] ?? $i),
                ], ['id' => $id]);
            }
        });
        cove_out(['ok' => true]);
    }

    private function opmlOut(): void
    {
        $xml = Feeds::exportOpml((int)$this->user['id']);
        header('Content-Type: application/xml; charset=utf-8');
        header('Content-Disposition: attachment; filename="feedcove-subscriptions.opml"');
        echo $xml;
        exit;
    }

    private function automationOut(): void
    {
        $uid = (int)$this->user['id'];
        $rules = [];
        foreach ($this->ruleRows() as $row) {
            $rules[] = [
                'name' => $row['name'],
                'enabled' => (int)$row['enabled'] === 1,
                'spec' => $row['spec'],
            ];
        }
        $feeds = [];
        foreach (cove_db()->all('SELECT id, url, title FROM feeds WHERE user_id = :u', ['u' => $uid]) as $feed) {
            $feeds[(int)$feed['id']] = $feed;
        }
        $filters = [];
        foreach (cove_db()->all('SELECT * FROM filters WHERE user_id = :u ORDER BY id', ['u' => $uid]) as $row) {
            $feed = $feeds[(int)($row['feed_id'] ?? 0)] ?? null;
            $filters[] = [
                'name' => $row['name'],
                'enabled' => (int)$row['enabled'] === 1,
                'mode' => $row['mode'],
                'field' => $row['field'],
                'pattern' => $row['pattern'],
                'use_regex' => (int)$row['use_regex'] === 1,
                'feed_url' => $feed['url'] ?? null,
                'feed_title' => $feed['title'] ?? null,
            ];
        }
        header('Content-Type: application/json; charset=utf-8');
        header('Content-Disposition: attachment; filename="feedcove-rules-filters.json"');
        echo json_encode([
            'feedcove' => 1,
            'kind' => 'rules-and-filters',
            'rules' => $rules,
            'filters' => $filters,
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    private function automationIn(): void
    {
        $b = cove_json_body();
        if (array_key_exists('chunk', $b)) {
            $raw = cove_collect_parts((int)$this->user['id'], 'rules', $b, 1000000);
            if ($raw === null) {
                cove_out(['ok' => true, 'received' => (int)$b['part']]);
            }
        } else {
            $raw = cove_uploaded_text('file', 1000000, 'That file is too large. Keep it under 1 MB.');
        }
        if ($raw !== '') {
            $raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw) ?? $raw;
        }
        try {
            $data = json_decode($raw, true, 16, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            throw new CoveException('Choose a rules and filters file that FeedCove saved.');
        }
        if (!is_array($data) || (!isset($data['rules']) && !isset($data['filters']))) {
            throw new CoveException('Choose a rules and filters file that FeedCove saved.');
        }
        if (isset($data['rules']) && !is_array($data['rules'])) {
            throw new CoveException('The rules list in that file is not a list.');
        }
        if (isset($data['filters']) && !is_array($data['filters'])) {
            throw new CoveException('The filters list in that file is not a list.');
        }
        $uid = (int)$this->user['id'];
        $feeds = cove_db()->all('SELECT id, url FROM feeds WHERE user_id = :u AND deleted_at IS NULL', ['u' => $uid]);
        $byUrl = [];
        foreach ($feeds as $feed) {
            $byUrl[trim((string)$feed['url'])] = (int)$feed['id'];
        }
        $addedRules = 0;
        $addedFilters = 0;
        $skipped = [];
        foreach (array_slice($data['rules'] ?? [], 0, 300) as $i => $rule) {
            try {
                if (!is_array($rule)) {
                    throw new CoveException('It was not a rule.');
                }
                $name = trim((string)($rule['name'] ?? ''));
                if ($name === '') {
                    throw new CoveException('It has no name.');
                }
                $spec = Feeds::validateSpec(is_array($rule['spec'] ?? null) ? $rule['spec'] : []);
                $pos = (int)cove_db()->value('SELECT COALESCE(MAX(position), -1) FROM rules WHERE user_id = :u', ['u' => $uid]) + 1;
                cove_db()->insert('rules', [
                    'user_id' => $uid,
                    'name' => mb_substr($name, 0, 120),
                    'enabled' => array_key_exists('enabled', $rule) ? (!empty($rule['enabled']) ? 1 : 0) : 1,
                    'position' => $pos,
                    'spec' => json_encode($spec, JSON_UNESCAPED_UNICODE),
                ]);
                $addedRules++;
            } catch (CoveException $e) {
                $skipped[] = 'Rule ' . ($i + 1) . ': ' . $e->getMessage();
            }
        }
        foreach (array_slice($data['filters'] ?? [], 0, 300) as $i => $filter) {
            try {
                if (!is_array($filter)) {
                    throw new CoveException('It was not a filter.');
                }
                $name = trim((string)($filter['name'] ?? ''));
                $pattern = trim((string)($filter['pattern'] ?? ''));
                if ($name === '' || $pattern === '') {
                    throw new CoveException('It needs a name and a word or pattern.');
                }
                if (mb_strlen($pattern) > 500) {
                    throw new CoveException('The pattern is too long.');
                }
                $regex = !empty($filter['use_regex']);
                if ($regex) {
                    cove_check_regex($pattern);
                }
                $field = (string)($filter['field'] ?? 'title');
                if (!in_array($field, ['title', 'content', 'author', 'language', 'url'], true)) {
                    $field = 'title';
                }
                $feedId = null;
                $url = trim((string)($filter['feed_url'] ?? ''));
                if ($url !== '') {
                    $feedId = $byUrl[$url] ?? null;
                    if ($feedId === null) {
                        $skipped[] = 'Filter ' . ($i + 1) . ' was added for every feed, because “' . mb_substr($url, 0, 80) . '” is not in this library.';
                    }
                }
                cove_db()->insert('filters', [
                    'user_id' => $uid,
                    'name' => mb_substr($name, 0, 120),
                    'enabled' => array_key_exists('enabled', $filter) ? (!empty($filter['enabled']) ? 1 : 0) : 1,
                    'mode' => ($filter['mode'] ?? '') === 'keep' ? 'keep' : 'remove',
                    'field' => $field,
                    'pattern' => $pattern,
                    'use_regex' => $regex ? 1 : 0,
                    'feed_id' => $feedId,
                ]);
                $addedFilters++;
            } catch (CoveException $e) {
                $skipped[] = 'Filter ' . ($i + 1) . ': ' . $e->getMessage();
            }
        }
        if ($addedRules === 0 && $addedFilters === 0) {
            throw new CoveException($skipped[0] ?? 'That file did not contain a rule or a filter FeedCove could add.');
        }
        cove_out([
            'ok' => true,
            'rules' => $addedRules,
            'filters' => $addedFilters,
            'skipped' => array_slice($skipped, 0, 6),
        ]);
    }

    private function wipeLibrary(): void
    {
        $b = cove_json_body();
        if (trim((string)($b['confirm'] ?? '')) !== 'DELETE') {
            throw new CoveException('Type DELETE to confirm. Nothing was removed.');
        }
        $uid = (int)$this->user['id'];
        cove_db()->transaction(function () use ($uid) {
            $arts = cove_db()->all('SELECT id FROM articles WHERE user_id = :u', ['u' => $uid]);
            if ($arts) {
                $in = implode(',', array_map(static fn($r) => (int)$r['id'], $arts));
                cove_db()->exec("DELETE FROM article_tags WHERE article_id IN ($in)");
            }
            foreach (['notifications', 'articles', 'feeds', 'folders'] as $table) {
                cove_db()->delete($table, ['user_id' => $uid]);
            }
            cove_db()->exec('UPDATE filters SET feed_id = NULL WHERE user_id = :u', ['u' => $uid]);
            cove_db()->exec('UPDATE saved_searches SET feed_id = NULL, folder_id = NULL WHERE user_id = :u', ['u' => $uid]);
        });
        cove_out(['ok' => true] + Feeds::counts($uid));
    }

    private function opmlIn(): void
    {
        $b = cove_json_body();
        if (array_key_exists('chunk', $b)) {
            $xml = cove_collect_parts((int)$this->user['id'], 'opml', $b, 5000000);
            if ($xml === null) {
                cove_out(['ok' => true, 'received' => (int)$b['part']]);
            }
        } else {
            $xml = cove_uploaded_text('file', 5000000, 'That file is too large.');
            if ($xml === '') {
                $xml = (string)($b['xml'] ?? '');
                if (strlen($xml) > 5000000) {
                    throw new CoveException('That file is too large.');
                }
            }
        }
        if (trim($xml) === '') {
            throw new CoveException('Choose an OPML file first.');
        }
        try {
            $res = Feeds::importOpml((int)$this->user['id'], $xml);
        } catch (CoveException $e) {
            throw $e;
        } catch (Throwable $e) {
            cove_log('opml ' . $e->getMessage());
            throw new CoveException('The subscription list could not be saved. ' . $e->getMessage());
        }
        cove_out([
            'ok' => true,
            'imported_feeds' => $res['feeds'],
            'folders_added' => $res['folders'],
            'refreshed' => $res['refreshed'],
            'feeds' => $this->feedRows(),
        ] + Feeds::counts((int)$this->user['id']));
    }

    private function saveTag(?int $id): void
    {
        $b = cove_json_body();
        $name = trim((string)($b['name'] ?? ''));
        if ($name === '') {
            throw new CoveException('Give the tag a name.');
        }
        $colors = ['#1f6feb', '#52627a', '#5b4dff', '#0f766e', '#7c3aed', '#be123c', '#167a45', '#1c2836'];
        $color = (string)($b['color'] ?? '#1f6feb');
        if (!in_array(strtolower($color), $colors, true) && !preg_match('/^#[0-9a-fA-F]{6}$/', $color)) {
            $color = '#1f6feb';
        }
        $uid = (int)$this->user['id'];
        if ($id === null) {
            $pos = (int)cove_db()->value('SELECT COALESCE(MAX(position), -1) FROM tags WHERE user_id = :u', ['u' => $uid]) + 1;
            cove_db()->insert('tags', ['user_id' => $uid, 'name' => mb_substr($name, 0, 60), 'color' => $color, 'position' => $pos]);
        } else {
            $this->own('tags', $id);
            cove_db()->update('tags', ['name' => mb_substr($name, 0, 60), 'color' => $color], ['id' => $id]);
        }
        cove_out(['ok' => true]);
    }

    private function saveRule(?int $id): void
    {
        $b = cove_json_body();
        $name = trim((string)($b['name'] ?? ''));
        if ($name === '') {
            throw new CoveException('Give the rule a name.');
        }
        $spec = Feeds::validateSpec(is_array($b['spec'] ?? null) ? $b['spec'] : []);
        $uid = (int)$this->user['id'];
        $row = [
            'name' => mb_substr($name, 0, 120),
            'enabled' => array_key_exists('enabled', $b) ? (!empty($b['enabled']) ? 1 : 0) : 1,
            'spec' => json_encode($spec, JSON_UNESCAPED_UNICODE),
        ];
        if ($id === null) {
            $row['user_id'] = $uid;
            $row['position'] = (int)cove_db()->value('SELECT COALESCE(MAX(position), -1) FROM rules WHERE user_id = :u', ['u' => $uid]) + 1;
            cove_db()->insert('rules', $row);
        } else {
            $this->own('rules', $id);
            cove_db()->update('rules', $row, ['id' => $id]);
        }
        cove_out(['ok' => true]);
    }

    private function saveFilter(?int $id): void
    {
        $b = cove_json_body();
        $name = trim((string)($b['name'] ?? ''));
        $pattern = trim((string)($b['pattern'] ?? ''));
        if ($name === '' || $pattern === '') {
            throw new CoveException('A filter needs a name and a word or pattern.');
        }
        if (!empty($b['use_regex'])) {
            cove_check_regex($pattern);
        }
        $mode = ($b['mode'] ?? '') === 'keep' ? 'keep' : 'remove';
        $field = (string)($b['field'] ?? 'title');
        if (!in_array($field, ['title', 'content', 'author', 'language', 'url'], true)) {
            $field = 'title';
        }
        $row = [
            'name' => mb_substr($name, 0, 120),
            'enabled' => !empty($b['enabled']) ? 1 : 0,
            'mode' => $mode,
            'field' => $field,
            'pattern' => mb_substr($pattern, 0, 500),
            'use_regex' => !empty($b['use_regex']) ? 1 : 0,
            'feed_id' => $this->nullableOwnFeed($b['feed_id'] ?? null),
        ];
        if ($id === null) {
            $row['user_id'] = (int)$this->user['id'];
            if (!array_key_exists('enabled', $b)) {
                $row['enabled'] = 1;
            }
            cove_db()->insert('filters', $row);
        } else {
            $this->own('filters', $id);
            cove_db()->update('filters', $row, ['id' => $id]);
        }
        cove_out(['ok' => true]);
    }

    private function saveSearch(?int $id): void
    {
        $b = cove_json_body();
        $name = trim((string)($b['name'] ?? ''));
        if ($name === '') {
            throw new CoveException('Give this saved view a name.');
        }
        $kind = (string)($b['kind'] ?? 'all');
        if (!in_array($kind, ['all', 'unread', 'starred', 'later', 'feed', 'folder', 'tag'], true)) {
            $kind = 'all';
        }
        cove_db()->insert('saved_searches', [
            'user_id' => (int)$this->user['id'],
            'name' => mb_substr($name, 0, 120),
            'query' => mb_substr(trim((string)($b['q'] ?? '')), 0, 300),
            'kind' => $kind,
            'feed_id' => $kind === 'feed' ? (int)($b['feed_id'] ?? 0) : null,
            'folder_id' => $kind === 'folder' ? (int)($b['folder_id'] ?? 0) : null,
            'tag_id' => $kind === 'tag' ? (int)($b['tag_id'] ?? 0) : null,
            'position' => 0,
        ]);
        cove_out(['ok' => true]);
    }

    private function applyRules(): int
    {
        $uid = (int)$this->user['id'];
        $rules = cove_db()->all('SELECT * FROM rules WHERE user_id = :u AND enabled = 1', ['u' => $uid]);
        if (!$rules) {
            return 0;
        }
        $rows = cove_db()->all('SELECT a.*, f.title AS feed_title FROM articles a JOIN feeds f ON f.id = a.feed_id WHERE a.user_id = :u AND a.deleted_at IS NULL AND f.deleted_at IS NULL ORDER BY a.id DESC', ['u' => $uid]);
        $rows = array_slice($rows, 0, 400);
        $n = 0;
        foreach ($rows as $row) {
            $item = [
                'title' => $row['title'],
                'content' => $row['content'],
                'summary' => $row['summary'],
                'author' => (string)$row['author'],
                'url' => (string)$row['url'],
                'language' => (string)$row['language'],
            ];
            $feed = ['id' => (int)$row['feed_id'], 'title' => $row['feed_title']];
            $user = cove_db()->one('SELECT * FROM users WHERE id = :id', ['id' => $uid]);
            $decision = Feeds::decide($uid, $feed, $user, $rules, [], $item);
            if (!is_array($decision) || !empty($decision['drop'])) {
                continue;
            }
            $flags = $decision['flags'];
            $data = [];
            if ($flags['read']) {
                $data['is_read'] = 1;
            }
            if ($flags['star']) {
                $data['is_starred'] = 1;
            }
            if ($flags['later']) {
                $data['is_later'] = 1;
            }
            if ($flags['trash']) {
                $data['deleted_at'] = cove_now();
            }
            if ($data) {
                cove_db()->update('articles', $data, ['id' => (int)$row['id']]);
                $n++;
            }
            foreach ($decision['tags'] as $tagId) {
                $exists = cove_db()->one('SELECT article_id FROM article_tags WHERE article_id = :a AND tag_id = :t', ['a' => (int)$row['id'], 't' => $tagId]);
                if (!$exists) {
                    cove_db()->insert('article_tags', ['article_id' => (int)$row['id'], 'tag_id' => $tagId], false);
                    $n++;
                }
            }
        }
        return $n;
    }

    private function applyFilters(): int
    {
        $uid = (int)$this->user['id'];
        $filters = cove_db()->all("SELECT * FROM filters WHERE user_id = :u AND enabled = 1 AND mode = 'remove'", ['u' => $uid]);
        if (!$filters) {
            return 0;
        }
        $rows = cove_db()->all('SELECT a.*, f.title AS feed_title FROM articles a JOIN feeds f ON f.id = a.feed_id WHERE a.user_id = :u AND a.deleted_at IS NULL', ['u' => $uid]);
        $n = 0;
        foreach ($rows as $row) {
            $item = [
                'title' => $row['title'], 'content' => $row['content'], 'summary' => $row['summary'],
                'author' => (string)$row['author'], 'url' => (string)$row['url'], 'language' => (string)$row['language'],
            ];
            $feed = ['id' => (int)$row['feed_id'], 'title' => $row['feed_title']];
            foreach ($filters as $filter) {
                if ($filter['feed_id'] !== null && (int)$filter['feed_id'] !== (int)$feed['id']) {
                    continue;
                }
                $field = (string)$filter['field'];
                $hay = match ($field) {
                    'content' => strip_tags((string)$row['content'] . ' ' . (string)$row['summary']),
                    'author' => (string)$row['author'],
                    'url' => (string)$row['url'],
                    'language' => (string)$row['language'],
                    default => (string)$row['title'],
                };
                if (cove_match_text((int)$filter['use_regex'] === 1, 'contains', $hay, (string)$filter['pattern'])) {
                    cove_db()->update('articles', ['deleted_at' => cove_now()], ['id' => (int)$row['id']]);
                    $n++;
                    break;
                }
            }
        }
        return $n;
    }

    private function patchMe(): void
    {
        $b = cove_json_body();
        $data = ['updated_at' => cove_now()];
        if (isset($b['display_name'])) {
            $name = trim((string)$b['display_name']);
            if ($name === '') {
                throw new CoveException('Your display name cannot be empty.');
            }
            $data['display_name'] = mb_substr($name, 0, 80);
        }
        if (isset($b['email'])) {
            $email = Auth::validateEmail((string)$b['email']);
            $taken = cove_db()->one('SELECT id FROM users WHERE email = :e AND id <> :id', ['e' => $email, 'id' => $this->user['id']]);
            if ($taken) {
                throw new CoveException('Another account already uses that email.');
            }
            $data['email'] = $email;
        }
        foreach (['theme' => ['harbor', 'slate', 'midnight', 'abyss', 'crimson', 'iris', 'dusk', 'custom'], 'list_mode' => ['list', 'compact', 'card', 'magazine', 'inline'], 'sort' => ['newest', 'oldest'], 'font_size' => ['smaller', 'small', 'normal', 'large', 'larger']] as $key => $allowed) {
            if (isset($b[$key]) && in_array($b[$key], $allowed, true)) {
                $data[$key] = $b[$key];
            }
        }
        if (isset($b['theme_colors'])) {
            $data['theme_colors'] = self::encodeThemeColors($b['theme_colors']);
        }
        if (($data['theme'] ?? '') === 'custom' && empty($data['theme_colors']) && empty($this->user['theme_colors'])) {
            throw new CoveException('Copy a theme or pick colors before using a custom theme.');
        }
        if (array_key_exists('mark_read_on_open', $b)) {
            $data['mark_read_on_open'] = !empty($b['mark_read_on_open']) ? 1 : 0;
        }
        if (array_key_exists('skip_duplicates', $b)) {
            $data['skip_duplicates'] = !empty($b['skip_duplicates']) ? 1 : 0;
        }
        cove_db()->update('users', $data, ['id' => $this->user['id']]);
        $row = cove_db()->one('SELECT * FROM users WHERE id = :id', ['id' => $this->user['id']]);
        cove_out(['user' => Auth::publicUser($row)]);
    }

    private static function encodeThemeColors(mixed $raw): string
    {
        if (!is_array($raw)) {
            throw new CoveException('Theme colors were not in the expected shape.');
        }
        $keys = ['canvas', 'shell', 'sidebar', 'list', 'reader', 'ink', 'muted', 'faint', 'line', 'line_strong', 'accent', 'on_accent', 'accent_soft', 'accent_soft_ink', 'danger', 'on_danger', 'input', 'code', 'thumb'];
        $out = [];
        foreach ($keys as $key) {
            $value = strtolower(trim((string)($raw[$key] ?? '')));
            if (!preg_match('/^#[0-9a-f]{6}$/', $value)) {
                throw new CoveException('Each theme color needs to look like #1f6feb.');
            }
            $out[$key] = $value;
        }
        return (string)json_encode($out);
    }

    private function password(): void
    {
        $b = cove_json_body();
        $row = cove_db()->one('SELECT * FROM users WHERE id = :id', ['id' => $this->user['id']]);
        if (!password_verify((string)($b['current'] ?? ''), (string)$row['password_hash'])) {
            throw new CoveException('The current password is not right.');
        }
        $next = Auth::validatePassword((string)($b['password'] ?? ''));
        cove_db()->update('users', ['password_hash' => password_hash($next, PASSWORD_DEFAULT), 'updated_at' => cove_now()], ['id' => $this->user['id']]);
        cove_out(['ok' => true]);
    }

    private function requireAdmin(): void
    {
        if (($this->user['role'] ?? '') !== 'admin') {
            throw new CoveException('Only an administrator can do that.', 403);
        }
    }

    private function adminUsers(): void
    {
        $this->requireAdmin();
        $rows = cove_db()->all('SELECT id, username, email, display_name, role, is_active, created_at FROM users ORDER BY id');
        cove_out(['users' => array_map(fn($r) => cove_intish($r, ['id', 'is_active']), $rows)]);
    }

    private function adminCreate(): void
    {
        $this->requireAdmin();
        $b = cove_json_body();
        $username = Auth::validateUsername((string)($b['username'] ?? ''));
        $email = Auth::validateEmail((string)($b['email'] ?? ''));
        $name = trim((string)($b['display_name'] ?? '')) ?: $username;
        $role = ($b['role'] ?? '') === 'admin' ? 'admin' : 'user';
        $taken = cove_db()->one('SELECT id FROM users WHERE username = :u OR email = :e', ['u' => $username, 'e' => $email]);
        if ($taken) {
            throw new CoveException('That username or email is already in use.');
        }
        $password = cove_random_password();
        cove_db()->insert('users', [
            'username' => $username,
            'email' => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'display_name' => mb_substr($name, 0, 80),
            'role' => $role,
            'theme' => 'harbor',
            'list_mode' => 'list',
            'sort' => 'newest',
            'mark_read_on_open' => 1,
            'skip_duplicates' => 1,
            'is_active' => 1,
            'created_at' => cove_now(),
            'updated_at' => cove_now(),
        ]);
        $site = Settings::get('site_name', 'FeedCove');
        $body = "Hello $name,\n\nAn administrator created a $site account for you.\n\nUsername: $username\nPassword: $password\n\nSign in and change this password from your profile. If you were not expecting this message, you can ignore it.\n";
        $mailed = false;
        if (!isset($b['email_password']) || !empty($b['email_password'])) {
            $mailed = cove_mail($email, "Your $site account", $body);
        }
        cove_out([
            'ok' => true,
            'password' => $password,
            'mailed' => $mailed,
            'mail_note' => $mailed
                ? 'The password was emailed to ' . $email . '. It is also shown here once, in case the email is slow.'
                : 'The email did not go out. This server may not be set up to send mail. Copy the password and send it yourself.',
        ]);
    }

    private function adminPatch(int $id): void
    {
        $this->requireAdmin();
        $row = cove_db()->one('SELECT * FROM users WHERE id = :id', ['id' => $id]);
        if (!$row) {
            throw new CoveException('That person was not found.', 404);
        }
        $b = cove_json_body();
        $data = ['updated_at' => cove_now()];
        if (isset($b['display_name'])) {
            $data['display_name'] = mb_substr(trim((string)$b['display_name']), 0, 80);
        }
        if (isset($b['email'])) {
            $data['email'] = Auth::validateEmail((string)$b['email']);
        }
        if (isset($b['role']) && in_array($b['role'], ['admin', 'user'], true)) {
            if ($b['role'] !== 'admin' && $row['role'] === 'admin') {
                $this->guardLastAdmin($id);
            }
            $data['role'] = $b['role'];
        }
        if (array_key_exists('is_active', $b)) {
            if (empty($b['is_active']) && $row['role'] === 'admin') {
                $this->guardLastAdmin($id);
            }
            if ((int)$id === (int)$this->user['id'] && empty($b['is_active'])) {
                throw new CoveException('You cannot turn off your own account.');
            }
            $data['is_active'] = !empty($b['is_active']) ? 1 : 0;
        }
        cove_db()->update('users', $data, ['id' => $id]);
        cove_out(['ok' => true]);
    }

    private function adminPassword(int $id): void
    {
        $this->requireAdmin();
        $row = cove_db()->one('SELECT * FROM users WHERE id = :id', ['id' => $id]);
        if (!$row) {
            throw new CoveException('That person was not found.', 404);
        }
        $b = cove_json_body();
        $given = trim((string)($b['password'] ?? ''));
        $manual = $given !== '';
        $password = $manual ? Auth::validatePassword($given) : cove_random_password();
        cove_db()->update('users', ['password_hash' => password_hash($password, PASSWORD_DEFAULT), 'updated_at' => cove_now()], ['id' => $id]);
        $site = Settings::get('site_name', 'FeedCove');
        $body = $manual
            ? "Hello {$row['display_name']},\n\nAn administrator set a new password for your $site account.\n\nUsername: {$row['username']}\nNew password: $password\n\nSign in and change it from your profile if you would like a different one.\n"
            : "Hello {$row['display_name']},\n\nAn administrator reset your $site password.\n\nUsername: {$row['username']}\nNew password: $password\n\nSign in and change it from your profile.\n";
        $shouldMail = $manual ? !empty($b['email_password']) : true;
        $mailed = $shouldMail ? cove_mail((string)$row['email'], "Your $site password was changed", $body) : false;
        if ($manual) {
            $note = !$shouldMail
                ? 'Password saved. It was not emailed.'
                : ($mailed ? 'Password saved, and the email was sent.' : 'Password saved, but the email did not send. Tell them the new password yourself.');
        } else {
            $note = $mailed ? 'The new password was emailed.' : 'Email did not send. Copy the password and share it another way.';
        }
        cove_out([
            'ok' => true,
            'password' => $manual ? null : $password,
            'mailed' => $mailed,
            'mail_note' => $note,
        ]);
    }

    private function adminDelete(int $id): void
    {
        $this->requireAdmin();
        if ((int)$id === (int)$this->user['id']) {
            throw new CoveException('You cannot delete your own account while you are signed in.');
        }
        $row = cove_db()->one('SELECT * FROM users WHERE id = :id', ['id' => $id]);
        if (!$row) {
            throw new CoveException('That person was not found.', 404);
        }
        if ($row['role'] === 'admin') {
            $this->guardLastAdmin($id);
        }
        $uid = $id;
        cove_db()->transaction(function () use ($uid) {
            $arts = cove_db()->all('SELECT id FROM articles WHERE user_id = :u', ['u' => $uid]);
            if ($arts) {
                $in = implode(',', array_map(static fn($r) => (int)$r['id'], $arts));
                cove_db()->exec("DELETE FROM article_tags WHERE article_id IN ($in)");
            }
            foreach (['articles', 'notifications', 'saved_searches', 'filters', 'rules', 'tags', 'feeds', 'folders', 'sessions'] as $table) {
                cove_db()->delete($table, ['user_id' => $uid]);
            }
            cove_db()->delete('users', ['id' => $uid]);
        });
        cove_out(['ok' => true]);
    }

    private function guardLastAdmin(int $id): void
    {
        $n = (int)cove_db()->value("SELECT COUNT(*) FROM users WHERE role = 'admin' AND is_active = 1 AND id <> :id", ['id' => $id]);
        if ($n < 1) {
            throw new CoveException('FeedCove needs at least one active administrator.');
        }
    }

    private function adminSettings(): void
    {
        $this->requireAdmin();
        $b = cove_json_body();
        if (isset($b['site_name'])) {
            $name = trim((string)$b['site_name']);
            if ($name === '') {
                $name = 'FeedCove';
            }
            Settings::set('site_name', mb_substr($name, 0, 80));
        }
        if (array_key_exists('registration_enabled', $b)) {
            Settings::set('registration_enabled', !empty($b['registration_enabled']) ? '1' : '0');
        }
        if (isset($b['default_update_minutes'])) {
            $m = (int)$b['default_update_minutes'];
            if ($m < 5) {
                $m = 5;
            }
            if ($m > 10080) {
                $m = 10080;
            }
            Settings::set('default_update_minutes', (string)$m);
        }
        if (isset($b['keep_articles'])) {
            $keep = (int)$b['keep_articles'];
            if ($keep < 0) {
                $keep = 0;
            }
            if ($keep > 5000) {
                $keep = 5000;
            }
            Settings::set('keep_articles', (string)$keep);
        }
        if (array_key_exists('allow_private_feeds', $b)) {
            Settings::set('allow_private_feeds', !empty($b['allow_private_feeds']) ? '1' : '0');
        }
        if (array_key_exists('proxy_x_videos', $b)) {
            Settings::set('proxy_x_videos', !empty($b['proxy_x_videos']) ? '1' : '0');
        }
        if (isset($b['mail_from'])) {
            $from = trim((string)$b['mail_from']);
            if ($from !== '' && !filter_var($from, FILTER_VALIDATE_EMAIL)) {
                throw new CoveException('The “from” email address does not look right.');
            }
            Settings::set('mail_from', $from !== '' ? $from : 'cove@localhost');
        }
        cove_out(['settings' => $this->publicSettings(true)]);
    }

    private function own(string $table, int $id): array
    {
        if (!preg_match('/^[a-z_]+$/', $table)) {
            throw new CoveException('Bad request.');
        }
        $row = cove_db()->one("SELECT * FROM $table WHERE id = :id AND user_id = :u", ['id' => $id, 'u' => $this->user['id']]);
        if (!$row) {
            throw new CoveException('That item was not found.', 404);
        }
        return $row;
    }

    private function ownArticle(int $id): void
    {
        $row = cove_db()->one('SELECT id FROM articles WHERE id = :id AND user_id = :u', ['id' => $id, 'u' => $this->user['id']]);
        if (!$row) {
            throw new CoveException('That story was not found.', 404);
        }
    }

    private function nullableFolder(mixed $id): ?int
    {
        if ($id === null || $id === '' || (int)$id === 0) {
            return null;
        }
        $this->own('folders', (int)$id);
        return (int)$id;
    }

    private function nullableOwnFeed(mixed $id): ?int
    {
        if ($id === null || $id === '' || (int)$id === 0) {
            return null;
        }
        $this->own('feeds', (int)$id);
        return (int)$id;
    }

    private function minutes(mixed $value): ?int
    {
        if ($value === null || $value === '' || (int)$value === 0) {
            return null;
        }
        $n = (int)$value;
        if ($n < 5) {
            $n = 5;
        }
        if ($n > 10080) {
            $n = 10080;
        }
        return $n;
    }

    private function keepCount(mixed $value): ?int
    {
        if ($value === null || $value === '' || $value === 'default') {
            return null;
        }
        $n = (int)$value;
        if ($n < 0) {
            $n = 0;
        }
        if ($n > 5000) {
            $n = 5000;
        }
        return $n;
    }
}
