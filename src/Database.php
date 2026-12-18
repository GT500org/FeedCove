<?php
declare(strict_types=1);

final class CoveException extends RuntimeException
{
    public function __construct(string $message, public int $status = 400)
    {
        parent::__construct($message);
    }
}

final class Database
{
    public function __construct(public PDO $pdo, public string $driver)
    {
    }

    public static function connect(array $cfg): self
    {
        $driver = (string)($cfg['driver'] ?? 'sqlite');
        $opts = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];
        if ($driver !== 'sqlsrv') {
            $opts[PDO::ATTR_EMULATE_PREPARES] = false;
        }

        if ($driver === 'sqlite') {
            $need = 'pdo_sqlite';
            if (!extension_loaded($need)) {
                throw new CoveException('This PHP install is missing the SQLite driver (pdo_sqlite).');
            }
            $path = (string)($cfg['path'] ?? '');
            if ($path === '') {
                throw new CoveException('Choose where the SQLite file should live.');
            }
            $dir = dirname($path);
            if (!is_dir($dir) && !@mkdir($dir, 0775, true) && !is_dir($dir)) {
                throw new CoveException('FeedCove could not create the folder for the database file.');
            }
            $pdo = new PDO('sqlite:' . $path, null, null, $opts);
            $pdo->exec('PRAGMA journal_mode = WAL');
            $pdo->exec('PRAGMA synchronous = NORMAL');
            $pdo->exec('PRAGMA busy_timeout = 8000');
            $pdo->exec('PRAGMA foreign_keys = ON');
            $pdo->exec('PRAGMA temp_store = MEMORY');
            $pdo->exec('PRAGMA wal_autocheckpoint = 1000');
            $pdo->exec('PRAGMA journal_size_limit = 67108864');
            $pdo->exec('PRAGMA cache_size = -8000');
            return new self($pdo, 'sqlite');
        }

        if ($driver === 'mysql') {
            if (!extension_loaded('pdo_mysql')) {
                throw new CoveException('This PHP install is missing the MySQL driver (pdo_mysql). MariaDB uses that same driver.');
            }
            $host = (string)($cfg['host'] ?? '127.0.0.1');
            $port = (int)($cfg['port'] ?? 3306);
            $name = (string)($cfg['database'] ?? '');
            if ($name === '') {
                throw new CoveException('Type the database name.');
            }
            $dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";
            if (defined('PDO::MYSQL_ATTR_CONNECT_TIMEOUT')) {
                $opts[PDO::MYSQL_ATTR_CONNECT_TIMEOUT] = 5;
            }
            $pdo = new PDO($dsn, (string)($cfg['username'] ?? ''), (string)($cfg['password'] ?? ''), $opts);
            $pdo->exec("SET NAMES utf8mb4");
            return new self($pdo, 'mysql');
        }

        if ($driver === 'pgsql') {
            if (!extension_loaded('pdo_pgsql')) {
                throw new CoveException('This PHP install is missing the PostgreSQL driver (pdo_pgsql).');
            }
            $host = (string)($cfg['host'] ?? '127.0.0.1');
            $port = (int)($cfg['port'] ?? 5432);
            $name = (string)($cfg['database'] ?? '');
            if ($name === '') {
                throw new CoveException('Type the database name.');
            }
            $dsn = "pgsql:host={$host};port={$port};dbname={$name};connect_timeout=5";
            $pdo = new PDO($dsn, (string)($cfg['username'] ?? ''), (string)($cfg['password'] ?? ''), $opts);
            return new self($pdo, 'pgsql');
        }

        if ($driver === 'sqlsrv') {
            if (!extension_loaded('pdo_sqlsrv')) {
                throw new CoveException('This PHP install is missing the Microsoft SQL Server driver (pdo_sqlsrv).');
            }
            $host = (string)($cfg['host'] ?? '127.0.0.1');
            $port = (int)($cfg['port'] ?? 1433);
            $name = (string)($cfg['database'] ?? '');
            if ($name === '') {
                throw new CoveException('Type the database name.');
            }
            $dsn = "sqlsrv:Server={$host},{$port};Database={$name};Encrypt=yes;TrustServerCertificate=1;LoginTimeout=5";
            $pdo = new PDO($dsn, (string)($cfg['username'] ?? ''), (string)($cfg['password'] ?? ''), $opts);
            return new self($pdo, 'sqlsrv');
        }

