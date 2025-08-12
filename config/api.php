<?php

return [
    'version' => 'v1',
    'base_url' => '/api/v1',
    
    // تنظیمات احراز هویت API
    'auth_required' => true,
    'api_key_header' => 'X-API-KEY',
    'api_secret' => 'kianvarna_api_secret_2024',
    
    // محدودیت درخواست‌ها
    'rate_limit' => [
        'requests_per_minute' => 60,
        'requests_per_hour' => 1000
    ],
    
    // تنظیمات دستگاه‌ها
    'device_settings' => [
        'heartbeat_interval' => 300, // 5 دقیقه
        'max_offline_time' => 900,   // 15 دقیقه
        'data_retention_days' => 365
    ],
    
    // پاسخ‌های پیش‌فرض
    'response_codes' => [
        'success' => 200,
        'created' => 201,
        'bad_request' => 400,
        'unauthorized' => 401,
        'forbidden' => 403,
        'not_found' => 404,
        'server_error' => 500
    ],
    
    // فرمت‌های پذیرفته شده
    'accepted_formats' => ['json'],
    'content_type' => 'application/json'
];