<?php
declare(strict_types=1);

require_once __DIR__ . '/env.php';

/**
 * Cloudflare D1 REST API (/query) client with parameterized ? bindings,
 * atomic batch() execution, cURL primary transport, and TLS stream fallback.
 */
class D1Client
{
    private string $accountId;
    private string $apiToken;
    private string $databaseId;
    private string $endpoint;
    private int $timeoutSeconds;

    public function __construct(
        ?string $accountId = null,
        ?string $apiToken = null,
        ?string $databaseId = null,
        int $timeoutSeconds = 20
    ) {
        load_env_file();

        $this->accountId = trim((string) ($accountId ?? env_get(['CF_ACCOUNT_ID', 'CLOUDFLARE_ACCOUNT_ID'], '')));
        $this->apiToken = trim((string) ($apiToken ?? env_get(['CF_API_TOKEN', 'CLOUDFLARE_API_TOKEN'], '')));
        $this->databaseId = trim((string) ($databaseId ?? env_get(['CF_D1_DATABASE_ID', 'CLOUDFLARE_D1_DATABASE_ID'], '')));
        $this->timeoutSeconds = max(5, $timeoutSeconds);

        if ($this->accountId === '' || $this->apiToken === '' || $this->databaseId === '') {
            throw new RuntimeException(
                'Missing Cloudflare D1 configuration. Set CF_ACCOUNT_ID, CF_API_TOKEN, and CF_D1_DATABASE_ID (or CLOUDFLARE_* equivalents).'
            );
        }

        $this->endpoint = sprintf(
            'https://api.cloudflare.com/client/v4/accounts/%s/d1/database/%s/query',
            rawurlencode($this->accountId),
            rawurlencode($this->databaseId)
        );
    }

    /**
     * Execute a single parameterized SQL query against Cloudflare D1.
     *
     * @param array<int, mixed> $params
     * @return array<string, mixed>
     */
    public function query(string $sql, array $params = []): array
    {
        $payload = ['sql' => $sql];
        if (!empty($params)) {
            $payload['params'] = array_values($params);
        }

        $decoded = $this->request($payload);
        $results = $decoded['result'] ?? [];
        if (!is_array($results) || !isset($results[0]) || !is_array($results[0])) {
            throw new RuntimeException('Unexpected Cloudflare D1 response structure.');
        }

        $first = $results[0];
        if (isset($first['success']) && $first['success'] === false) {
            throw new RuntimeException('Cloudflare D1 query failed.');
        }

        return $first;
    }

    /**
     * Execute a SELECT query and return all matching rows as associative arrays.
     *
     * @param array<int, mixed> $params
     * @return array<int, array<string, mixed>>
     */
    public function select(string $sql, array $params = []): array
    {
        $res = $this->query($sql, $params);
        $rows = $res['results'] ?? [];
        return is_array($rows) ? $rows : [];
    }

    /**
     * Execute a SELECT query and return the first row or null.
     *
     * @param array<int, mixed> $params
     * @return array<string, mixed>|null
     */
    public function selectOne(string $sql, array $params = []): ?array
    {
        $rows = $this->select($sql, $params);
        return $rows[0] ?? null;
    }

    /**
     * Execute a write query (INSERT, UPDATE, DELETE, DDL) and return D1 metadata.
     *
     * @param array<int, mixed> $params
     * @return array<string, mixed>
     */
    public function execute(string $sql, array $params = []): array
    {
        $res = $this->query($sql, $params);
        $meta = $res['meta'] ?? [];
        return is_array($meta) ? $meta : [];
    }

    /**
     * Execute multiple SQL statements atomically via Cloudflare D1 batch API.
     *
     * @param array<int, array{sql: string, params?: array<int, mixed>}> $statements
     * @return array<int, array<string, mixed>>
     */
    public function batch(array $statements): array
    {
        if (empty($statements)) {
            return [];
        }

        $batch = [];
        foreach ($statements as $stmt) {
            if (!isset($stmt['sql']) || !is_string($stmt['sql']) || trim($stmt['sql']) === '') {
                throw new InvalidArgumentException('Each batch statement must include a non-empty sql string.');
            }
            $item = ['sql' => $stmt['sql']];
            if (!empty($stmt['params']) && is_array($stmt['params'])) {
                $item['params'] = array_values($stmt['params']);
            }
            $batch[] = $item;
        }

        $decoded = $this->request(['batch' => $batch]);
        $results = $decoded['result'] ?? [];
        if (!is_array($results)) {
            throw new RuntimeException('Unexpected Cloudflare D1 batch response structure.');
        }

        foreach ($results as $idx => $item) {
            if (!is_array($item) || (isset($item['success']) && $item['success'] === false)) {
                throw new RuntimeException('Cloudflare D1 batch statement #' . ($idx + 1) . ' failed.');
            }
        }

        return $results;
    }

