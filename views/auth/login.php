<?php require_once 'views/layout/header.php'; ?>

<div class="container">
    <div class="row justify-content-center min-vh-100 align-items-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-lg border-0">
                <div class="card-header text-center">
                    <h2 class="text-primary mb-2">
                        <i class="bi bi-heart-pulse-fill"></i>
                        سیستم مدیریت کیان ورنا
                    </h2>
                    <p class="text-muted mb-0">ورود به سیستم مدیریت ویتومیکس</p>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="/auth/login" class="needs-validation" novalidate>
                        <div class="mb-3">
                            <label for="username" class="form-label">
                                <i class="bi bi-person"></i> نام کاربری
                            </label>
                            <input type="text" 
                                   class="form-control <?= isset($errors['username']) ? 'is-invalid' : '' ?>" 
                                   id="username" 
                                   name="username" 
                                   value="<?= htmlspecialchars($old_input['username'] ?? '') ?>"
                                   placeholder="نام کاربری خود را وارد کنید"
                                   required>
                            <?php if (isset($errors['username'])): ?>
                                <div class="invalid-feedback"><?= $errors['username'] ?></div>
                            <?php else: ?>
                                <div class="invalid-feedback">نام کاربری الزامی است</div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="mb-4">
                            <label for="password" class="form-label">
                                <i class="bi bi-lock"></i> رمز عبور
                            </label>
                            <div class="input-group">
                                <input type="password" 
                                       class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>" 
                                       id="password" 
                                       name="password" 
                                       placeholder="رمز عبور خود را وارد کنید"
                                       required>
                                <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                    <i class="bi bi-eye" id="eyeIcon"></i>
                                </button>
                                <?php if (isset($errors['password'])): ?>
                                    <div class="invalid-feedback"><?= $errors['password'] ?></div>
                                <?php else: ?>
                                    <div class="invalid-feedback">رمز عبور الزامی است</div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-box-arrow-in-right"></i> ورود به سیستم
                            </button>
                        </div>
                    </form>
                </div>
                
                <!-- اطلاعات ورود نمونه -->
                <div class="card-footer bg-light">
                    <div class="accordion accordion-flush" id="demoAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#demoInfo">
                                    <i class="bi bi-info-circle me-2"></i>
                                    اطلاعات ورود نمونه
                                </button>
                            </h2>
                            <div id="demoInfo" class="accordion-collapse collapse" data-bs-parent="#demoAccordion">
                                <div class="accordion-body">
                                    <div class="table-responsive">
                                        <table class="table table-sm mb-0">
                                            <thead>
                                                <tr>
                                                    <th>نقش</th>
                                                    <th>نام کاربری</th>
                                                    <th>رمز عبور</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td><span class="badge bg-danger">مدیر سیستم</span></td>
                                                    <td><code>admin</code></td>
                                                    <td><code>password</code></td>
                                                </tr>
                                                <tr>
                                                    <td><span class="badge bg-warning">تکنسین</span></td>
                                                    <td><code>technician</code></td>
                                                    <td><code>password</code></td>
                                                </tr>
                                                <tr>
                                                    <td><span class="badge bg-primary">کاربر عادی</span></td>
                                                    <td><code>user</code></td>
                                                    <td><code>password</code></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- لینک‌های اضافی -->
            <div class="text-center mt-3">
                <small class="text-muted">
                    <a href="/" class="text-decoration-none">بازگشت به صفحه اصلی</a>
                    |
                    <a href="/contact" class="text-decoration-none">تماس با پشتیبانی</a>
                </small>
            </div>
        </div>
    </div>
</div>

<script>
// نمایش/مخفی کردن رمز عبور
document.getElementById('togglePassword').addEventListener('click', function() {
    const passwordField = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');
    
    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        eyeIcon.className = 'bi bi-eye-slash';
    } else {
        passwordField.type = 'password';
        eyeIcon.className = 'bi bi-eye';
    }
});

// Focus خودکار روی فیلد نام کاربری
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('username').focus();
});

// اعتبارسنجی فرم
(function() {
    'use strict';
    window.addEventListener('load', function() {
        var forms = document.getElementsByClassName('needs-validation');
        var validation = Array.prototype.filter.call(forms, function(form) {
            form.addEventListener('submit', function(event) {
                if (form.checkValidity() === false) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    }, false);
})();
</script>

<?php require_once 'views/layout/footer.php'; ?>