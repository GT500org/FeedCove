<?php
declare(strict_types=1);

// Copy of the file the setup page writes as config.php.
// You normally do not edit this by hand. It is here so you can see the shape.
// Do not put a real password in this example file.

return [
    'db' => [
        // sqlite, mysql, pgsql, or sqlsrv. MariaDB uses mysql.
        'driver' => 'sqlite',
        // Only used for sqlite. A path the web server is allowed to write.
        'path' => __DIR__ . '/data/feedcove.sqlite',
        'host' => '127.0.0.1',
        // 3306 MySQL/MariaDB, 5432 PostgreSQL, 1433 SQL Server. 0 for SQLite.
        'port' => 0,
        'database' => '',
        'username' => '',
        'password' => '',
    ],
    // true shows error details in the log more loudly. Leave false on a real site.
    'debug' => false,
];
