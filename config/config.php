<?php

/**
 * فایل پیکربندی اصلی سیستم مدیریت کیان ورنا
 * تمام تنظیمات سیستم در این فایل قرار دارد
 */

return [
    
    // ⚙️ تنظیمات کلی برنامه
    'app_name' => 'سیستم مدیریت کیان ورنا',
    'app_version' => '1.0.0',
    'app_description' => 'سیستم نظارت و مدیریت دستگاه‌های ویتومیکس برای وکیوم تراپی زخم',
    'app_env' => 'development', // development, production, testing
    
    // 🌍 تنظیمات زمانی و محلی
    'timezone' => 'Asia/Tehran',
    'locale' => 'fa_IR',
    'charset' => 'UTF-8',
    
    // 🌐 تنظیمات URL و مسیر
    'base_url' => '/kianvarna',
    'domain' => 'localhost',
    'ssl_enabled' => false,
    
    // 🐛 تنظیمات Debug و لاگ
    'debug' => true,
    'debug_level' => E_ALL,
    'display_errors' => true,
    'log_errors' => true,
    'log_path' => 'logs/',
    'log_level' => 'debug', // debug, info, warning, error
    'log_max_files' => 30,
    'log_max_size' => 10485760, // 10MB
    
    // 🔐 تنظیمات امنیتی
    'secret_key' => 'kianvarna_secret_key_2024_!@#$%^&*()',
    'encryption_method' => 'AES-256-CBC',
    'hash_algorithm' => 'sha256',
    
    // 📱 تنظیمات Session
    'session_lifetime' => 7200, // 2 ساعت
    'session_name' => 'KIANVARNA_SESSION',
    'session_cookie_secure' => false, // تنها HTTPS
    'session_cookie_httponly' => true,
    'session_cookie_samesite' => 'Lax',
    'session_regenerate_id' => true,
    
    // 🗂️ تنظیمات فایل و آپلود
    'upload_path' => 'uploads/',
    'temp_path' => 'temp/',
    'max_file_size' => 5242880, // 5MB
    'max_upload_files' => 10,
    'allowed_file_types' => [
        'image' => ['jpg', 'jpeg', 'png', 'gif', 'webp'],
        'document' => ['pdf', 'doc', 'docx', 'xls', 'xlsx'],
        'archive' => ['zip', 'rar'],
        'text' => ['txt', 'csv']
    ],
    'allowed_extensions' => ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx', 'xls', 'xlsx', 'txt', 'csv'],
    
    // 📄 تنظیمات صفحه‌بندی
    'items_per_page' => 20,
    'max_items_per_page' => 100,
    'pagination_links' => 5,
    
    // 🏢 اطلاعات شرکت
    'company' => [
        'name' => 'شرکت کیان ورنا',
        'english_name' => 'Kianvarna Company',
        'product' => 'ویتومیکس',
        'product_english' => 'Vitomix',
        'description' => 'دستگاه وکیوم تراپی زخم',
        'logo' => 'assets/images/logo.png',
        'favicon' => 'assets/images/favicon.ico',
        'address' => 'تهران، ایران',
        'phone' => '021-12345678',
        'email' => 'info@kianvarna.com',
        'website' => 'https://kianvarna.com',
        'support_email' => 'support@kianvarna.com',
        'support_phone' => '021-87654321'
    ],
    
    // 🔧 تنظیمات دستگاه‌ها
    'device_settings' => [
        'heartbeat_interval' => 300, // 5 دقیقه
        'max_offline_time' => 900,   // 15 دقیقه
        'data_retention_days' => 365, // 1 سال
        'max_errors_per_day' => 50,
        'default_pressure' => 125.0, // mmHg
        'min_pressure' => 50.0,
        'max_pressure' => 200.0,
        'serial_prefix' => 'VTX',
        'auto_maintenance_days' => 90
    ],
    
    // 📧 تنظیمات ایمیل
    'email' => [
        'enabled' => false,
        'driver' => 'smtp', // smtp, mail, sendmail
        'host' => 'smtp.gmail.com',
        'port' => 587,
        'encryption' => 'tls', // tls, ssl
        'username' => '',
        'password' => '',
        'from_email' => 'noreply@kianvarna.com',
        'from_name' => 'سیستم کیان ورنا',
        'timeout' => 30
    ],
    
    // 🔔 تنظیمات اعلان‌ها
    'notifications' => [
        'enabled' => true,
        'channels' => ['email', 'sms', 'system'],
        'device_offline_threshold' => 900, // 15 دقیقه
        'error_threshold' => 5, // تعداد خطا در روز
        'maintenance_reminder_days' => 7,
        'warranty_expiry_days' => 30
    ],
    
    // 🚀 تنظیمات کارایی
    'performance' => [
        'cache_enabled' => true,
        'cache_lifetime' => 3600, // 1 ساعت
        'compress_output' => true,
        'minify_html' => false,
        'optimize_images' => true,
        'lazy_loading' => true
    ],
    
    // 🌐 تنظیمات API
    'api' => [
        'enabled' => true,
        'version' => 'v1',
        'base_path' => '/api/v1',
        'auth_required' => true,
        'api_key_header' => 'X-API-KEY',
        'default_api_key' => 'kianvarna_api_key_2024',
        'rate_limit' => [
            'enabled' => true,
            'requests_per_minute' => 60,
            'requests_per_hour' => 1000,
            'requests_per_day' => 10000
        ],
        'cors' => [
            'enabled' => true,
            'allowed_origins' => ['*'],
            'allowed_methods' => ['GET', 'POST', 'PUT', 'DELETE', 'OPTIONS'],
            'allowed_headers' => ['Content-Type', 'Authorization', 'X-API-KEY']
        ]
    ],
    
    // 👥 تنظیمات کاربران
    'user_settings' => [
        'default_role' => 'user',
        'password_min_length' => 6,
        'password_require_uppercase' => false,
        'password_require_numbers' => false,
        'password_require_symbols' => false,
        'login_attempts_limit' => 5,
        'login_lockout_time' => 900, // 15 دقیقه
        'session_timeout_warning' => 300, // 5 دقیقه قبل از انقضا
        'remember_me_duration' => 604800 // 7 روز
    ],
    
    // 📊 تنظیمات گزارش‌ها
    'reports' => [
        'default_format' => 'html',
        'available_formats' => ['html', 'pdf', 'excel', 'csv'],
        'max_export_records' => 10000,
        'cache_reports' => true,
        'report_retention_days' => 30
    ],
    
    // 🗄️ تنظیمات پایگاه داده
    'database_settings' => [
        'query_log' => true,
        'slow_query_threshold' => 2000, // میلی‌ثانیه
        'connection_timeout' => 30,
        'charset' => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci',
        'strict_mode' => true,
        'backup_enabled' => true,
        'backup_schedule' => 'daily',
        'backup_retention_days' => 30
    ],
    
    // 🎨 تنظیمات ظاهری
    'ui' => [
        'theme' => 'default',
        'default_language' => 'fa',
        'rtl_support' => true,
        'dark_mode_enabled' => true,
        'animations_enabled' => true,
        'sidebar_collapsed' => false,
        'show_breadcrumbs' => true,
        'items_per_row' => 4
    ],
    
    // 🔄 تنظیمات بروزرسانی خودکار
    'auto_update' => [
        'enabled' => true,
        'check_interval' => 3600, // 1 ساعت
        'dashboard_refresh' => 30, // 30 ثانیه
        'device_status_refresh' => 60, // 1 دقیقه
        'notification_refresh' => 120 // 2 دقیقه
    ],
    
    // 🛡️ تنظیمات امنیت پیشرفته
    'security' => [
        'csrf_protection' => true,
        'xss_protection' => true,
        'sql_injection_protection' => true,
        'rate_limiting' => true,
        'ip_whitelist' => [],
        'ip_blacklist' => [],
        'require_https' => false,
        'security_headers' => true,
        'content_security_policy' => true
    ],
    
    // 📱 تنظیمات PWA
    'pwa' => [
        'enabled' => true,
        'name' => 'کیان ورنا',
        'short_name' => 'KianVarna',
        'description' => 'سیستم مدیریت ویتومیکس',
        'theme_color' => '#2c5aa0',
        'background_color' => '#ffffff',
        'display' => 'standalone',
        'orientation' => 'portrait'
    ],
    
    // 🧪 تنظیمات تست
    'testing' => [
        'enabled' => true,
        'test_database' => 'kianvarna_test',
        'mock_api_responses' => false,
        'log_test_queries' => true
    ],
    
    // 🌍 تنظیمات چندزبانه
    'localization' => [
        'enabled' => true,
        'default_locale' => 'fa',
        'fallback_locale' => 'en',
        'available_locales' => ['fa', 'en'],
        'auto_detect_locale' => false,
        'cache_translations' => true
    ],
    
    // 📈 تنظیمات Analytics
    'analytics' => [
        'enabled' => false,
        'google_analytics_id' => '',
        'track_user_behavior' => true,
        'track_errors' => true,
        'track_performance' => true
    ],
    
    // 🔧 تنظیمات Maintenance Mode
    'maintenance' => [
        'enabled' => false,
        'message' => 'سیستم در حال بروزرسانی است. لطفاً چند دقیقه دیگر تلاش کنید.',
        'allowed_ips' => ['127.0.0.1', '::1'],
        'retry_after' => 3600 // 1 ساعت
    ],
    
    // 🌐 تنظیمات CDN
    'cdn' => [
        'enabled' => false,
        'base_url' => '',
        'assets_version' => '1.0.0',
        'bootstrap_version' => '5.3.0',
        'chart_js_version' => '4.4.0'
    ],
    
    // ⚡ تنظیمات Cache
    'cache' => [
        'enabled' => true,
        'default_ttl' => 3600, // 1 ساعت
        'prefix' => 'kianvarna_',
        'driver' => 'file', // file, redis, memcached
        'redis' => [
            'host' => '127.0.0.1',
            'port' => 6379,
            'password' => null,
            'database' => 0
        ]
    ],
    
    // 📄 تنظیمات صفحات خطا
    'error_pages' => [
        '404' => 'views/errors/404.php',
        '500' => 'views/errors/500.php',
        '403' => 'views/errors/403.php'
    ],
    
    // 🎯 تنظیمات ویژه محیط
    'environment_specific' => [
        'development' => [
            'debug' => true,
            'display_errors' => true,
            'cache_enabled' => false,
            'minify_assets' => false
        ],
        'production' => [
            'debug' => false,
            'display_errors' => false,
            'cache_enabled' => true,
            'minify_assets' => true
        ],
        'testing' => [
            'debug' => true,
            'display_errors' => true,
            'cache_enabled' => false,
            'mock_external_apis' => true
        ]
    ]
];

// 🔧 اعمال تنظیمات محیط
$config = include __FILE__;
$env = $config['app_env'];

if (isset($config['environment_specific'][$env])) {
    $config = array_merge($config, $config['environment_specific'][$env]);
}

return $config;