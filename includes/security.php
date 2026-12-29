<?php
declare(strict_types=1);

if (!function_exists('is_https_request')) {
    /**
     * Detect HTTPS behind reverse proxies such as Render or Cloudflare.
     */
    function is_https_request(): bool
    {
        if (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off') {
            return true;
        }
        if (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443) {
            return true;
        }
        if (!empty($_SERVER['HTTP_X_FORWARDED_PROTO'])) {
            $proto = strtolower(trim(explode(',', (string) $_SERVER['HTTP_X_FORWARDED_PROTO'])[0]));
            if ($proto === 'https') {
                return true;
            }
        }
        if (!empty($_SERVER['HTTP_X_FORWARDED_SSL']) && strtolower((string) $_SERVER['HTTP_X_FORWARDED_SSL']) === 'on') {
            return true;
        }
        return false;
    }
}

if (!function_exists('configure_secure_session')) {
    /**
     * Initialize PHP session with HttpOnly, SameSite=Lax, strict mode,
     * and proxy-aware Secure cookies.
     */
    function configure_secure_session(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        if (!headers_sent()) {
            ini_set('session.use_strict_mode', '1');
            ini_set('session.use_only_cookies', '1');
            ini_set('session.cookie_httponly', '1');

            $secure = is_https_request();
            session_set_cookie_params([
                'lifetime' => 0,
                'path' => '/',
                'domain' => '',
                'secure' => $secure,
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        }

        session_start();
    }
}

if (!function_exists('send_security_headers')) {
    /**
     * Send baseline HTTP security headers if headers have not yet been sent.
     */
    function send_security_headers(): void
    {
        if (headers_sent()) {
            return;
        }
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('Referrer-Policy: strict-origin-when-cross-origin');
    }
}

if (!function_exists('e')) {
    /**
     * Escape output safely for HTML contexts.
     */
    function e(mixed $value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('csrf_token')) {
    /**
     * Get or generate the per-session CSRF token.
     */
    function csrf_token(): string
    {
        configure_secure_session();
        if (empty($_SESSION['_csrf_token']) || !is_string($_SESSION['_csrf_token'])) {
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf_token'];
    }
}

if (!function_exists('csrf_field')) {
    /**
     * Render a hidden HTML form input containing the CSRF token.
     */
    function csrf_field(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
    }
}

if (!function_exists('verify_csrf')) {
    /**
     * Verify a CSRF token from POST body or X-CSRF-Token header.
     */
    function verify_csrf(?string $token = null): bool
    {
        configure_secure_session();
        $sessionToken = $_SESSION['_csrf_token'] ?? '';
        if (!is_string($sessionToken) || $sessionToken === '') {
            return false;
        }

        $submitted = $token ?? ($_POST['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? ''));
        if (!is_string($submitted) || $submitted === '') {
            return false;
        }

        return hash_equals($sessionToken, $submitted);
    }
}

if (!function_exists('require_csrf')) {
    /**
     * Abort with HTTP 403 if the current request does not carry a valid CSRF token.
     */
    function require_csrf(): void
    {
        if (!verify_csrf()) {
            http_response_code(403);
            exit('Invalid or missing CSRF token. Please refresh the page and try again.');
        }
    }
}

if (!function_exists('validate_allowed_route')) {
    /**
     * Enforce a strict allowlist on dynamic route/action parameters (prevents LFI).
     *
     * @param array<int, string> $allowed
     */
    function validate_allowed_route(?string $route, array $allowed, string $default): string
    {
        if ($route === null) {
            return $default;
        }
        $clean = trim($route);
        return in_array($clean, $allowed, true) ? $clean : $default;
    }
}

if (!function_exists('validate_upload')) {
    /**
     * Validate an uploaded file using MIME inspection, extension allowlist, and size cap.
     *
     * @param array<string, mixed> $file
     * @param array<string, string> $allowedMimeToExt
     * @return array{ok: bool, error?: string, ext?: string, safe_name?: string}
     */
    function validate_upload(array $file, array $allowedMimeToExt, int $maxBytes = 2097152): array
    {
        if (!isset($file['error']) || (int) $file['error'] !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'error' => 'File upload failed.'];
        }
        if (empty($file['tmp_name']) || !is_uploaded_file((string) $file['tmp_name'])) {
            return ['ok' => false, 'error' => 'Invalid uploaded file.'];
        }
        $size = (int) ($file['size'] ?? 0);
        if ($size <= 0 || $size > $maxBytes) {
            return ['ok' => false, 'error' => 'File size exceeds allowed limit.'];
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = (string) $finfo->file((string) $file['tmp_name']);
        if (!isset($allowedMimeToExt[$mime])) {
            return ['ok' => false, 'error' => 'Unsupported file type.'];
        }

        $ext = $allowedMimeToExt[$mime];
        return [
            'ok' => true,
            'ext' => $ext,
            'safe_name' => bin2hex(random_bytes(16)) . '.' . $ext,
        ];
    }
}
