<?php require_once 'views/layout/header.php'; ?>

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="bi bi-speedometer2"></i> داشبورد مدیریت</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active">داشبورد</li>
                </ol>
            </nav>
        </div>
        <div class="text-end">
            <small class="text-light">
                <i class="bi bi-clock"></i>
                آخرین بروزرسانی: <?= date('Y/m/d H:i') ?>
            </small>
            <?php if (isset($_SESSION['user_data'])): ?>
            <br>
            <small class="text-light">
                <i class="bi bi-person"></i>
                خوش آمدید <?= htmlspecialchars($_SESSION['user_data']['full_name']) ?>
            </small>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- کارت‌های آمار کلی -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card stats-card h-100" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <div class="card-body text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stats-number"><?= $device_stats['total_devices'] ?? 0 ?></div>
                        <div class="fs-6">کل دستگاه‌ها</div>
                        <small class="opacity-75">
                            <?= ($device_stats['rent_devices'] ?? 0) ?> اجاره‌ای، 
                            <?= ($device_stats['total_devices'] ?? 0) - ($device_stats['rent_devices'] ?? 0) ?> فروش
                        </small>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-cpu" style="font-size: 3em; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent text-white">
                <a href="/devices" class="text-white text-decoration-none">
                    <small><i class="bi bi-arrow-left"></i> مشاهده همه</small>
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="card stats-card h-100" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
            <div class="card-body text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stats-number"><?= $device_stats['online_devices'] ?? 0 ?></div>
                        <div class="fs-6">دستگاه‌های آنلاین</div>
                        <small class="opacity-75">
                            <?php 
                            $onlinePercent = ($device_stats['total_devices'] ?? 0) > 0 ? 
                                round((($device_stats['online_devices'] ?? 0) / $device_stats['total_devices']) * 100, 1) : 0;
                            echo $onlinePercent . '% از کل';
                            ?>
                        </small>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-wifi" style="font-size: 3em; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent text-white">
                <small><i class="bi bi-activity"></i> در حال نظارت</small>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="card stats-card h-100" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
            <div class="card-body text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stats-number"><?= $device_stats['active_devices'] ?? 0 ?></div>
                        <div class="fs-6">دستگاه‌های فعال</div>
                        <small class="opacity-75">
                            آماده به کار و عملیاتی
                        </small>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-check-circle" style="font-size: 3em; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent text-white">
                <small><i class="bi bi-gear"></i> وضعیت عملیاتی</small>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="card stats-card h-100" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
            <div class="card-body text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stats-number"><?= $device_stats['maintenance_devices'] ?? 0 ?></div>
                        <div class="fs-6">در تعمیرات</div>
                        <small class="opacity-75">
                            نیازمند توجه و بررسی
                        </small>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-tools" style="font-size: 3em; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent text-white">
                <?php if (($device_stats['maintenance_devices'] ?? 0) > 0): ?>
                <small><i class="bi bi-exclamation-triangle"></i> نیاز به بررسی</small>
                <?php else: ?>
                <small><i class="bi bi-check"></i> همه عملیاتی</small>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- بخش اصلی داشبورد -->
