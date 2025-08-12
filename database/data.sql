-- داده‌های اولیه برای سیستم مدیریت کیان ورنا
USE kianvarna_db;

-- کاربران پیش‌فرض
INSERT INTO users (username, email, password, full_name, role, status) VALUES
('admin', 'admin@kianvarna.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'مدیر سیستم', 'admin', 'active'),
('technician', 'tech@kianvarna.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'تکنسین', 'technician', 'active'),
('user', 'user@kianvarna.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'کاربر عادی', 'user', 'active');
-- رمز عبور همه کاربران: password

-- دستگاه‌های نمونه
INSERT INTO devices (device_serial, device_name, model, location, status, rent_type, customer_name, customer_phone, installation_date) VALUES
('VTX-2024-001', 'ویتومیکس شماره 1', 'ویتومیکس', 'بیمارستان امام خمینی - بخش جراحی', 'active', 'sale', 'بیمارستان امام خمینی', '021-12345678', '2024-01-15'),
('VTX-2024-002', 'ویتومیکس شماره 2', 'ویتومیکس', 'کلینیک پزشکی البرز - اتاق عمل', 'active', 'rent', 'کلینیک پزشکی البرز', '021-87654321', '2024-02-01'),
('VTX-2024-003', 'ویتومیکس شماره 3', 'ویتومیکس', 'مرکز درمانی پارسیان - بخش ترمیم زخم', 'maintenance', 'sale', 'مرکز درمانی پارسیان', '021-11223344', '2024-01-20'),
('VTX-2024-004', 'ویتومیکس شماره 4', 'ویتومیکس', 'بیمارستان میلاد - بخش سوختگی', 'active', 'rent', 'بیمارستان میلاد', '021-55667788', '2024-02-10'),
('VTX-2024-005', 'ویتومیکس شماره 5', 'ویتومیکس', 'کلینیک زخم تهران - درمانگاه', 'active', 'sale', 'کلینیک زخم تهران', '021-99887766', '2024-01-25');

-- وضعیت آنلاین دستگاه‌ها
INSERT INTO device_status (device_serial, status, last_seen, ip_address) VALUES
('VTX-2024-001', 'online', NOW() - INTERVAL 2 MINUTE, '192.168.1.101'),
('VTX-2024-002', 'online', NOW() - INTERVAL 5 MINUTE, '192.168.1.102'),
('VTX-2024-003', 'offline', NOW() - INTERVAL 2 HOUR, '192.168.1.103'),
('VTX-2024-004', 'online', NOW() - INTERVAL 1 MINUTE, '192.168.1.104'),
('VTX-2024-005', 'online', NOW() - INTERVAL 3 MINUTE, '192.168.1.105');

-- لاگ‌های نمونه دستگاه‌ها
INSERT INTO device_logs (device_serial, pump_runtime, device_location, set_pressure, total_errors, log_timestamp) VALUES
('VTX-2024-001', 1250, 'بیمارستان امام خمینی - بخش جراحی', 125.50, 2, '2024-08-12 14:30:00'),
('VTX-2024-001', 1275, 'بیمارستان امام خمینی - بخش جراحی', 125.50, 2, '2024-08-12 14:35:00'),
('VTX-2024-002', 875, 'کلینیک پزشکی البرز - اتاق عمل', 110.25, 1, '2024-08-12 14:32:00'),
('VTX-2024-002', 890, 'کلینیک پزشکی البرز - اتاق عمل', 110.25, 1, '2024-08-12 14:37:00'),
('VTX-2024-004', 2100, 'بیمارستان میلاد - بخش سوختگی', 115.75, 3, '2024-08-12 14:33:00'),
('VTX-2024-005', 1650, 'کلینیک زخم تهران - درمانگاه', 120.00, 0, '2024-08-12 14:31:00');

-- تاریخچه خطاهای نمونه
INSERT INTO error_history (device_log_id, device_serial, error_type, set_pressure, device_pressure, error_date, error_time, resolution_duration) VALUES
(1, 'VTX-2024-001', 'فشار بالا', 125.50, 145.20, '2024-08-10', '10:15:30', 5),
(1, 'VTX-2024-001', 'قطع برق', 125.50, 0.00, '2024-08-11', '15:45:12', 15),
(3, 'VTX-2024-002', 'انسداد فیلتر', 110.25, 95.30, '2024-08-09', '08:22:45', 12),
(5, 'VTX-2024-004', 'فشار پایین', 115.75, 85.40, '2024-08-08', '14:10:20', 8),
(5, 'VTX-2024-004', 'خرابی سنسور', 115.75, 115.75, '2024-08-10', '11:30:15', 25),
(5, 'VTX-2024-004', 'فشار بالا', 115.75, 135.60, '2024-08-12', '09:45:30', 7);

-- تنظیمات سیستم
INSERT INTO settings (setting_key, setting_value, description) VALUES
('heartbeat_interval', '300', 'فاصله زمانی ارسال heartbeat از دستگاه‌ها (ثانیه)'),
('max_offline_time', '900', 'حداکثر زمان آفلاین بودن دستگاه (ثانیه)'),
('data_retention_days', '365', 'مدت نگهداری داده‌ها (روز)'),
('alert_email', 'admin@kianvarna.com', 'ایمیل دریافت هشدارها'),
('company_name', 'شرکت کیان ورنا', 'نام شرکت'),
('product_name', 'ویتومیکس', 'نام محصول'),
('support_phone', '021-12345678', 'شماره تماس پشتیبانی'),
('max_errors_per_day', '10', 'حداکثر تعداد خطای مجاز در روز');

-- لاگ‌های سیستم نمونه
INSERT INTO system_logs (user_id, action, table_name, record_id, ip_address, user_agent) VALUES
(1, 'LOGIN', 'users', 1, '127.0.0.1', 'Mozilla/5.0'),
(1, 'CREATE', 'devices', 1, '127.0.0.1', 'Mozilla/5.0'),
(2, 'LOGIN', 'users', 2, '192.168.1.10', 'Mozilla/5.0'),
(1, 'UPDATE', 'devices', 3, '127.0.0.1', 'Mozilla/5.0');