<?php
declare(strict_types=1);

if (!function_exists('load_env_file')) {
    /**
     * Load environment variables from a .env file without overwriting
     * variables already present in the runtime environment (e.g., Render).
     */
    function load_env_file(?string $path = null): void
    {
        static $loaded = false;
        if ($loaded) {
            return;
        }
        $loaded = true;

        $envPath = $path ?? dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env';
        if (!is_file($envPath) || !is_readable($envPath)) {
            return;
        }

        $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return;
        }

        foreach ($lines as $rawLine) {
            $line = trim($rawLine);
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }
            if (str_starts_with($line, 'export ')) {
                $line = trim(substr($line, 7));
            }
            $eqPos = strpos($line, '=');
            if ($eqPos === false) {
                continue;
            }

            $key = trim(substr($line, 0, $eqPos));
            $val = trim(substr($line, $eqPos + 1));
            if ($key === '') {
                continue;
            }

            $len = strlen($val);
            if ($len >= 2) {
                $first = $val[0];
                $last = $val[$len - 1];
                if (($first === '"' && $last === '"') || ($first === "'" && $last === "'")) {
                    $val = substr($val, 1, -1);
                } else {
                    $commentPos = strpos($val, ' #');
                    if ($commentPos !== false) {
                        $val = rtrim(substr($val, 0, $commentPos));
                    }
                }
            }

            $existing = getenv($key);
            $hasExisting = ($existing !== false && $existing !== '')
                || (isset($_ENV[$key]) && $_ENV[$key] !== '')
                || (isset($_SERVER[$key]) && $_SERVER[$key] !== '');

            if (!$hasExisting) {
                putenv($key . '=' . $val);
                $_ENV[$key] = $val;
                $_SERVER[$key] = $val;
            }
        }
    }
}

if (!function_exists('env_get')) {
    /**
     * Get the first non-empty environment variable value from a list of keys.
     *
     * @param string|array<int, string> $keys
     */
    function env_get(string|array $keys, ?string $default = null): ?string
    {
        load_env_file();
        $candidates = is_array($keys) ? $keys : [$keys];

        foreach ($candidates as $key) {
            $val = getenv($key);
            if ($val !== false && $val !== '') {
                return (string) $val;
            }
            if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
                return (string) $_ENV[$key];
            }
            if (isset($_SERVER[$key]) && $_SERVER[$key] !== '') {
                return (string) $_SERVER[$key];
            }
        }

        return $default;
    }
}