<div class="row g-4">
    <!-- نمودار وضعیت دستگاه‌ها -->
    <div class="col-lg-8 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-pie-chart"></i> 
                    تحلیل وضعیت دستگاه‌ها
                </h5>
                <div class="btn-group btn-group-sm" role="group">
                    <button type="button" class="btn btn-outline-primary active" onclick="showChart('status')">
                        وضعیت
                    </button>
                    <button type="button" class="btn btn-outline-primary" onclick="showChart('connection')">
                        اتصال
                    </button>
                    <button type="button" class="btn btn-outline-primary" onclick="showChart('type')">
                        نوع قرارداد
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <canvas id="statusChart" height="120"></canvas>
                    </div>
                    <div class="col-md-4">
                        <div id="chartLegend" class="mt-3">
                            <!-- Legend will be populated by JavaScript -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- اعلان‌های سیستم -->
    <div class="col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-bell"></i> 
                    اعلان‌های سیستم
                </h5>
                <span class="badge bg-primary">
                    <?= count($offline_devices ?? []) + count($maintenance_devices ?? []) ?>
                </span>
            </div>
            <div class="card-body p-0" style="max-height: 400px; overflow-y: auto;">
                <?php $hasNotifications = false; ?>
                
                <!-- دستگاه‌های آفلاین -->
                <?php if (!empty($offline_devices)): ?>
                    <?php $hasNotifications = true; ?>
                    <?php foreach ($offline_devices as $device): ?>
                    <div class="alert alert-warning mx-3 my-2 py-2">
                        <div class="d-flex align-items-start">
                            <i class="bi bi-wifi-off text-warning me-2 mt-1"></i>
                            <div class="flex-grow-1">
                                <h6 class="alert-heading mb-1">
                                    <a href="/devices/view/<?= htmlspecialchars($device['device_serial']) ?>" 
                                       class="text-decoration-none text-warning">
                                        <?= htmlspecialchars($device['device_name']) ?>
                                    </a>
                                </h6>
                                <small class="mb-1 d-block"><?= htmlspecialchars($device['device_serial']) ?></small>
                                <small class="text-muted">
                                    آخرین اتصال: 
                                    <?= $device['last_seen'] ? date('m/d H:i', strtotime($device['last_seen'])) : 'نامشخص' ?>
                                </small>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
                
                <!-- دستگاه‌های نیازمند تعمیر -->
                <?php if (!empty($maintenance_devices)): ?>
                    <?php $hasNotifications = true; ?>
                    <?php foreach ($maintenance_devices as $device): ?>
                    <div class="alert alert-info mx-3 my-2 py-2">
                        <div class="d-flex align-items-start">
                            <i class="bi bi-tools text-info me-2 mt-1"></i>
                            <div class="flex-grow-1">
                                <h6 class="alert-heading mb-1">
                                    <a href="/devices/view/<?= htmlspecialchars($device['device_serial']) ?>" 
                                       class="text-decoration-none text-info">
                                        <?= htmlspecialchars($device['device_name']) ?>
                                    </a>
                                </h6>
                                <small class="mb-1 d-block"><?= htmlspecialchars($device['device_serial']) ?></small>
                                <small class="text-muted">
                                    آخرین تعمیر: 
                                    <?= $device['last_maintenance'] ? date('Y/m/d', strtotime($device['last_maintenance'])) : 'هرگز' ?>
                                </small>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
                
                <!-- پیام عدم وجود اعلان -->
                <?php if (!$hasNotifications): ?>
                <div class="text-center py-5">
                    <i class="bi bi-check-circle text-success" style="font-size: 3rem;"></i>
                    <h5 class="text-success mt-3">عالی!</h5>
                    <p class="text-muted mb-0">همه دستگاه‌ها در وضعیت عادی هستند</p>
                </div>
                <?php endif; ?>
            </div>
            <?php if ($hasNotifications): ?>
            <div class="card-footer text-center">
                <a href="/notifications" class="btn btn-sm btn-outline-primary">
                    مشاهده همه اعلان‌ها
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- جدول دستگاه‌ها -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-list"></i> 
                    آخرین وضعیت دستگاه‌ها
                </h5>
                <div>
                    <button class="btn btn-sm btn-outline-secondary" onclick="refreshDeviceStatus()">
                        <i class="bi bi-arrow-clockwise"></i> بروزرسانی
                    </button>
                    <a href="/devices" class="btn btn-sm btn-primary">
                        مشاهده همه <i class="bi bi-arrow-left"></i>
                    </a>
                </div>
            </div>
            <div class="card-body">
                <?php if (!empty($devices_with_status)): ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>دستگاه</th>
                                <th>مکان</th>
                                <th>مشتری</th>
                                <th>وضعیت دستگاه</th>
                                <th>وضعیت اتصال</th>
                                <th>آخرین فعالیت</th>
                                <th>عملیات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_slice($devices_with_status, 0, 10) as $device): ?>
                            <tr class="device-row" data-device-serial="<?= htmlspecialchars($device['device_serial']) ?>">
                                <td>
                                    <div>
                                        <strong class="text-primary">
                                            <?= htmlspecialchars($device['device_name']) ?>
                                        </strong>
                                        <br>
                                        <small class="text-muted font-monospace">
                                            <?= htmlspecialchars($device['device_serial']) ?>
                                        </small>
                                    </div>
                                </td>
                                <td>
                                    <small class="text-muted" title="<?= htmlspecialchars($device['location'] ?? 'نامشخص') ?>">
                                        <i class="bi bi-geo-alt"></i>
                                        <?= htmlspecialchars(mb_substr($device['location'] ?? 'نامشخص', 0, 25)) ?>
                                        <?= mb_strlen($device['location'] ?? '') > 25 ? '...' : '' ?>
                                    </small>
                                </td>
                                <td>
                                    <div>
                                        <small><strong><?= htmlspecialchars($device['customer_name'] ?? 'نامشخص') ?></strong></small>
                                        <?php if (!empty($device['customer_phone'])): ?>
                                        <br>
                                        <small class="text-muted">
                                            <i class="bi bi-telephone"></i> 
                                            <?= htmlspecialchars($device['customer_phone']) ?>
                                        </small>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <?php
                                    $statusClass = 'secondary';
                                    $statusText = 'نامشخص';
                                    $statusIcon = 'question-circle';
                                    
                                    switch ($device['status']) {
                                        case 'active':
                                            $statusClass = 'success';
                                            $statusText = 'فعال';
                                            $statusIcon = 'check-circle';
                                            break;
                                        case 'maintenance':
                                            $statusClass = 'warning';
                                            $statusText = 'تعمیرات';
                                            $statusIcon = 'tools';
                                            break;
                                        case 'inactive':
                                            $statusClass = 'secondary';
                                            $statusText = 'غیرفعال';
                                            $statusIcon = 'pause-circle';
                                            break;
                                    }
                                    ?>
                                    <span class="badge bg-<?= $statusClass ?>">
                                        <i class="bi bi-<?= $statusIcon ?>"></i>
                                        <?= $statusText ?>
                                    </span>
                                </td>
                                <td>
                                    <?php 
                                    $onlineClass = 'secondary';
                                    $onlineText = 'نامشخص';
                                    $onlineIcon = 'question-circle';
                                    
                                    if ($device['online_status'] === 'online' && 
                                        $device['last_seen'] && 
                                        strtotime($device['last_seen']) > (time() - 900)) { // 15 دقیقه
                                        $onlineClass = 'success';
                                        $onlineText = 'آنلاین';
                                        $onlineIcon = 'wifi';
                                    } elseif ($device['last_seen']) {
                                        $onlineClass = 'danger';
                                        $onlineText = 'آفلاین';
                                        $onlineIcon = 'wifi-off';
                                    }
                                    ?>
                                    <span class="badge bg-<?= $onlineClass ?>">
                                        <i class="bi bi-<?= $onlineIcon ?>"></i>
                                        <?= $onlineText ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($device['last_seen']): ?>
                                        <small>
                                            <?= date('m/d H:i', strtotime($device['last_seen'])) ?>
                                        </small>
                                        <br>
                                        <small class="text-muted">
                                            <?php
                                            $diff = time() - strtotime($device['last_seen']);
                                            if ($diff < 60) {
                                                echo 'اکنون';
                                            } elseif ($diff < 3600) {
                                                echo floor($diff / 60) . ' دقیقه پیش';
                                            } elseif ($diff < 86400) {
                                                echo floor($diff / 3600) . ' ساعت پیش';
                                            } else {
                                                echo floor($diff / 86400) . ' روز پیش';
                                            }
                                            ?>
                                        </small>
                                    <?php else: ?>
                                        <small class="text-muted">هرگز</small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="/devices/view/<?= htmlspecialchars($device['device_serial']) ?>" 
                                       class="btn btn-sm btn-outline-primary" title="مشاهده جزئیات">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <?php if (count($devices_with_status) > 10): ?>
                <div class="text-center mt-3">
                    <p class="text-muted">
                        نمایش 10 دستگاه از <?= count($devices_with_status) ?> دستگاه
                    </p>
                    <a href="/devices" class="btn btn-outline-primary">
                        مشاهده همه دستگاه‌ها
                    </a>
                </div>
                <?php endif; ?>
                
                <?php else: ?>
                <div class="text-center py-5">
                    <i class="bi bi-inbox text-muted" style="font-size: 4rem;"></i>
                    <h4 class="text-muted mt-3">هیچ دستگاهی یافت نشد</h4>
                    <p class="text-muted">هنوز هیچ دستگاهی در سیستم ثبت نشده است.</p>
                    <?php if (isset($_SESSION['user_data']) && ($_SESSION['user_data']['role'] === 'admin' || $_SESSION['user_data']['role'] === 'technician')): ?>
                    <a href="/devices/add" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> افزودن اولین دستگاه
                    </a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
