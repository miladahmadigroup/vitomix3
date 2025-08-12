<?php
/**
 * فایل debug - ذخیره کنید در: debug.php
 */
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<h1>🔍 Debug کیان ورنا</h1>";

echo "<h2>1. تست ساده Router:</h2>";

try {
    // تست مسیر فعلی
    echo "<p><strong>مسیر فعلی:</strong> " . $_SERVER['REQUEST_URI'] . "</p>";
    
    // تست بارگذاری Router
    if (file_exists('core/Router.php')) {
        require_once 'core/Router.php';
        echo "<p>✅ Router بارگذاری شد</p>";
        
        $router = new Router();
        echo "<p>✅ Router ایجاد شد</p>";
        
        // تست route ساده
        $router->get('/', function() {
            echo "<h1>صفحه اصلی کار می‌کند!</h1>";
        });
        
        $router->get('/debug', function() {
            echo "<h1>Debug کار می‌کند!</h1>";
        });
        
        echo "<p>✅ Route ها اضافه شدند</p>";
        
        // اجرای router
        echo "<p>🚀 در حال اجرای Router...</p>";
        $router->resolve();
        
    } else {
        echo "<p>❌ فایل Router یافت نشد</p>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ خطا: " . $e->getMessage() . "</p>";
    echo "<p>فایل: " . $e->getFile() . "</p>";
    echo "<p>خط: " . $e->getLine() . "</p>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}
?>