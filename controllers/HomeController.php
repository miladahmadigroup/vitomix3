<?php

require_once 'core/Controller.php';
require_once 'models/Device.php';
require_once 'models/User.php';

class HomeController extends Controller
{
    private $deviceModel;
    private $userModel;
    
    public function __construct()
    {
        parent::__construct();
        $this->deviceModel = new Device();
        $this->userModel = new User();
    }
    
    public function index()
    {
        // صفحه اصلی - نمایش آمار کلی
        try {
            // دریافت آمار دستگاه‌ها
            $deviceStats = $this->deviceModel->getDashboardStats();
            
            // ارسال base path برای استفاده در view
            $data = [
                'page_title' => 'صفحه اصلی',
                'device_stats' => $deviceStats,
                'base_path' => $this->getBasePath()
            ];
            
            $this->view('pages/home', $data);
            
        } catch (Exception $e) {
            $this->setFlashMessage('error', 'خطا در بارگذاری صفحه اصلی: ' . $e->getMessage());
            $this->view('errors/500');
        }
    }
    
    public function dashboard()
    {
        // بررسی احراز هویت
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/auth/login');
            return;
        }
        
        try {
            // دریافت آمار داشبورد
            $deviceStats = $this->deviceModel->getDashboardStats();
            $userStats = $this->userModel->getDashboardStats();
            
            // دریافت دستگاه‌های آنلاین/آفلاین
            $devicesWithStatus = $this->deviceModel->getDevicesWithStatus();
            
            // دستگاه‌های آفلاین
            $offlineDevices = $this->deviceModel->getOfflineDevices(15);
            
            // دستگاه‌های نیازمند تعمیر
            $maintenanceDevices = $this->deviceModel->getDevicesNeedingMaintenance();
            
            $data = [
                'page_title' => 'داشبورد',
                'device_stats' => $deviceStats,
                'user_stats' => $userStats,
                'devices_with_status' => $devicesWithStatus,
                'offline_devices' => $offlineDevices,
                'maintenance_devices' => $maintenanceDevices,
                'current_user' => $_SESSION['user_data'] ?? null
            ];
            
            $this->view('dashboard/index', $data);
            
        } catch (Exception $e) {
            $this->setFlashMessage('error', 'خطا در بارگذاری داشبورد: ' . $e->getMessage());
            $this->view('errors/500');
        }
    }
    
    public function about()
    {
        $data = [
            'page_title' => 'درباره سیستم',
            'company_info' => $this->config['company']
        ];
        
        $this->view('pages/about', $data);
    }
    
    public function contact()
    {
        $data = [
            'page_title' => 'تماس با ما',
            'company_info' => $this->config['company']
        ];
        
        if ($this->isPost()) {
            $input = $this->sanitizeInput($this->getInput());
            
            $rules = [
                'name' => 'required|min:2|max:100',
                'email' => 'required|email',
                'message' => 'required|min:10'
            ];
            
            $errors = $this->validateInput($input, $rules);
            
            if (empty($errors)) {
                // در اینجا می‌توان ایمیل ارسال کرد یا پیام را در پایگاه داده ذخیره کرد
                $this->setFlashMessage('success', 'پیام شما با موفقیت ارسال شد');
                $this->redirect('/contact');
            } else {
                $data['errors'] = $errors;
                $data['old_input'] = $input;
            }
        }
        
        $this->view('pages/contact', $data);
    }
    
    public function search()
    {
        if (!$this->isPost()) {
            $this->redirect('/dashboard');
            return;
        }
        
        $query = $this->getInput('query');
        
        if (empty($query)) {
            $this->setFlashMessage('error', 'لطفاً عبارت جستجو را وارد کنید');
            $this->redirect('/dashboard');
            return;
        }
        
        try {
            // جستجو در دستگاه‌ها
            $devices = $this->deviceModel->search($query);
            
            $data = [
                'page_title' => 'نتایج جستجو',
                'query' => $query,
                'devices' => $devices,
                'total_results' => count($devices)
            ];
            
            $this->view('pages/search_results', $data);
            
        } catch (Exception $e) {
            $this->setFlashMessage('error', 'خطا در جستجو: ' . $e->getMessage());
            $this->redirect('/dashboard');
        }
    }
    
    public function notifications()
    {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/auth/login');
            return;
        }
        
        try {
            // دریافت اعلان‌ها
            $notifications = $this->getSystemNotifications();
            
            $data = [
                'page_title' => 'اعلان‌ها',
                'notifications' => $notifications
            ];
            
            $this->view('pages/notifications', $data);
            
        } catch (Exception $e) {
            $this->setFlashMessage('error', 'خطا در دریافت اعلان‌ها: ' . $e->getMessage());
            $this->redirect('/dashboard');
        }
    }
    
    public function profile()
    {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/auth/login');
            return;
        }
        
        try {
            $userId = $_SESSION['user_id'];
            $user = $this->userModel->find($userId);
            
            if (!$user) {
                $this->setFlashMessage('error', 'کاربر یافت نشد');
                $this->redirect('/dashboard');
                return;
            }
            
            if ($this->isPost()) {
                $input = $this->sanitizeInput($this->getInput());
                
                $rules = [
                    'full_name' => 'required|min:2|max:100',
                    'email' => 'required|email',
                    'phone' => 'max:20'
                ];
                
                $errors = $this->validateInput($input, $rules);
                
                if (empty($errors)) {
                    $updateData = [
                        'full_name' => $input['full_name'],
                        'email' => $input['email'],
                        'phone' => $input['phone'] ?? null
                    ];
                    
                    if ($this->userModel->updateUser($userId, $updateData)) {
                        // بروزرسانی اطلاعات session
                        $_SESSION['user_data']['full_name'] = $input['full_name'];
                        $_SESSION['user_data']['email'] = $input['email'];
                        
                        $this->setFlashMessage('success', 'پروفایل با موفقیت بروزرسانی شد');
                        $this->redirect('/profile');
                    } else {
                        $this->setFlashMessage('error', 'خطا در بروزرسانی پروفایل');
                    }
                } else {
                    $data['errors'] = $errors;
                    $data['old_input'] = $input;
                }
            }
            
            $data['page_title'] = 'پروفایل کاربری';
            $data['user'] = $user;
            
            $this->view('pages/profile', $data);
            
        } catch (Exception $e) {
            $this->setFlashMessage('error', 'خطا در بارگذاری پروفایل: ' . $e->getMessage());
            $this->redirect('/dashboard');
        }
    }
    
    public function changePassword()
    {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/auth/login');
            return;
        }
        
        if (!$this->isPost()) {
            $this->redirect('/profile');
            return;
        }
        
        try {
            $userId = $_SESSION['user_id'];
            $input = $this->sanitizeInput($this->getInput());
            
            $rules = [
                'current_password' => 'required',
                'new_password' => 'required|min:6',
                'confirm_password' => 'required'
            ];
            
            $errors = $this->validateInput($input, $rules);
            
            // بررسی تطابق رمز عبور جدید
            if ($input['new_password'] !== $input['confirm_password']) {
                $errors['confirm_password'] = 'رمز عبور جدید و تکرار آن باید یکسان باشند';
            }
            
            // بررسی رمز عبور فعلی
            if (!$this->userModel->validatePassword($userId, $input['current_password'])) {
                $errors['current_password'] = 'رمز عبور فعلی نادرست است';
            }
            
            if (empty($errors)) {
                if ($this->userModel->changePassword($userId, $input['new_password'])) {
                    $this->setFlashMessage('success', 'رمز عبور با موفقیت تغییر کرد');
                } else {
                    $this->setFlashMessage('error', 'خطا در تغییر رمز عبور');
                }
            } else {
                $this->setFlashMessage('error', implode('<br>', $errors));
            }
            
            $this->redirect('/profile');
            
        } catch (Exception $e) {
            $this->setFlashMessage('error', 'خطا در تغییر رمز عبور: ' . $e->getMessage());
            $this->redirect('/profile');
        }
    }
    
    public function test()
    {
        // صفحه تست سیستم
        $data = [
            'page_title' => 'تست سیستم',
            'php_version' => PHP_VERSION,
            'current_path' => $_SERVER['REQUEST_URI'],
            'session_status' => session_status() === PHP_SESSION_ACTIVE ? 'فعال' : 'غیرفعال',
            'current_user' => $_SESSION['user_data'] ?? null
        ];
        
        $this->view('pages/test', $data);
    }
    
    private function getSystemNotifications()
    {
        $notifications = [];
        
        // دستگاه‌های آفلاین
        $offlineDevices = $this->deviceModel->getOfflineDevices(30);
        foreach ($offlineDevices as $device) {
            $notifications[] = [
                'type' => 'warning',
                'title' => 'دستگاه آفلاین',
                'message' => "دستگاه {$device['device_name']} ({$device['device_serial']}) آفلاین است",
                'time' => $device['last_seen'] ?? 'نامشخص'
            ];
        }
        
        // دستگاه‌های نیازمند تعمیر
        $maintenanceDevices = $this->deviceModel->getDevicesNeedingMaintenance();
        foreach ($maintenanceDevices as $device) {
            $notifications[] = [
                'type' => 'info',
                'title' => 'نیاز به تعمیر',
                'message' => "دستگاه {$device['device_name']} نیاز به تعمیر و نگهداری دارد",
                'time' => $device['last_maintenance'] ?? 'هرگز'
            ];
        }
        
        return $notifications;
    }
}