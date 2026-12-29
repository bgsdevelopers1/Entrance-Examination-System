<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/lib/Session.php';
require_once dirname(__DIR__) . '/lib/Database.php';
require_once dirname(__DIR__) . '/helpers/Format.php';

spl_autoload_register(function (string $class): void {
    $safeName = basename($class);
    $path = dirname(__DIR__) . '/classes/' . $safeName . '.php';
    if (is_file($path)) {
        include_once $path;
    }
});

Session::init();
send_security_headers();

if (isset($_GET['action'])) {
    $action = validate_allowed_route((string) $_GET['action'], ['logout'], '');
    if ($action === 'logout') {
        Session::destroy();
        header('Location: ' . Session::appUrl('index.php'));
        exit();
    }
}

$db = new Database();
$fm = new Format();
$usr = new User();
$exm = new Exam();
$pro = new Process();
