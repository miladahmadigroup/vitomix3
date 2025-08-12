<?php
/**
 * فایل تست ساده برای بررسی مشکلات
 * ذخیره کنید در: test-simple.php
 */

// فعال کردن نمایش خطاها
ini_set('display_errors', 1);
ini_set('log_errors', 1);
error_reporting(E_ALL);

echo "<!DOCTYPE html>";
echo "<html lang='fa' dir='rtl'>";
echo "<head>";
echo "<meta charset='UTF-8'>";
echo "<title>تست ساده سیستم</title>";
echo "<style>";
echo "body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }";
echo ".container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 10px; }";
echo ".success { color: green; }";
echo ".error { color: red; }";
echo ".info { color: blue; }";
echo "</style>";
echo "</head>";
echo "<body>";

echo "<div class='container'>";
echo "<h1>🔧 تست ساده سیستم کیان ورنا</h1>";

// 1. تست PHP
echo "<h3>1. تست PHP:</h3>";
echo "<p class='success'>✅ نسخه PHP: " . PHP_VERSION . "</p>";

// 2. تست مسیرها
echo "<h3>2. تست مسیرها:</h3>";
echo "<p><strong>مسیر فعلی:</strong> " . __DIR__ . "</p>";
echo "<p><strong>Document Root:</strong> " . $_SERVER['DOCUMENT_ROOT'] . "</p>";
echo "<p><strong>Script Name:</strong> " . $_SERVER['SCRIPT_NAME'] . "</p>";
echo "<p><strong>Request URI:</strong> " . $_SERVER['REQUEST_URI'] . "</p>";

// 3. تست فایل‌ها
echo "<h3>3. تست وجود فایل‌های مهم:</h3>";

$files = [
    'config/config.php',
    'config/database.php', 
    'core/Router.php',
    'core/Controller.php',
    'core/Database.php',
    'controllers/HomeController.php',
    'controllers/AuthController.php',
    'controllers/DeviceController.php',
    'models/Device.php',
    'models/User.php'
];

foreach ($files as $file) {
    if (file_exists($file)) {
        echo "<p class='success'>✅ {$file}</p>";
    } else {
        echo "<p class='error'>❌ {$file} - فایل وجود ندارد</p>";
    }
}

// 4. تست Extensions
echo "<h3>4. تست PHP Extensions:</h3>";
$extensions = ['pdo', 'pdo_mysql', 'json', 'mbstring', 'curl'];

foreach ($extensions as $ext) {
    if (extension_loaded($ext)) {
        echo "<p class='success'>✅ {$ext}</p>";
    } else {
        echo "<p class='error'>❌ {$ext} - نصب نشده</p>";
    }
}

// 5. تست اتصال پایگاه داده
echo "<h3>5. تست اتصال پایگاه داده:</h3>";

try {
    if (file_exists('config/database.php')) {
        $dbConfig = require 'config/database.php';
        
        $dsn = "mysql:host={$dbConfig['host']};dbname={$dbConfig['dbname']};charset={$dbConfig['charset']}";
        $pdo = new PDO($dsn, $dbConfig['username'], $dbConfig['password']);
        
        echo "<p class='success'>✅ اتصال به پایگاه داده موفقیت‌آمیز</p>";
        
        // تست جداول
        $tables = ['users', 'devices', 'device_logs', 'error_history'];
        foreach ($tables as $table) {
            $stmt = $pdo->query("SHOW TABLES LIKE '{$table}'");
            if ($stmt->rowCount() > 0) {
                echo "<p class='success'>✅ جدول {$table} موجود است</p>";
            } else {
                echo "<p class='error'>❌ جدول {$table} وجود ندارد</p>";
            }
        }
        
    } else {
        echo "<p class='error'>❌ فایل تنظیمات پایگاه داده موجود نیست</p>";
    }
} catch (Exception $e) {
    echo "<p class='error'>❌ خطا در اتصال پایگاه داده: " . $e->getMessage() . "</p>";
}

// 6. تست کلاس‌ها
echo "<h3>6. تست بارگذاری کلاس‌ها:</h3>";

try {
    if (file_exists('core/Router.php')) {
        require_once 'core/Router.php';
        echo "<p class='success'>✅ کلاس Router بارگذاری شد</p>";
    }
    
    if (file_exists('core/Controller.php')) {
        require_once 'core/Controller.php';
        echo "<p class='success'>✅ کلاس Controller بارگذاری شد</p>";
    }
    
    if (file_exists('controllers/HomeController.php')) {
        require_once 'controllers/HomeController.php';
        echo "<p class='success'>✅ کلاس HomeController بارگذاری شد</p>";
    }
    
} catch (Exception $e) {
    echo "<p class='error'>❌ خطا در بارگذاری کلاس‌ها: " . $e->getMessage() . "</p>";
}

// 7. تست نمونه Router
echo "<h3>7. تست Router:</h3>";

try {
    if (class_exists('Router')) {
        $router = new Router();
        echo "<p class='success'>✅ Router ایجاد شد</p>";
        
        // تست route ساده
        $router->get('/test-route', function() {
            return "تست موفق";
        });
        
        echo "<p class='success'>✅ Route تست اضافه شد</p>";
    }
} catch (Exception $e) {
    echo "<p class='error'>❌ خطا در تست Router: " . $e->getMessage() . "</p>";
}

// 8. لینک‌های مفید
echo "<h3>8. لینک‌های تست:</h3>";
echo "<p><a href='/kianvarna/'>صفحه اصلی</a></p>";
echo "<p><a href='/kianvarna/test'>صفحه تست اصلی</a></p>";
echo "<p><a href='/kianvarna/auth/login'>صفحه ورود</a></p>";
echo "<p><a href='/kianvarna/dashboard'>داشبورد</a></p>";

// 9. اطلاعات server
echo "<h3>9. اطلاعات Server:</h3>";
echo "<p><strong>Server Software:</strong> " . ($_SERVER['SERVER_SOFTWARE'] ?? 'نامشخص') . "</p>";
echo "<p><strong>PHP SAPI:</strong> " . php_sapi_name() . "</p>";
echo "<p><strong>زمان سرور:</strong> " . date('Y/m/d H:i:s') . "</p>";

echo "</div>";
echo "</body>";
echo "</html>";
?>