// متغیرهای سراسری برای نمودار
let statusChart;
let currentChartType = 'status';

// داده‌های نمودار
const chartData = {
    status: {
        labels: ['فعال', 'در تعمیرات', 'غیرفعال'],
        data: [
            <?= $device_stats['active_devices'] ?? 0 ?>,
            <?= $device_stats['maintenance_devices'] ?? 0 ?>,
            <?= ($device_stats['total_devices'] ?? 0) - ($device_stats['active_devices'] ?? 0) - ($device_stats['maintenance_devices'] ?? 0) ?>
        ],
        colors: ['#28a745', '#ffc107', '#6c757d']
    },
    connection: {
        labels: ['آنلاین', 'آفلاین'],
        data: [
            <?= $device_stats['online_devices'] ?? 0 ?>,
            <?= ($device_stats['total_devices'] ?? 0) - ($device_stats['online_devices'] ?? 0) ?>
        ],
        colors: ['#28a745', '#dc3545']
    },
    type: {
        labels: ['فروش', 'اجاره'],
        data: [
            <?= ($device_stats['total_devices'] ?? 0) - ($device_stats['rent_devices'] ?? 0) ?>,
            <?= $device_stats['rent_devices'] ?? 0 ?>
        ],
        colors: ['#007bff', '#17a2b8']
    }
};

