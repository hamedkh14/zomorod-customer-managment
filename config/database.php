<?php
// مسیر: zomorod-crm/config/database.php

class Config {
    // مشخصات دیتابیس خود را اینجا وارد کنید
    private static $host = 'localhost';
    private static $db_name = 'zomorod-customer-management'; // نام دیتابیسی که در Navicat ساختی را اینجا بنویس
    private static $username = 'root';
    private static $password = ''; // اگر پسورد داری وارد کن، در غیر این صورت خالی بگذار
    private static $charset = 'utf8mb4';
    
    // متغیر نگه‌دارنده نمونه اتصال (Singleton Instance)
    private static $pdo = null;

    /**
     * برقراری اتصال امن و یکپارچه به دیتابیس
     * @return PDO
     */
    public static function getConnection() {
        if (self::$pdo === null) {
            try {
                $dsn = "mysql:host=" . self::$host . ";dbname=" . self::$db_name . ";charset=" . self::$charset;
                
                // تنظیمات پیشرفته PDO برای امنیت و مدیریت خطاها
                $options = [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // فعال کردن پرتاب Exception در صورت بروز خطای SQL
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // خروجی کوئری‌ها به صورت آرایه متناظر (کلید و مقدار)
                    PDO::ATTR_EMULATE_PREPARES   => false,                  // غیرفعال کردن شبیه‌سازی برای امنیت ۱۰۰٪ در برابر SQL Injection
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES " . self::$charset . " COLLATE utf8mb4_unicode_ci" // یکپارچگی انکودینگ فارسي
                ];

                self::$pdo = new PDO($dsn, self::$username, self::$password, $options);
                
            } catch (PDOException $e) {
                // اگر اتصال برقرار نشد، برنامه متوقف شده و خطای صریح صادر می‌شود
                die("<div style='direction: rtl; font-family: Tahoma; padding: 20px; color: #dc2626; background: #fef2f2; border: 1px solid #fee2e2; border-radius: 8px; margin: 20px auto; max-width: 600px;'>
                        <strong>❌ خطا در اتصال به دیتابیس:</strong><br>" . htmlspecialchars($e->getMessage()) . "
                     </div>");
            }
        }
        
        return self::$pdo;
    }
}