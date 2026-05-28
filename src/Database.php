<?php
declare(strict_types=1);

/**
 * Тонкая OOP-обёртка над PDO (SQLite).
 * Реализует singleton, чтобы по всему приложению было одно соединение.
 */
final class Database
{
    private static ?Database $instance = null;
    private PDO $pdo;

    private function __construct()
    {
        $isNew = !file_exists(Config::DB_PATH);

        $dir = dirname(Config::DB_PATH);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        $this->pdo = new PDO('sqlite:' . Config::DB_PATH);
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $this->pdo->exec('PRAGMA foreign_keys = ON;');

        // Первый запуск — разворачиваем схему автоматически.
        if ($isNew) {
            $this->migrate();
        }
    }

    public static function instance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /** Доступ к «сырому» PDO при необходимости. */
    public function pdo(): PDO
    {
        return $this->pdo;
    }

    /** Развернуть схему из schema.sql. */
    public function migrate(): void
    {
        $sql = file_get_contents(Config::SCHEMA_PATH);
        if ($sql !== false) {
            $this->pdo->exec($sql);
        }
    }

    /**
     * Выполнить запрос с подготовленными параметрами.
     * @param array<string,mixed> $params
     */
    public function run(string $sql, array $params = []): PDOStatement
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    /** Вернуть одну строку или null. */
    public function one(string $sql, array $params = []): ?array
    {
        $row = $this->run($sql, $params)->fetch();
        return $row === false ? null : $row;
    }

    /** Вернуть все строки. */
    public function all(string $sql, array $params = []): array
    {
        return $this->run($sql, $params)->fetchAll();
    }

    /** Id последней вставленной строки. */
    public function lastId(): int
    {
        return (int) $this->pdo->lastInsertId();
    }
}
