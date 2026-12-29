<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/security.php';

class Session
{
    public static function init(): void
    {
        configure_secure_session();
    }

    public static function set(string $key, mixed $val): void
    {
        self::init();
        $_SESSION[$key] = $val;
    }

    public static function get(string $key): mixed
    {
        self::init();
        return $_SESSION[$key] ?? false;
    }

    public static function regenerate(): void
    {
        self::init();
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
    }

    public static function adminUrl(string $page): string
    {
        $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/admin/index.php'));
        $scriptDir = rtrim($scriptDir, '/');
        if (!str_ends_with($scriptDir, '/admin')) {
            $scriptDir .= '/admin';
        }
        return $scriptDir . '/' . ltrim($page, '/');
    }

    public static function appUrl(string $page): string
    {
        $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
        $scriptDir = rtrim($scriptDir, '/');
        if (str_ends_with($scriptDir, '/admin')) {
            $scriptDir = substr($scriptDir, 0, -6);
        }
        return ($scriptDir === '' ? '' : $scriptDir) . '/' . ltrim($page, '/');
    }

    public static function checkAdminSession(): void
    {
        self::init();
        $isAdmin = self::get('adminLogin') === true;
        $role = self::get('adminRole');
        if (!$isAdmin || !in_array($role, ['admin', 'staff'], true)) {
            self::destroy();
            header('Location: ' . self::adminUrl('login.php'));
            exit();
        }
    }

    public static function checkAdminLogin(): void
    {
        self::init();
        $isAdmin = self::get('adminLogin') === true;
        $role = self::get('adminRole');
        if ($isAdmin && in_array($role, ['admin', 'staff'], true)) {
            header('Location: ' . self::adminUrl('index.php'));
            exit();
        }
    }

    public static function checkSession(): void
    {
        self::init();
        $isUser = self::get('login') === true;
        $userId = (int) self::get('userid');
        if (!$isUser || $userId <= 0) {
            self::destroy();
            header('Location: ' . self::appUrl('index.php'));
            exit();
        }
    }

    public static function checkLogin(): void
    {
        self::init();
        if (self::get('login') === true && (int) self::get('userid') > 0) {
            header('Location: ' . self::appUrl('exam.php'));
            exit();
        }
    }

    public static function destroy(): void
    {
        self::init();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                [
                    'expires' => time() - 42000,
                    'path' => $params['path'] ?: '/',
                    'domain' => $params['domain'] ?: '',
                    'secure' => (bool) $params['secure'],
                    'httponly' => (bool) $params['httponly'],
                    'samesite' => $params['samesite'] ?: 'Lax',
                ]
            );
        }
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
    }
}
