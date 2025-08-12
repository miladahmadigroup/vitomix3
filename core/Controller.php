<?php

/**
 * Base Controller Class - کلاس پایه برای همه کنترلرها
 * سیستم مدیریت کیان ورنا
 */
class Controller
{
    protected $db;
    protected $config;
    protected $request;
    protected $session;
    
    public function __construct()
    {
        $this->initializeController();
    }
    
    /**
     * مقداردهی اولیه کنترلر
     */
    private function initializeController()
    {
        // بارگذاری پیکربندی
        if (file_exists('config/config.php')) {
            $this->config = require_once 'config/config.php';
        }
        
        // اتصال به پایگاه داده
        try {
            $this->db = Database::getInstance();
        } catch (Exception $e) {
            error_log("Database connection error: " . $e->getMessage());
        }
        
        // شروع session در صورت عدم وجود
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // مقداردهی request
        $this->request = new stdClass();
        $this->request->method = $_SERVER['REQUEST_METHOD'];
        $this->request->uri = $_SERVER['REQUEST_URI'];
        $this->request->ip = $this->getClientIP();
        
        // مقداردهی session helper
        $this->session = new stdClass();
        $this->session->data = &$_SESSION;
    }
    
    /**
     * نمایش view
     */
    protected function view($view, $data = [])
    {
        // استخراج متغیرها برای استفاده در view
        extract($data);
        
        $viewFile = "views/{$view}.php";
        
        if (!file_exists($viewFile)) {
            throw new Exception("فایل view یافت نشد: {$viewFile}");
        }
        
        // شروع output buffering
        ob_start();
        
        try {
            require $viewFile;
        } catch (Exception $e) {
            // پاک کردن buffer در صورت خطا
            ob_end_clean();
            throw $e;
        }
        
        // دریافت محتوا و پاک کردن buffer
        $content = ob_get_contents();
        ob_end_clean();
        
        echo $content;
    }
    
    /**
     * هدایت به مسیر دیگر
     */
    protected function redirect($url, $statusCode = 302)
    {
        // اگر URL مطلق است، مستقیماً هدایت کن
        if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://')) {
            http_response_code($statusCode);
            header("Location: {$url}");
            exit;
        }
        
        // تشخیص base path از SCRIPT_NAME
        $basePath = dirname($_SERVER['SCRIPT_NAME']);
        if ($basePath === '/' || $basePath === '\\') {
            $basePath = '';
        }
        
        // ساخت URL کامل
        $fullUrl = $basePath . '/' . ltrim($url, '/');
        $fullUrl = str_replace('//', '/', $fullUrl);
        
