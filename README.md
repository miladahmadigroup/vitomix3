# سیستم مدیریت کیان ورنا - ویتومیکس

سیستم مدیریت و نظارت بر دستگاه‌های ویتومیکس شرکت کیان ورنا برای وکیوم تراپی زخم

## ویژگی‌ها

- 🏥 **مدیریت دستگاه‌ها**: ثبت، ویرایش و نظارت بر دستگاه‌های ویتومیکس
- 📊 **داشبورد تحلیلی**: نمایش آمار و وضعیت کلی سیستم
- 🔌 **API مخصوص دستگاه‌ها**: دریافت داده‌های لحظه‌ای از دستگاه‌ها
- 📈 **گزارش‌گیری پیشرفته**: تحلیل عملکرد و خطاهای دستگاه‌ها
- 👥 **مدیریت کاربران**: سیستم احراز هویت و دسترسی‌های مختلف
- 🚨 **پایش خطاها**: ثبت و تحلیل تاریخچه خطاهای دستگاه‌ها
- 📱 **طراحی ریسپانسیو**: سازگار با موبایل و تبلت

## تکنولوژی‌های استفاده شده

- **Backend**: PHP 7.4+ (بدون فریم‌ورک)
- **Database**: MySQL 8.0+
- **Frontend**: Bootstrap 5 (CDN)
- **Font**: فونت وزیر (CDN)
- **Icons**: Bootstrap Icons
- **Charts**: Chart.js
- **Architecture**: MVC Pattern

## نیازمندی‌ها

- PHP 7.4 یا بالاتر
- MySQL 8.0 یا MariaDB 10.4+
- Apache/Nginx Web Server
- مودول‌های PHP: PDO, PDO_MySQL, JSON, mbstring

## نصب و راه‌اندازی

### 1. کلون کردن پروژه
```bash
git clone https://github.com/kianvarna/vitomix-management.git
cd vitomix-management
```

### 2. ایجاد پایگاه داده
```bash
mysql -u root -p
CREATE DATABASE kianvarna_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 3. وارد کردن ساختار پایگاه داده
```bash
mysql -u root -p kianvarna_db < database/schema.sql
mysql -u root -p kianvarna_db < database/data.sql
```

### 4. تنظیم فایل پیکربندی
فایل `config/database.php` را ویرایش کنید:
```php
return [
    'host' => 'localhost',
    'dbname' => 'kianvarna_db',
    'username' => 'your_username',
    'password' => 'your_password',
    'charset' => 'utf8mb4',
    // ...
];
```

### 5. تنظیم مجوزات
```bash
chmod -R 755 .
chmod -R 777 logs/
chmod -R 777 uploads/
chmod -R 777 temp/
```

### 6. تنظیم Virtual Host (Apache)
```apache
<VirtualHost *:80>
    ServerName kianvarna.local
    DocumentRoot /path/to/kianvarna
    
    <Directory /path/to/kianvarna>
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/kianvarna_error.log
    CustomLog ${APACHE_LOG_DIR}/kianvarna_access.log combined
</VirtualHost>
```

## اطلاعات ورود پیش‌فرض

| نقش | نام کاربری | رمز عبور |
|-----|------------|----------|
| مدیر سیستم | admin | password |
| تکنسین | technician | password |
| کاربر عادی | user | password |

## ساختار پروژه

```
kianvarna/
├── config/              # فایل‌های پیکربندی
├── core/                # کلاس‌های هسته سیستم
├── models/              # مدل‌های پایگاه داده
├── controllers/         # کنترلرهای MVC
├── views/               # فایل‌های نمایش
├── api/v1/              # فایل‌های API
├── assets/              # فایل‌های CSS, JS
├── database/            # اسکریپت‌های پایگاه داده
├── uploads/             # فایل‌های آپلود
├── logs/                # فایل‌های لاگ
└── helpers/             # توابع کمکی
```

## API دستگاه‌ها

### ارسال داده‌های دستگاه
```http
POST /api/v1/device-data.php
Content-Type: application/json
X-API-KEY: your_api_key

