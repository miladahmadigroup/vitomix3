<?php

require_once 'core/Model.php';

class Report extends Model
{
    protected $db;
    
    public function __construct()
    {
        parent::__construct();
    }
    
    public function getDevicePerformanceReport($startDate, $endDate, $deviceSerial = null)
    {
        $sql = "SELECT 
                    d.device_serial,
                    d.device_name,
                    d.location,
                    COUNT(dl.id) as total_logs,
                    AVG(dl.pump_runtime) as avg_runtime,
                    MIN(dl.pump_runtime) as min_runtime,
                    MAX(dl.pump_runtime) as max_runtime,
                    AVG(dl.set_pressure) as avg_pressure,
                    MIN(dl.set_pressure) as min_pressure,
                    MAX(dl.set_pressure) as max_pressure,
                    SUM(dl.total_errors) as total_errors,
                    COUNT(eh.id) as detailed_errors
                FROM devices d
                LEFT JOIN device_logs dl ON d.device_serial = dl.device_serial 
                    AND DATE(dl.log_timestamp) BETWEEN :start_date AND :end_date
                LEFT JOIN error_history eh ON d.device_serial = eh.device_serial 
                    AND eh.error_date BETWEEN :start_date AND :end_date";
        
        $params = [
            'start_date' => $startDate,
            'end_date' => $endDate
        ];
        
        if ($deviceSerial) {
            $sql .= " WHERE d.device_serial = :device_serial";
            $params['device_serial'] = $deviceSerial;
        }
        
        $sql .= " GROUP BY d.device_serial ORDER BY total_logs DESC";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    public function getErrorAnalysisReport($startDate, $endDate)
    {
        $sql = "SELECT 
                    eh.error_type,
                    COUNT(*) as error_count,
                    COUNT(DISTINCT eh.device_serial) as affected_devices,
                    AVG(eh.resolution_duration) as avg_resolution_time,
                    MIN(eh.resolution_duration) as min_resolution_time,
                    MAX(eh.resolution_duration) as max_resolution_time,
                    AVG(eh.device_pressure - eh.set_pressure) as avg_pressure_diff
                FROM error_history eh
                WHERE eh.error_date BETWEEN :start_date AND :end_date
                GROUP BY eh.error_type
                ORDER BY error_count DESC";
        
        return $this->db->fetchAll($sql, [
            'start_date' => $startDate,
            'end_date' => $endDate
        ]);
    }
    
    public function getDailyUsageReport($startDate, $endDate, $deviceSerial = null)
    {
        $sql = "SELECT 
                    DATE(dl.log_timestamp) as report_date,
                    COUNT(DISTINCT dl.device_serial) as active_devices,
                    COUNT(dl.id) as total_logs,
                    AVG(dl.pump_runtime) as avg_runtime,
                    SUM(dl.total_errors) as daily_errors,
                    COUNT(eh.id) as detailed_errors
                FROM device_logs dl
                LEFT JOIN error_history eh ON DATE(dl.log_timestamp) = eh.error_date";
        
        $params = [
            'start_date' => $startDate,
            'end_date' => $endDate
        ];
        
        if ($deviceSerial) {
            $sql .= " AND dl.device_serial = :device_serial";
            $params['device_serial'] = $deviceSerial;
        }
        
        $sql .= " WHERE DATE(dl.log_timestamp) BETWEEN :start_date AND :end_date
                  GROUP BY DATE(dl.log_timestamp)
                  ORDER BY report_date ASC";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    public function getDeviceUptimeReport($startDate, $endDate)
    {
        $sql = "SELECT 
                    d.device_serial,
                    d.device_name,
                    d.location,
                    COUNT(DISTINCT DATE(dl.log_timestamp)) as active_days,
                    DATEDIFF(:end_date, :start_date) + 1 as total_days,
                    ROUND(
                        (COUNT(DISTINCT DATE(dl.log_timestamp)) / (DATEDIFF(:end_date, :start_date) + 1)) * 100, 
                        2
                    ) as uptime_percentage,
                    MIN(dl.log_timestamp) as first_activity,
                    MAX(dl.log_timestamp) as last_activity
                FROM devices d
                LEFT JOIN device_logs dl ON d.device_serial = dl.device_serial 
                    AND DATE(dl.log_timestamp) BETWEEN :start_date AND :end_date
                WHERE d.status = 'active'
                GROUP BY d.device_serial
                ORDER BY uptime_percentage DESC";
        
        return $this->db->fetchAll($sql, [
            'start_date' => $startDate,
            'end_date' => $endDate
        ]);
    }
    
    public function getMaintenanceReport()
    {
        $sql = "SELECT 
                    d.device_serial,
                    d.device_name,
                    d.location,
                    d.installation_date,
                    d.last_maintenance,
                    d.warranty_expires,
                    DATEDIFF(CURDATE(), d.last_maintenance) as days_since_maintenance,
                    DATEDIFF(d.warranty_expires, CURDATE()) as warranty_days_left,
                    CASE 
                        WHEN d.last_maintenance IS NULL THEN 'نیاز فوری'
                        WHEN DATEDIFF(CURDATE(), d.last_maintenance) > 90 THEN 'نیاز فوری'
                        WHEN DATEDIFF(CURDATE(), d.last_maintenance) > 60 THEN 'نیاز به بررسی'
                        ELSE 'وضعیت خوب'
                    END as maintenance_status,
                    COUNT(eh.id) as recent_errors
                FROM devices d
                LEFT JOIN error_history eh ON d.device_serial = eh.device_serial 
                    AND eh.error_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
                GROUP BY d.device_serial
                ORDER BY days_since_maintenance DESC";
        
        return $this->db->fetchAll($sql);
    }
    
    public function getCustomerUsageReport($startDate, $endDate)
    {
        $sql = "SELECT 
                    d.customer_name,
                    d.customer_phone,
                    d.rent_type,
                    COUNT(DISTINCT d.device_serial) as device_count,
                    COUNT(dl.id) as total_usage_logs,
                    AVG(dl.pump_runtime) as avg_runtime,
                    SUM(dl.total_errors) as total_errors,
                    MAX(dl.log_timestamp) as last_usage
                FROM devices d
                LEFT JOIN device_logs dl ON d.device_serial = dl.device_serial 
                    AND DATE(dl.log_timestamp) BETWEEN :start_date AND :end_date
                WHERE d.customer_name IS NOT NULL
                GROUP BY d.customer_name, d.customer_phone, d.rent_type
                ORDER BY total_usage_logs DESC";
        
        return $this->db->fetchAll($sql, [
            'start_date' => $startDate,
            'end_date' => $endDate
        ]);
    }
    
    public function getSystemHealthReport()
    {
        $sql = "SELECT 
                    (SELECT COUNT(*) FROM devices WHERE status = 'active') as active_devices,
                    (SELECT COUNT(*) FROM devices WHERE status = 'maintenance') as maintenance_devices,
                    (SELECT COUNT(*) FROM devices WHERE status = 'inactive') as inactive_devices,
                    (SELECT COUNT(*) FROM device_status WHERE status = 'online' 
                     AND last_seen > DATE_SUB(NOW(), INTERVAL 15 MINUTE)) as online_devices,
                    (SELECT COUNT(*) FROM error_history WHERE error_date = CURDATE()) as errors_today,
                    (SELECT COUNT(*) FROM device_logs WHERE DATE(log_timestamp) = CURDATE()) as logs_today,
                    (SELECT AVG(pump_runtime) FROM device_logs WHERE DATE(log_timestamp) = CURDATE()) as avg_runtime_today";
        
        return $this->db->fetch($sql);
    }
    
    public function getErrorHotspotReport($days = 30)
    {
        $sql = "SELECT 
                    d.device_serial,
                    d.device_name,
                    d.location,
                    COUNT(eh.id) as error_count,
                    COUNT(DISTINCT eh.error_type) as error_types,
                    AVG(eh.resolution_duration) as avg_resolution,
                    GROUP_CONCAT(DISTINCT eh.error_type ORDER BY eh.error_type) as common_errors,
                    MAX(eh.error_date) as last_error_date
                FROM devices d
                INNER JOIN error_history eh ON d.device_serial = eh.device_serial
                WHERE eh.error_date >= DATE_SUB(CURDATE(), INTERVAL :days DAY)
                GROUP BY d.device_serial
                HAVING error_count >= 5
                ORDER BY error_count DESC";
        
        return $this->db->fetchAll($sql, ['days' => $days]);
    }
    
    public function getPerformanceTrendReport($deviceSerial, $days = 30)
    {
        $sql = "SELECT 
                    DATE(log_timestamp) as report_date,
                    COUNT(*) as log_count,
                    AVG(pump_runtime) as avg_runtime,
                    MIN(pump_runtime) as min_runtime,
                    MAX(pump_runtime) as max_runtime,
                    AVG(set_pressure) as avg_pressure,
                    SUM(total_errors) as daily_errors
                FROM device_logs 
                WHERE device_serial = :device_serial 
                AND DATE(log_timestamp) >= DATE_SUB(CURDATE(), INTERVAL :days DAY)
                GROUP BY DATE(log_timestamp)
                ORDER BY report_date ASC";
        
        return $this->db->fetchAll($sql, [
            'device_serial' => $deviceSerial,
            'days' => $days
        ]);
    }
    
    public function getComparisonReport($deviceSerials, $startDate, $endDate)
    {
        if (empty($deviceSerials) || !is_array($deviceSerials)) {
            return [];
        }
        
        $placeholders = str_repeat('?,', count($deviceSerials) - 1) . '?';
        
        $sql = "SELECT 
                    d.device_serial,
                    d.device_name,
                    d.location,
                    COUNT(dl.id) as total_logs,
                    AVG(dl.pump_runtime) as avg_runtime,
                    AVG(dl.set_pressure) as avg_pressure,
                    SUM(dl.total_errors) as total_errors,
                    COUNT(eh.id) as detailed_errors,
                    MAX(dl.log_timestamp) as last_log
                FROM devices d
                LEFT JOIN device_logs dl ON d.device_serial = dl.device_serial 
                    AND DATE(dl.log_timestamp) BETWEEN ? AND ?
                LEFT JOIN error_history eh ON d.device_serial = eh.device_serial 
                    AND eh.error_date BETWEEN ? AND ?
                WHERE d.device_serial IN ({$placeholders})
                GROUP BY d.device_serial
                ORDER BY avg_runtime DESC";
        
        $params = array_merge([$startDate, $endDate, $startDate, $endDate], $deviceSerials);
        
        return $this->db->fetchAll($sql, $params);
    }
    
    public function exportDeviceData($deviceSerial, $startDate, $endDate, $format = 'array')
    {
        $sql = "SELECT 
                    dl.log_timestamp,
                    dl.pump_runtime,
                    dl.set_pressure,
                    dl.total_errors,
                    dl.device_location
                FROM device_logs dl
                WHERE dl.device_serial = :device_serial 
                AND DATE(dl.log_timestamp) BETWEEN :start_date AND :end_date
                ORDER BY dl.log_timestamp ASC";
        
        $data = $this->db->fetchAll($sql, [
            'device_serial' => $deviceSerial,
            'start_date' => $startDate,
            'end_date' => $endDate
        ]);
        
        if ($format === 'csv') {
            return $this->convertToCSV($data);
        }
        
        return $data;
    }
    
    private function convertToCSV($data)
    {
        if (empty($data)) {
            return '';
        }
        
        $csv = '';
        
        // هدرها
        $headers = array_keys($data[0]);
        $csv .= implode(',', $headers) . "\n";
        
        // داده‌ها
        foreach ($data as $row) {
            $csv .= implode(',', array_values($row)) . "\n";
        }
        
        return $csv;
    }
    
    public function getReportSummary($startDate, $endDate)
    {
        return [
            'performance' => $this->getDevicePerformanceReport($startDate, $endDate),
            'errors' => $this->getErrorAnalysisReport($startDate, $endDate),
            'uptime' => $this->getDeviceUptimeReport($startDate, $endDate),
            'maintenance' => $this->getMaintenanceReport(),
            'system_health' => $this->getSystemHealthReport()
        ];
    }
}