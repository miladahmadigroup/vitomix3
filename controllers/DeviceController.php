<?php

require_once 'core/Controller.php';
require_once 'models/Device.php';
require_once 'models/DeviceLog.php';
require_once 'models/ErrorHistory.php';

class DeviceController extends Controller
{
    private $deviceModel;
    private $deviceLogModel;
    private $errorHistoryModel;
    
    public function __construct()
    {
        parent::__construct();
        $this->deviceModel = new Device();
        $this->deviceLogModel = new DeviceLog();
        $this->errorHistoryModel = new ErrorHistory();
    }
    
    public function index()
    {
        $this->requireAuth();
        
        try {
            $page = $this->getInput('page', 1);
            $search = $this->getInput('search', '');
            $status = $this->getInput('status', '');
            $rentType = $this->getInput('rent_type', '');
            $onlineStatus = $this->getInput('online_status', '');
            
            if (!empty($search)) {
                $devices = $this->deviceModel->search($search);
                $pagination = null;
            } else {
                $result = $this->deviceModel->paginate($page, 20);
                $devices = $result['data'];
                $pagination = $result;
            }
            
            // فیلتر کردن بر اساس پارامترها
            if (!empty($status) || !empty($rentType) || !empty($onlineStatus)) {
                $devices = $this->filterDevices($devices, $status, $rentType, $onlineStatus);
            }
            
            // دریافت وضعیت آنلاین/آفلاین دستگاه‌ها
            $devicesWithStatus = [];
            foreach ($devices as $device) {
                $deviceStatus = $this->deviceModel->getDeviceStatus($device['device_serial']);
                $devicesWithStatus[] = $deviceStatus;
            }
            
            $data = [
                'page_title' => 'مدیریت دستگاه‌ها',
                'devices' => $devicesWithStatus,
                'pagination' => $pagination,
                'search' => $search,
                'status' => $status,
                'rent_type' => $rentType,
                'online_status' => $onlineStatus,
                'device_stats' => $this->deviceModel->getDashboardStats()
            ];
            
            $this->view('devices/index', $data);
            
        } catch (Exception $e) {
            $this->setFlashMessage('error', 'خطا در بارگذاری لیست دستگاه‌ها: ' . $e->getMessage());
            $this->view('errors/500');
        }
    }
    
    public function show($deviceSerial)
    {
        $this->requireAuth();
        
        try {
            $device = $this->deviceModel->getBySerial($deviceSerial);
            
            if (!$device) {
                $this->setFlashMessage('error', 'دستگاه یافت نشد');
                $this->redirect('/devices');
                return;
            }
            
            // دریافت آمار دستگاه
            $deviceStats = $this->deviceModel->getDeviceStats($deviceSerial);
            
            // آخرین لاگ‌ها
            $recentLogs = $this->deviceLogModel->getDeviceLogs($deviceSerial, 10);
            
            // آخرین خطاها
            $recentErrors = $this->errorHistoryModel->getDeviceErrors($deviceSerial, 10);
            
            // آمار عملکرد 7 روز گذشته
            $performanceData = $this->deviceLogModel->getDailyStats($deviceSerial, 7);
            
            // وضعیت آنلاین/آفلاین
            $deviceStatus = $this->deviceModel->getDeviceStatus($deviceSerial);
            
            $data = [
                'page_title' => "دستگاه {$device['device_name']}",
                'device' => $device,
                'device_stats' => $deviceStats,
                'device_status' => $deviceStatus,
                'recent_logs' => $recentLogs,
                'recent_errors' => $recentErrors,
                'performance_data' => $performanceData
            ];
            
            $this->view('devices/view', $data);
            
        } catch (Exception $e) {
            $this->setFlashMessage('error', 'خطا در بارگذاری اطلاعات دستگاه: ' . $e->getMessage());
            $this->redirect('/devices');
        }
    }
    
    public function add()
    {
        $this->requirePermission('manage_devices');
        
        $data = [
            'page_title' => 'افزودن دستگاه جدید'
        ];
        
        $this->view('devices/add', $data);
    }
    
