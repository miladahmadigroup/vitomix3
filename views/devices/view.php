<?php require_once 'views/layout/header.php'; ?>

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1>
                <i class="bi bi-cpu"></i> 
                جزئیات دستگاه <?= htmlspecialchars($device['device_name']) ?>
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/dashboard">داشبورد</a></li>
                    <li class="breadcrumb-item"><a href="/devices">دستگاه‌ها</a></li>
                    <li class="breadcrumb-item active"><?= htmlspecialchars($device['device_serial']) ?></li>
                </ol>
            </nav>
        </div>
        <div>
            <a href="/devices" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-right"></i> بازگشت
            </a>
            <?php if (isset($_SESSION['user_data']) && ($_SESSION['user_data']['role'] === 'admin' || $_SESSION['user_data']['role'] === 'technician')): ?>
            <a href="/devices/edit/<?= htmlspecialchars($device['device_serial']) ?>" class="btn btn-primary">
                <i class="bi bi-pencil"></i> ویرایش
            </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- اطلاعات اصلی دستگاه -->
<div class="row g-4 mb-4">
    <!-- اطلاعات کلی -->
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-info-circle"></i> 
                    اطلاعات کلی دستگاه
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <strong>سریال دستگاه:</strong><br>
                        <span class="fs-5 text-primary font-monospace">
                            <?= htmlspecialchars($device['device_serial']) ?>
                        </span>
                    </div>
                    <div class="col-md-6">
                        <strong>نام دستگاه:</strong><br>
                        <?= htmlspecialchars($device['device_name']) ?>
                    </div>
                    <div class="col-md-6">
                        <strong>مدل:</strong><br>
                        <span class="badge bg-info fs-6">
                            <?= htmlspecialchars($device['model'] ?? 'ویتومیکس') ?>
                        </span>
                    </div>
                    <div class="col-md-6">
                        <strong>نوع قرارداد:</strong><br>
                        <span class="badge bg-<?= $device['rent_type'] === 'sale' ? 'success' : 'warning' ?> fs-6">
                            <?= $device['rent_type'] === 'sale' ? 'فروش' : 'اجاره' ?>
                        </span>
                    </div>
                    <div class="col-12">
                        <strong>مکان نصب:</strong><br>
                        <i class="bi bi-geo-alt text-danger"></i> 
                        <?= htmlspecialchars($device['location']) ?>
                    </div>
                    <div class="col-md-6">
                        <strong>نام مشتری:</strong><br>
                        <?= htmlspecialchars($device['customer_name']) ?>
                    </div>
                    <div class="col-md-6">
                        <strong>تلفن مشتری:</strong><br>
                        <a href="tel:<?= htmlspecialchars($device['customer_phone']) ?>" class="text-decoration-none">
                            <i class="bi bi-telephone"></i> 
                            <?= htmlspecialchars($device['customer_phone']) ?>
                        </a>
                    </div>
                    <div class="col-md-6">
                        <strong>تاریخ نصب:</strong><br>
                        <?= $device['installation_date'] ? date('Y/m/d', strtotime($device['installation_date'])) : 'نامشخص' ?>
                    </div>
                    <div class="col-md-6">
                        <strong>آخرین تعمیرات:</strong><br>
                        <?= $device['last_maintenance'] ? date('Y/m/d', strtotime($device['last_maintenance'])) : 'هرگز' ?>
                    </div>
                    <?php if (!empty($device['notes'])): ?>
                    <div class="col-12">
                        <strong>یادداشت:</strong><br>
                        <p class="text-muted mb-0"><?= nl2br(htmlspecialchars($device['notes'])) ?></p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- وضعیت فعلی -->
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header bg-<?= $device_status['online_status'] === 'online' ? 'success' : 'danger' ?> text-white">
                <h5 class="mb-0">
                    <i class="bi bi-activity"></i> 
                    وضعیت فعلی
                </h5>
            </div>
            <div class="card-body text-center">
                <div class="mb-4">
                    <i class="bi bi-<?= $device_status['online_status'] === 'online' ? 'wifi' : 'wifi-off' ?>" 
                       style="font-size: 4rem; color: <?= $device_status['online_status'] === 'online' ? '#28a745' : '#dc3545' ?>;"></i>
                    <h3 class="mt-2 <?= $device_status['online_status'] === 'online' ? 'text-success' : 'text-danger' ?>">
                        <?= $device_status['online_status'] === 'online' ? 'آنلاین' : 'آفلاین' ?>
                    </h3>
                    <small class="text-muted">
                        آخرین اتصال: 
                        <?= $device_status['last_seen'] ? date('Y/m/d H:i:s', strtotime($device_status['last_seen'])) : 'هرگز' ?>
                    </small>
                </div>
                
                <!-- آمار فعلی -->
                <?php if (isset($recent_logs[0])): ?>
                <?php $lastLog = $recent_logs[0]; ?>
                <div class="row text-center">
                    <div class="col-12 mb-3">
                        <h5 class="text-primary">
                            <?= number_format($lastLog['pump_runtime']) ?> دقیقه
                        </h5>
                        <small>کارکرد کل پمپ</small>
                    </div>
                    <div class="col-12 mb-3">
                        <h5 class="text-info">
                            <?= $lastLog['set_pressure'] ?> mmHg
                        </h5>
                        <small>فشار تنظیم شده</small>
                    </div>
                    <div class="col-12">
                        <h5 class="text-<?= $lastLog['total_errors'] > 0 ? 'warning' : 'success' ?>">
                            <?= $lastLog['total_errors'] ?>
                        </h5>
                        <small>تعداد خطاها</small>
                    </div>
                </div>
                <?php else: ?>
                <p class="text-muted">هنوز داده‌ای دریافت نشده است</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- آمار عملکرد -->
