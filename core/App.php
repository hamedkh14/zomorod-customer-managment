<?php
// مسیر: zomorod-crm/core/App.php

class App {
    protected $controller = 'HomeController';
    protected $method = 'index';
    protected $params = [];

    public function __construct() {
        // شروع سشن در صورتی که قبلاً استارت نشده باشد (برای بررسی لاگین کاربران صفحات وب)
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $url = $this->parseUrl();
        
        // 🚀 تشخیص روت‌های API
        if (isset($url[0]) && $url[0] === 'api') {
            unset($url[0]);
            $this->handleApiRouting(array_values($url));
            return;
        }

        // 🌐 روتینگ صفحات وب (Web Routes)
        if (isset($url[0])) {
            $controllerName = ucfirst($url[0]) . 'Controller';
            if (file_exists('controllers/' . $controllerName . '.php')) {
                $this->controller = $controllerName;
                unset($url[0]);
            } else {
                throw new Exception("صفحه مورد نظر یافت نشد.", 404);
            }
        }

        require_once 'controllers/' . $this->controller . '.php';
        $this->controller = new $this->controller;

        if (isset($url[1])) {
            if (method_exists($this->controller, $url[1])) {
                $this->method = $url[1];
                unset($url[1]);
            } else {
                throw new Exception("صفحه داخلی مورد نظر یافت نشد.", 404);
            }
        }

        // 🛡️ امنیت صفحات وب: بررسی قوانین دسترسی کنترلر وب
        $this->enforceWebSecurity();

        $this->params = $url ? array_values($url) : [];
        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    /**
     * 🔐 روتینگ و مدیریت متدها (RESTful) در لایه API
     */
    private function handleApiRouting($url) {
        $module = isset($url[0]) ? strtolower($url[0]) : '';
        $action = isset($url[1]) ? strtolower($url[1]) : '';

        if (empty($module) || empty($action)) {
            $this->sendApiError("درخواست نامعتبر است.", 400);
        }

        $controllerName = ucfirst($module) . 'ApiController';
        $controllerFile = 'api/' . $module . '/' . $controllerName . '.php';

        if (!file_exists($controllerFile)) {
            $this->sendApiError("سرویس API یافت نشد.", 404);
        }

        require_once $controllerFile;
        $apiController = new $controllerName();

        // تبدیل نام اکشن به camelCase (مثال: send-otp تبدیل به sendOtp)
        $baseMethodName = ltrim(str_replace(' ', '', ucwords(str_replace('-', ' ', $action))), ' ');
        
        // 🌟 ساختار RESTful: چسباندن نام متد HTTP به انتهای اکشن برای تفکیک وظایف
        // مثال: اگر درخواست GET به api/customer/profile بیاید، متد profileGet صدا زده می‌شود.
        // اگر درخواست PUT بیاید، متد profilePut صدا زده می‌شود.
        $httpMethod = ucfirst(strtolower($_SERVER['REQUEST_METHOD'])); 
        $finalMethodName = $baseMethodName . $httpMethod;

        // اگر متد اختصاصی با نوع درخواست (مثل sendOtpPost) وجود نداشت، متد عمومی (sendOtp) را بررسی کن
        if (method_exists($apiController, $finalMethodName)) {
            $this->method = $finalMethodName;
        } elseif (method_exists($apiController, $baseMethodName)) {
            $this->method = $baseMethodName;
        } else {
            $this->sendApiError("متد [{$_SERVER['REQUEST_METHOD']}] برای این سرویس پشتیبانی نمی‌شود.", 405);
        }

        // 🛡️ بررسی امنیت و نقش کاربر برای API
        $this->enforceApiSecurity($apiController, $this->method);

        $this->params = count($url) > 2 ? array_values(array_slice($url, 2)) : [];
        call_user_func_array([$apiController, $this->method], $this->params);
    }

    /**
     * 🛡️ کنترل دسترسی مرکزی لایه API
     */
    private function enforceApiSecurity($controller, $method) {
        // کنترلرها می‌توانند یک آرایه به نام $securityRules داشته باشند
        if (property_exists($controller, 'securityRules') && isset($controller->securityRules[$method])) {
            $rules = $controller->securityRules[$method];

            // الف) بررسی نیاز به لاگین
            if (isset($rules['auth']) && $rules['auth'] === true) {
                if (!isset($_SESSION['user_id'])) {
                    $this->sendApiError("دسترسی غیرمجاز؛ لطفا ابتدا وارد شوید.", 401);
                }
            }

            // ب) بررسی نقش کاربر (مثلاً فقط super_admin یا manager)
            if (isset($rules['roles']) && !empty($rules['roles'])) {
                $userRole = $_SESSION['user_role'] ?? '';
                if (!in_array($userRole, $rules['roles'])) {
                    $this->sendApiError("شما سطح دسترسی لازم برای این عملیات را ندارید.", 403);
                }
            }
        }
    }

    /**
     * 🛡️ کنترل دسترسی مرکزی صفحات وب
     */
    private function enforceWebSecurity() {
        if (property_exists($this->controller, 'securityRules') && isset($this->controller->securityRules[$this->method])) {
            $rules = $this->controller->securityRules[$this->method];

            if (isset($rules['auth']) && $rules['auth'] === true) {
                if (!isset($_SESSION['user_id'])) {
                    // هدایت کاربر صفحات وب به صفحه لاگین
                    header('Location: /auth/login');
                    exit;
                }
            }

            if (isset($rules['roles']) && !empty($rules['roles'])) {
                $userRole = $_SESSION['user_role'] ?? '';
                if (!in_array($userRole, $rules['roles'])) {
                    throw new Exception("خطای دسترسی: شما مجاز به مشاهده این صفحه نیستید.", 403);
                }
            }
        }
    }

    private function sendApiError($message, $code = 500) {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code($code);
        echo json_encode(['status' => false, 'message' => $message], JSON_UNESCAPED_UNICODE);
        exit;
    }

    private function parseUrl() {
        if (isset($_GET['url'])) {
            return explode('/', filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL));
        }
        return [];
    }
}