    public function store()
    {
        $this->requirePermission('manage_devices');
        
        if (!$this->isPost()) {
            $this->redirect('/devices');
            return;
        }
        
        try {
            $input = $this->sanitizeInput($this->getInput());
            
            $rules = [
                'device_serial' => 'required|min:5|max:50',
                'device_name' => 'required|min:2|max:100',
                'location' => 'required|max:255',
                'rent_type' => 'required|in:sale,rent',
                'customer_name' => 'required|max:100',
                'customer_phone' => 'required|max:20'
            ];
            
            $errors = $this->validateInput($input, $rules);
            
            // بررسی تکراری نبودن سریال
            if ($this->deviceModel->getBySerial($input['device_serial'])) {
                $errors['device_serial'] = 'این سریال قبلاً ثبت شده است';
            }
            
            if (empty($errors)) {
                $deviceData = [
                    'device_serial' => $input['device_serial'],
                    'device_name' => $input['device_name'],
                    'model' => $input['model'] ?? 'ویتومیکس',
                    'location' => $input['location'],
                    'status' => 'active',
                    'rent_type' => $input['rent_type'],
                    'customer_name' => $input['customer_name'],
                    'customer_phone' => $input['customer_phone'],
                    'installation_date' => $input['installation_date'] ?? date('Y-m-d'),
                    'notes' => $input['notes'] ?? null
                ];
                
                if ($this->deviceModel->create($deviceData)) {
                    $this->logActivity('device_created', ['device_serial' => $input['device_serial']]);
                    $this->setFlashMessage('success', 'دستگاه با موفقیت اضافه شد');
                    $this->redirect('/devices');
                } else {
                    $this->setFlashMessage('error', 'خطا در اضافه کردن دستگاه');
                }
            } else {
                $data = [
                    'page_title' => 'افزودن دستگاه جدید',
                    'errors' => $errors,
                    'old_input' => $input
                ];
                
                $this->view('devices/add', $data);
            }
        } catch (Exception $e) {
            $this->setFlashMessage('error', 'خطا در اضافه کردن دستگاه: ' . $e->getMessage());
            $this->redirect('/devices/add');
        }
    }
    
    public function edit($deviceSerial)
    {
        $this->requirePermission('manage_devices');
        
        try {
            $device = $this->deviceModel->getBySerial($deviceSerial);
            
            if (!$device) {
                $this->setFlashMessage('error', 'دستگاه یافت نشد');
                $this->redirect('/devices');
                return;
            }
            
            $data = [
                'page_title' => "ویرایش دستگاه {$device['device_name']}",
                'device' => $device
            ];
            
            $this->view('devices/edit', $data);
            
        } catch (Exception $e) {
            $this->setFlashMessage('error', 'خطا در بارگذاری صفحه ویرایش: ' . $e->getMessage());
            $this->redirect('/devices');
        }
    }
    
    public function update($deviceSerial)
    {
        $this->requirePermission('manage_devices');
        
        if (!$this->isPost()) {
            $this->redirect('/devices');
            return;
        }
        
        try {
            $device = $this->deviceModel->getBySerial($deviceSerial);
            
            if (!$device) {
                $this->setFlashMessage('error', 'دستگاه یافت نشد');
                $this->redirect('/devices');
                return;
            }
            
            $input = $this->sanitizeInput($this->getInput());
            
            $rules = [
                'device_name' => 'required|min:2|max:100',
                'location' => 'max:255',
                'status' => 'required|in:active,maintenance,inactive',
                'rent_type' => 'required|in:sale,rent',
                'customer_name' => 'max:100',
                'customer_phone' => 'max:20'
            ];
            
            $errors = $this->validateInput($input, $rules);
            
            if (empty($errors)) {
                $updateData = [
                    'device_name' => $input['device_name'],
                    'location' => $input['location'],
                    'status' => $input['status'],
                    'rent_type' => $input['rent_type'],
                    'customer_name' => $input['customer_name'],
                    'customer_phone' => $input['customer_phone'],
                    'last_maintenance' => $input['last_maintenance'] ?: null,
                    'warranty_expires' => $input['warranty_expires'] ?: null,
                    'notes' => $input['notes']
                ];
                
                if ($this->deviceModel->update($device['id'], $updateData)) {
                    $this->logActivity('device_updated', ['device_serial' => $deviceSerial]);
                    $this->setFlashMessage('success', 'اطلاعات دستگاه بروزرسانی شد');
                    $this->redirect("/devices/view/{$deviceSerial}");
                } else {
                    $this->setFlashMessage('error', 'خطا در بروزرسانی دستگاه');
                }
            } else {
                $data = [
                    'page_title' => "ویرایش دستگاه {$device['device_name']}",
                    'device' => $device,
                    'errors' => $errors,
                    'old_input' => $input
                ];
                
                $this->view('devices/edit', $data);
            }
        } catch (Exception $e) {
            $this->setFlashMessage('error', 'خطا در بروزرسانی دستگاه: ' . $e->getMessage());
            $this->redirect('/devices');
        }
    }
    
