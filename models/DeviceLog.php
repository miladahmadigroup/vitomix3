<?php

require_once 'core/Model.php';

class DeviceLog extends Model
{
    protected $table = 'device_logs';
    protected $primaryKey = 'id';
    protected $fillable = [
        'device_serial', 'pump_runtime', 'device_location', 
        'set_pressure', 'total_errors', 'log_timestamp'
    ];
    
    public function createLog($deviceSerial, $data)
    {
        $logData = [
            'device_serial' => $deviceSerial,
            'pump_runtime' => $data['pump_runtime'],
            'device_location' => $data['device_location'] ?? null,
            'set_pressure' => $data['set_pressure'],
            'total_errors' => $data['total_errors'] ?? 0,
            'log_timestamp' => date('Y-m-d H:i:s')
        ];
        
        return $this->create($logData);
    }
    
    public function getDeviceLogs($deviceSerial, $limit = 50)
    {
        $sql = "SELECT * FROM device_logs 
                WHERE device_serial = :serial 
                ORDER BY log_timestamp DESC 
                LIMIT :limit";
        
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bindValue(':serial', $deviceSerial);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    public function getLatestLog($deviceSerial)
    {
        return $this->first(
            'device_serial = :serial ORDER BY log_timestamp DESC', 
            ['serial' => $deviceSerial]
        );
    }
    
    public function getLogsByDateRange($deviceSerial, $startDate, $endDate)
    {
        $sql = "SELECT * FROM device_logs 
                WHERE device_serial = :serial 
                AND DATE(log_timestamp) BETWEEN :start_date AND :end_date
                ORDER BY log_timestamp DESC";
        
        return $this->db->fetchAll($sql, [
            'serial' => $deviceSerial,
            'start_date' => $startDate,
            'end_date' => $endDate
        ]);
    }
    
    public function getTodayLogs($deviceSerial)
    {
        $sql = "SELECT * FROM device_logs 
                WHERE device_serial = :serial 
                AND DATE(log_timestamp) = CURDATE()
                ORDER BY log_timestamp DESC";
        
        return $this->db->fetchAll($sql, ['serial' => $deviceSerial]);
    }
    
    public function getHourlyStats($deviceSerial, $date = null)
    {
        $date = $date ?: date('Y-m-d');
        
        $sql = "SELECT 
                    HOUR(log_timestamp) as hour,
                    COUNT(*) as log_count,
                    AVG(pump_runtime) as avg_runtime,
                    AVG(set_pressure) as avg_pressure,
                    SUM(total_errors) as total_errors
                FROM device_logs 
                WHERE device_serial = :serial 
                AND DATE(log_timestamp) = :date
                GROUP BY HOUR(log_timestamp)
                ORDER BY hour";
        
        return $this->db->fetchAll($sql, [
            'serial' => $deviceSerial,
            'date' => $date
        ]);
    }
    
    public function getDailyStats($deviceSerial, $days = 30)
    {
        $sql = "SELECT 
                    DATE(log_timestamp) as log_date,
                    COUNT(*) as log_count,
                    AVG(pump_runtime) as avg_runtime,
                    MAX(pump_runtime) as max_runtime,
                    AVG(set_pressure) as avg_pressure,
                    SUM(total_errors) as daily_errors
                FROM device_logs 
                WHERE device_serial = :serial 
                AND log_timestamp >= DATE_SUB(CURDATE(), INTERVAL :days DAY)
                GROUP BY DATE(log_timestamp)
                ORDER BY log_date DESC";
        
        return $this->db->fetchAll($sql, [
            'serial' => $deviceSerial,
            'days' => $days
        ]);
    }
    
    public function getDeviceRuntimeHistory($deviceSerial, $days = 7)
    {
        $sql = "SELECT 
                    log_timestamp,
                    pump_runtime,
                    set_pressure
                FROM device_logs 
                WHERE device_serial = :serial 
                AND log_timestamp >= DATE_SUB(NOW(), INTERVAL :days DAY)
                ORDER BY log_timestamp ASC";
        
        return $this->db->fetchAll($sql, [
            'serial' => $deviceSerial,
            'days' => $days
        ]);
    }
    
    public function getPerformanceReport($deviceSerial, $startDate, $endDate)
    {
        $sql = "SELECT 
                    COUNT(*) as total_logs,
                    AVG(pump_runtime) as avg_runtime,
                    MIN(pump_runtime) as min_runtime,
                    MAX(pump_runtime) as max_runtime,
                    AVG(set_pressure) as avg_pressure,
                    MIN(set_pressure) as min_pressure,
                    MAX(set_pressure) as max_pressure,
                    SUM(total_errors) as total_errors,
                    MIN(log_timestamp) as first_log,
                    MAX(log_timestamp) as last_log
                FROM device_logs 
                WHERE device_serial = :serial 
                AND DATE(log_timestamp) BETWEEN :start_date AND :end_date";
        
        return $this->db->fetch($sql, [
            'serial' => $deviceSerial,
            'start_date' => $startDate,
            'end_date' => $endDate
        ]);
    }
    
    public function getAllDevicesLatestLogs()
    {
        $sql = "SELECT dl.*
                FROM device_logs dl
                INNER JOIN (
                    SELECT device_serial, MAX(log_timestamp) as max_timestamp
                    FROM device_logs
                    GROUP BY device_serial
                ) latest ON dl.device_serial = latest.device_serial 
                AND dl.log_timestamp = latest.max_timestamp
                ORDER BY dl.log_timestamp DESC";
        
        return $this->db->fetchAll($sql);
    }
    
    public function getSystemOverview()
    {
        $sql = "SELECT 
                    COUNT(DISTINCT device_serial) as active_devices,
                    COUNT(*) as total_logs_today,
                    AVG(pump_runtime) as avg_runtime_today,
                    AVG(set_pressure) as avg_pressure_today,
                    SUM(total_errors) as total_errors_today
                FROM device_logs 
                WHERE DATE(log_timestamp) = CURDATE()";
        
        return $this->db->fetch($sql);
    }
    
    public function cleanOldLogs($days = 365)
    {
        $sql = "DELETE FROM device_logs 
                WHERE log_timestamp < DATE_SUB(NOW(), INTERVAL :days DAY)";
        
        return $this->db->query($sql, ['days' => $days])->rowCount();
    }
    
    public function getDeviceUptime($deviceSerial, $days = 30)
    {
        $sql = "SELECT 
                    DATE(log_timestamp) as log_date,
                    COUNT(*) as log_count,
                    MIN(log_timestamp) as first_log,
                    MAX(log_timestamp) as last_log,
                    CASE 
                        WHEN COUNT(*) > 0 THEN 'فعال'
                        ELSE 'غیرفعال'
                    END as status
                FROM device_logs 
                WHERE device_serial = :serial 
                AND log_timestamp >= DATE_SUB(CURDATE(), INTERVAL :days DAY)
                GROUP BY DATE(log_timestamp)
                ORDER BY log_date DESC";
        
        return $this->db->fetchAll($sql, [
            'serial' => $deviceSerial,
            'days' => $days
        ]);
    }
    
    public function getLogStatistics()
    {
        $sql = "SELECT 
                    device_serial,
                    COUNT(*) as total_logs,
                    MIN(log_timestamp) as first_log,
                    MAX(log_timestamp) as last_log,
                    AVG(pump_runtime) as avg_runtime,
                    MAX(pump_runtime) as max_runtime,
                    SUM(total_errors) as total_errors
                FROM device_logs 
                GROUP BY device_serial
                ORDER BY total_logs DESC";
        
        return $this->db->fetchAll($sql);
    }
}