        http_response_code($statusCode);
        header("Location: {$fullUrl}");
        exit;
    }
    
    /**
     * ارسال پاسخ JSON
     */
    protected function json($data, $statusCode = 200, $headers = [])
    {
        http_response_code($statusCode);
        
        // تنظیم هدرهای پیش‌فرض
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-cache, must-revalidate');
        
        // تنظیم هدرهای اضافی
        foreach ($headers as $key => $value) {
            header("{$key}: {$value}");
        }
        
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }
    
    /**
     * اعتبارسنجی ورودی‌ها
     */
    protected function validateInput($data, $rules)
    {
        $errors = [];
        
        foreach ($rules as $field => $rule) {
            $value = isset($data[$field]) ? trim($data[$field]) : '';
            $ruleArray = explode('|', $rule);
            
            foreach ($ruleArray as $singleRule) {
                $error = $this->validateSingleRule($field, $value, $singleRule, $data);
                if ($error) {
                    $errors[$field] = $error;
                    break; // در صورت یافتن اولین خطا، بقیه را نبینیم
                }
            }
        }
        
        return $errors;
    }
    
    /**
     * اعتبارسنجی یک قانون
     */
    private function validateSingleRule($field, $value, $rule, $allData)
    {
        $fieldName = $this->getFieldDisplayName($field);
        
        // بررسی اجباری بودن
        if ($rule === 'required' && empty($value)) {
            return "فیلد {$fieldName} اجباری است";
        }
        
        // اگر فیلد خالی است و اجباری نیست، قوانین دیگر را نبین
        if (empty($value) && $rule !== 'required') {
            return null;
        }
        
        // بررسی طول حداقل
        if (preg_match('/^min:(\d+)$/', $rule, $matches)) {
            $minLength = (int)$matches[1];
            if (strlen($value) < $minLength) {
                return "فیلد {$fieldName} باید حداقل {$minLength} کاراکتر باشد";
            }
        }
        
        // بررسی طول حداکثر
        if (preg_match('/^max:(\d+)$/', $rule, $matches)) {
            $maxLength = (int)$matches[1];
            if (strlen($value) > $maxLength) {
                return "فیلد {$fieldName} باید حداکثر {$maxLength} کاراکتر باشد";
            }
        }
        
        // بررسی ایمیل
        if ($rule === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            return "فرمت {$fieldName} نامعتبر است";
        }
        
        // بررسی عدد
        if ($rule === 'numeric' && !is_numeric($value)) {
            return "فیلد {$fieldName} باید عدد باشد";
        }
        
        // بررسی عدد صحیح
        if ($rule === 'integer' && !ctype_digit($value)) {
            return "فیلد {$fieldName} باید عدد صحیح باشد";
        }
        
        // بررسی URL
        if ($rule === 'url' && !filter_var($value, FILTER_VALIDATE_URL)) {
            return "فرمت {$fieldName} باید URL معتبر باشد";
        }
        
        // بررسی تاریخ
        if ($rule === 'date') {
            $date = DateTime::createFromFormat('Y-m-d', $value);
            if (!$date || $date->format('Y-m-d') !== $value) {
                return "فرمت {$fieldName} باید تاریخ معتبر باشد (Y-m-d)";
            }
        }
        
        // بررسی تطابق با فیلد دیگر
        if (preg_match('/^confirmed:(.+)$/', $rule, $matches)) {
            $confirmField = $matches[1];
            if ($value !== ($allData[$confirmField] ?? '')) {
                return "فیلد {$fieldName} با تکرار آن مطابقت ندارد";
            }
        }
        
        // بررسی انتخاب از مجموعه‌ای از مقادیر
        if (preg_match('/^in:(.+)$/', $rule, $matches)) {
            $allowedValues = explode(',', $matches[1]);
            if (!in_array($value, $allowedValues)) {
                return "مقدار انتخاب شده برای {$fieldName} نامعتبر است";
            }
        }
        
        return null;
    }
    
    /**
     * تبدیل نام فیلد به نام قابل نمایش
     */
    private function getFieldDisplayName($field)
    {
        $displayNames = [
            'username' => 'نام کاربری',
            'password' => 'رمز عبور',
            'email' => 'ایمیل',
            'phone' => 'شماره تلفن',
            'full_name' => 'نام کامل',
            'device_serial' => 'سریال دستگاه',
            'device_name' => 'نام دستگاه',
            'location' => 'مکان',
            'customer_name' => 'نام مشتری',
            'customer_phone' => 'تلفن مشتری',
        ];
        
        return $displayNames[$field] ?? $field;
    }
    
    /**
     * پاکسازی ورودی‌ها
     */
    protected function sanitizeInput($data)
    {
        if (is_array($data)) {
            return array_map([$this, 'sanitizeInput'], $data);
        }
        
        // حذف فضاهای اضافی
        $data = trim($data);
        
        // تبدیل کاراکترهای خاص به HTML entities
        $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
        
        return $data;
    }
    
    /**
     * دریافت ورودی درخواست
     */
    protected function getInput($key = null, $default = null)
    {
        // اولویت با JSON payload
        $jsonInput = $this->getJsonInput();
        
        if ($jsonInput) {
            if ($key === null) {
                return $jsonInput;
            }
            return $jsonInput[$key] ?? $default;
        }
        
        // استفاده از $_POST و $_GET
        $input = array_merge($_GET, $_POST);
        
        if ($key === null) {
            return $input;
        }
        
        return $input[$key] ?? $default;
    }
    
    /**
     * دریافت ورودی JSON
     */
    private function getJsonInput()
    {
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
        
        if (strpos($contentType, 'application/json') !== false) {
            $jsonString = file_get_contents('php://input');
            return json_decode($jsonString, true);
        }
        
        return null;
    }
    
    /**
     * بررسی متد درخواست
     */
    protected function isPost()
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }
    
    protected function isGet()
    {
        return $_SERVER['REQUEST_METHOD'] === 'GET';
    }
    
    protected function isPut()
    {
        return $_SERVER['REQUEST_METHOD'] === 'PUT';
    }
    
    protected function isDelete()
    {
        return $_SERVER['REQUEST_METHOD'] === 'DELETE';
    }
    
    protected function isPatch()
    {
        return $_SERVER['REQUEST_METHOD'] === 'PATCH';
    }
    
    protected function isAjax()
    {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
    
    /**
     * مدیریت پیام‌های flash
     */
    protected function setFlashMessage($type, $message)
    {
        $_SESSION['flash_message'] = [
            'type' => $type,
            'message' => $message,
            'timestamp' => time()
        ];
    }
    
    protected function getFlashMessage()
    {
        if (isset($_SESSION['flash_message'])) {
            $message = $_SESSION['flash_message'];
            unset($_SESSION['flash_message']);
            return $message;
        }
        
        return null;
    }
    
    protected function hasFlashMessage()
    {
        return isset($_SESSION['flash_message']);
    }
    
    /**
     * مدیریت احراز هویت
     */
    protected function requireAuth()
    {
        if (!$this->isAuthenticated()) {
            $this->setFlashMessage('error', 'برای دسترسی به این بخش باید وارد سیستم شوید');
            $this->redirect('/auth/login');
        }
    }
    
    protected function requirePermission($permission)
    {
        $this->requireAuth();
        
        if (!$this->hasPermission($permission)) {
            $this->setFlashMessage('error', 'شما دسترسی لازم برای این عملیات را ندارید');
            $this->redirect('/dashboard');
        }
    }
    
    protected function requireAdmin()
    {
        $this->requireAuth();
        
        if (!$this->isAdmin()) {
            $this->setFlashMessage('error', 'دسترسی محدود - فقط برای مدیران');
            $this->redirect('/dashboard');
        }
    }
    
    protected function isAuthenticated()
    {
        return isset($_SESSION['user_id']) && isset($_SESSION['user_data']);
    }
    
    protected function isAdmin()
    {
        return $this->isAuthenticated() && $_SESSION['user_data']['role'] === 'admin';
    }
    
    protected function isTechnician()
    {
        return $this->isAuthenticated() && $_SESSION['user_data']['role'] === 'technician';
    }
    
    protected function hasPermission($permission)
    {
        if (!$this->isAuthenticated()) {
            return false;
        }
        
        $userRole = $_SESSION['user_data']['role'];
        
        $permissions = [
            'admin' => [
                'view_dashboard',
                'manage_devices', 
                'manage_users',
                'view_reports',
                'system_settings',
                'api_access',
                'delete_devices',
                'export_data'
            ],
            'technician' => [
                'view_dashboard',
                'view_devices',
                'update_device_status', 
                'view_reports',
                'manage_devices'
            ],
            'user' => [
                'view_dashboard',
                'view_devices'
            ]
        ];
        
        return in_array($permission, $permissions[$userRole] ?? []);
    }
    
    protected function getCurrentUser()
    {
        return $_SESSION['user_data'] ?? null;
    }
    
    protected function getCurrentUserId()
    {
        return $_SESSION['user_id'] ?? null;
    }
    
    /**
     * مدیریت صفحه‌بندی
     */
    protected function paginate($data, $page = 1, $perPage = 20)
    {
        $total = is_array($data) ? count($data) : $data;
        $lastPage = ceil($total / $perPage);
        $offset = ($page - 1) * $perPage;
        
        $result = [
            'current_page' => (int)$page,
            'per_page' => (int)$perPage,
            'total' => (int)$total,
            'last_page' => (int)$lastPage,
            'from' => $total > 0 ? $offset + 1 : 0,
            'to' => min($offset + $perPage, $total),
            'has_next' => $page < $lastPage,
            'has_prev' => $page > 1
        ];
        
        if (is_array($data)) {
            $result['data'] = array_slice($data, $offset, $perPage);
        }
        
        return $result;
    }
    
    /**
     * مدیریت فایل‌ها
     */
    protected function uploadFile($fileInput, $destination = 'uploads/', $allowedTypes = [])
    {
        if (!isset($_FILES[$fileInput]) || $_FILES[$fileInput]['error'] !== UPLOAD_ERR_OK) {
            throw new Exception('فایل آپلود نشده یا خطا در آپلود');
        }
        
        $file = $_FILES[$fileInput];
        $fileName = $file['name'];
        $fileTmpName = $file['tmp_name'];
        $fileSize = $file['size'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        
        // بررسی نوع فایل
        if (!empty($allowedTypes) && !in_array($fileExtension, $allowedTypes)) {
            throw new Exception('نوع فایل مجاز نیست');
        }
        
        // بررسی حجم فایل
        $maxSize = $this->config['max_file_size'] ?? 5242880; // 5MB
        if ($fileSize > $maxSize) {
            throw new Exception('حجم فایل بیش از حد مجاز است');
        }
        
        // ایجاد نام فایل یکتا
        $newFileName = uniqid() . '_' . time() . '.' . $fileExtension;
        $fullPath = $destination . $newFileName;
        
        // ایجاد پوشه در صورت عدم وجود
        if (!is_dir($destination)) {
            mkdir($destination, 0755, true);
        }
        
        // انتقال فایل
        if (!move_uploaded_file($fileTmpName, $fullPath)) {
            throw new Exception('خطا در ذخیره فایل');
        }
        
        return [
            'original_name' => $fileName,
            'saved_name' => $newFileName,
            'path' => $fullPath,
            'size' => $fileSize,
            'extension' => $fileExtension
        ];
    }
    
    /**
     * تولید CSRF Token
     */
    protected function generateCsrfToken()
    {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        
        return $_SESSION['csrf_token'];
    }
    
    /**
     * بررسی CSRF Token
     */
    protected function validateCsrfToken($token)
    {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }
    
    /**
     * دریافت IP کلاینت
     */
    private function getClientIP()
    {
        $ipKeys = ['HTTP_X_FORWARDED_FOR', 'HTTP_X_REAL_IP', 'HTTP_CLIENT_IP', 'REMOTE_ADDR'];
        
        foreach ($ipKeys as $key) {
            if (!empty($_SERVER[$key])) {
                $ip = $_SERVER[$key];
                // در صورت وجود چندین IP، اولی را برگردان
                if (strpos($ip, ',') !== false) {
                    $ip = trim(explode(',', $ip)[0]);
                }
                return $ip;
            }
        }
        
        return '0.0.0.0';
    }
    
    /**
     * لاگ کردن عملیات
     */
    protected function logActivity($action, $details = [])
    {
        $logData = [
            'user_id' => $this->getCurrentUserId(),
            'action' => $action,
            'details' => json_encode($details, JSON_UNESCAPED_UNICODE),
            'ip_address' => $this->request->ip,
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        try {
            if ($this->db) {
                $this->db->insert('activity_logs', $logData);
            }
        } catch (Exception $e) {
            error_log("Failed to log activity: " . $e->getMessage());
        }
    }
    
    /**
     * تولید پاسخ API استاندارد
     */
    protected function apiResponse($success = true, $message = '', $data = [], $statusCode = 200)
    {
        $response = [
            'success' => $success,
            'message' => $message,
            'timestamp' => date('Y-m-d H:i:s')
        ];
        
        if (!empty($data)) {
            $response['data'] = $data;
        }
        
        $this->json($response, $statusCode);
    }
    
    protected function apiSuccess($message = 'عملیات با موفقیت انجام شد', $data = [])
    {
        $this->apiResponse(true, $message, $data, 200);
    }
    
    protected function apiError($message = 'خطا در انجام عملیات', $statusCode = 400, $errors = [])
    {
        $data = [];
        if (!empty($errors)) {
            $data['errors'] = $errors;
        }
        
        $this->apiResponse(false, $message, $data, $statusCode);
    }
    
    /**
     * تنظیم Cache Headers
     */
    protected function setCacheHeaders($maxAge = 3600)
    {
        header("Cache-Control: public, max-age={$maxAge}");
        header("Expires: " . gmdate('D, d M Y H:i:s', time() + $maxAge) . ' GMT');
        header("Last-Modified: " . gmdate('D, d M Y H:i:s', time()) . ' GMT');
    }
    
    protected function setNoCacheHeaders()
    {
        header("Cache-Control: no-cache, no-store, must-revalidate");
        header("Pragma: no-cache");
        header("Expires: 0");
    }
    
    /**
     * رندر کردن محتوا بدون layout
     */
    protected function renderPartial($view, $data = [])
    {
        extract($data);
        
        $viewFile = "views/{$view}.php";
        
        if (!file_exists($viewFile)) {
            throw new Exception("فایل view یافت نشد: {$viewFile}");
        }
        
        ob_start();
        require $viewFile;
        $content = ob_get_contents();
        ob_end_clean();
        
        return $content;
    }
    
    /**
     * تبدیل آرایه به CSV
     */
    protected function arrayToCsv($data, $headers = [])
    {
        if (empty($data)) {
            return '';
        }
        
        $output = fopen('php://temp', 'r+');
        
        // اضافه کردن هدرها
        if (!empty($headers)) {
            fputcsv($output, $headers);
        } elseif (is_array($data[0])) {
            fputcsv($output, array_keys($data[0]));
        }
        
        // اضافه کردن داده‌ها
        foreach ($data as $row) {
            fputcsv($output, $row);
        }
        
        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);
        
        return $csv;
    }
    
    /**
     * دانلود فایل
     */
    protected function downloadFile($filePath, $fileName = null, $contentType = 'application/octet-stream')
    {
        if (!file_exists($filePath)) {
            throw new Exception('فایل یافت نشد');
        }
        
        $fileName = $fileName ?: basename($filePath);
        
        header("Content-Type: {$contentType}");
        header("Content-Disposition: attachment; filename=\"{$fileName}\"");
        header("Content-Length: " . filesize($filePath));
        header("Cache-Control: private");
        
        readfile($filePath);
        exit;
    }
    
    /**
     * تبدیل تاریخ شمسی به میلادی
     */
    protected function jalaliToGregorian($jalaliDate)
    {
        // این تابع در صورت نیاز پیاده‌سازی خواهد شد
        return $jalaliDate;
    }
    
    /**
     * تبدیل تاریخ میلادی به شمسی
     */
    protected function gregorianToJalali($gregorianDate)
    {
        // این تابع در صورت نیاز پیاده‌سازی خواهد شد
        return $gregorianDate;
    }
    
    /**
     * تولید URL با base path
     */
    protected function url($path = '')
    {
        $basePath = dirname($_SERVER['SCRIPT_NAME']);
        if ($basePath === '/' || $basePath === '\\') {
            $basePath = '';
        }
        
        $url = $basePath . '/' . ltrim($path, '/');
        return str_replace('//', '/', $url);
    }
    
    /**
     * دریافت base path پروژه
     */
    /**
     * Destructor - تمیزکاری نهایی
     */
    public function __destruct()
    {
        // هیچ عملیات خاصی در حال حاضر
    }
}