    /**
     * Verify connectivity to the D1 database.
     */
    public function ping(): bool
    {
        $row = $this->selectOne('SELECT 1 AS ok');
        return isset($row['ok']) && (int) $row['ok'] === 1;
    }

    /**
     * Perform an HTTP POST request to the D1 REST API using cURL or TLS stream fallback.
     *
     * @param array<string, mixed> $payload
     * @return array<string, mixed>
     */
    private function request(array $payload): array
    {
        $body = json_encode($payload, JSON_UNESCAPED_UNICODE);
        if ($body === false) {
            throw new RuntimeException('Failed to encode D1 JSON payload: ' . json_last_error_msg());
        }

        if (extension_loaded('curl')) {
            [$statusCode, $rawResponse] = $this->sendWithCurl($body);
        } else {
            [$statusCode, $rawResponse] = $this->sendWithStream($body);
        }

        $decoded = json_decode($rawResponse, true);
        if (!is_array($decoded)) {
            throw new RuntimeException('Invalid JSON response from Cloudflare D1 (HTTP ' . $statusCode . ').');
        }

        if ($statusCode < 200 || $statusCode >= 300 || empty($decoded['success'])) {
            $errors = [];
            if (!empty($decoded['errors']) && is_array($decoded['errors'])) {
                foreach ($decoded['errors'] as $err) {
                    if (is_array($err) && isset($err['message'])) {
                        $code = isset($err['code']) ? '[' . $err['code'] . '] ' : '';
                        $errors[] = $code . (string) $err['message'];
                    }
                }
            }
            $detail = !empty($errors) ? implode('; ', $errors) : ('HTTP ' . $statusCode);
            throw new RuntimeException('Cloudflare D1 API error: ' . $detail);
        }

        return $decoded;
    }

    /**
     * @return array{0: int, 1: string}
     */
    private function sendWithCurl(string $body): array
    {
        $ch = curl_init($this->endpoint);
        if ($ch === false) {
            throw new RuntimeException('Failed to initialize cURL for Cloudflare D1.');
        }

        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $this->apiToken,
                'Content-Type: application/json',
                'Accept: application/json',
            ],
            CURLOPT_POSTFIELDS => $body,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => $this->timeoutSeconds,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
        ]);

        $response = curl_exec($ch);
        if ($response === false) {
            $err = curl_error($ch);
            curl_close($ch);
            throw new RuntimeException('Cloudflare D1 cURL request failed: ' . $err);
        }

        $statusCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return [$statusCode, (string) $response];
    }

    /**
     * @return array{0: int, 1: string}
     */
    private function sendWithStream(string $body): array
    {
        $headers = implode("\r\n", [
            'Authorization: Bearer ' . $this->apiToken,
            'Content-Type: application/json',
            'Accept: application/json',
            'Content-Length: ' . strlen($body),
        ]);

        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => $headers,
                'content' => $body,
                'timeout' => $this->timeoutSeconds,
                'ignore_errors' => true,
            ],
            'ssl' => [
                'verify_peer' => true,
                'verify_peer_name' => true,
            ],
        ]);

        $response = @file_get_contents($this->endpoint, false, $context);
        if ($response === false) {
            $lastErr = error_get_last();
            $msg = $lastErr['message'] ?? 'Unknown stream transport error';
            throw new RuntimeException('Cloudflare D1 TLS stream request failed: ' . $msg);
        }

        $statusCode = 0;
        if (isset($http_response_header) && is_array($http_response_header)) {
            foreach ($http_response_header as $hdr) {
                if (preg_match('/^HTTP\/\S+\s+(\d{3})/i', $hdr, $m)) {
                    $statusCode = (int) $m[1];
                }
            }
        }

        return [$statusCode, $response];
    }
}
