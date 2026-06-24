<?php
/**
 * مشتری‌یار — Public Entry Point
 * وقتی public/ ریشهٔ وب باشد (مثلاً ساب‌دامین).
 */
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
define('LARAVEL_START', microtime(true));
$root = __DIR__ . '/..';
if ((!is_file($root.'/storage/installed.lock') || !is_file($root.'/.env'))
    && strpos($_SERVER['REQUEST_URI']??'', '/install') === false) {
    header('Location: install/index.php'); exit;
}
if (is_file($m = $root.'/storage/framework/maintenance.php')) { require $m; exit; }
require $root.'/vendor/autoload.php';
$app = require_once $root.'/bootstrap/app.php';
$app->handleRequest(Request::capture());