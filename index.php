<?php

/**
 * مشتری‌یار — Entry Point (نسخه تمیز)
 */

$root = str_replace('\\', '/', dirname($_SERVER['SCRIPT_FILENAME']));

$installed = is_file($root . '/storage/installed.lock');
$hasEnv    = is_file($root . '/.env');

if (!$installed || !$hasEnv) {
    $installFile = $root . '/public/install/index.php';
    if (is_file($installFile)) {
        include $installFile;
        exit;
    }
    http_response_code(503);
    echo 'نصاب یافت نشد.';
    exit;
}

require $root . '/vendor/autoload.php';
$app = require_once $root . '/bootstrap/app.php';

use Illuminate\Http\Request;
$app->handleRequest(Request::capture());