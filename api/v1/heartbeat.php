<?php

// تنظیم هدرها برای API
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, X-API-KEY');

// پاسخ به درخواست OPTIONS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// فقط درخواست POST پذیرفته می‌شود
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'فقط درخواست POST مجاز است',
        'timestamp' => date('Y-m-d H:i:s')
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// بارگذاری فایل‌های مورد نیاز
require_once '../../config/database.php';
require_once '../../config/api.php';
require_once '../../core/Database.php';
require_once '../../core/ApiResponse.php';
require_once '../../models/Device.php';

try {
    // دریافت تنظیمات API
    $apiConfig = require_once '../../config/api.php';
    
    // بررسی احراز هویت API
    $apiKey = $_SERVER['HTTP_X_API_KEY'] ?? null;
    
    if ($apiConfig['auth_required'] && empty($apiKey)) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'API Key مورد نیاز است',
            'timestamp' => date('Y-m-d H:i:s')
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    // دریافت داده‌های JSON از درخواست
    $jsonInput = file_get_contents('php://input');
    $inputData = json_decode($jsonInput, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'فرمت JSON نامعتبر است',
            'error' => json_last_error_msg(),
            'timestamp' => date('Y-m-d H:i:s')
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    // بررسی وجود سریال دستگاه
    if (!isset($inputData['device_serial']) || empty($inputData['device_serial'])) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'سریال دستگاه اجباری است',
            'timestamp' => date('Y-m-d H:i:s')
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    $deviceSerial = $inputData['device_serial'];
    $deviceModel = new Device();
    
    // بررسی وجود دستگاه
    $device = $deviceModel->getBySerial($deviceSerial);
    
    if (!$device) {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'دستگاه با این سریال یافت نشد',
            'device_serial' => $deviceSerial,
            'timestamp' => date('Y-m-d H:i:s')
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    // دریافت IP کلاینت
    $clientIP = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? null;
    
    // بروزرسانی وضعیت آنلاین دستگاه
    $deviceModel->updateDeviceStatus($deviceSerial, 'online', $clientIP);
    
    // دریافت وضعیت فعلی دستگاه
    $deviceStatus = $deviceModel->getDeviceStatus($deviceSerial);
    
    // محاسبه زمان heartbeat بعدی
    $nextHeartbeat = time() + $apiConfig['device_settings']['heartbeat_interval'];
    
    // آمادهسازی پاسخ
    $response = [
        'success' => true,
        'message' => 'سیگنال heartbeat دریافت شد',
        'data' => [
            'device_serial' => $deviceSerial,
            'device_name' => $device['device_name'],
            'status' => 'online',
            'server_time' => date('Y-m-d H:i:s'),
            'last_seen' => $deviceStatus['last_seen'],
            'next_heartbeat_in' => $apiConfig['device_settings']['heartbeat_interval'],
            'next_heartbeat_time' => date('Y-m-d H:i:s', $nextHeartbeat)
        ],
        'settings' => [
            'heartbeat_interval' => $apiConfig['device_settings']['heartbeat_interval'],
            'data_retention_days' => $apiConfig['device_settings']['data_retention_days']
        ],
        'timestamp' => date('Y-m-d H:i:s')
    ];
    
    // بررسی پیام‌های سیستمی برای دستگاه
    $systemMessages = [];
    
    // بررسی نیاز به تعمیرات
    if ($device['status'] === 'maintenance') {
        $systemMessages[] = [
            'type' => 'maintenance',
            'message' => 'دستگاه در حالت تعمیرات قرار دارد'
        ];
    }
    
    // بررسی انقضای گارانتی
    if ($device['warranty_expires'] && strtotime($device['warranty_expires']) < strtotime('+30 days')) {
        $systemMessages[] = [
            'type' => 'warning',
            'message' => 'گارانتی دستگاه به پایان نزدیک است'
        ];
    }
    
    if (!empty($systemMessages)) {
        $response['system_messages'] = $systemMessages;
    }
    
    // لاگ کردن heartbeat موفق
    error_log("Heartbeat received from device: {$deviceSerial} from IP: {$clientIP}");
    
    http_response_code(200);
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    // لاگ کردن خطا
    error_log("API Error in heartbeat.php: " . $e->getMessage());
    
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'خطای داخلی سرور: ' . $e->getMessage(),
        'timestamp' => date('Y-m-d H:i:s')
    ], JSON_UNESCAPED_UNICODE);
}