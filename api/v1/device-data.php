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
require_once '../../models/DeviceLog.php';
require_once '../../models/ErrorHistory.php';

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
    
    // اعتبارسنجی داده‌های اجباری
    $requiredFields = ['device_serial', 'pump_runtime', 'set_pressure'];
    $missingFields = [];
    
    foreach ($requiredFields as $field) {
        if (!isset($inputData[$field]) || $inputData[$field] === '') {
            $missingFields[] = $field;
        }
    }
    
    if (!empty($missingFields)) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'فیلدهای اجباری موجود نیست',
            'missing_fields' => $missingFields,
            'timestamp' => date('Y-m-d H:i:s')
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    // اعتبارسنجی انواع داده
    if (!is_numeric($inputData['pump_runtime']) || $inputData['pump_runtime'] < 0) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'کارکرد پمپ باید عدد مثبت باشد',
            'timestamp' => date('Y-m-d H:i:s')
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    if (!is_numeric($inputData['set_pressure']) || $inputData['set_pressure'] <= 0) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'فشار تنظیم شده باید عدد مثبت باشد',
            'timestamp' => date('Y-m-d H:i:s')
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    // ایجاد نمونه‌های مدل
    $deviceModel = new Device();
    $deviceLogModel = new DeviceLog();
    $errorHistoryModel = new ErrorHistory();
    $apiResponse = new ApiResponse();
    
    $deviceSerial = $inputData['device_serial'];
    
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
    
    // شروع تراکنش
    $db = Database::getInstance();
    $db->beginTransaction();
    
    try {
        // ایجاد رکورد لاگ
        $logData = [
            'pump_runtime' => (int)$inputData['pump_runtime'],
            'device_location' => $inputData['device_location'] ?? $device['location'],
            'set_pressure' => (float)$inputData['set_pressure'],
            'total_errors' => (int)($inputData['total_errors'] ?? 0)
        ];
        
        $logId = $deviceLogModel->createLog($deviceSerial, $logData);
        
        if (!$logId) {
            throw new Exception('خطا در ایجاد لاگ دستگاه');
        }
        
        // پردازش تاریخچه خطاها
        $errorIds = [];
        if (isset($inputData['error_history']) && is_array($inputData['error_history'])) {
            
            // اعتبارسنجی هر خطا
            foreach ($inputData['error_history'] as $error) {
                $requiredErrorFields = ['error_type', 'set_pressure', 'device_pressure', 'error_date', 'error_time'];
                
                foreach ($requiredErrorFields as $field) {
                    if (!isset($error[$field]) || $error[$field] === '') {
                        throw new Exception("فیلد {$field} در تاریخچه خطا اجباری است");
                    }
                }
                
                // اعتبارسنجی فرمت تاریخ
                if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $error['error_date'])) {
                    throw new Exception('فرمت تاریخ خطا نامعتبر است (YYYY-MM-DD)');
                }
                
                // اعتبارسنجی فرمت زمان
                if (!preg_match('/^\d{2}:\d{2}:\d{2}$/', $error['error_time'])) {
                    throw new Exception('فرمت زمان خطا نامعتبر است (HH:MM:SS)');
                }
            }
            
            // ایجاد رکوردهای خطا
            $errorIds = $errorHistoryModel->createErrors($logId, $deviceSerial, $inputData['error_history']);
        }
        
        // بروزرسانی وضعیت آنلاین دستگاه
        $clientIP = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? null;
        $deviceModel->updateDeviceStatus($deviceSerial, 'online', $clientIP);
        
        // تأیید تراکنش
        $db->commit();
        
        // آمادهسازی پاسخ موفقیت‌آمیز
        $response = [
            'success' => true,
            'message' => 'داده‌های دستگاه با موفقیت دریافت و ذخیره شد',
            'data' => [
                'device_serial' => $deviceSerial,
                'log_id' => $logId,
                'errors_count' => count($errorIds),
                'error_ids' => $errorIds,
                'received_at' => date('Y-m-d H:i:s'),
                'next_heartbeat' => date('Y-m-d H:i:s', time() + $apiConfig['device_settings']['heartbeat_interval'])
            ],
            'timestamp' => date('Y-m-d H:i:s')
        ];
        
        // لاگ کردن درخواست موفق
        error_log("Device data received: Serial={$deviceSerial}, LogID={$logId}, Errors=" . count($errorIds));
        
        http_response_code(201);
        echo json_encode($response, JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        // بازگردانی تراکنش در صورت خطا
        $db->rollback();
        throw $e;
    }
    
} catch (Exception $e) {
    // لاگ کردن خطا
    error_log("API Error in device-data.php: " . $e->getMessage());
    
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'خطای داخلی سرور: ' . $e->getMessage(),
        'timestamp' => date('Y-m-d H:i:s')
    ], JSON_UNESCAPED_UNICODE);
}