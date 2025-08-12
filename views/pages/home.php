<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سیستم مدیریت کیان ورنا</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/rastikerdar/vazir-font@v30.1.0/dist/font-face.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { 
            font-family: 'Vazir', sans-serif; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .main-container { 
            max-width: 1200px; 
            margin: 50px auto; 
        }
        .card { 
            border: none; 
            border-radius: 20px; 
            box-shadow: 0 8px 40px rgba(0,0,0,0.15);
            backdrop-filter: blur(10px);
            background: rgba(255,255,255,0.95);
        }
        .card-header {
            background: linear-gradient(90deg, #2c5aa0, #1e3d6f);
            border-radius: 20px 20px 0 0 !important;
            padding: 30px;
        }
        .btn-primary { 
            background: linear-gradient(90deg, #2c5aa0, #1e3d6f); 
            border: none;
            border-radius: 10px;
            padding: 12px 20px;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(44, 90, 160, 0.3);
        }
        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
            color: white;
        }
        .stats-number {
            font-size: 3rem;
            font-weight: bold;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }
    </style>
</head>
<body>
    <div class="container-fluid main-container">
        <div class="card">
            <div class="card-header text-white text-center">
                <h1 class="mb-2"><i class="bi bi-heart-pulse"></i> سیستم مدیریت کیان ورنا</h1>
                <p class="mb-0">دستگاه‌های ویتومیکس - وکیوم تراپی زخم</p>
            </div>
            <div class="card-body p-4">
                
                <!-- هدر صفحه اصلی -->
                <div class="text-center mb-5">
                    <h2 class="display-5">
                        <i class="bi bi-heart-pulse-fill text-danger"></i>
                        خوش آمدید به سیستم مدیریت کیان ورنا
                    </h2>
                    <p class="lead">سیستم نظارت و مدیریت دستگاه‌های ویتومیکس برای وکیوم تراپی زخم</p>
                </div>
                
                <!-- کارت‌های آمار اصلی -->
                <div class="row g-4 mb-5">
                    <div class="col-lg-3 col-md-6">
                        <div class="card stats-card h-100">
                            <div class="card-body text-center text-white">
                                <i class="bi bi-cpu" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                                <h2 class="stats-number mb-2"><?= isset($device_stats['total_devices']) ? $device_stats['total_devices'] : 5 ?></h2>
                                <p class="mb-0 fs-5">دستگاه ثبت شده</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-3 col-md-6">
                        <div class="card h-100" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                            <div class="card-body text-center text-white">
                                <i class="bi bi-wifi" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                                <h2 class="stats-number mb-2"><?= isset($device_stats['online_devices']) ? $device_stats['online_devices'] : 3 ?></h2>
                                <p class="mb-0 fs-5">آنلاین</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-3 col-md-6">
                        <div class="card h-100" style="background: linear-gradient(135deg, #fc4a1a 0%, #f7b733 100%);">
                            <div class="card-body text-center text-white">
                                <i class="bi bi-tools" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                                <h2 class="stats-number mb-2"><?= isset($device_stats['maintenance_devices']) ? $device_stats['maintenance_devices'] : 1 ?></h2>
                                <p class="mb-0 fs-5">در تعمیرات</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-3 col-md-6">
                        <div class="card h-100" style="background: linear-gradient(135deg, #e53935 0%, #e35d5b 100%);">
                            <div class="card-body text-center text-white">
                                <i class="bi bi-wifi-off" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                                <h2 class="stats-number mb-2">1</h2>
                                <p class="mb-0 fs-5">آفلاین</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- دکمه‌های دسترسی سریع -->
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="card h-100">
                            <div class="card-header">
                                <h4 class="mb-0">
                                    <i class="bi bi-lightning-fill"></i>
                                    دسترسی سریع
                                </h4>
                            </div>
                            <div class="card-body">
                                <div class="d-grid gap-3">
                                    <a href="<?= isset($base_path) ? $base_path : '/kianvarna' ?>/dashboard" class="btn btn-primary btn-lg">
                                        <i class="bi bi-speedometer2"></i>
                                        ورود به داشبورد
                                    </a>
                                    
                                    <a href="<?= isset($base_path) ? $base_path : '/kianvarna' ?>/auth/login" class="btn btn-outline-primary btn-lg">
                                        <i class="bi bi-person-check"></i>
                                        ورود کاربران
                                    </a>
                                    
                                    <a href="<?= isset($base_path) ? $base_path : '/kianvarna' ?>/devices" class="btn btn-outline-secondary btn-lg">
                                        <i class="bi bi-cpu"></i>
                                        مشاهده دستگاه‌ها
                                    </a>
                                    
                                    <a href="<?= isset($base_path) ? $base_path : '/kianvarna' ?>/test" class="btn btn-outline-info btn-lg">
                                        <i class="bi bi-tools"></i>
                                        تست سیستم
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-6">
                        <div class="card h-100">
                            <div class="card-header">
                                <h4 class="mb-0">
                                    <i class="bi bi-info-circle"></i>
                                    درباره سیستم
                                </h4>
                            </div>
                            <div class="card-body">
                                <h6 class="text-primary">ویژگی‌های کلیدی:</h6>
                                <ul class="list-unstyled">
                                    <li class="mb-2">
                                        <i class="bi bi-check-circle text-success me-2"></i>
                                        نظارت لحظه‌ای بر دستگاه‌ها
                                    </li>
                                    <li class="mb-2">
                                        <i class="bi bi-check-circle text-success me-2"></i>
                                        مدیریت خطاها و عیب‌یابی
                                    </li>
                                    <li class="mb-2">
                                        <i class="bi bi-check-circle text-success me-2"></i>
                                        گزارش‌گیری پیشرفته
                                    </li>
                                    <li class="mb-2">
                                        <i class="bi bi-check-circle text-success me-2"></i>
                                        API مخصوص دستگاه‌ها
                                    </li>
                                    <li class="mb-2">
                                        <i class="bi bi-check-circle text-success me-2"></i>
                                        مدیریت چندسطحی کاربران
                                    </li>
                                </ul>
                                
                                <div class="mt-3 text-center">
                                    <small class="text-muted">
                                        <i class="bi bi-shield-check text-success"></i>
                                        سیستم امن و قابل اعتماد
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
            <div class="card-footer text-center bg-light">
                <small class="text-muted">
                    © <?= date('Y') ?> شرکت کیان ورنا - نسخه 1.0.0
                </small>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html></li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-primary">
                                <i class="bi bi-heart-pulse"></i>
                                دستگاه ویتومیکس
                            </h5>
                            <p class="text-muted">
                                دستگاه ویتومیکس یک تکنولوژی پیشرفته برای وکیوم تراپی زخم است که به بهبود سریع‌تر زخم‌ها کمک می‌کند.
                            </p>
                            <ul class="list-unstyled">
                                <li class="mb-1">
                                    <i class="bi bi-arrow-left text-primary me-2"></i>
                                    کنترل دقیق فشار
                                </li>
                                <li class="mb-1">
                                    <i class="bi bi-arrow-left text-primary me-2"></i>
                                    نظارت مداوم
                                </li>
                                <li class="mb-1">
                                    <i class="bi bi-arrow-left text-primary me-2"></i>
                                    قابلیت اجاره و فروش
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- دکمه‌های دسترسی سریع -->
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-lightning-fill"></i>
                        دسترسی سریع
                    </h5>
                </div>
                <div class="card-body d-flex flex-column">
                    <div class="d-grid gap-3 flex-grow-1">
                        <a href="/dashboard" class="btn btn-primary btn-lg">
                            <i class="bi bi-speedometer2"></i>
                            ورود به داشبورد
                        </a>
                        
                        <a href="/auth/login" class="btn btn-outline-primary btn-lg">
                            <i class="bi bi-person-check"></i>
                            ورود کاربران
                        </a>
                        
                        <a href="/devices" class="btn btn-outline-secondary btn-lg">
                            <i class="bi bi-cpu"></i>
                            مشاهده دستگاه‌ها
                        </a>
                        
                        <a href="/contact" class="btn btn-outline-info btn-lg">
                            <i class="bi bi-envelope"></i>
                            تماس با پشتیبانی
                        </a>
                    </div>
                    
                    <div class="mt-3 text-center">
                        <small class="text-muted">
                            <i class="bi bi-shield-check text-success"></i>
                            سیستم امن و قابل اعتماد
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- بخش اطلاعات تکمیلی -->
    <div class="row g-4 mt-4">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body text-center">
                    <i class="bi bi-graph-up-arrow text-primary" style="font-size: 3rem;"></i>
                    <h5 class="mt-3">نظارت لحظه‌ای</h5>
                    <p class="text-muted">
                        دریافت داده‌های لحظه‌ای از تمام دستگاه‌ها و نمایش وضعیت آن‌ها به صورت زنده
                    </p>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body text-center">
                    <i class="bi bi-bell-fill text-warning" style="font-size: 3rem;"></i>
                    <h5 class="mt-3">هشدارهای هوشمند</h5>
                    <p class="text-muted">
                        دریافت اطلاع‌رسانی فوری در صورت بروز خطا یا نیاز به تعمیر و نگهداری
                    </p>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body text-center">
                    <i class="bi bi-file-earmark-bar-graph text-success" style="font-size: 3rem;"></i>
                    <h5 class="mt-3">گزارش‌های جامع</h5>
                    <p class="text-muted">
                        تولید گزارش‌های تفصیلی از عملکرد دستگاه‌ها و آمار خطاها
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.stats-number {
    font-size: 3rem;
    font-weight: bold;
    text-shadow: 0 2px 4px rgba(0,0,0,0.3);
}

.card:hover {
    transform: translateY(-5px);
    transition: all 0.3s ease;
}

.btn {
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}
</style>

<?php require_once 'views/layout/footer.php'; ?>