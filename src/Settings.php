<?php
declare(strict_types=1);

final class Settings
{
    public static function get(string $key, ?string $default = null): ?string
    {
        $row = cove_db()->one('SELECT svalue FROM settings WHERE skey = :k', ['k' => $key]);
        if (!$row) {
            return $default;
        }
        return (string)$row['svalue'];
    }

    public static function set(string $key, string $value): void
    {
        $db = cove_db();
        $exists = $db->one('SELECT skey FROM settings WHERE skey = :k', ['k' => $key]);
        if ($exists) {
            $db->update('settings', ['svalue' => $value], ['skey' => $key]);
        } else {
            $db->insert('settings', ['skey' => $key, 'svalue' => $value], false);
        }
    }

    public static function all(): array
    {
        $rows = cove_db()->all('SELECT skey, svalue FROM settings');
        $out = [];
        foreach ($rows as $row) {
            $out[$row['skey']] = $row['svalue'];
        }
        return $out;
    }
}
