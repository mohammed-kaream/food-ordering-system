<?php
/**
 * Database class (Database package).
 * Opens one shared PDO connection and runs all SQL statements.
 * All values are sent as parameters (prepared statements) to prevent SQL injection.
 */
class Database
{
    private static ?Database $instance = null;
    private PDO $connection;

    private function __construct(string $file)
    {
        $isNew = $file === ':memory:' || !is_file($file);

        $this->connection = new PDO('sqlite:' . $file);
        $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $this->connection->exec('PRAGMA foreign_keys = ON');

        // First run: create the tables and add the demo data
        if ($isNew) {
            $folder = __DIR__ . '/../../database';
            $this->connection->exec(file_get_contents("$folder/schema.sql"));
            $this->connection->exec(file_get_contents("$folder/seed.sql"));
        }
    }

    /** Returns the single Database object used by the whole application. */
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new Database(__DIR__ . '/../../database/food_ordering.sqlite');
        }
        return self::$instance;
    }

    /** Used by the unit tests only: a temporary database in memory. */
    public static function useTestDatabase(): void
    {
        self::$instance = new Database(':memory:');
    }

    /** Runs a SELECT statement and returns all rows. */
    public function select(string $sql, array $params = []): array
    {
        $statement = $this->connection->prepare($sql);
        $statement->execute($params);
        return $statement->fetchAll();
    }

    /** Runs a SELECT statement and returns the first row, or null. */
    public function selectOne(string $sql, array $params = []): ?array
    {
        return $this->select($sql, $params)[0] ?? null;
    }

    /** Runs INSERT or UPDATE and returns the last inserted id. */
    public function execute(string $sql, array $params = []): int
    {
        $this->connection->prepare($sql)->execute($params);
        return (int) $this->connection->lastInsertId();
    }

    /** Runs several statements as one unit: all of them succeed or none of them. */
    public function transaction(callable $work): void
    {
        $this->connection->beginTransaction();
        try {
            $work();
            $this->connection->commit();
        } catch (Throwable $error) {
            $this->connection->rollBack();
            throw $error;
        }
    }
}
