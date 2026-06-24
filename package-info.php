<?php
/**
 * بررسی فایل‌های پروژه و لیست تغییرات
 */

echo "<!DOCTYPE html>
<html dir='rtl' lang='fa'>
<head>
    <meta charset='UTF-8'>
    <title>وضعیت پروژه</title>
    <style>
        body { font-family: Tahoma, sans-serif; background: #1a1a2e; color: #fff; padding: 20px; }
        h1 { color: #4ecca3; }
        h2 { color: #e94560; margin-top: 30px; }
        .file { background: #16213e; padding: 15px; margin: 10px 0; border-radius: 8px; }
        .ok { color: #4ecca3; }
        .modified { color: #f39c12; }
        .warning { color: #e94560; }
        code { background: #0f3460; padding: 2px 8px; border-radius: 4px; direction: ltr; display: inline-block; margin: 3px; }
        .section { background: #16213e; padding: 20px; border-radius: 15px; margin: 20px 0; }
        ul { list-style: none; padding: 0; }
        li { padding: 8px 0; border-bottom: 1px solid #333; }
    </style>
</head>
<body>
    <h1>📦 وضعیت پروژه مشتری‌یار</h1>";

// ─── 1. فایل‌های اصلی اصلاح شده ───
echo "<div class='section'>
    <h2>✅ فایل‌های اصلی (اصلاح شده)</h2>
    <ul>
        <li><span class='ok'>✓</span> <code>index.php</code> - روتر PHP (جایگزین .htaccess)
            <br><span class='modified'>تغییرات: ریدایرکت خودکار URL بدون index.php</span>
        </li>
        <li><span class='ok'>✓</span> <code>public/install/index.php</code> - نصاب
            <br><span class='modified'>تغییرات: GET-based, بدون POST برای جلوگیری از 403</span>
        </li>
        <li><span class='ok'>✓</span> <code>public/install/lib.php</code> - کتابخانه نصاب
            <br><span class='modified'>تغییرات: اضافه شدن require_once vendor/autoload.php</span>
        </li>
        <li><span class='ok'>✓</span> <code>public/install/views.php</code> - قالب‌های HTML
        </li>
        <li><span class='ok'>✓</span> <code>bootstrap/app.php</code> - اپلیکیشن لاراول
            <br><span class='modified'>تغییرات: استثنای CSRF برای install/*</span>
        </li>
        <li><span class='ok'>✓</span> <code>.env</code> - تنظیمات (تولید شده)</li>
        <li><span class='ok'>✓</span> <code>storage/installed.lock</code> - نشانگر نصب</li>
    </ul>
</div>";

// ─── 2. فایل‌های کمکی (باید حذف شوند) ───
echo "<div class='section'>
    <h2>⚠️ فایل‌های کمکی (حذف کنید)</h2>
    <ul>
        <li><span class='warning'>✗</span> <code>reset-admin.php</code> - ریست پسورد ادمین</li>
        <li><span class='warning'>✗</span> <code>check-users.php</code> - چک کاربران</li>
        <li><span class='warning'>✗</span> <code>fix-admin.php</code> - اصلاح ادمین</li>
        <li><span class='warning'>✗</span> <code>package-info.php</code> - این فایل</li>
    </ul>
</div>";

// ─── 3. نکات مهم برای بک‌آپ ───
echo "<div class='section'>
    <h2>📋 نکات مهم برای بک‌آپ/انتقال</h2>
    <ul>
        <li><strong>حذف فایل‌های کمکی:</strong> قبل از بک‌آپ، فایل‌های بالا را حذف کنید</li>
        <li><strong>حذف session:</strong> <code>storage/install_session.php</code> را حذف کنید</li>
        <li><strong>تنظیمات .env:</strong> مقادیر DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD را برای هاست جدید تغییر دهید</li>
        <li><strong>permissions:</strong> پوشه‌های storage و bootstrap/cache باید writable باشند</li>
        <li><strong>هاست جدید:</strong> حتماً PHP 8.x و ionCube Loader داشته باشد</li>
    </ul>
</div>";

// ─── 4. محتوای .env ───
echo "<div class='section'>
    <h2>🔧 تنظیمات فعلی (.env)</h2>";
if (is_file(__DIR__ . '/.env')) {
    $env = file_get_contents(__DIR__ . '/.env');
    echo "<pre style='background: #0f3460; padding: 15px; border-radius: 8px; direction: ltr; overflow-x: auto;'>" . htmlspecialchars($env) . "</pre>";
} else {
    echo "<p class='warning'>فایل .env یافت نشد!</p>";
}
echo "</div>";

// ─── 5. نسخه‌ها ───
echo "<div class='section'>
    <h2>📊 اطلاعات سیستم</h2>
    <ul>
        <li>PHP Version: <strong>" . PHP_VERSION . "</strong></li>
        <li>Laravel Version: <strong>" . (defined('Illuminate\\Foundation\\Application::VERSION') ? \Illuminate\Foundation\Application::VERSION : 'N/A') . "</strong></li>
        <li>Project Root: <strong>" . __DIR__ . "</strong></li>
        <li>ionCube: <strong>" . (extension_loaded('ionCube Loader') ? '✓ Loaded' : '✗ Not Loaded') . "</strong></li>
    </ul>
</div>";

echo "</body></html>";