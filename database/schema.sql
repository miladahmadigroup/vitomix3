-- پایگاه داده سیستم مدیریت کیان ورنا
CREATE DATABASE IF NOT EXISTS kianvarna_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kianvarna_db;

-- جدول کاربران
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    role ENUM('admin', 'user', 'technician') DEFAULT 'user',
    status ENUM('active', 'inactive') DEFAULT 'active',
    api_token VARCHAR(255),
    token_created_at TIMESTAMP NULL,
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- جدول دستگاه‌ها
CREATE TABLE devices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    device_serial VARCHAR(50) UNIQUE NOT NULL,
    device_name VARCHAR(100),
    model VARCHAR(50) DEFAULT 'ویتومیکس',
    location TEXT,
    status ENUM('active', 'inactive', 'maintenance') DEFAULT 'active',
    rent_type ENUM('sale', 'rent') DEFAULT 'sale',
    customer_name VARCHAR(100),
    customer_phone VARCHAR(20),
    installation_date DATE,
    last_maintenance DATE,
    warranty_expires DATE,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- جدول لاگ‌های دستگاه
CREATE TABLE device_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    device_serial VARCHAR(50) NOT NULL,
    pump_runtime INT NOT NULL COMMENT 'کارکرد پمپ به دقیقه',
    device_location TEXT,
    set_pressure DECIMAL(6,2) NOT NULL COMMENT 'فشار تنظیم شده',
    total_errors INT DEFAULT 0 COMMENT 'مجموع تعداد خطاها',
    log_timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_device_serial (device_serial),
    INDEX idx_log_timestamp (log_timestamp),
    FOREIGN KEY (device_serial) REFERENCES devices(device_serial) ON DELETE CASCADE
);

-- جدول تاریخچه خطاها
CREATE TABLE error_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    device_log_id INT NOT NULL,
    device_serial VARCHAR(50) NOT NULL,
    error_type VARCHAR(100) NOT NULL,
    set_pressure DECIMAL(6,2) NOT NULL,
    device_pressure DECIMAL(6,2) NOT NULL,
    error_date DATE NOT NULL,
    error_time TIME NOT NULL,
    resolution_duration INT COMMENT 'مدت زمان رفع خطا به دقیقه',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_device_serial (device_serial),
    INDEX idx_error_date (error_date),
    INDEX idx_error_type (error_type),
    FOREIGN KEY (device_log_id) REFERENCES device_logs(id) ON DELETE CASCADE,
    FOREIGN KEY (device_serial) REFERENCES devices(device_serial) ON DELETE CASCADE
);

-- جدول وضعیت آنلاین دستگاه‌ها
CREATE TABLE device_status (
    id INT AUTO_INCREMENT PRIMARY KEY,
    device_serial VARCHAR(50) NOT NULL,
    status ENUM('online', 'offline') DEFAULT 'offline',
    last_seen TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    UNIQUE KEY unique_device (device_serial),
    FOREIGN KEY (device_serial) REFERENCES devices(device_serial) ON DELETE CASCADE
);

-- جدول تنظیمات سیستم
CREATE TABLE settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- جدول لاگ‌های سیستم
CREATE TABLE system_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(100) NOT NULL,
    table_name VARCHAR(50),
    record_id INT,
    old_data JSON,
    new_data JSON,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_user_id (user_id),
    INDEX idx_action (action),
    INDEX idx_created_at (created_at),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- ایندکس‌های اضافی برای بهبود عملکرد
CREATE INDEX idx_device_logs_compound ON device_logs(device_serial, log_timestamp);
CREATE INDEX idx_error_history_compound ON error_history(device_serial, error_date, error_type);

-- ویوهای مفید
CREATE VIEW device_summary AS
SELECT 
    d.device_serial,
    d.device_name,
    d.location,
    d.status as device_status,
    d.rent_type,
    ds.status as online_status,
    ds.last_seen,
    dl.pump_runtime,
    dl.set_pressure,
    dl.total_errors,
    dl.log_timestamp as last_log
FROM devices d
LEFT JOIN device_status ds ON d.device_serial = ds.device_serial
LEFT JOIN device_logs dl ON d.device_serial = dl.device_serial 
    AND dl.id = (SELECT MAX(id) FROM device_logs WHERE device_serial = d.device_serial);

-- ویو آمار خطاها
CREATE VIEW error_statistics AS
SELECT 
    device_serial,
    error_type,
    COUNT(*) as error_count,
    AVG(resolution_duration) as avg_resolution_time,
    MAX(error_date) as last_error_date
FROM error_history
GROUP BY device_serial, error_type;