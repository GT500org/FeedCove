<?php
declare(strict_types=1);

final class Auth
{
    public static function userFromRequest(): ?array
    {
        $sid = $_COOKIE['cove_sid'] ?? '';
        if (!is_string($sid) || !preg_match('/^[a-f0-9]{32,64}$/', $sid)) {
            return null;
        }
        $row = cove_db()->one(
            'SELECT u.* FROM sessions s JOIN users u ON u.id = s.user_id WHERE s.id = :id AND s.expires_at > :now AND u.is_active = 1',
            ['id' => $sid, 'now' => cove_now()]
        );
        return $row ? self::publicUser($row) : null;
    }

    public static function themeColors(mixed $raw): ?array
    {
        if (!is_string($raw) || $raw === '') {
            return null;
        }
        $data = json_decode($raw, true);
        return is_array($data) ? $data : null;
    }

    public static function publicUser(array $row): array
    {
        return cove_intish([
            'id' => $row['id'],
            'username' => $row['username'],
            'email' => $row['email'],
            'display_name' => $row['display_name'],
            'role' => $row['role'],
            'theme' => $row['theme'],
            'theme_colors' => self::themeColors($row['theme_colors'] ?? null),
            'list_mode' => $row['list_mode'],
            'font_size' => $row['font_size'] ?? 'normal',
            'sort' => $row['sort'],
            'mark_read_on_open' => $row['mark_read_on_open'],
            'skip_duplicates' => $row['skip_duplicates'],
            'is_active' => $row['is_active'],
        ], ['id', 'mark_read_on_open', 'skip_duplicates', 'is_active']);
    }

    public static function csrf(): ?string
    {
        $sid = $_COOKIE['cove_sid'] ?? '';
        if (!is_string($sid) || $sid === '') {
            return null;
        }
        $row = cove_db()->one('SELECT csrf FROM sessions WHERE id = :id', ['id' => $sid]);
        return $row['csrf'] ?? null;
    }

    public static function login(string $username, string $password): array
    {
        self::throttle();
        $row = cove_db()->one('SELECT * FROM users WHERE username = :u OR email = :e', ['u' => $username, 'e' => $username]);
        $ok = $row && (int)$row['is_active'] === 1 && password_verify($password, (string)$row['password_hash']);
        if (!$ok) {
            cove_db()->insert('login_attempts', ['ip' => cove_client_ip(), 'attempted_at' => cove_now()]);
            throw new CoveException('That username and password did not match.', 401);
        }
        if (password_needs_rehash((string)$row['password_hash'], PASSWORD_DEFAULT)) {
            cove_db()->update('users', ['password_hash' => password_hash($password, PASSWORD_DEFAULT)], ['id' => (int)$row['id']]);
        }
        return self::startSession((int)$row['id']);
    }

    public static function startSession(int $userId): array
    {
        $id = bin2hex(random_bytes(16));
        $csrf = bin2hex(random_bytes(16));
        $expires = gmdate('Y-m-d H:i:s', time() + 60 * 60 * 24 * 30);
        cove_db()->insert('sessions', [
            'id' => $id,
            'user_id' => $userId,
            'csrf' => $csrf,
            'expires_at' => $expires,
            'ip' => cove_client_ip(),
        ], false);
        $secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
        setcookie('cove_sid', $id, [
            'expires' => time() + 60 * 60 * 24 * 30,
            'path' => '/',
            'secure' => $secure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        $_COOKIE['cove_sid'] = $id;
        $user = cove_db()->one('SELECT * FROM users WHERE id = :id', ['id' => $userId]);
        return ['user' => self::publicUser($user), 'csrf' => $csrf];
    }

    public static function logout(): void
    {
        $sid = $_COOKIE['cove_sid'] ?? '';
        if (is_string($sid) && $sid !== '') {
            try {
                cove_db()->delete('sessions', ['id' => $sid]);
            } catch (Throwable) {
            }
        }
        $secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
        setcookie('cove_sid', '', ['expires' => time() - 3600, 'path' => '/', 'secure' => $secure, 'httponly' => true, 'samesite' => 'Lax']);
        if (cove_preview()) {
            setcookie('cove_skip_auto', '1', ['expires' => time() + 60 * 60 * 24 * 30, 'path' => '/', 'secure' => $secure, 'httponly' => false, 'samesite' => 'Lax']);
        }
    }

    public static function throttle(): void
    {
        $since = gmdate('Y-m-d H:i:s', time() - 900);
        $n = (int)cove_db()->value(
            'SELECT COUNT(*) FROM login_attempts WHERE ip = :ip AND attempted_at > :since',
            ['ip' => cove_client_ip(), 'since' => $since]
        );
        if ($n >= 8) {
            throw new CoveException('Too many sign-in tries. Wait about 15 minutes and try again.', 429);
        }
    }

    public static function checkCsrf(): void
    {
        $expected = self::csrf();
        $got = $_SERVER['HTTP_X_FEEDCOVE_CSRF'] ?? $_SERVER['HTTP_X_COVE_CSRF'] ?? '';
        if (!is_string($expected) || !is_string($got) || $got === '' || !hash_equals($expected, $got)) {
            throw new CoveException('The page is out of date. Reload it and try again.', 403);
        }
    }

    public static function assertOrigin(): void
    {
        $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
        if (!is_string($origin) || $origin === '') {
            return;
        }
        $oHost = parse_url($origin, PHP_URL_HOST);
        $host = $_SERVER['HTTP_HOST'] ?? '';
        $reqHost = preg_replace('/:\d+$/', '', (string)$host);
        if (!is_string($oHost) || $oHost === '' || strcasecmp($oHost, (string)$reqHost) !== 0) {
            throw new CoveException('That request came from a different website, so FeedCove ignored it.', 403);
        }
    }

    public static function validateUsername(string $username): string
    {
        $username = trim($username);
        if (!preg_match('/^[A-Za-z0-9_-]{3,32}$/', $username)) {
            throw new CoveException('Usernames are 3 to 32 letters, numbers, dashes, or underscores.');
        }
        return $username;
    }

    public static function validateEmail(string $email): string
    {
        $email = trim($email);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new CoveException('That email address does not look right.');
        }
        return $email;
    }

    public static function validatePassword(string $password): string
    {
        if (strlen($password) < 8) {
            throw new CoveException('Use a password of at least 8 characters.');
        }
        if (strlen($password) > 200) {
            throw new CoveException('That password is too long.');
        }
        return $password;
    }
}
