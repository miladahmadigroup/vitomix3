<?php

require_once 'core/Model.php';

class ErrorHistory extends Model
{
    protected $table = 'error_history';
    protected $primaryKey = 'id';
    protected $fillable = [
        'device_log_id', 'device_serial', 'error_type', 'set_pressure',
        'device_pressure', 'error_date', 'error_time', 'resolution_duration'
    ];
    
    public function createErrors($deviceLogId, $deviceSerial, $errorHistory)
    {
        if (!is_array($errorHistory) || empty($errorHistory)) {
            return [];
        }
        
        $errorIds = [];
        
        foreach ($errorHistory as $error) {
            $errorData = [
                'device_log_id' => $deviceLogId,
                'device_serial' => $deviceSerial,
                'error_type' => $error['error_type'],
                'set_pressure' => $error['set_pressure'],
                'device_pressure' => $error['device_pressure'],
                'error_date' => $error['error_date'],
                'error_time' => $error['error_time'],
                'resolution_duration' => $error['resolution_duration'] ?? null
            ];
            
            $errorId = $this->create($errorData);
            if ($errorId) {
                $errorIds[] = $errorId;
            }
        }
        
        return $errorIds;
    }
    
    public function getDeviceErrors($deviceSerial, $limit = 100)
    {
        $sql = "SELECT * FROM error_history 
                WHERE device_serial = :serial 
                ORDER BY error_date DESC, error_time DESC 
                LIMIT :limit";
        
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bindValue(':serial', $deviceSerial);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    public function getTodayErrors($deviceSerial = null)
    {
        $sql = "SELECT * FROM error_history WHERE error_date = CURDATE()";
        $params = [];
        
        if ($deviceSerial) {
            $sql .= " AND device_serial = :serial";
            $params['serial'] = $deviceSerial;
        }
        
        $sql .= " ORDER BY error_time DESC";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    public function getErrorsByDateRange($deviceSerial, $startDate, $endDate)
    {
        $sql = "SELECT * FROM error_history 
                WHERE device_serial = :serial 
                AND error_date BETWEEN :start_date AND :end_date
                ORDER BY error_date DESC, error_time DESC";
        
        return $this->db->fetchAll($sql, [
            'serial' => $deviceSerial,
            'start_date' => $startDate,
            'end_date' => $endDate
        ]);
    }
    
    public function getErrorStatistics($deviceSerial = null, $days = 30)
    {
        $sql = "SELECT 
                    error_type,
                    COUNT(*) as error_count,
                    AVG(resolution_duration) as avg_resolution,
                    MAX(resolution_duration) as max_resolution,
                    MIN(resolution_duration) as min_resolution
                FROM error_history 
                WHERE error_date >= DATE_SUB(CURDATE(), INTERVAL :days DAY)";
        
        $params = ['days' => $days];
        
        if ($deviceSerial) {
            $sql .= " AND device_serial = :serial";
            $params['serial'] = $deviceSerial;
        }
        
        $sql .= " GROUP BY error_type ORDER BY error_count DESC";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    public function getMostCommonErrors($limit = 10)
    {
        $sql = "SELECT 
                    error_type,
                    COUNT(*) as total_count,
                    COUNT(DISTINCT device_serial) as affected_devices,
                    AVG(resolution_duration) as avg_resolution
                FROM error_history 
                GROUP BY error_type 
                ORDER BY total_count DESC 
                LIMIT :limit";
        
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    public function getErrorTrends($days = 30)
    {
        $sql = "SELECT 
                    error_date,
                    error_type,
                    COUNT(*) as error_count
                FROM error_history 
                WHERE error_date >= DATE_SUB(CURDATE(), INTERVAL :days DAY)
                GROUP BY error_date, error_type 
                ORDER BY error_date ASC";
        
        return $this->db->fetchAll($sql, ['days' => $days]);
    }
    
    public function getDailyErrorCount($deviceSerial = null, $days = 30)
    {
        $sql = "SELECT 
                    error_date,
                    COUNT(*) as error_count,
                    COUNT(DISTINCT device_serial) as affected_devices
                FROM error_history 
                WHERE error_date >= DATE_SUB(CURDATE(), INTERVAL :days DAY)";
        
        $params = ['days' => $days];
        
        if ($deviceSerial) {
            $sql .= " AND device_serial = :serial";
            $params['serial'] = $deviceSerial;
        }
        
        $sql .= " GROUP BY error_date ORDER BY error_date ASC";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    public function getResolutionTimeAnalysis($deviceSerial = null)
    {
        $sql = "SELECT 
                    error_type,
                    COUNT(*) as total_errors,
                    AVG(resolution_duration) as avg_resolution,
                    MIN(resolution_duration) as min_resolution,
                    MAX(resolution_duration) as max_resolution,
                    CASE 
                        WHEN AVG(resolution_duration) <= 5 THEN 'سریع'
                        WHEN AVG(resolution_duration) <= 15 THEN 'متوسط'
                        ELSE 'آهسته'
                    END as resolution_speed
                FROM error_history 
                WHERE resolution_duration IS NOT NULL";
        
        $params = [];
        
        if ($deviceSerial) {
            $sql .= " AND device_serial = :serial";
            $params['serial'] = $deviceSerial;
        }
        
        $sql .= " GROUP BY error_type ORDER BY avg_resolution DESC";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    public function getCriticalErrors($hoursThreshold = 24)
    {
        $sql = "SELECT eh.*, d.device_name, d.location
                FROM error_history eh
                LEFT JOIN devices d ON eh.device_serial = d.device_serial
                WHERE eh.error_date >= DATE_SUB(CURDATE(), INTERVAL :hours HOUR)
                AND eh.error_type IN ('فشار بالا', 'قطع برق', 'خرابی سنسور')
                ORDER BY eh.error_date DESC, eh.error_time DESC";
        
        return $this->db->fetchAll($sql, ['hours' => $hoursThreshold]);
    }
    
    public function getDeviceErrorSummary($deviceSerial)
    {
        $sql = "SELECT 
                    COUNT(*) as total_errors,
                    COUNT(DISTINCT error_type) as error_types,
                    AVG(resolution_duration) as avg_resolution,
                    MIN(error_date) as first_error,
                    MAX(error_date) as last_error,
                    DATEDIFF(CURDATE(), MIN(error_date)) as days_with_errors
                FROM error_history 
                WHERE device_serial = :serial";
        
        return $this->db->fetch($sql, ['serial' => $deviceSerial]);
    }
    
    public function getUnresolvedErrors($deviceSerial = null)
    {
        $sql = "SELECT eh.*, d.device_name, d.location
                FROM error_history eh
                LEFT JOIN devices d ON eh.device_serial = d.device_serial
                WHERE eh.resolution_duration IS NULL 
                OR eh.resolution_duration = 0";
        
        $params = [];
        
        if ($deviceSerial) {
            $sql .= " AND eh.device_serial = :serial";
            $params['serial'] = $deviceSerial;
        }
        
        $sql .= " ORDER BY eh.error_date DESC, eh.error_time DESC";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    public function getErrorsByTimeOfDay($deviceSerial = null, $days = 30)
    {
        $sql = "SELECT 
                    HOUR(error_time) as error_hour,
                    COUNT(*) as error_count,
                    GROUP_CONCAT(DISTINCT error_type) as error_types
                FROM error_history 
                WHERE error_date >= DATE_SUB(CURDATE(), INTERVAL :days DAY)";
        
        $params = ['days' => $days];
        
        if ($deviceSerial) {
            $sql .= " AND device_serial = :serial";
            $params['serial'] = $deviceSerial;
        }
        
        $sql .= " GROUP BY HOUR(error_time) ORDER BY error_hour";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    public function getSystemErrorOverview()
    {
        $sql = "SELECT 
                    COUNT(*) as total_errors_today,
                    COUNT(DISTINCT device_serial) as affected_devices_today,
                    COUNT(DISTINCT error_type) as error_types_today,
                    AVG(resolution_duration) as avg_resolution_today
                FROM error_history 
                WHERE error_date = CURDATE()";
        
        return $this->db->fetch($sql);
    }
    
    public function getTopErrorDevices($days = 30, $limit = 10)
    {
        $sql = "SELECT 
                    eh.device_serial,
                    d.device_name,
                    d.location,
                    COUNT(*) as error_count,
                    COUNT(DISTINCT eh.error_type) as error_types,
                    AVG(eh.resolution_duration) as avg_resolution,
                    MAX(eh.error_date) as last_error_date
                FROM error_history eh
                LEFT JOIN devices d ON eh.device_serial = d.device_serial
                WHERE eh.error_date >= DATE_SUB(CURDATE(), INTERVAL :days DAY)
                GROUP BY eh.device_serial
                ORDER BY error_count DESC
                LIMIT :limit";
        
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bindValue(':days', $days, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    public function getErrorFrequency($deviceSerial, $days = 30)
    {
        $sql = "SELECT 
                    DATE(error_date) as date,
                    COUNT(*) as daily_errors,
                    COUNT(DISTINCT error_type) as error_variety
                FROM error_history 
                WHERE device_serial = :serial 
                AND error_date >= DATE_SUB(CURDATE(), INTERVAL :days DAY)
                GROUP BY DATE(error_date)
                ORDER BY date ASC";
        
        return $this->db->fetchAll($sql, [
            'serial' => $deviceSerial,
            'days' => $days
        ]);
    }
    
    public function getErrorsByPressureRange()
    {
        $sql = "SELECT 
                    CASE 
                        WHEN device_pressure < 50 THEN 'پایین (< 50)'
                        WHEN device_pressure BETWEEN 50 AND 100 THEN 'متوسط (50-100)'
                        WHEN device_pressure BETWEEN 100 AND 150 THEN 'نرمال (100-150)'
                        WHEN device_pressure > 150 THEN 'بالا (> 150)'
                        ELSE 'نامشخص'
                    END as pressure_range,
                    COUNT(*) as error_count,
                    AVG(resolution_duration) as avg_resolution
                FROM error_history 
                WHERE device_pressure IS NOT NULL
                GROUP BY pressure_range
                ORDER BY error_count DESC";
        
        return $this->db->fetchAll($sql);
    }
    
    public function getMonthlyErrorReport($year = null)
    {
        $year = $year ?: date('Y');
        
        $sql = "SELECT 
                    MONTH(error_date) as month,
                    MONTHNAME(error_date) as month_name,
                    COUNT(*) as total_errors,
                    COUNT(DISTINCT device_serial) as affected_devices,
                    COUNT(DISTINCT error_type) as error_types,
                    AVG(resolution_duration) as avg_resolution
                FROM error_history 
                WHERE YEAR(error_date) = :year
                GROUP BY MONTH(error_date)
                ORDER BY month";
        
        return $this->db->fetchAll($sql, ['year' => $year]);
    }
    
    public function getErrorPatterns($deviceSerial = null)
    {
        $sql = "SELECT 
                    error_type,
                    HOUR(error_time) as error_hour,
                    DAYOFWEEK(error_date) as day_of_week,
                    COUNT(*) as frequency
                FROM error_history";
        
        $params = [];
        
        if ($deviceSerial) {
            $sql .= " WHERE device_serial = :serial";
            $params['serial'] = $deviceSerial;
        }
        
        $sql .= " GROUP BY error_type, HOUR(error_time), DAYOFWEEK(error_date)
                  ORDER BY frequency DESC";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    public function getRecurringErrors($threshold = 3, $days = 7)
    {
        $sql = "SELECT 
                    device_serial,
                    error_type,
                    COUNT(*) as occurrences,
                    MIN(error_date) as first_occurrence,
                    MAX(error_date) as last_occurrence,
                    AVG(resolution_duration) as avg_resolution
                FROM error_history 
                WHERE error_date >= DATE_SUB(CURDATE(), INTERVAL :days DAY)
                GROUP BY device_serial, error_type
                HAVING occurrences >= :threshold
                ORDER BY occurrences DESC";
        
        return $this->db->fetchAll($sql, [
            'threshold' => $threshold,
            'days' => $days
        ]);
    }
    
    public function markErrorResolved($errorId, $resolutionDuration)
    {
        return $this->update($errorId, [
            'resolution_duration' => $resolutionDuration
        ]);
    }
    
    public function bulkMarkResolved($errorIds, $resolutionDuration)
    {
        if (empty($errorIds)) {
            return false;
        }
        
        $placeholders = str_repeat('?,', count($errorIds) - 1) . '?';
        $sql = "UPDATE error_history 
                SET resolution_duration = ? 
                WHERE id IN ({$placeholders})";
        
        $params = array_merge([$resolutionDuration], $errorIds);
        
        $stmt = $this->db->query($sql, $params);
        return $stmt->rowCount();
    }
    
    public function getErrorsNeedingAttention($maxResolutionTime = 30)
    {
        $sql = "SELECT eh.*, d.device_name, d.location
                FROM error_history eh
                LEFT JOIN devices d ON eh.device_serial = d.device_serial
                WHERE eh.resolution_duration IS NULL 
                OR eh.resolution_duration > :max_time
                ORDER BY eh.error_date DESC, eh.error_time DESC";
        
        return $this->db->fetchAll($sql, ['max_time' => $maxResolutionTime]);
    }
    
    public function cleanOldErrors($days = 365)
    {
        $sql = "DELETE FROM error_history 
                WHERE error_date < DATE_SUB(CURDATE(), INTERVAL :days DAY)";
        
        return $this->db->query($sql, ['days' => $days])->rowCount();
    }
    
    public function exportErrorData($deviceSerial = null, $startDate = null, $endDate = null)
    {
        $sql = "SELECT 
                    eh.*,
                    d.device_name,
                    d.location
                FROM error_history eh
                LEFT JOIN devices d ON eh.device_serial = d.device_serial
                WHERE 1=1";
        
        $params = [];
        
        if ($deviceSerial) {
            $sql .= " AND eh.device_serial = :serial";
            $params['serial'] = $deviceSerial;
        }
        
        if ($startDate) {
            $sql .= " AND eh.error_date >= :start_date";
            $params['start_date'] = $startDate;
        }
        
        if ($endDate) {
            $sql .= " AND eh.error_date <= :end_date";
            $params['end_date'] = $endDate;
        }
        
        $sql .= " ORDER BY eh.error_date DESC, eh.error_time DESC";
        
        return $this->db->fetchAll($sql, $params);
    }
}