    public function delete($deviceSerial)
    {
        $this->requireAdmin();
        
        if (!$this->isPost()) {
            $this->apiError('متد نامعتبر', 405);
            return;
        }
        
        try {
            $device = $this->deviceModel->getBySerial($deviceSerial);
            
            if (!$device) {
                $this->apiError('دستگاه یافت نشد', 404);
                return;
            }
            
            if ($this->deviceModel->delete($device['id'])) {
                $this->logActivity('device_deleted', ['device_serial' => $deviceSerial]);
                $this->apiSuccess('دستگاه با موفقیت حذف شد');
            } else {
                $this->apiError('خطا در حذف دستگاه', 500);
            }
            
        } catch (Exception $e) {
            $this->apiError('خطا در حذف دستگاه: ' . $e->getMessage(), 500);
        }
    }
    
    public function logs($deviceSerial)
    {
        $this->requireAuth();
        
        try {
            $device = $this->deviceModel->getBySerial($deviceSerial);
            
            if (!$device) {
                $this->setFlashMessage('error', 'دستگاه یافت نشد');
                $this->redirect('/devices');
                return;
            }
            
            $page = $this->getInput('page', 1);
            $startDate = $this->getInput('start_date');
            $endDate = $this->getInput('end_date');
            
            if ($startDate && $endDate) {
                $logs = $this->deviceLogModel->getLogsByDateRange($deviceSerial, $startDate, $endDate);
                $pagination = null;
            } else {
                $logs = $this->deviceLogModel->getDeviceLogs($deviceSerial, 50);
                $pagination = $this->paginate($logs, $page, 20);
                $logs = $pagination['data'];
            }
            
            $data = [
                'page_title' => "لاگ‌های دستگاه {$device['device_name']}",
                'device' => $device,
                'logs' => $logs,
                'pagination' => $pagination,
                'start_date' => $startDate,
                'end_date' => $endDate
            ];
            
            $this->view('devices/logs', $data);
            
        } catch (Exception $e) {
            $this->setFlashMessage('error', 'خطا در بارگذاری لاگ‌ها: ' . $e->getMessage());
            $this->redirect('/devices');
        }
    }
    
    public function errors($deviceSerial)
    {
        $this->requireAuth();
        
        try {
            $device = $this->deviceModel->getBySerial($deviceSerial);
            
            if (!$device) {
                $this->setFlashMessage('error', 'دستگاه یافت نشد');
                $this->redirect('/devices');
                return;
            }
            
            $startDate = $this->getInput('start_date');
            $endDate = $this->getInput('end_date');
            
            if ($startDate && $endDate) {
                $errors = $this->errorHistoryModel->getErrorsByDateRange($deviceSerial, $startDate, $endDate);
            } else {
                $errors = $this->errorHistoryModel->getDeviceErrors($deviceSerial, 50);
            }
            
            // آمار خطاها
            $errorStats = $this->errorHistoryModel->getErrorStatistics($deviceSerial, 30);
            
            $data = [
                'page_title' => "خطاهای دستگاه {$device['device_name']}",
                'device' => $device,
                'errors' => $errors,
                'error_stats' => $errorStats,
                'start_date' => $startDate,
                'end_date' => $endDate
            ];
            
            $this->view('devices/errors', $data);
            
        } catch (Exception $e) {
            $this->setFlashMessage('error', 'خطا در بارگذاری خطاها: ' . $e->getMessage());
            $this->redirect('/devices');
        }
    }
    
    /**
     * فیلتر کردن دستگاه‌ها بر اساس پارامترهای مختلف
     */
    private function filterDevices($devices, $status, $rentType, $onlineStatus)
    {
        return array_filter($devices, function($device) use ($status, $rentType, $onlineStatus) {
            // فیلتر وضعیت دستگاه
            if (!empty($status) && $device['status'] !== $status) {
                return false;
            }
            
            // فیلتر نوع قرارداد
            if (!empty($rentType) && $device['rent_type'] !== $rentType) {
                return false;
            }
            
            // فیلتر وضعیت آنلاین/آفلاین
            if (!empty($onlineStatus)) {
                $deviceStatus = $this->deviceModel->getDeviceStatus($device['device_serial']);
                $isOnline = $deviceStatus['online_status'] === 'online' && 
                           $deviceStatus['last_seen'] && 
                           strtotime($deviceStatus['last_seen']) > (time() - 900);
                
                if ($onlineStatus === 'online' && !$isOnline) {
                    return false;
                }
                if ($onlineStatus === 'offline' && $isOnline) {
                    return false;
                }
            }
            
            return true;
        });
    }
}