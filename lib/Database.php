<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/includes/D1Client.php';

/**
 * Database wrapper backed by Cloudflare D1 (SQLite over REST API).
 */
class Database
{
    private static ?D1Client $sharedClient = null;
    private D1Client $client;
    public ?string $error = null;

    public function __construct(?D1Client $client = null)
    {
        if ($client !== null) {
            $this->client = $client;
            return;
        }

        if (self::$sharedClient === null) {
            self::$sharedClient = new D1Client();
        }
        $this->client = self::$sharedClient;
    }

    public function client(): D1Client
    {
        return $this->client;
    }

    /**
     * Execute a parameterized SELECT query and return all rows.
     *
     * @param array<int, mixed> $params
     * @return array<int, array<string, mixed>>
     */
    public function select(string $query, array $params = []): array
    {
        return $this->client->select($query, $params);
    }

    /**
     * Execute a parameterized SELECT query and return a single row or null.
     *
     * @param array<int, mixed> $params
     * @return array<string, mixed>|null
     */
    public function selectOne(string $query, array $params = []): ?array
    {
        return $this->client->selectOne($query, $params);
    }

    /**
     * Execute a parameterized INSERT query.
     *
     * @param array<int, mixed> $params
     */
    public function insert(string $query, array $params = []): bool
    {
        $meta = $this->client->execute($query, $params);
        return ($meta['changes'] ?? 0) >= 0;
    }

    /**
     * Execute a parameterized UPDATE query.
     *
     * @param array<int, mixed> $params
     */
    public function update(string $query, array $params = []): bool
    {
        $meta = $this->client->execute($query, $params);
        return ($meta['changes'] ?? 0) >= 0;
    }

    /**
     * Execute a parameterized DELETE query.
     *
     * @param array<int, mixed> $params
     */
    public function delete(string $query, array $params = []): bool
    {
        $meta = $this->client->execute($query, $params);
        return ($meta['changes'] ?? 0) >= 0;
    }

    /**
     * Execute multiple parameterized statements atomically.
     *
     * @param array<int, array{sql: string, params?: array<int, mixed>}> $statements
     * @return array<int, array<string, mixed>>
     */
    public function batch(array $statements): array
    {
        return $this->client->batch($statements);
    }
}
