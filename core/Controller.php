<?php
// مسیر: zomorod-crm/core/Controller.php

class Controller {
    
    public function model($model) {
        if (file_exists('models/' . $model . '.php')) {
            require_once 'models/' . $model . '.php';
            return new $model();
        }
        throw new Exception("مدل دیتابیس [{$model}] یافت نشد.");
    }

    public function view($view, $data = []) {
        if (file_exists('views/' . $view . '.php')) {
            extract($data);
            require_once 'views/' . $view . '.php';
        } else {
            throw new Exception("صفحه ظاهری [{$view}] در سیستم وجود ندارد.");
        }
    }

    public function json($data, $statusCode = 200) {
        header_remove();
        header('Content-Type: application/json; charset=utf-8');
        http_response_code($statusCode);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * 🌐 شاه‌کلید دریافت دیتا: ترکیب خودکار JSON خام و FormData استاندارد جهانی
     */
    protected function getRequestData() {
        $contentType = isset($_SERVER["CONTENT_TYPE"]) ? trim($_SERVER["CONTENT_TYPE"]) : '';
        
        // اگر دیتا به صورت JSON خام فرستاده شده باشد (مخصوص اپلیکیشن‌ها و وب‌سرویس‌های خارجی)
        if (strpos($contentType, 'application/json') !== false) {
            $content = trim(file_get_contents("php://input"));
            $decoded = json_encode(json_decode($content, true)); // پاکسازی اولیه
            return json_decode($decoded, true) ?? [];
        }
        
        // اگر درخواست استاندارد FormData یا URL-Encoded باشد
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            return $_POST;
        }
        
        // برای متدهای PUT, PATCH, DELETE که داده‌ها را در بدنه درخواست می‌فرستند
        if (in_array($_SERVER['REQUEST_METHOD'], ['PUT', 'PATCH', 'DELETE'])) {
            parse_str(file_get_contents("php://input"), $postVars);
            return $postVars;
        }

        return $_GET;
    }
}

function component($name, $props = []) {
    $file = __DIR__ . '/../views/components/' . $name . '.php';
    if (file_exists($file)) {
        include $file;
    } else {
        echo "<b style='color:red;'>Component [{$name}] Not Found!</b>";
    }
}