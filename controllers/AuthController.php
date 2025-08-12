<?php

require_once 'core/Controller.php';
require_once 'models/User.php';

class AuthController extends Controller
{
    private $userModel;
    
    public function __construct()
    {
        parent::__construct();
        $this->userModel = new User();
    }
    
    public function showLogin()
    {
        // اگر کاربر قبلاً وارد شده، به داشبورد هدایت شود
        if (isset($_SESSION['user_id'])) {
            $this->redirect('/dashboard');
            return;
        }
        
        $data = [
            'page_title' => 'ورود به سیستم'
        ];
        
        $this->view('auth/login', $data);
    }
    
    public function login()
    {
        if (!$this->isPost()) {
            $this->redirect('/auth/login');
            return;
        }
        
        $input = $this->sanitizeInput($this->getInput());
        
        $rules = [
            'username' => 'required|min:3',
            'password' => 'required|min:3'
        ];
        
        $errors = $this->validateInput($input, $rules);
        
        if (empty($errors)) {
            $username = $input['username'];
            $password = $input['password'];
            
            // پیدا کردن کاربر
            $user = $this->userModel->findByUsername($username);
            
            if ($user && $user['status'] === 'active' && password_verify($password, $user['password'])) {
                // ایجاد session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_data'] = [
                    'id' => $user['id'],
                    'username' => $user['username'],
                    'email' => $user['email'],
                    'full_name' => $user['full_name'],
                    'role' => $user['role']
                ];
                $_SESSION['login_time'] = time();
                
                // بروزرسانی آخرین ورود
                $this->userModel->updateLastLogin($user['id'], $_SERVER['REMOTE_ADDR'] ?? null);
                
                $this->setFlashMessage('success', 'خوش آمدید ' . $user['full_name']);
                $this->redirect('/dashboard');
            } else {
                $this->setFlashMessage('error', 'نام کاربری یا رمز عبور اشتباه است');
            }
        } else {
            $this->setFlashMessage('error', implode('<br>', $errors));
        }
        
        $data = [
            'page_title' => 'ورود به سیستم',
            'errors' => $errors,
            'old_input' => $input
        ];
        
        $this->view('auth/login', $data);
    }
    
    public function logout()
    {
        // حذف session
        session_unset();
        session_destroy();
        
        $this->setFlashMessage('success', 'با موفقیت خارج شدید');
        $this->redirect('/auth/login');
    }
    
    public function showRegister()
    {
        // فقط admin می‌تواند کاربر جدید ایجاد کند
        if (!isset($_SESSION['user_data']) || $_SESSION['user_data']['role'] !== 'admin') {
            $this->setFlashMessage('error', 'دسترسی محدود - فقط مدیر سیستم');
            $this->redirect('/auth/login');
            return;
        }
        
        $data = [
            'page_title' => 'ثبت کاربر جدید'
        ];
        
        $this->view('auth/register', $data);
    }
    
    public function register()
    {
        // فقط admin می‌تواند کاربر جدید ایجاد کند
        if (!isset($_SESSION['user_data']) || $_SESSION['user_data']['role'] !== 'admin') {
            $this->setFlashMessage('error', 'دسترسی محدود');
            $this->redirect('/auth/login');
            return;
        }
        
        if (!$this->isPost()) {
            $this->redirect('/auth/register');
            return;
        }
        
        $input = $this->sanitizeInput($this->getInput());
        
        $rules = [
            'username' => 'required|min:3|max:50',
            'email' => 'required|email',
            'password' => 'required|min:6',
            'confirm_password' => 'required',
            'full_name' => 'required|min:2|max:100',
            'role' => 'required'
        ];
        
        $errors = $this->validateInput($input, $rules);
        
        // بررسی تطابق رمز عبور
        if ($input['password'] !== $input['confirm_password']) {
            $errors['confirm_password'] = 'رمز عبور و تکرار آن باید یکسان باشند';
        }
        
        // بررسی تکراری نبودن نام کاربری و ایمیل
        if ($this->userModel->userExists($input['username'], $input['email'])) {
            $errors['username'] = 'نام کاربری یا ایمیل قبلاً استفاده شده است';
        }
        
        if (empty($errors)) {
            $userData = [
                'username' => $input['username'],
                'email' => $input['email'],
                'password' => $input['password'],
                'full_name' => $input['full_name'],
                'phone' => $input['phone'] ?? null,
                'role' => $input['role']
            ];
            
            if ($this->userModel->createUser($userData)) {
                $this->setFlashMessage('success', 'کاربر جدید با موفقیت ایجاد شد');
                $this->redirect('/users');
            } else {
                $this->setFlashMessage('error', 'خطا در ایجاد کاربر');
            }
        }
        
        $data = [
            'page_title' => 'ثبت کاربر جدید',
            'errors' => $errors,
            'old_input' => $input
        ];
        
        $this->view('auth/register', $data);
    }
    
    public function checkAuth()
    {
        return isset($_SESSION['user_id']) && isset($_SESSION['user_data']);
    }
    
    public function requireAuth()
    {
        if (!$this->checkAuth()) {
            $this->setFlashMessage('error', 'برای دسترسی به این بخش باید وارد سیستم شوید');
            $this->redirect('/auth/login');
            exit;
        }
    }
    
    public function requireAdmin()
    {
        $this->requireAuth();
        
        if ($_SESSION['user_data']['role'] !== 'admin') {
            $this->setFlashMessage('error', 'دسترسی محدود - فقط برای مدیران');
            $this->redirect('/dashboard');
            exit;
        }
    }
    
    public function hasPermission($permission)
    {
        if (!$this->checkAuth()) {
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
                'api_access'
            ],
            'technician' => [
                'view_dashboard',
                'view_devices',
                'update_device_status', 
                'view_reports'
            ],
            'user' => [
                'view_dashboard',
                'view_devices'
            ]
        ];
        
        return in_array($permission, $permissions[$userRole] ?? []);
    }
}