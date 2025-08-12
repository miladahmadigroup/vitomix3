<?php

class ApiResponse
{
    private $config;
    
    public function __construct()
    {
        $this->config = require_once 'config/api.php';
        header('Content-Type: application/json; charset=utf-8');
    }
    
    public function success($data = [], $message = 'عملیات با موفقیت انجام شد', $statusCode = 200)
    {
        $response = [
            'success' => true,
            'message' => $message,
            'data' => $data,
            'timestamp' => date('Y-m-d H:i:s')
        ];
        
        return $this->output($response, $statusCode);
    }
    
    public function error($message = 'خطا در انجام عملیات', $statusCode = 400, $errors = [])
    {
        $response = [
            'success' => false,
            'message' => $message,
            'errors' => $errors,
            'timestamp' => date('Y-m-d H:i:s')
        ];
        
        return $this->output($response, $statusCode);
    }
    
    public function notFound($message = 'اطلاعات مورد نظر یافت نشد')
    {
        return $this->error($message, 404);
    }
    
    public function unauthorized($message = 'عدم دسترسی - احراز هویت لازم است')
    {
        return $this->error($message, 401);
    }
    
    public function forbidden($message = 'دسترسی محدود')
    {
        return $this->error($message, 403);
    }
    
    public function serverError($message = 'خطای داخلی سرور')
    {
        return $this->error($message, 500);
    }
    
    public function created($data = [], $message = 'رکورد با موفقیت ایجاد شد')
    {
        return $this->success($data, $message, 201);
    }
    
    public function updated($data = [], $message = 'رکورد با موفقیت بروزرسانی شد')
    {
        return $this->success($data, $message);
    }
    
    public function deleted($message = 'رکورد با موفقیت حذف شد')
    {
        return $this->success([], $message);
    }
    
    public function validationError($errors, $message = 'داده‌های ارسالی نامعتبر است')
    {
        return $this->error($message, 422, $errors);
    }
    
    public function paginated($data, $pagination)
    {
        $response = [
            'success' => true,
            'message' => 'داده‌ها با موفقیت دریافت شد',
            'data' => $data,
            'pagination' => [
                'current_page' => $pagination['current_page'],
                'per_page' => $pagination['per_page'],
                'total' => $pagination['total'],
                'last_page' => $pagination['last_page'],
                'has_next' => $pagination['current_page'] < $pagination['last_page'],
                'has_prev' => $pagination['current_page'] > 1
            ],
            'timestamp' => date('Y-m-d H:i:s')
        ];
        
        return $this->output($response);
    }
    
    private function output($data, $statusCode = 200)
    {
        http_response_code($statusCode);
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }
    
    public static function deviceData($deviceSerial, $data)
    {
        $response = [
            'success' => true,
            'device_serial' => $deviceSerial,
            'message' => 'داده‌های دستگاه دریافت شد',
            'received_at' => date('Y-m-d H:i:s'),
            'data_summary' => [
                'pump_runtime' => $data['pump_runtime'] ?? 0,
                'set_pressure' => $data['set_pressure'] ?? 0,
                'total_errors' => $data['total_errors'] ?? 0,
                'error_count' => is_array($data['error_history'] ?? []) ? count($data['error_history']) : 0
            ]
        ];
        
        header('Content-Type: application/json; charset=utf-8');
        http_response_code(200);
        echo json_encode($response, JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    public static function heartbeat($deviceSerial, $status = 'online')
    {
        $response = [
            'success' => true,
            'device_serial' => $deviceSerial,
            'status' => $status,
            'server_time' => date('Y-m-d H:i:s'),
            'next_heartbeat' => date('Y-m-d H:i:s', time() + 300) // 5 دقیقه بعد
        ];
        
        header('Content-Type: application/json; charset=utf-8');
        http_response_code(200);
        echo json_encode($response, JSON_UNESCAPED_UNICODE);
        exit;
    }
}