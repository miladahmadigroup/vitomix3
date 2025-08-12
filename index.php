<?php
/**
 * Front Controller - سیستم مدیریت کیان ورنا
 * نسخه MVC تصحیح شده
 */

// شروع session
session_start();

// تنظیم timezone
date_default_timezone_set('Asia/Tehran');

// تنظیمات خطا برای توسعه
ini_set('display_errors', 1);
ini_set('log_errors', 1);
error_reporting(E_ALL);

// تابع بررسی وجود فایل و include آن
function loadFile($file) {
    if (file_exists($file)) {
        require_once $file;
        return true;
    } else {
        error_log("File not found: " . $file);
        return false;
    }
}

try {
    // بارگذاری فایل‌های اصلی
    if (!loadFile('config/config.php')) {
        throw new Exception('فایل پیکربندی یافت نشد');
    }
    
    if (!loadFile('core/Database.php')) {
        throw new Exception('فایل Database یافت نشد');
    }
    
    if (!loadFile('core/Router.php')) {
        throw new Exception('فایل Router یافت نشد');
    }
    
    if (!loadFile('core/Controller.php')) {
        throw new Exception('فایل Controller یافت نشد');
    }

    // بارگذاری کنترلرها
    $controllers = [
        'HomeController',
        'AuthController', 
        'DeviceController',
        'DashboardController',
        'UserController',
        'ReportController'
    ];
    
    foreach ($controllers as $controller) {
        $file = "controllers/{$controller}.php";
        if (file_exists($file)) {
            require_once $file;
        }
    }
    
    // ایجاد نمونه Router
    $router = new Router();
    
    // تعریف Route های صفحه اصلی
    $router->get('/', 'HomeController@index');
    $router->get('/home', 'HomeController@index');
    
    // Route های داشبورد
    $router->get('/dashboard', 'HomeController@dashboard');
    
    // Route های احراز هویت
    $router->get('/auth/login', 'AuthController@showLogin');
    $router->post('/auth/login', 'AuthController@login');
    $router->get('/auth/logout', 'AuthController@logout');
    $router->get('/auth/register', 'AuthController@showRegister');
    $router->post('/auth/register', 'AuthController@register');
    
    // Route های دستگاه‌ها
    $router->get('/devices', 'DeviceController@index');
    $router->get('/devices/add', 'DeviceController@add');
    $router->post('/devices/add', 'DeviceController@store');
    $router->get('/devices/view/{serial}', 'DeviceController@show');
    $router->get('/devices/edit/{serial}', 'DeviceController@edit');
    $router->post('/devices/edit/{serial}', 'DeviceController@update');
    $router->post('/devices/delete/{serial}', 'DeviceController@delete');
    $router->get('/devices/logs/{serial}', 'DeviceController@logs');
    $router->get('/devices/errors/{serial}', 'DeviceController@errors');
    
    // Route های جزئیات دستگاه (برای سازگاری با فایل قبلی)
    $router->get('/device/{serial}', 'DeviceController@show');
    
    // Route های کاربران (فقط برای Admin)
    $router->get('/users', 'UserController@index');
    $router->get('/users/add', 'UserController@add');
    $router->post('/users/add', 'UserController@store');
    $router->get('/users/edit/{id}', 'UserController@edit');
    $router->post('/users/edit/{id}', 'UserController@update');
    $router->post('/users/delete/{id}', 'UserController@delete');
    
    // Route های گزارش‌ها
    $router->get('/reports', 'ReportController@index');
    $router->get('/reports/devices', 'ReportController@devices');
    $router->get('/reports/errors', 'ReportController@errors');
    $router->get('/reports/performance', 'ReportController@performance');
    
    // Route های اضافی از فایل قبلی
    $router->get('/about', 'HomeController@about');
    $router->get('/contact', 'HomeController@contact');
    $router->post('/contact', 'HomeController@contact');
    $router->post('/search', 'HomeController@search');
    $router->get('/notifications', 'HomeController@notifications');
    $router->get('/profile', 'HomeController@profile');
    $router->post('/profile', 'HomeController@profile');
    $router->post('/change-password', 'HomeController@changePassword');
    
    // Route تست (برای توسعه)
    $router->get('/test', 'HomeController@test');
    
    // اجرای Router
    $router->resolve();
    
} catch (Exception $e) {
    // مدیریت خطاها
    error_log("Application Error: " . $e->getMessage());
    error_log("Stack trace: " . $e->getTraceAsString());
    
    // نمایش صفحه خطا
    http_response_code(500);
    
    echo '<!DOCTYPE html>';
    echo '<html lang="fa" dir="rtl">';
    echo '<head>';
    echo '<meta charset="UTF-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1.0">';
    echo '<title>خطای سیستم</title>';
    echo '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">';
    echo '<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/rastikerdar/vazir-font@v30.1.0/dist/font-face.css">';
    echo '<style>body { font-family: "Vazir", sans-serif; }</style>';
    echo '</head>';
    echo '<body class="bg-light">';
    echo '<div class="container mt-5">';
    echo '<div class="row justify-content-center">';
    echo '<div class="col-md-8">';
    echo '<div class="card border-danger">';
    echo '<div class="card-header bg-danger text-white">';
    echo '<h4 class="mb-0"><i class="bi bi-exclamation-triangle"></i> خطای سیستم</h4>';
    echo '</div>';
    echo '<div class="card-body">';
    echo '<p class="mb-3">متأسفانه خطایی در سیستم رخ داده است.</p>';
    
    if (ini_get('display_errors') == 1) {
        echo '<div class="alert alert-warning">';
        echo '<h6>جزئیات خطا (حالت توسعه):</h6>';
        echo '<p><strong>پیام:</strong> ' . htmlspecialchars($e->getMessage()) . '</p>';
        echo '<p><strong>فایل:</strong> ' . htmlspecialchars($e->getFile()) . '</p>';
        echo '<p><strong>خط:</strong> ' . $e->getLine() . '</p>';
        echo '</div>';
    }
    
    echo '<div class="mt-3">';
    echo '<a href="/" class="btn btn-primary">بازگشت به صفحه اصلی</a>';
    echo '<a href="/test" class="btn btn-outline-info ms-2">صفحه تست</a>';
    echo '</div>';
    echo '</div>';
    echo '</div>';
    echo '</div>';
    echo '</div>';
    echo '</div>';
    echo '</body>';
    echo '</html>';
}