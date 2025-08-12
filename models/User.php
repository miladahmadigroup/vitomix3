<?php

require_once 'core/Model.php';

class User extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $fillable = [
        'username', 'email', 'password', 'full_name', 'phone', 
        'role', 'status', 'api_token', 'token_created_at'
    ];
    
    public function findByUsername($username)
    {
        return $this->first('username = :username', ['username' => $username]);
    }
    
    public function findByEmail($email)
    {
        return $this->first('email = :email', ['email' => $email]);
    }
    
    public function findByApiToken($token)
    {
        $hashedToken = hash('sha256', $token);
        return $this->first('api_token = :token AND status = :status', [
            'token' => $hashedToken,
            'status' => 'active'
        ]);
    }
    
    public function getActiveUsers()
    {
        return $this->where('status = :status', ['status' => 'active']);
    }
    
    public function getAdminUsers()
    {
        return $this->where('role = :role AND status = :status', [
            'role' => 'admin',
            'status' => 'active'
        ]);
    }
    
    public function createUser($data)
    {
        // بررسی وجود کاربر
        if ($this->userExists($data['username'], $data['email'])) {
            return false;
        }
        
        $userData = [
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => password_hash($data['password'], PASSWORD_DEFAULT),
            'full_name' => $data['full_name'],
            'phone' => $data['phone'] ?? null,
            'role' => $data['role'] ?? 'user',
            'status' => 'active'
        ];
        
        return $this->create($userData);
    }
    
    public function updateUser($id, $data)
    {
        $allowedFields = ['full_name', 'email', 'phone', 'role', 'status'];
        $updateData = [];
        
        foreach ($allowedFields as $field) {
            if (isset($data[$field])) {
                $updateData[$field] = $data[$field];
            }
        }
        
        if (isset($data['password']) && !empty($data['password'])) {
            $updateData['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        
        return $this->update($id, $updateData);
    }
    
    public function changePassword($id, $newPassword)
    {
        return $this->update($id, [
            'password' => password_hash($newPassword, PASSWORD_DEFAULT)
        ]);
    }
    
    public function generateApiToken($userId)
    {
        $token = bin2hex(random_bytes(32));
        $hashedToken = hash('sha256', $token);
        
        $this->update($userId, [
            'api_token' => $hashedToken,
            'token_created_at' => date('Y-m-d H:i:s')
        ]);
        
        return $token;
    }
    
    public function revokeApiToken($userId)
    {
        return $this->update($userId, [
            'api_token' => null,
            'token_created_at' => null
        ]);
    }
    
    public function updateLastLogin($userId, $ipAddress = null)
    {
        $data = ['last_login' => date('Y-m-d H:i:s')];
        
        if ($ipAddress) {
            $data['last_login_ip'] = $ipAddress;
        }
        
        return $this->update($userId, $data);
    }
    
    public function getUserActivity($userId, $days = 30)
    {
        $sql = "SELECT 
                    action,
                    table_name,
                    created_at,
                    ip_address
                FROM system_logs 
                WHERE user_id = :user_id 
                AND created_at >= DATE_SUB(NOW(), INTERVAL :days DAY)
                ORDER BY created_at DESC";
        
        return $this->db->fetchAll($sql, [
            'user_id' => $userId,
            'days' => $days
        ]);
    }
    
    public function getUserStats($userId)
    {
        // آمار فعالیت کاربر
        $activitySql = "SELECT 
                            COUNT(*) as total_actions,
                            COUNT(DISTINCT DATE(created_at)) as active_days,
                            MAX(created_at) as last_activity
                        FROM system_logs 
                        WHERE user_id = :user_id";
        
        $activity = $this->db->fetch($activitySql, ['user_id' => $userId]);
        
        // اطلاعات کاربر
        $user = $this->find($userId);
        
        return [
            'user_info' => $user,
            'activity' => $activity
        ];
    }
    
    public function searchUsers($query)
    {
        $searchTerm = "%{$query}%";
        $sql = "SELECT * FROM users 
                WHERE username LIKE :search 
                   OR full_name LIKE :search 
                   OR email LIKE :search
                ORDER BY created_at DESC";
        
        return $this->db->fetchAll($sql, ['search' => $searchTerm]);
    }
    
    public function getUsersByRole($role)
    {
        return $this->where('role = :role', ['role' => $role]);
    }
    
    public function getInactiveUsers($days = 30)
    {
        $sql = "SELECT * FROM users 
                WHERE last_login < DATE_SUB(NOW(), INTERVAL :days DAY)
                OR last_login IS NULL
                ORDER BY last_login ASC";
        
        return $this->db->fetchAll($sql, ['days' => $days]);
    }
    
    public function activateUser($userId)
    {
        return $this->update($userId, ['status' => 'active']);
    }
    
    public function deactivateUser($userId)
    {
        return $this->update($userId, ['status' => 'inactive']);
    }
    
    public function userExists($username, $email = null)
    {
        $sql = "SELECT COUNT(*) as count FROM users WHERE username = :username";
        $params = ['username' => $username];
        
        if ($email) {
            $sql .= " OR email = :email";
            $params['email'] = $email;
        }
        
        $result = $this->db->fetch($sql, $params);
        return $result['count'] > 0;
    }
    
    public function validatePassword($userId, $password)
    {
        $user = $this->find($userId);
        
        if (!$user) {
            return false;
        }
        
        return password_verify($password, $user['password']);
    }
    
    public function getUserPermissions($userId)
    {
        $user = $this->find($userId);
        
        if (!$user) {
            return [];
        }
        
        // تعریف مجوزها بر اساس نقش
        $permissions = [];
        
        switch ($user['role']) {
            case 'admin':
                $permissions = [
                    'view_dashboard',
                    'manage_devices',
                    'manage_users',
                    'view_reports',
                    'system_settings',
                    'api_access'
                ];
                break;
                
            case 'technician':
                $permissions = [
                    'view_dashboard',
                    'view_devices',
                    'update_device_status',
                    'view_reports'
                ];
                break;
                
            case 'user':
                $permissions = [
                    'view_dashboard',
                    'view_devices'
                ];
                break;
        }
        
        return $permissions;
    }
    
    public function hasPermission($userId, $permission)
    {
        $permissions = $this->getUserPermissions($userId);
        return in_array($permission, $permissions);
    }
    
    public function getSystemUsers()
    {
        $sql = "SELECT 
                    id,
                    username,
                    full_name,
                    email,
                    role,
                    status,
                    last_login,
                    created_at
                FROM users 
                ORDER BY created_at DESC";
        
        return $this->db->fetchAll($sql);
    }
    
    public function getDashboardStats()
    {
        $stats = [];
        
        // تعداد کل کاربران
        $stats['total_users'] = $this->count();
        
        // کاربران فعال
        $stats['active_users'] = $this->count('status = :status', ['status' => 'active']);
        
        // کاربران آنلاین (وارد شده در 24 ساعت گذشته)
        $onlineUsers = $this->count(
            'last_login > DATE_SUB(NOW(), INTERVAL 24 HOUR)', 
            []
        );
        $stats['online_users'] = $onlineUsers;
        
        // مدیران
        $stats['admin_users'] = $this->count(
            'role = :role AND status = :status', 
            ['role' => 'admin', 'status' => 'active']
        );
        
        return $stats;
    }
}