<div class="row g-4 mb-4">
    <div class="col-lg-3 col-md-6">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?= $device_stats['total_errors'] ?? 0 ?></h4>
                        <p class="mb-0">کل خطاها</p>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-exclamation-triangle" style="font-size: 2em; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?= $device_stats['today_errors'] ?? 0 ?></h4>
                        <p class="mb-0">خطاهای امروز</p>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-calendar-day" style="font-size: 2em; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6">
        <div class="card text-white bg-info">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?= number_format($device_stats['avg_runtime'] ?? 0) ?></h4>
                        <p class="mb-0">میانگین کارکرد</p>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-speedometer2" style="font-size: 2em; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6">
        <div class="card text-white bg-success">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>
                            <?php 
                            $daysSinceInstall = $device['installation_date'] ? 
                                floor((time() - strtotime($device['installation_date'])) / 86400) : 0;
                            echo $daysSinceInstall;
                            ?>
                        </h4>
                        <p class="mb-0">روز فعالیت</p>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-calendar-check" style="font-size: 2em; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- نمودار عملکرد -->
<?php if (!empty($performance_data)): ?>
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-graph-up"></i> 
                    نمودار عملکرد 7 روز گذشته
                </h5>
            </div>
            <div class="card-body">
                <canvas id="performanceChart" height="100"></canvas>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- آخرین لاگ‌ها و خطاها -->
