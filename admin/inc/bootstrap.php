<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/config.php';
require_once dirname(__DIR__, 2) . '/lib/Session.php';
require_once dirname(__DIR__, 2) . '/lib/Database.php';
require_once dirname(__DIR__, 2) . '/helpers/Format.php';

Session::init();
send_security_headers();

if (isset($_GET['action'])) {
    $action = validate_allowed_route((string) $_GET['action'], ['logout'], '');
    if ($action === 'logout') {
        Session::destroy();
        header('Location: ' . Session::adminUrl('login.php'));
        exit();
    }
}

if (!isset($isAdminLoginPage) || $isAdminLoginPage !== true) {
    Session::checkAdminSession();
} else {
    Session::checkAdminLogin();
}

$db = new Database();
$fm = new Format();
