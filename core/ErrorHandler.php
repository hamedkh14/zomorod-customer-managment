<?php
// مسیر: zomorod-crm/core/ErrorHandler.php

class ErrorHandler {

    /**
     * فعال‌سازی و ثبت دستگیره‌های خطا در PHP
     */
    public static function register() {
        // تسخیر استثناها (Exceptions)
        set_exception_handler([self::class, 'handleException']);
        
        // تسخیر خطاهای استاندارد PHP (Errors)
        set_error_handler([self::class, 'handleError']);
        
        // تسخیر خطاهای مهلک و پایانی که باعث کراش سیستم می‌شوند (Fatal Errors)
        register_shutdown_function([self::class, 'handleFatalError']);
    }

    /**
     * مدیریت استثناهای سیستم (Exceptions)
     */
    public static function handleException(Throwable $exception) {
        $code = $exception->getCode();
        // اگر کد خطا استاندارد HTTP نبود، پیش‌فرض را ۵۰۰ (خطای سرور) می‌گذاریم
        $statusCode = ($code >= 400 && $code <= 500) ? $code : 500;
        
        $message = $exception->getMessage();
        $file = $exception->getFile();
        $line = $exception->getLine();

        // ۱. ثبت جزییات دقیق خطا در فایل Log برای دیباگ شما (پنهان از کاربر)
        self::logError($message, $file, $line);

        // ۲. ارسال پاسخ متناسب با نوع درخواست (وب یا API)
        self::respond($statusCode, $message, $file, $line);
    }

    /**
     * تبدیل خطاهای ساده PHP به Exception برای یکپارچگی مدیریت
     */
    public static function handleError($severity, $message, $file, $line) {
        if (!(error_reporting() & $severity)) {
            return; // این خطا نادیده گرفته شده است (مثلاً با علامت @)
        }
        throw new ErrorException($message, 0, $severity, $file, $line);
    }

    /**
     * تسخیر خطاهای مهلکی که فرآیند PHP را ناگهان قطع می‌کنند
     */
    public static function handleFatalError() {
        $error = error_get_last();
        if ($error !== null && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
            self::logError($error['message'], $error['file'], $error['line']);
            self::respond(500, $error['message'], $error['file'], $error['line']);
        }
    }

    /**
     * ذخیره خطاها در یک فایل متنی لایو به صورت کاملاً امن
     */
    private static function logError($message, $file, $line) {
        $logDir = __DIR__ . '/../storage/logs';
        if (!is_dir($logDir)) {
            mkdir($logDir, 0777, true);
        }
        
        $logFile = $logDir . '/error.log';
        $timestamp = date('Y-m-d H:i:s');
        $logMessage = "[{$timestamp}] Error: {$message} in {$file} on line {$line}" . PHP_EOL;
        
        file_put_contents($logFile, $logMessage, FILE_APPEND);
    }

    /**
     * هوشمندسازی خروجی بر اساس نوع درخواست کاربر (وب یا API/Ajax)
     */
    private static function respond($statusCode, $message, $file, $line) {
        // پاک کردن بافرهای قبلی خروجی برای عدم نمایش کدهای شکسته
        if (ob_get_length()) ob_clean();

        // تنظیم هدر وضعیت HTTP
        http_response_code($statusCode);

        // تشخیص اتوماتیک درخواست‌های API یا جاوااسکریپت (Ajax / Fetch)
        $isApi = (isset($_GET['url']) && strpos($_GET['url'], 'api/') === 0) || 
                 (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') ||
                 (isset($_SERVER['CONTENT_TYPE']) && strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false);

        if ($isApi) {
            // ساختار پاسخ برای اپلیکیشن موبایل، نرم‌افزار ویندوز یا دستورات fetch فرانت
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'status' => false,
                'error_code' => $statusCode,
                'message' => 'خطایی در عملیات رخ داده است.',
                // جزییات فقط در حالت لوکال نمایش داده شود (برای امنیت سرور اصلی)
                'debug' => ($_SERVER['REMOTE_ADDR'] === '127.0.0.1' || $_SERVER['REMOTE_ADDR'] === '::1') ? [
                    'exception' => $message,
                    'file' => $file,
                    'line' => $line
                ] : null
            ], JSON_UNESCAPED_UNICODE);
            exit;
        } else {
            // درخواست وب است؛ نمایش صفحه گرافیکی لوکس منحصربه‌فرد (کل سامانه قفل می‌شود)
            self::renderErrorPage($statusCode, $message, $file, $line);
            exit;
        }
    }

    /**
     * رندر صفحه اختصاصی و شیک خطا با تم مینیمال برای وب
     */
    private static function renderErrorPage($statusCode, $message, $file, $line) {
        $isLocal = ($_SERVER['REMOTE_ADDR'] === '127.0.0.1' || $_SERVER['REMOTE_ADDR'] === '::1');
        $displayMessage = ($statusCode === 404) ? 'صفحه مورد نظر در سامانه زمرد یافت نشد.' : 'سامانه موقتاً از دسترس خارج شده است. تیم فنی در حال بررسی مشکل است.';
        ?>
        <!DOCTYPE html>
        <html lang="fa" dir="rtl">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>خطای سیستم | زمرد CRM</title>
            <script src="https://cdn.tailwindcss.com"></script>
            <style>@import url('https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;700&display=swap'); body { font-family: 'Vazirmatn', sans-serif; }</style>
        </head>
        <body class="bg-gray-50 dark:bg-gray-900 flex items-center justify-center min-h-screen p-4">
            <div class="max-w-xl w-full bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 p-8 text-center">
                <div class="inline-flex p-4 bg-red-50 dark:bg-red-900/30 rounded-full text-red-600 dark:text-red-400 mb-4">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">خطای <?php echo $statusCode; ?></h1>
                <p class="text-gray-600 dark:text-gray-400 mb-6"><?php echo $displayMessage; ?></p>
                
                <?php if ($isLocal): ?>
                    <div class="text-right bg-gray-900 text-green-400 p-4 rounded-lg font-mono text-xs overflow-x-auto border border-gray-700 mb-6">
                        <p class="font-bold text-amber-400 mb-1">🔴 جزییات توسعه‌دهنده (Debug Mode):</p>
                        <p><strong>پیام:</strong> <?php echo htmlspecialchars($message); ?></p>
                        <p><strong>فایل:</strong> <?php echo htmlspecialchars($file); ?></p>
                        <p><strong>خط:</strong> <?php echo $line; ?></p>
                    </div>
                <?php endif; ?>
                
                <a href="/" class="inline-flex items-center justify-center px-5 py-2.5 text-sm font-medium text-white bg-amber-500 hover:bg-amber-600 rounded-lg transition-colors">
                    بازگشت به صفحه اصلی
                </a>
            </div>
        </body>
        </html>
        <?php
    }
}