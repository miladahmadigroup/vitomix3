</main>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer mt-auto py-3 bg-light border-top">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <small class="text-muted">
                        © <?= date('Y') ?> شرکت کیان ورنا - سیستم مدیریت ویتومیکس نسخه 1.0.0
                    </small>
                </div>
                <div class="col-md-6 text-end">
                    <small class="text-muted">
                        <a href="/support" class="text-decoration-none me-3">
                            <i class="bi bi-headset"></i> پشتیبانی
                        </a>
                        <a href="/api/docs" class="text-decoration-none me-3">
                            <i class="bi bi-code-slash"></i> API
                        </a>
                        <span id="server-time">
                            <i class="bi bi-clock"></i> <?= date('Y/m/d H:i:s') ?>
                        </span>
                    </small>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- اسکریپت‌های سفارشی -->
    <script src="/assets/js/main.js"></script>
    
    <script>
    // بروزرسانی زمان سرور هر دقیقه
    setInterval(function() {
        const now = new Date();
        const options = {
            year: 'numeric',
            month: '2-digit', 
            day: '2-digit',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            timeZone: 'Asia/Tehran'
        };
        
        const timeString = now.toLocaleDateString('fa-IR', options).replace(/\//g, '/');
        const serverTimeElement = document.getElementById('server-time');
        if (serverTimeElement) {
            serverTimeElement.innerHTML = '<i class="bi bi-clock"></i> ' + timeString;
        }
    }, 60000);

    // تابع toggle sidebar برای موبایل
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        if (sidebar) {
            sidebar.classList.toggle('show');
        }
    }

    // بستن sidebar در موبایل هنگام کلیک خارج از آن
    document.addEventListener('click', function(event) {
        const sidebar = document.getElementById('sidebar');
        const toggleButton = document.querySelector('.navbar-toggler');
        
        if (sidebar && sidebar.classList.contains('show')) {
            if (!sidebar.contains(event.target) && !toggleButton.contains(event.target)) {
                sidebar.classList.remove('show');
            }
        }
    });

    // اعتبارسنجی فرم‌های Bootstrap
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

    // Toast notifications
    function showToast(message, type = 'info') {
        const toastContainer = document.getElementById('toast-container') || createToastContainer();
        
        const toast = document.createElement('div');
        toast.className = `toast align-items-center text-white bg-${type} border-0`;
        toast.setAttribute('role', 'alert');
        toast.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        `;
        
        toastContainer.appendChild(toast);
        
        const bsToast = new bootstrap.Toast(toast);
        bsToast.show();
        
        // حذف toast بعد از بسته شدن
        toast.addEventListener('hidden.bs.toast', function() {
            toast.remove();
        });
    }

    function createToastContainer() {
        const container = document.createElement('div');
        container.id = 'toast-container';
        container.className = 'toast-container position-fixed top-0 end-0 p-3';
        container.style.zIndex = '1055';
        document.body.appendChild(container);
        return container;
    }

    // تابع confirm سفارشی
    function confirmAction(message, callback) {
        if (confirm(message)) {
            callback();
        }
    }

    // AJAX Helper
    function ajaxRequest(url, options = {}) {
        const defaultOptions = {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        };
        
        const finalOptions = Object.assign(defaultOptions, options);
        
        return fetch(url, finalOptions)
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .catch(error => {
                console.error('AJAX Error:', error);
                showToast('خطا در ارتباط با سرور', 'danger');
                throw error;
            });
    }

    // Loading spinner
    function showLoading(element) {
        if (element) {
            element.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>در حال پردازش...';
            element.disabled = true;
        }
    }

    function hideLoading(element, originalText) {
        if (element) {
            element.innerHTML = originalText;
            element.disabled = false;
        }
    }

    // Auto-refresh برای صفحات خاص
    const currentPath = window.location.pathname;
    if (currentPath === '/dashboard' || currentPath.startsWith('/devices')) {
        // بروزرسانی خودکار هر 2 دقیقه
        setInterval(function() {
            if (document.visibilityState === 'visible') {
                location.reload();
            }
        }, 120000);
    }
    </script>

    <?php if (isset($_SESSION['user_data'])): ?>
    <script>
    // اطلاعات کاربر جاری برای استفاده در JS
    window.currentUser = {
        id: <?= $_SESSION['user_data']['id'] ?>,
        username: '<?= htmlspecialchars($_SESSION['user_data']['username']) ?>',
        role: '<?= htmlspecialchars($_SESSION['user_data']['role']) ?>',
        fullName: '<?= htmlspecialchars($_SESSION['user_data']['full_name']) ?>'
    };
    </script>
    <?php endif; ?>

</body>
</html>