<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/env.php';
require_once dirname(__DIR__) . '/includes/security.php';

load_env_file();

if (!defined('APP_NAME')) {
    define('APP_NAME', 'Online Entrance Examination System');
}
