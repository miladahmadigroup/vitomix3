<?php

class Auth
{
    private $db;
    private $config;
    
    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->config = require_once 'config/config.php';
        
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
    
    public function login($username, $password)
    {
        $user = $this->db->fetch(
            "SELECT * FROM users WHERE username = :username AND status = 'active'",
            ['username' => $username]
        );
        
        if ($user && password_verify($password, $user['password'])) {
            $this->setUserSession($user);
            $this->updateLastLogin($user['id']);
            return true;
        }
        
        return false;
    }
    
    public function logout()
    {
        session_unset();
        session_destroy();
        return true;
    }
    
    public function check()
    {
        return isset($_SESSION['user_id']) && isset($_SESSION['user_data']);
    }
    
    public function user()
    {
        if ($this->check()) {
            return $_SESSION['user_data'];
        }
        
        return null;
    }
    
    public function id()
    {
        if ($this->check()) {
            return $_SESSION['user_id'];
        }
        
        return null;
    }
    
    public function hasRole($role)
    {
        $user = $this->user();
        
        if (!$user) {
            return false;
        }
        
        return $user['role'] === $role;
    }
    
    public function isAdmin()
    {
        return $this->hasRole('admin');
    }
    
    public function isUser()
    {
        return $this->hasRole('user');
    }
    
    public function register($data)
    {
        if ($this->userExists($data['username'], $data['email'])) {
            return false;
        }
        
        $userData = [
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => password_hash($data['password'], PASSWORD_DEFAULT),
            'full_name' => $data['full_name'],
            'role' => $data['role'] ?? 'user',
            'status' => 'active',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        $userId = $this->db->insert('users', $userData);
        
        return $userId ? true : false;
    }
    
    public function changePassword($userId, $newPassword)
    {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        
        return $this->db->update(
            'users',
            ['password' => $hashedPassword, 'updated_at' => date('Y-m-d H:i:s')],
            'id = :id',
            ['id' => $userId]
        );
    }
    
    public function updateProfile($userId, $data)
    {
        $allowedFields = ['full_name', 'email', 'phone'];
        $updateData = [];
        
        foreach ($allowedFields as $field) {
            if (isset($data[$field])) {
                $updateData[$field] = $data[$field];
            }
        }
        
        if (!empty($updateData)) {
            $updateData['updated_at'] = date('Y-m-d H:i:s');
            
            return $this->db->update(
                'users',
                $updateData,
                'id = :id',
                ['id' => $userId]
            );
        }
        
        return false;
    }
    
    public function generateApiToken($userId)
    {
        $token = bin2hex(random_bytes(32));
        $hashedToken = hash('sha256', $token);
        
        $this->db->update(
            'users',
            [
                'api_token' => $hashedToken,
                'token_created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            'id = :id',
            ['id' => $userId]
        );
        
        return $token;
    }
    
    public function validateApiToken($token)
    {
        $hashedToken = hash('sha256', $token);
        
        $user = $this->db->fetch(
            "SELECT * FROM users WHERE api_token = :token AND status = 'active'",
            ['token' => $hashedToken]
        );
        
        return $user ?: false;
    }
    
    private function setUserSession($user)
    {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_data'] = [
            'id' => $user['id'],
            'username' => $user['username'],
            'email' => $user['email'],
            'full_name' => $user['full_name'],
            'role' => $user['role']
        ];
        
        $_SESSION['login_time'] = time();
    }
    
    private function updateLastLogin($userId)
    {
        $this->db->update(
            'users',
            [
                'last_login' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            'id = :id',
            ['id' => $userId]
        );
    }
    
    private function userExists($username, $email)
    {
        $result = $this->db->fetch(
            "SELECT id FROM users WHERE username = :username OR email = :email",
            ['username' => $username, 'email' => $email]
        );
        
        return $result ? true : false;
    }
    
    public function requireAuth()
    {
        if (!$this->check()) {
            header('Location: /auth/login');
            exit;
        }
    }
    
    public function requireAdmin()
    {
        $this->requireAuth();
        
        if (!$this->isAdmin()) {
            http_response_code(403);
            echo "دسترسی محدود - فقط برای مدیران";
            exit;
        }
    }
}