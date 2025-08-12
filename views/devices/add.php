<?php require_once 'views/layout/header.php'; ?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-primary mb-0">
            <i class="bi bi-plus-circle"></i> افزودن دستگاه جدید
        </h2>
        <a href="/devices" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-right"></i> بازگشت
        </a>
    </div>
    
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-info-circle"></i> اطلاعات دستگاه جدید</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="/devices/add" class="needs-validation" novalidate>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="device_serial" class="form-label">سریال دستگاه *</label>
                                <input type="text" class="form-control <?= isset($errors['device_serial']) ? 'is-invalid' : '' ?>" 
                                       id="device_serial" name="device_serial" 
                                       placeholder="مثال: VTX-2024-006" 
                                       value="<?= htmlspecialchars($old_input['device_serial'] ?? '') ?>" required>
                                <?php if (isset($errors['device_serial'])): ?>
                                    <div class="invalid-feedback"><?= $errors['device_serial'] ?></div>
                                <?php else: ?>
                                    <div class="invalid-feedback">سریال دستگاه الزامی است</div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="device_name" class="form-label">نام دستگاه *</label>
                                <input type="text" class="form-control <?= isset($errors['device_name']) ? 'is-invalid' : '' ?>" 
                                       id="device_name" name="device_name" 
                                       placeholder="مثال: ویتومیکس شماره 6" 
                                       value="<?= htmlspecialchars($old_input['device_name'] ?? '') ?>" required>
                                <?php if (isset($errors['device_name'])): ?>
                                    <div class="invalid-feedback"><?= $errors['device_name'] ?></div>
                                <?php else: ?>
                                    <div class="invalid-feedback">نام دستگاه الزامی است</div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="model" class="form-label">مدل دستگاه</label>
                                <select class="form-select" id="model" name="model">
                                    <option value="ویتومیکس Standard" <?= ($old_input['model'] ?? '') === 'ویتومیکس Standard' ? 'selected' : '' ?>>ویتومیکس Standard</option>
                                    <option value="ویتومیکس Pro" <?= ($old_input['model'] ?? '') === 'ویتومیکس Pro' ? 'selected' : '' ?>>ویتومیکس Pro</option>
                                    <option value="ویتومیکس Advanced" <?= ($old_input['model'] ?? '') === 'ویتومیکس Advanced' ? 'selected' : '' ?>>ویتومیکس Advanced</option>
                                </select>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="rent_type" class="form-label">نوع قرارداد *</label>
                                <select class="form-select <?= isset($errors['rent_type']) ? 'is-invalid' : '' ?>" 
                                        id="rent_type" name="rent_type" required>
                                    <option value="">انتخاب کنید</option>
                                    <option value="sale" <?= ($old_input['rent_type'] ?? '') === 'sale' ? 'selected' : '' ?>>فروش</option>
                                    <option value="rent" <?= ($old_input['rent_type'] ?? '') === 'rent' ? 'selected' : '' ?>>اجاره</option>
                                </select>
                                <?php if (isset($errors['rent_type'])): ?>
                                    <div class="invalid-feedback"><?= $errors['rent_type'] ?></div>
                                <?php else: ?>
                                    <div class="invalid-feedback">نوع قرارداد الزامی است</div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="col-12">
                                <label for="location" class="form-label">مکان نصب *</label>
                                <input type="text" class="form-control <?= isset($errors['location']) ? 'is-invalid' : '' ?>" 
                                       id="location" name="location" 
                                       placeholder="مثال: بیمارستان فردوسی - بخش جراحی" 
                                       value="<?= htmlspecialchars($old_input['location'] ?? '') ?>" required>
                                <?php if (isset($errors['location'])): ?>
                                    <div class="invalid-feedback"><?= $errors['location'] ?></div>
                                <?php else: ?>
                                    <div class="invalid-feedback">مکان نصب الزامی است</div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="customer_name" class="form-label">نام مشتری *</label>
                                <input type="text" class="form-control <?= isset($errors['customer_name']) ? 'is-invalid' : '' ?>" 
                                       id="customer_name" name="customer_name" 
                                       placeholder="مثال: بیمارستان فردوسی" 
                                       value="<?= htmlspecialchars($old_input['customer_name'] ?? '') ?>" required>
                                <?php if (isset($errors['customer_name'])): ?>
                                    <div class="invalid-feedback"><?= $errors['customer_name'] ?></div>
                                <?php else: ?>
                                    <div class="invalid-feedback">نام مشتری الزامی است</div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="customer_phone" class="form-label">تلفن مشتری *</label>
                                <input type="tel" class="form-control <?= isset($errors['customer_phone']) ? 'is-invalid' : '' ?>" 
                                       id="customer_phone" name="customer_phone" 
                                       placeholder="مثال: 021-12345678" 
                                       value="<?= htmlspecialchars($old_input['customer_phone'] ?? '') ?>" required>
                                <?php if (isset($errors['customer_phone'])): ?>
                                    <div class="invalid-feedback"><?= $errors['customer_phone'] ?></div>
                                <?php else: ?>
                                    <div class="invalid-feedback">تلفن مشتری الزامی است</div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="installation_date" class="form-label">تاریخ نصب</label>
                                <input type="date" class="form-control" id="installation_date" name="installation_date" 
                                       value="<?= $old_input['installation_date'] ?? date('Y-m-d') ?>">
                            </div>
                            
                            <div class="col-md-6">
                                <label for="set_pressure" class="form-label">فشار پیش‌فرض (mmHg)</label>
                                <input type="number" step="0.1" class="form-control" id="set_pressure" name="set_pressure" 
                                       placeholder="مثال: 125.5" 
                                       value="<?= $old_input['set_pressure'] ?? '120' ?>">
                            </div>
                            
                            <div class="col-12">
                                <label for="notes" class="form-label">یادداشت</label>
                                <textarea class="form-control" id="notes" name="notes" rows="3" 
                                          placeholder="توضیحات اضافی در مورد دستگاه..."><?= htmlspecialchars($old_input['notes'] ?? '') ?></textarea>
                            </div>
                        </div>
                        
                        <hr class="my-4">
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-check-circle"></i> ثبت دستگاه
                                </button>
                            </div>
                            <div class="col-md-6">
                                <a href="/devices" class="btn btn-outline-secondary w-100">
                                    <i class="bi bi-x-circle"></i> انصراف
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// اعتبارسنجی سریال دستگاه
document.getElementById('device_serial').addEventListener('input', function() {
    let value = this.value.toUpperCase();
    this.value = value;
    if (!value.startsWith('VTX-')) {
        this.setCustomValidity('سریال باید با VTX- شروع شود');
    } else {
        this.setCustomValidity('');
    }
});

// فرمت شماره تلفن
document.getElementById('customer_phone').addEventListener('input', function() {
    let value = this.value.replace(/\D/g, '');
    if (value.startsWith('0')) {
        value = value.substring(1);
    }
    if (value.length >= 10) {
        if (value.startsWith('21')) {
            this.value = '021-' + value.substring(2);
        } else {
            this.value = '0' + value.substring(0, 2) + '-' + value.substring(2);
        }
    }
});
</script>

<?php require_once 'views/layout/footer.php'; ?>