// اجرای اولیه
document.addEventListener('DOMContentLoaded', function() {
    initializeChart();
});

// مقداردهی اولیه نمودار
function initializeChart() {
    const ctx = document.getElementById('statusChart').getContext('2d');
    
    statusChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: chartData.status.labels,
            datasets: [{
                data: chartData.status.data,
                backgroundColor: chartData.status.colors,
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
    
    updateLegend('status');
}

// تغییر نوع نمودار
function showChart(type) {
    currentChartType = type;
    
    // بروزرسانی دکمه‌ها
    document.querySelectorAll('.btn-group .btn').forEach(btn => {
        btn.classList.remove('active');
    });
    event.target.classList.add('active');
    
    // بروزرسانی نمودار
    statusChart.data.labels = chartData[type].labels;
    statusChart.data.datasets[0].data = chartData[type].data;
    statusChart.data.datasets[0].backgroundColor = chartData[type].colors;
    statusChart.update();
    
    updateLegend(type);
}

// بروزرسانی Legend
function updateLegend(type) {
    const legendContainer = document.getElementById('chartLegend');
    const data = chartData[type];
    
    let legendHtml = '<div class="legend">';
    for (let i = 0; i < data.labels.length; i++) {
        legendHtml += `
            <div class="d-flex align-items-center mb-2">
                <div style="width: 16px; height: 16px; background-color: ${data.colors[i]}; margin-left: 8px; border-radius: 2px;"></div>
                <span class="me-auto">${data.labels[i]}</span>
                <strong>${data.data[i]}</strong>
            </div>
        `;
    }
    legendHtml += '</div>';
    
    legendContainer.innerHTML = legendHtml;
}

// بروزرسانی وضعیت دستگاه‌ها
function refreshDeviceStatus() {
    const button = event.target;
    const originalContent = button.innerHTML;
    
    button.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>در حال بروزرسانی...';
    button.disabled = true;
    
    fetch('/api/v1/devices/status', {
        method: 'GET',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('وضعیت دستگاه‌ها بروزرسانی شد', 'success');
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast('خطا در بروزرسانی وضعیت', 'danger');
        }
    })
    .catch(error => {
        showToast('خطا در ارتباط با سرور', 'danger');
    })
    .finally(() => {
        button.innerHTML = originalContent;
        button.disabled = false;
    });
}

// کلیک روی ردیف جدول
document.querySelectorAll('.device-row').forEach(row => {
    row.style.cursor = 'pointer';
    row.addEventListener('click', function(e) {
        if (!e.target.closest('.btn')) {
            const deviceSerial = this.dataset.deviceSerial;
            window.location.href = '/devices/view/' + deviceSerial;
        }
    });
});

// بروزرسانی خودکار هر 30 ثانیه
setInterval(() => {
    if (document.visibilityState === 'visible') {
        updateOnlineStatus();
    }
}, 30000);

function updateOnlineStatus() {
    fetch('/api/v1/dashboard/status')
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateStatusDisplay(data);
        }
    })
    .catch(error => {
        console.error('Auto-update error:', error);
    });
}

function updateStatusDisplay(data) {
    // بروزرسانی آمار در کارت‌ها
    if (data.stats) {
        document.querySelector('.stats-number').textContent = data.stats.total_devices || 0;
        // سایر بروزرسانی‌ها...
    }
}
</script>

<style>
.stats-number {
    font-size: 2.5rem;
    font-weight: bold;
    line-height: 1;
}

.device-row:hover {
    background-color: #f8f9fa;
}

.legend {
    font-size: 0.9rem;
}

.card-footer a:hover {
    text-decoration: underline !important;
}

.alert {
    border-left: 4px solid;
}

.alert-warning {
    border-left-color: #ffc107;
}

.alert-info {
    border-left-color: #17a2b8;
}
</style>

<?php require_once 'views/layout/footer.php'; ?>