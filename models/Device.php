<?php

require_once 'core/Model.php';

class Device extends Model
{
    protected $table = 'devices';
    protected $primaryKey = 'id';
    protected $fillable = [
        'device_serial', 'device_name', 'model', 'location', 
        'status', 'rent_type', 'customer_name', 'customer_phone',
        'installation_date', 'last_maintenance', 'warranty_expires', 'notes'
    ];
    
    public function getBySerial($serial)
    {
        return $this->first('device_serial = :serial', ['serial' => $serial]);
    }
    
    public function getActiveDevices()
    {
        return $this->where('status = :status', ['status' => 'active']);
    }
    
    public function getRentDevices()
    {
        return $this->where('rent_type = :type', ['type' => 'rent']);
    }
    
    public function getSaleDevices()
    {
        return $this->where('rent_type = :type', ['type' => 'sale']);
    }
    
    public function getDeviceStatus($serial)
    {
        $sql = "SELECT 
                    d.*,
                    ds.status as online_status,
                    ds.last_seen,
                    ds.ip_address
                FROM devices d
                LEFT JOIN device_status ds ON d.device_serial = ds.device_serial
                WHERE d.device_serial = :serial";
        
        return $this->db->fetch($sql, ['serial' => $serial]);
    }
    
    public function getDevicesWithStatus()
    {
        $sql = "SELECT 
                    d.*,
                    ds.status as online_status,
                    ds.last_seen,
                    ds.ip_address,
                    CASE 
                        WHEN ds.last_seen > DATE_SUB(NOW(), INTERVAL 15 MINUTE) THEN 'آنلاین'
                        WHEN ds.last_seen IS NULL THEN 'نامشخص'
                        ELSE 'آفلاین'
                    END as connection_status
                FROM devices d
                LEFT JOIN device_status ds ON d.device_serial = ds.device_serial
                ORDER BY d.created_at DESC";
        
        return $this->db->fetchAll($sql);
    }
    
    public function getDeviceStats($serial)
    {
        // آمار کلی دستگاه
        $deviceInfo = $this->getBySerial($serial);
        if (!$deviceInfo) {
            return null;
        }
        
        // آخرین لاگ
        $lastLogSql = "SELECT * FROM device_logs 
                      WHERE device_serial = :serial 
                      ORDER BY log_timestamp DESC LIMIT 1";
        $lastLog = $this->db->fetch($lastLogSql, ['serial' => $serial]);
        
        // تعداد کل خطاها
        $totalErrorsSql = "SELECT COUNT(*) as total_errors 
                          FROM error_history 
                          WHERE device_serial = :serial";
        $errorCount = $this->db->fetch($totalErrorsSql, ['serial' => $serial]);
        
        // خطاهای امروز
        $todayErrorsSql = "SELECT COUNT(*) as today_errors 
                          FROM error_history 
                          WHERE device_serial = :serial AND error_date = CURDATE()";
        $todayErrors = $this->db->fetch($todayErrorsSql, ['serial' => $serial]);
        
        // میانگین کارکرد
        $avgRuntimeSql = "SELECT AVG(pump_runtime) as avg_runtime 
                         FROM device_logs 
                         WHERE device_serial = :serial";
        $avgRuntime = $this->db->fetch($avgRuntimeSql, ['serial' => $serial]);
        
        return [
            'device_info' => $deviceInfo,
            'last_log' => $lastLog,
            'total_errors' => $errorCount['total_errors'],
            'today_errors' => $todayErrors['today_errors'],
            'avg_runtime' => round($avgRuntime['avg_runtime'] ?? 0, 2)
        ];
    }
    
    public function getMaintenanceDevices()
    {
        return $this->where('status = :status', ['status' => 'maintenance']);
    }
    
    public function getDevicesNeedingMaintenance()
    {
        $sql = "SELECT * FROM devices 
                WHERE last_maintenance < DATE_SUB(CURDATE(), INTERVAL 90 DAY)
                OR last_maintenance IS NULL";
        
        return $this->db->fetchAll($sql);
    }
    
    public function updateDeviceStatus($serial, $status, $ipAddress = null)
    {
        // بروزرسانی یا ایجاد رکورد وضعیت
        $existsSql = "SELECT id FROM device_status WHERE device_serial = :serial";
        $exists = $this->db->fetch($existsSql, ['serial' => $serial]);
        
        $data = [
            'device_serial' => $serial,
            'status' => $status,
            'last_seen' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        if ($ipAddress) {
            $data['ip_address'] = $ipAddress;
        }
        
        if ($exists) {
            unset($data['device_serial']); // نیازی به بروزرسانی سریال نیست
            $this->db->update('device_status', $data, 'device_serial = :serial', ['serial' => $serial]);
        } else {
            $data['created_at'] = date('Y-m-d H:i:s');
            $this->db->insert('device_status', $data);
        }
        
        return true;
    }
    
    public function getOfflineDevices($minutes = 15)
    {
        $sql = "SELECT d.*, ds.last_seen 
                FROM devices d
                LEFT JOIN device_status ds ON d.device_serial = ds.device_serial
                WHERE d.status = 'active' 
                AND (ds.last_seen < DATE_SUB(NOW(), INTERVAL :minutes MINUTE) 
                     OR ds.last_seen IS NULL)";
        
        return $this->db->fetchAll($sql, ['minutes' => $minutes]);
    }
    
    public function getDashboardStats()
    {
        $stats = [];
        
        // تعداد کل دستگاه‌ها
        $stats['total_devices'] = $this->count();
        
        // دستگاه‌های فعال
        $stats['active_devices'] = $this->count('status = :status', ['status' => 'active']);
        
        // دستگاه‌های آنلاین
        $onlineSql = "SELECT COUNT(*) as count FROM device_status 
                     WHERE status = 'online' 
                     AND last_seen > DATE_SUB(NOW(), INTERVAL 15 MINUTE)";
        $online = $this->db->fetch($onlineSql);
        $stats['online_devices'] = $online['count'];
        
        // دستگاه‌های در تعمیر
        $stats['maintenance_devices'] = $this->count('status = :status', ['status' => 'maintenance']);
        
        // دستگاه‌های اجاره‌ای
        $stats['rent_devices'] = $this->count('rent_type = :type', ['type' => 'rent']);
        
        return $stats;
    }
    
    public function search($query)
    {
        $searchTerm = "%{$query}%";
        $sql = "SELECT * FROM devices 
                WHERE device_serial LIKE :search 
                   OR device_name LIKE :search 
                   OR location LIKE :search 
                   OR customer_name LIKE :search
                ORDER BY created_at DESC";
        
        return $this->db->fetchAll($sql, ['search' => $searchTerm]);
    }
}