<div class="row g-4 mb-4">
    <!-- آخرین لاگ‌ها -->
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-file-text"></i> 
                    آخرین لاگ‌ها
                </h5>
                <a href="/devices/logs/<?= htmlspecialchars($device['device_serial']) ?>" class="btn btn-sm btn-outline-primary">
                    مشاهده همه
                </a>
            </div>
            <div class="card-body">
                <?php if (!empty($recent_logs)): ?>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>زمان</th>
                                <th>کارکرد پمپ</th>
                                <th>فشار</th>
                                <th>خطاها</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_slice($recent_logs, 0, 5) as $log): ?>
                            <tr>
                                <td>
                                    <small>
                                        <?= date('m/d H:i', strtotime($log['log_timestamp'])) ?>
                                    </small>
                                </td>
                                <td>
                                    <span class="badge bg-secondary">
                                        <?= number_format($log['pump_runtime']) ?>min
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-info">
                                        <?= $log['set_pressure'] ?>mmHg
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-<?= $log['total_errors'] > 0 ? 'warning' : 'success' ?>">
                                        <?= $log['total_errors'] ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="text-center text-muted py-4">
                    <i class="bi bi-inbox" style="font-size: 2em;"></i>
                    <p class="mt-2 mb-0">هنوز لاگی ثبت نشده است</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- آخرین خطاها -->
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-exclamation-triangle"></i> 
                    آخرین خطاها
                </h5>
                <a href="/devices/errors/<?= htmlspecialchars($device['device_serial']) ?>" class="btn btn-sm btn-outline-warning">
                    مشاهده همه
                </a>
            </div>
            <div class="card-body">
                <?php if (!empty($recent_errors)): ?>
                <div class="list-group list-group-flush">
                    <?php foreach (array_slice($recent_errors, 0, 5) as $error): ?>
                    <div class="list-group-item">
                        <div class="d-flex w-100 justify-content-between">
                            <h6 class="mb-1">
                                <span class="badge bg-danger">
                                    <?= htmlspecialchars($error['error_type']) ?>
                                </span>
                            </h6>
                            <small><?= date('m/d H:i', strtotime($error['error_date'] . ' ' . $error['error_time'])) ?></small>
                        </div>
                        <p class="mb-1">
                            <small class="text-muted">
                                فشار تنظیمی: <?= $error['set_pressure'] ?>mmHg | 
                                فشار دستگاه: <?= $error['device_pressure'] ?>mmHg
                            </small>
                        </p>
                        <?php if ($error['resolution_duration']): ?>
                        <small class="text-success">
                            <i class="bi bi-check-circle"></i>
                            حل شده در <?= $error['resolution_duration'] ?> دقیقه
                        </small>
                        <?php else: ?>
                        <small class="text-warning">
                            <i class="bi bi-clock"></i>
                            در انتظار رفع
                        </small>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="text-center text-muted py-4">
                    <i class="bi bi-check-circle" style="font-size: 2em; color: #28a745;"></i>
                    <p class="mt-2 mb-0 text-success">هیچ خطایی ثبت نشده است</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- دکمه‌های عملیات -->
<div class="row g-3">
    <div class="col-lg-3 col-md-6">
        <button class="btn btn-success w-100" onclick="sendTestCommand()">
            <i class="bi bi-play-circle"></i> 
            تست دستگاه
        </button>
    </div>
    <div class="col-lg-3 col-md-6">
        <button class="btn btn-warning w-100" onclick="restartDevice()">
            <i class="bi bi-arrow-clockwise"></i> 
            ری‌استارت دستگاه
        </button>
    </div>
    <div class="col-lg-3 col-md-6">
        <button class="btn btn-info w-100" onclick="downloadReport()">
            <i class="bi bi-download"></i> 
            دانلود گزارش
        </button>
    </div>
    <div class="col-lg-3 col-md-6">
        <button class="btn btn-outline-primary w-100" onclick="refreshData()">
            <i class="bi bi-arrow-clockwise"></i> 
            بروزرسانی داده‌ها
        </button>
    </div>
</div>

<script>
// متغیرهای سراسری
const deviceSerial = '<?= htmlspecialchars($device['device_serial']) ?>';

// نمودار عملکرد
<?php if (!empty($performance_data)): ?>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('performanceChart').getContext('2d');
    
    const performanceData = <?= json_encode($performance_data) ?>;
    
    const chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: performanceData.map(item => {
                const date = new Date(item.log_date);
                return date.toLocaleDateString('fa-IR');
            }),
            datasets: [
                {
                    label: 'میانگین کارکرد پمپ (دقیقه)',
                    data: performanceData.map(item => item.avg_runtime),
                    borderColor: '#007bff',
                    backgroundColor: 'rgba(0, 123, 255, 0.1)',
                    tension: 0.4,
                    yAxisID: 'y'
                },
                {
                    label: 'تعداد خطاها',
                    data: performanceData.map(item => item.daily_errors),
                    borderColor: '#dc3545',
                    backgroundColor: 'rgba(220, 53, 69, 0.1)',
                    tension: 0.4,
                    yAxisID: 'y1'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    labels: {
                        font: {
                            family: 'Vazir'
                        }
                    }
                }
            },
            scales: {
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    title: {
                        display: true,
                        text: 'کارکرد (دقیقه)'
                    }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    title: {
                        display: true,
                        text: 'تعداد خطاها'
                    },
                    grid: {
                        drawOnChartArea: false,
                    },
                }
            }
        }
    });
});
<?php endif; ?>

