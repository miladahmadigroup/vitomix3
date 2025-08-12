<?php require_once 'views/layout/header.php'; ?>

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="bi bi-cpu"></i> مدیریت دستگاه‌ها</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/dashboard">داشبورد</a></li>
                    <li class="breadcrumb-item active">دستگاه‌ها</li>
                </ol>
            </nav>
        </div>
        <div>
            <?php if (isset($_SESSION['user_data']) && ($_SESSION['user_data']['role'] === 'admin' || $_SESSION['user_data']['role'] === 'technician')): ?>
            <a href="/devices/add" class="btn btn-success">
                <i class="bi bi-plus-circle"></i> افزودن دستگاه جدید
            </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- آمار سریع -->
<div class="row mb-4">
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?= $device_stats['total_devices'] ?? 0 ?></h4>
                        <p class="mb-0">کل دستگاه‌ها</p>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-cpu" style="font-size: 2em; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?= $device_stats['online_devices'] ?? 0 ?></h4>
                        <p class="mb-0">آنلاین</p>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-wifi" style="font-size: 2em; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?= $device_stats['maintenance_devices'] ?? 0 ?></h4>
                        <p class="mb-0">در تعمیرات</p>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-tools" style="font-size: 2em; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?= $device_stats['rent_devices'] ?? 0 ?></h4>
                        <p class="mb-0">اجاره‌ای</p>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-calendar-check" style="font-size: 2em; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- فیلتر و جستجو -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="/devices" class="row g-3">
            <div class="col-md-4">
                <label for="search" class="form-label">جستجو</label>
                <input type="text" class="form-control" id="search" name="search" 
                       placeholder="جستجو بر اساس سریال، نام یا مکان..." 
                       value="<?= htmlspecialchars($search ?? '') ?>">
            </div>
            <div class="col-md-2">
                <label for="status" class="form-label">وضعیت</label>
                <select class="form-select" id="status" name="status">
                    <option value="">همه</option>
                    <option value="active">فعال</option>
                    <option value="maintenance">در تعمیرات</option>
                    <option value="inactive">غیرفعال</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="rent_type" class="form-label">نوع قرارداد</label>
                <select class="form-select" id="rent_type" name="rent_type">
                    <option value="">همه</option>
                    <option value="sale">فروش</option>
                    <option value="rent">اجاره</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="online_status" class="form-label">وضعیت اتصال</label>
                <select class="form-select" id="online_status" name="online_status">
                    <option value="">همه</option>
                    <option value="online">آنلاین</option>
                    <option value="offline">آفلاین</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i> جستجو
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- جدول دستگاه‌ها -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="bi bi-list"></i> 
            لیست دستگاه‌ها
            <?php if (!empty($search)): ?>
                <small class="text-muted">(نتایج جستجو برای: "<?= htmlspecialchars($search) ?>")</small>
            <?php endif; ?>
        </h5>
        <div>
            <button class="btn btn-outline-secondary btn-sm" onclick="refreshDevices()">
                <i class="bi bi-arrow-clockwise"></i> بروزرسانی
            </button>
            <?php if (isset($_SESSION['user_data']) && $_SESSION['user_data']['role'] === 'admin'): ?>
            <button class="btn btn-outline-info btn-sm" onclick="exportDevices()">
                <i class="bi bi-download"></i> خروجی Excel
            </button>
            <?php endif; ?>
        </div>
    </div>
    <div class="card-body">
        <?php if (!empty($devices)): ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>سریال دستگاه</th>
                        <th>نام دستگاه</th>
                        <th>مکان</th>
                        <th>مشتری</th>
                        <th>نوع قرارداد</th>
                        <th>وضعیت دستگاه</th>
                        <th>وضعیت اتصال</th>
                        <th>آخرین اتصال</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($devices as $device): ?>
                    <tr class="device-row" data-device-serial="<?= htmlspecialchars($device['device_serial']) ?>">
                        <td>
                            <strong class="text-primary"><?= htmlspecialchars($device['device_serial']) ?></strong>
                        </td>
                        <td>
                                <a href="/devices/view/<?= htmlspecialchars($device['device_serial']) ?>" class="text-decoration-none">
                                <?= htmlspecialchars($device['device_name']) ?>
                            </a>
                        </td>
                        <td>
                            <small class="text-muted" title="<?= htmlspecialchars($device['location'] ?? 'نامشخص') ?>">
                                <?= htmlspecialchars(mb_substr($device['location'] ?? 'نامشخص', 0, 30)) ?>
                                <?= mb_strlen($device['location'] ?? '') > 30 ? '...' : '' ?>
                            </small>
                        </td>
                        <td>
                            <div>
                                <small><strong><?= htmlspecialchars($device['customer_name'] ?? 'نامشخص') ?></strong></small>
                                <?php if (!empty($device['customer_phone'])): ?>
                                <br><small class="text-muted">
                                    <i class="bi bi-telephone"></i> 
                                    <?= htmlspecialchars($device['customer_phone']) ?>
                                </small>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-<?= $device['rent_type'] === 'sale' ? 'success' : 'info' ?>">
                                <?= $device['rent_type'] === 'sale' ? 'فروش' : 'اجاره' ?>
                            </span>
                        </td>
                        <td>
                            <?php
                            $statusClass = '';
                            $statusText = '';
                            switch ($device['status']) {
                                case 'active':
                                    $statusClass = 'success';
                                    $statusText = 'فعال';
                                    break;
                                case 'maintenance':
                                    $statusClass = 'warning';
                                    $statusText = 'در تعمیرات';
                                    break;
                                case 'inactive':
                                    $statusClass = 'secondary';
                                    $statusText = 'غیرفعال';
                                    break;
                                default:
                                    $statusClass = 'secondary';
                                    $statusText = 'نامشخص';
                            }
                            ?>
                            <span class="badge bg-<?= $statusClass ?>">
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
                            <small>
                                <?php if ($device['last_seen']): ?>
                                    <?= date('Y/m/d H:i', strtotime($device['last_seen'])) ?>
                                    <br><small class="text-muted">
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
                                    <span class="text-muted">هرگز</span>
                                <?php endif; ?>
                            </small>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="/devices/view/<?= htmlspecialchars($device['device_serial']) ?>" 
                                   class="btn btn-outline-primary" title="مشاهده جزئیات">
                                    <i class="bi bi-eye"></i>
                                </a>
                                
                                <?php if (isset($_SESSION['user_data']) && 
                                         ($_SESSION['user_data']['role'] === 'admin' || $_SESSION['user_data']['role'] === 'technician')): ?>
                                <a href="/devices/edit/<?= htmlspecialchars($device['device_serial']) ?>" 
                                   class="btn btn-outline-secondary" title="ویرایش">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                
                                <a href="/devices/logs/<?= htmlspecialchars($device['device_serial']) ?>" 
                                   class="btn btn-outline-info" title="لاگ‌ها">
                                    <i class="bi bi-file-text"></i>
                                </a>
                                
                                <a href="/devices/errors/<?= htmlspecialchars($device['device_serial']) ?>" 
                                   class="btn btn-outline-warning" title="خطاها">
                                    <i class="bi bi-exclamation-triangle"></i>
                                </a>
                                <?php endif; ?>
                                
                                <?php if (isset($_SESSION['user_data']) && $_SESSION['user_data']['role'] === 'admin'): ?>
                                <button class="btn btn-outline-danger" 
                                        onclick="deleteDevice('<?= htmlspecialchars($device['device_serial']) ?>')" 
                                        title="حذف">
                                    <i class="bi bi-trash"></i>
                                </button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <!-- صفحه‌بندی -->
        <?php if (isset($pagination) && $pagination['last_page'] > 1): ?>
        <nav aria-label="Device pagination" class="mt-4">
            <ul class="pagination justify-content-center">
                <?php if ($pagination['current_page'] > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?= $pagination['current_page'] - 1 ?><?= !empty($search) ? '&search=' . urlencode($search) : '' ?>">
                        قبلی
                    </a>
                </li>
                <?php endif; ?>
                
                <?php for ($i = max(1, $pagination['current_page'] - 2); $i <= min($pagination['last_page'], $pagination['current_page'] + 2); $i++): ?>
                <li class="page-item <?= $i === $pagination['current_page'] ? 'active' : '' ?>">
                    <a class="page-link" href="?page=<?= $i ?><?= !empty($search) ? '&search=' . urlencode($search) : '' ?>">
                        <?= $i ?>
                    </a>
                </li>
                <?php endfor; ?>
                
                <?php if ($pagination['current_page'] < $pagination['last_page']): ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?= $pagination['current_page'] + 1 ?><?= !empty($search) ? '&search=' . urlencode($search) : '' ?>">
                        بعدی
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </nav>
        <?php endif; ?>
        
        <?php else: ?>
        <!-- پیام عدم وجود دستگاه -->
        <div class="text-center py-5">
            <i class="bi bi-inbox text-muted" style="font-size: 4rem;"></i>
            <h4 class="text-muted mt-3">هیچ دستگاهی یافت نشد</h4>
            <?php if (!empty($search)): ?>
            <p class="text-muted">نتیجه‌ای برای جستجوی "<?= htmlspecialchars($search) ?>" یافت نشد.</p>
            <a href="/devices" class="btn btn-outline-primary">مشاهده همه دستگاه‌ها</a>
            <?php else: ?>
            <p class="text-muted">هنوز هیچ دستگاهی ثبت نشده است.</p>
            <?php if (isset($_SESSION['user_data']) && ($_SESSION['user_data']['role'] === 'admin' || $_SESSION['user_data']['role'] === 'technician')): ?>
            <a href="/devices/add" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> افزودن اولین دستگاه
            </a>
            <?php endif; ?>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
// بروزرسانی لیست دستگاه‌ها
function refreshDevices() {
    location.reload();
}

// خروجی Excel
function exportDevices() {
    const url = '/api/v1/devices/export?' + new URLSearchParams(window.location.search);
    window.open(url, '_blank');
}

// حذف دستگاه
function deleteDevice(deviceSerial) {
    if (confirm('آیا از حذف این دستگاه اطمینان دارید؟\n\nسریال: ' + deviceSerial + '\n\nاین عملیات قابل بازگشت نیست.')) {
        fetch('/devices/delete/' + deviceSerial, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast('دستگاه با موفقیت حذف شد', 'success');
                setTimeout(() => location.reload(), 1000);
            } else {
                showToast(data.message || 'خطا در حذف دستگاه', 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('خطا در ارتباط با سرور', 'danger');
        });
    }
}

// کلیک روی ردیف جدول برای مشاهده جزئیات
document.querySelectorAll('.device-row').forEach(row => {
    row.style.cursor = 'pointer';
    row.addEventListener('click', function(e) {
        // اگر روی دکمه‌ها کلیک نشده باشد
        if (!e.target.closest('.btn-group')) {
            const deviceSerial = this.dataset.deviceSerial;
            window.location.href = '/devices/view/' + deviceSerial;
        }
    });
});

// بروزرسانی خودکار هر 30 ثانیه
setInterval(() => {
    if (document.visibilityState === 'visible') {
        // فقط وضعیت آنلاین/آفلاین را بروزرسانی کن
        updateDeviceStatus();
    }
}, 30000);

function updateDeviceStatus() {
    fetch('/api/v1/devices/status', {
        method: 'GET',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.devices) {
            data.devices.forEach(device => {
                updateDeviceRowStatus(device);
            });
        }
    })
    .catch(error => {
        console.error('Status update error:', error);
    });
}

function updateDeviceRowStatus(device) {
    const row = document.querySelector(`[data-device-serial="${device.device_serial}"]`);
    if (row) {
        const statusCell = row.cells[6]; // ستون وضعیت اتصال
        const timeCell = row.cells[7]; // ستون آخرین اتصال
        
        let badgeClass = 'secondary';
        let badgeText = 'نامشخص';
        let badgeIcon = 'question-circle';
        
        if (device.online_status === 'online') {
            badgeClass = 'success';
            badgeText = 'آنلاین';
            badgeIcon = 'wifi';
        } else if (device.last_seen) {
            badgeClass = 'danger';
            badgeText = 'آفلاین';
            badgeIcon = 'wifi-off';
        }
        
        statusCell.innerHTML = `<span class="badge bg-${badgeClass}"><i class="bi bi-${badgeIcon}"></i> ${badgeText}</span>`;
        
        if (device.last_seen) {
            const lastSeen = new Date(device.last_seen);
            timeCell.innerHTML = `<small>${lastSeen.toLocaleDateString('fa-IR')} ${lastSeen.toLocaleTimeString('fa-IR')}</small>`;
        }
    }
}
</script>

<?php require_once 'views/layout/footer.php'; ?>