        throw new CoveException('That database type is not supported.');
    }

    public function run(string $sql, array $params = []): PDOStatement
    {
        $stmt = $this->pdo->prepare($sql);
        foreach ($params as $key => $value) {
            $name = is_int($key) ? $key + 1 : (str_starts_with((string)$key, ':') ? (string)$key : ':' . $key);
            if (is_int($value)) {
                $stmt->bindValue($name, $value, PDO::PARAM_INT);
            } elseif ($value === null) {
                $stmt->bindValue($name, null, PDO::PARAM_NULL);
            } else {
                $stmt->bindValue($name, (string)$value, PDO::PARAM_STR);
            }
        }
        $stmt->execute();
        return $stmt;
    }

    public function all(string $sql, array $params = []): array
    {
        return $this->run($sql, $params)->fetchAll();
    }

    public function one(string $sql, array $params = []): ?array
    {
        $row = $this->run($sql, $params)->fetch();
        return $row === false ? null : $row;
    }

    public function value(string $sql, array $params = []): mixed
    {
        $v = $this->run($sql, $params)->fetchColumn();
        return $v === false ? null : $v;
    }

    public function exec(string $sql, array $params = []): int
    {
        return $this->run($sql, $params)->rowCount();
    }

    private function ident(string $name): string
    {
        if (!preg_match('/^[a-z_][a-z0-9_]*$/', $name)) {
            throw new CoveException('Internal name was not accepted.');
        }
        return $name;
    }

    public function insert(string $table, array $data, bool $returnId = true): int
    {
        $table = $this->ident($table);
        $cols = [];
        $marks = [];
        $params = [];
        foreach ($data as $key => $value) {
            $col = $this->ident((string)$key);
            $cols[] = $col;
            $marks[] = ':' . $col;
            $params[$col] = $value;
        }
        $sql = 'INSERT INTO ' . $table . ' (' . implode(', ', $cols) . ') VALUES (' . implode(', ', $marks) . ')';
        if ($returnId && $this->driver === 'pgsql') {
            $stmt = $this->run($sql . ' RETURNING id', $params);
            return (int)$stmt->fetchColumn();
        }
        $this->run($sql, $params);
        if (!$returnId) {
            return 0;
        }
        if ($this->driver === 'sqlsrv') {
            $id = $this->pdo->query('SELECT CONVERT(BIGINT, SCOPE_IDENTITY())')->fetchColumn();
            return (int)$id;
        }
        return (int)$this->pdo->lastInsertId();
    }

    public function update(string $table, array $data, array $where): void
    {
        $table = $this->ident($table);
        $sets = [];
        $params = [];
        foreach ($data as $key => $value) {
            $col = $this->ident((string)$key);
            $sets[] = $col . ' = :s_' . $col;
            $params['s_' . $col] = $value;
        }
        $w = [];
        foreach ($where as $key => $value) {
            $col = $this->ident((string)$key);
            $w[] = $col . ' = :w_' . $col;
            $params['w_' . $col] = $value;
        }
        if (!$sets || !$w) {
            throw new CoveException('Nothing to update.');
        }
        $sql = 'UPDATE ' . $table . ' SET ' . implode(', ', $sets) . ' WHERE ' . implode(' AND ', $w);
        $this->run($sql, $params);
    }

    public function delete(string $table, array $where): void
    {
        $table = $this->ident($table);
        $w = [];
        $params = [];
        foreach ($where as $key => $value) {
            $col = $this->ident((string)$key);
            $w[] = $col . ' = :' . $col;
            $params[$col] = $value;
        }
        $this->run('DELETE FROM ' . $table . ' WHERE ' . implode(' AND ', $w), $params);
    }

    public function transaction(callable $fn): mixed
    {
        $attempt = 0;
        beginning:
        try {
            if ($this->driver === 'sqlite') {
                // Run BEGIN ourselves. PDO::commit() only works if PDO started
                // the transaction, and older PHP builds do not notice this
                // statement, so commit() throws "There is no active transaction"
                // and the save is thrown away.
                $this->pdo->exec('BEGIN IMMEDIATE');
                try {
                    $result = $fn($this);
                    $this->pdo->exec('COMMIT');
                } catch (Throwable $e) {
                    try {
                        $this->pdo->exec('ROLLBACK');
                    } catch (Throwable) {
                    }
                    throw $e;
                }
                return $result;
            }
            $this->pdo->beginTransaction();
            try {
                $result = $fn($this);
                $this->pdo->commit();
            } catch (Throwable $e) {
                if ($this->pdo->inTransaction()) {
                    $this->pdo->rollBack();
                }
                throw $e;
            }
            return $result;
        } catch (Throwable $e) {
            $busy = $this->driver === 'sqlite' && (str_contains(strtolower($e->getMessage()), 'locked') || str_contains(strtolower($e->getMessage()), 'busy'));
            if ($busy && $attempt < 5) {
                $attempt++;
                usleep(120000 * $attempt);
                goto beginning;
            }
            throw $e;
        }
    }
}