{
  "device_serial": "VTX-2024-001",
  "pump_runtime": 1250,
  "device_location": "بیمارستان امام خمینی",
  "set_pressure": 125.5,
  "total_errors": 2,
  "error_history": [
    {
      "error_type": "فشار بالا",
      "set_pressure": 125.5,
      "device_pressure": 145.2,
      "error_date": "2024-08-12",
      "error_time": "14:30:25",
      "resolution_duration": 5
    }
  ]
}
```

### Heartbeat دستگاه
```http
POST /api/v1/heartbeat.php
Content-Type: application/json
X-API-KEY: your_api_key

{
  "device_serial": "VTX-2024-001"
}
```

## ویژگی‌های کلیدی

### 1. داشبورد مدیریت
- آمار کلی دستگاه‌ها
- نمودارهای تحلیلی
- اعلان‌های سیستمی
- وضعیت آنلاین/آفلاین دستگاه‌ها

### 2. مدیریت دستگاه‌ها
- ثبت دستگاه جدید
- ویرایش اطلاعات دستگاه
- نمایش جزئیات و آمار
- پیگیری لاگ‌ها و خطاها

### 3. سیستم گزارش‌گیری
- گزارش عملکرد دستگاه‌ها
- تحلیل خطاها
- گزارش uptime
- گزارش تعمیر و نگهداری

### 4. مدیریت کاربران
- ایجاد کاربران جدید
- تعریف سطوح دسترسی
- مدیریت نقش‌ها (Admin, Technician, User)

## نقش‌ها و دسترسی‌ها

### مدیر سیستم (Admin)
- دسترسی کامل به همه بخش‌ها
- مدیریت کاربران
- تنظیمات سیستم
- تمام گزارش‌ها

### تکنسین (Technician)
- نمایش دستگاه‌ها
- بروزرسانی وضعیت دستگاه
- مشاهده گزارش‌ها
- دسترسی به لاگ‌ها

### کاربر عادی (User)
- نمایش داشبورد
- مشاهده اطلاعات دستگاه‌ها
- گزارش‌های محدود

## امنیت

- **احراز هویت**: سیستم Login/Logout
- **رمزگذاری**: Bcrypt برای رمز عبور
- **API Security**: API Key authentication
- **SQL Injection**: استفاده از Prepared Statements
- **XSS Protection**: Sanitization و Validation

## پشتیبانی و توسعه

### لاگ‌گیری
- لاگ خطاها در `logs/error.log`
- لاگ API در `logs/api.log`
- لاگ دسترسی در `logs/access.log`

### Debug Mode
برای فعال کردن حالت debug در `config/config.php`:
```php
'debug' => true
```

### اضافه کردن ویژگی جدید
1. مدل جدید در `models/`
2. کنترلر جدید در `controllers/`
3. ویو جدید در `views/`
4. Route جدید در `index.php`

## مسائل رایج

### خطای اتصال به پایگاه داده
- بررسی اطلاعات اتصال در `config/database.php`
- اطمینان از اجرای بودن MySQL
- بررسی مجوزات کاربر پایگاه داده

### 404 در API
- بررسی فایل `.htaccess`
- اطمینان از فعال بودن mod_rewrite

### مشکل فونت فارسی
- بررسی اتصال اینترنت (فونت از CDN بارگذاری می‌شود)
- charset صفحه باید UTF-8 باشد

## مجوز

این پروژه تحت مجوز MIT منتشر شده است.

## تماس و پشتیبانی

- **شرکت**: کیان ورنا
- **محصول**: ویتومیکس
- **ایمیل**: support@kianvarna.com
- **تلفن**: 021-12345678

## تاریخچه تغییرات

### نسخه 1.0.0
- پیاده‌سازی اولیه سیستم
- API دستگاه‌ها
- داشبورد مدیریت
- سیستم احراز هویت
- گزارش‌گیری پایه