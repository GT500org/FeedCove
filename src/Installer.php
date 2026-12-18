<?php
declare(strict_types=1);

final class Installer
{
    public static function preview(): void
    {
        if (cove_installed()) {
            return;
        }
        $dir = COVE_ROOT . '/data';
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        $lock = fopen($dir . '/.installing', 'c');
        if ($lock === false) {
            throw new CoveException('Could not lock the data folder.');
        }
        flock($lock, LOCK_EX);
        try {
            if (!cove_installed()) {
                self::install([
                    'driver' => 'sqlite',
                    'path' => $dir . '/feedcove.sqlite',
                    'admin_user' => 'demo',
                    'admin_email' => 'demo@cove.local',
                    'admin_password' => 'cove-demo',
                    'admin_name' => 'Demo',
                    'site_name' => 'FeedCove',
                    'sample' => true,
                    'preview' => true,
                ]);
            }
        } finally {
            flock($lock, LOCK_UN);
            fclose($lock);
        }
    }

    public static function install(array $in): void
    {
        if (cove_installed()) {
            throw new CoveException('FeedCove is already installed.');
        }
        $driver = (string)($in['driver'] ?? 'sqlite');
        if (!in_array($driver, ['sqlite', 'mysql', 'pgsql', 'sqlsrv'], true)) {
            throw new CoveException('Choose SQLite, MySQL, MariaDB, PostgreSQL, or SQL Server.');
        }
        $dbCfg = [
            'driver' => $driver,
            'path' => (string)($in['path'] ?? (COVE_ROOT . '/data/feedcove.sqlite')),
            'host' => trim((string)($in['host'] ?? '127.0.0.1')),
            'port' => (int)($in['port'] ?? 0),
            'database' => trim((string)($in['database'] ?? '')),
            'username' => (string)($in['username'] ?? ''),
            'password' => (string)($in['password'] ?? ''),
        ];
        if ($dbCfg['port'] <= 0) {
            $dbCfg['port'] = match ($driver) {
                'mysql' => 3306,
                'pgsql' => 5432,
                'sqlsrv' => 1433,
                default => 0,
            };
        }
        if ($driver === 'sqlite') {
            $parent = dirname($dbCfg['path']);
            if (!is_dir($parent) && !@mkdir($parent, 0775, true)) {
                throw new CoveException('FeedCove could not create the folder for the database file.');
            }
        }
        $config = ['db' => $dbCfg, 'debug' => false];
        $php = "<?php\ndeclare(strict_types=1);\nreturn " . var_export($config, true) . ";\n";
        if (file_put_contents(cove_config_path(), $php) === false) {
            throw new CoveException('FeedCove could not write config.php. Check folder permissions.');
        }
        try {
            $db = Database::connect($dbCfg);
            Schema::create($db);
        } catch (Throwable $e) {
            @unlink(cove_config_path());
            if ($e instanceof CoveException) {
                throw $e;
            }
            throw new CoveException('Could not prepare the database. ' . $e->getMessage());
        }
        $now = cove_now();
        $user = Auth::validateUsername((string)$in['admin_user']);
        $email = Auth::validateEmail((string)$in['admin_email']);
        $pass = Auth::validatePassword((string)$in['admin_password']);
        $name = trim((string)($in['admin_name'] ?? ''));
        if ($name === '') {
            $name = $user;
        }
        $db = cove_db();
        $db->insert('settings', ['skey' => 'site_name', 'svalue' => trim((string)($in['site_name'] ?? 'FeedCove')) ?: 'FeedCove'], false);
        $db->insert('settings', ['skey' => 'registration_enabled', 'svalue' => '0'], false);
        $db->insert('settings', ['skey' => 'default_update_minutes', 'svalue' => '60'], false);
        $db->insert('settings', ['skey' => 'mail_from', 'svalue' => 'cove@localhost'], false);
        $db->insert('settings', ['skey' => 'allow_private_feeds', 'svalue' => '0'], false);
        $db->insert('settings', ['skey' => 'proxy_x_videos', 'svalue' => '1'], false);
        $db->insert('settings', ['skey' => 'cron_key', 'svalue' => bin2hex(random_bytes(16))], false);
        $userId = $db->insert('users', [
            'username' => $user,
            'email' => $email,
            'password_hash' => password_hash($pass, PASSWORD_DEFAULT),
            'display_name' => mb_substr($name, 0, 80),
            'role' => 'admin',
            'theme' => 'harbor',
            'list_mode' => 'list',
            'sort' => 'newest',
            'mark_read_on_open' => 1,
            'skip_duplicates' => 1,
            'is_active' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        if (!empty($in['sample'])) {
            self::sample($userId, !empty($in['preview']));
        }
        file_put_contents(COVE_ROOT . '/data/installed.lock', cove_now());
        Schema::migrate($db);
    }

    private static function sample(int $userId, bool $preview): void
    {
        $db = cove_db();
        $eng = $db->insert('folders', [
            'user_id' => $userId, 'parent_id' => null, 'name' => 'Engineering', 'position' => 0, 'created_at' => cove_now(),
        ]);
        $notes = $db->insert('folders', [
            'user_id' => $userId, 'parent_id' => null, 'name' => 'Notebooks', 'position' => 1, 'created_at' => cove_now(),
        ]);
        $watch = $db->insert('folders', [
            'user_id' => $userId, 'parent_id' => null, 'name' => 'Listen & watch', 'position' => 2, 'created_at' => cove_now(),
        ]);
        $feeds = [
            ['The GitHub Blog', 'https://github.blog/feed/', $eng, 'rss'],
            ['Simon Willison', 'https://simonwillison.net/atom/everything/', $notes, 'rss'],
            ['Hacker News', 'https://hnrss.org/frontpage', $eng, 'rss'],
        ];
        $ids = [];
        $pos = 0;
        foreach ($feeds as [$title, $url, $folder, $kind]) {
            $ids[] = $db->insert('feeds', [
                'user_id' => $userId,
                'folder_id' => $folder,
                'title' => $title,
                'url' => $url,
                'site_url' => null,
                'kind' => $kind,
                'description' => null,
                'update_minutes' => null,
                'position' => $pos++,
                'last_fetched_at' => null,
                'last_error' => null,
                'etag' => null,
                'last_modified' => null,
                'scrape_json' => null,
                'fulltext' => 0,
                'created_at' => cove_now(),
                'deleted_at' => null,
            ]);
        }
        $sampleId = $db->insert('feeds', [
            'user_id' => $userId,
            'folder_id' => $watch,
            'title' => 'FeedCove Field Notes',
            'url' => 'local://cove-field-notes',
            'site_url' => null,
            'kind' => 'rss',
            'description' => 'Sample stories that ship with FeedCove so audio, video, and long articles are easy to see.',
            'update_minutes' => 1440,
            'position' => $pos,
            'last_fetched_at' => cove_now(),
            'last_error' => null,
            'etag' => null,
            'last_modified' => null,
            'scrape_json' => null,
            'fulltext' => 0,
            'created_at' => cove_now(),
            'deleted_at' => null,
        ]);
        Feeds::tagId($userId, 'Deep dive');
        Feeds::tagId($userId, 'Must read');
        Feeds::tagId($userId, 'Listen');
        $db->insert('rules', [
            'user_id' => $userId,
            'name' => 'File SQLite posts',
            'enabled' => 1,
            'position' => 0,
            'spec' => json_encode(Feeds::validateSpec([
                'match' => 'any',
                'regex' => false,
                'conditions' => [
                    ['field' => 'title', 'op' => 'contains', 'value' => 'SQLite'],
                    ['field' => 'content', 'op' => 'contains', 'value' => 'SQLite'],
                ],
                'actions' => [
                    ['type' => 'tag', 'value' => 'Deep dive'],
                ],
            ]), JSON_UNESCAPED_UNICODE),
        ]);
        $db->insert('filters', [
            'user_id' => $userId,
            'name' => 'Example: hide a phrase',
            'enabled' => 0,
            'mode' => 'remove',
            'field' => 'title',
            'pattern' => 'sponsored',
            'use_regex' => 0,
            'feed_id' => null,
        ]);
        $db->insert('saved_searches', [
            'user_id' => $userId,
            'name' => 'SQLite mentions',
            'query' => 'sqlite',
            'kind' => 'all',
            'feed_id' => null,
            'folder_id' => null,
            'tag_id' => null,
            'position' => 0,
        ]);
        self::seedLocal($userId, $sampleId);
        foreach ($ids as $id) {
            Feeds::refreshFeed($userId, $id, true);
        }
        $old = gmdate('Y-m-d H:i:s', time() - 5 * 86400);
        $db->exec(
            'UPDATE articles SET is_read = 1 WHERE user_id = :u AND published_at < :old AND deleted_at IS NULL',
            ['u' => $userId, 'old' => $old]
        );
        $star = $db->all(
            'SELECT id, published_at FROM articles WHERE user_id = :u AND deleted_at IS NULL ORDER BY published_at DESC',
            ['u' => $userId]
        );
        $star = array_slice($star, 0, 3);
        if (isset($star[0])) {
            $db->update('articles', ['is_starred' => 1, 'is_read' => 0], ['id' => (int)$star[0]['id']]);
        }
        if (isset($star[1])) {
            $db->update('articles', ['is_later' => 1], ['id' => (int)$star[1]['id']]);
        }
        if (isset($star[2])) {
            $db->update('articles', ['is_read' => 0], ['id' => (int)$star[2]['id']]);
        }
        $listen = $db->one("SELECT id FROM tags WHERE user_id = :u AND name = 'Listen'", ['u' => $userId]);
        $audio = $db->one('SELECT id FROM articles WHERE user_id = :u AND audio_url IS NOT NULL', ['u' => $userId]);
        if ($listen && $audio) {
            $db->insert('article_tags', ['article_id' => (int)$audio['id'], 'tag_id' => (int)$listen['id']], false);
        }
        if (!$preview) {
            return;
        }
    }

    private static function seedLocal(int $userId, int $feedId): void
    {
        $essay = <<<HTML
<p>Most reading apps shout. FeedCove tries not to. The job of a reader is to get out of the way once you have chosen something, and to stay useful while you are still choosing.</p>
<h2>Three panes, one job each</h2>
<p>The left column is the map: folders, feeds, tags, and the smart piles you always want nearby. The middle column is the stack of stories. The right column is the story itself, set in a serif face with a measure that does not run off the edge of a wide monitor.</p>
<blockquote>A feed reader should feel closer to a newspaper desk than to a dashboard.</blockquote>
<h2>What lives behind the page</h2>
<p>Subscriptions can be ordinary RSS, Atom, or JSON Feed. When a site has no feed, FeedCove can collect stories with a CSS selector or an XPath expression. Rules run as each new story arrives: tag it, star it, file it for later, mark it read, mail it, or leave it out.</p>
<p>Duplicates are spotted by the cleaned-up address of the story and, inside one feed, by the title. SQLite is the default database because it is a single file. It is set up so several people can read while one write waits its turn, which is the safe way to share that file on one server.</p>
HTML;
        $items = [
            [
                'guid' => 'cove-essay-1',
                'url' => '',
                'title' => 'How a quiet reader is put together',
                'author' => 'FeedCove',
                'content' => $essay,
                'image' => '/assets/covers/diagram.svg',
                'published_at' => gmdate('Y-m-d H:i:s', time() - 3600 * 6),
                'audio_url' => '',
                'audio_type' => '',
                'video_url' => '',
                'video_type' => '',
            ],
            [
                'guid' => 'cove-audio-1',
                'url' => '',
                'title' => 'Field note: a one-minute tone',
                'author' => 'FeedCove',
                'content' => '<p>This sample is a short tone generated for FeedCove, so the player works even when the server has no internet. Real podcasts show up the same way: press play on the story, or scan the headphones mark in the list.</p><p>Point a subscription at a podcast feed and FeedCove keeps the audio address from the enclosure.</p>',
                'image' => '/assets/covers/wave.svg',
                'published_at' => gmdate('Y-m-d H:i:s', time() - 3600 * 26),
                'audio_url' => '/assets/media/field-note.wav',
                'audio_type' => 'audio/wav',
                'video_url' => '',
                'video_type' => '',
            ],
            [
                'guid' => 'cove-video-1',
                'url' => 'https://www.youtube.com/watch?v=jNQXAC9IVRw',
                'title' => 'Video feeds open in the reader',
                'author' => 'FeedCove',
                'content' => '<p>YouTube channel feeds, and any story with a video address, show a player above the text. This sample uses the oldest public YouTube video so the embed is a known, harmless fixture.</p><p>Files that are ordinary video (not YouTube) use the browser’s own player instead of an embed.</p>',
                'image' => '/assets/covers/player.svg',
                'published_at' => gmdate('Y-m-d H:i:s', time() - 3600 * 50),
                'audio_url' => '',
                'audio_type' => '',
                'video_url' => 'https://www.youtube.com/watch?v=jNQXAC9IVRw',
                'video_type' => 'video/youtube',
            ],
        ];
        $feed = cove_db()->one('SELECT * FROM feeds WHERE id = :id', ['id' => $feedId]);
        Feeds::ingest($userId, $feed, [
            'title' => 'FeedCove Field Notes',
            'site_url' => '',
            'description' => '',
            'language' => 'en',
            'items' => array_map(static function ($item) {
                $item['summary'] = '';
                $item['author'] = $item['author'];
                $item['language'] = 'en';
                return $item;
            }, $items),
        ]);
    }
}