// تابع ارسال دستور تست
function sendTestCommand() {
    if (confirm('آیا می‌خواهید دستور تست به دستگاه ' + deviceSerial + ' ارسال شود؟')) {
        const button = event.target;
        const originalText = button.innerHTML;
        showLoading(button);
        
        fetch('/api/v1/device-command', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                device_serial: deviceSerial,
                command: 'test'
            })
        })
        .then(response => response.json())
        .then(data => {
            hideLoading(button, originalText);
            if (data.success) {
                showToast('دستور تست با موفقیت ارسال شد', 'success');
            } else {
                showToast(data.message || 'خطا در ارسال دستور', 'danger');
            }
        })
        .catch(error => {
            hideLoading(button, originalText);
            showToast('خطا در ارتباط با سرور', 'danger');
        });
    }
}

// تابع ری‌استارت دستگاه
function restartDevice() {
    if (confirm('آیا می‌خواهید دستگاه ' + deviceSerial + ' را ری‌استارت کنید؟\n\nاین عملیات ممکن است چند دقیقه طول بکشد.')) {
        const button = event.target;
        const originalText = button.innerHTML;
        showLoading(button);
        
        fetch('/api/v1/device-command', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                device_serial: deviceSerial,
                command: 'restart'
            })
        })
        .then(response => response.json())
        .then(data => {
            hideLoading(button, originalText);
            if (data.success) {
                showToast('دستور ری‌استارت ارسال شد. دستگاه ممکن است چند دقیقه آفلاین باشد.', 'info');
            } else {
                showToast(data.message || 'خطا در ارسال دستور', 'danger');
            }
        })
        .catch(error => {
            hideLoading(button, originalText);
            showToast('خطا در ارتباط با سرور', 'danger');
        });
    }
}

// تابع دانلود گزارش
function downloadReport() {
    const button = event.target;
    const originalText = button.innerHTML;
    showLoading(button);
    
    const url = `/api/v1/devices/${deviceSerial}/report?format=pdf`;
    
    fetch(url)
    .then(response => {
        hideLoading(button, originalText);
        if (response.ok) {
            // ایجاد لینک دانلود
            const link = document.createElement('a');
            link.href = url;
            link.download = `device-report-${deviceSerial}.pdf`;
            link.click();
            showToast('گزارش در حال دانلود است...', 'info');
        } else {
            showToast('خطا در تولید گزارش', 'danger');
        }
    })
    .catch(error => {
        hideLoading(button, originalText);
        showToast('خطا در دانلود گزارش', 'danger');
    });
}

// تابع بروزرسانی داده‌ها
function refreshData() {
    location.reload();
}

// بروزرسانی خودکار وضعیت دستگاه هر 30 ثانیه
setInterval(() => {
    if (document.visibilityState === 'visible') {
        updateDeviceStatus();
    }
}, 30000);

function updateDeviceStatus() {
    fetch(`/api/v1/devices/${deviceSerial}/status`)
    .then(response => response.json())
    .then(data => {
        if (data.success && data.device) {
            updateStatusDisplay(data.device);
        }
    })
    .catch(error => {
        console.error('Status update error:', error);
    });
}

function updateStatusDisplay(device) {
    // بروزرسانی نمایش وضعیت آنلاین/آفلاین
    const statusCard = document.querySelector('.card-header.bg-success, .card-header.bg-danger');
    const statusIcon = document.querySelector('.bi-wifi, .bi-wifi-off');
    const statusText = statusCard.parentElement.querySelector('h3');
    const lastSeenText = statusCard.parentElement.querySelector('small');
    
    if (device.online_status === 'online') {
        statusCard.className = 'card-header bg-success text-white';
        statusIcon.className = 'bi bi-wifi';
        statusText.className = 'mt-2 text-success';
        statusText.textContent = 'آنلاین';
    } else {
        statusCard.className = 'card-header bg-danger text-white';
        statusIcon.className = 'bi bi-wifi-off';
        statusText.className = 'mt-2 text-danger';
        statusText.textContent = 'آفلاین';
    }
    
    if (device.last_seen) {
        const lastSeen = new Date(device.last_seen);
        lastSeenText.textContent = 'آخرین اتصال: ' + lastSeen.toLocaleDateString('fa-IR') + ' ' + lastSeen.toLocaleTimeString('fa-IR');
    }
}
</script>

<?php require_once 'views/layout/footer.php'; ?>