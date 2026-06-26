<?php
// مسیر: zomorod-crm/core/Database.php

class Database {
    private static $pdo = null;

    /**
     * برقراری ارتباط با دیتابیس به صورت یکتا (Singleton Pattern)
     */
    private static function connect() {
        if (self::$pdo === null) {
            if (!class_exists('Config')) {
                require_once __DIR__ . '/../config/database.php';
            }
            self::$pdo = Config::getConnection();
        }
        return self::$pdo;
    }

    /**
     * ۱. اجرای کوئری‌های انتخابی (SELECT)
     * هم برای دریافت یک ردیف و هم چندین ردیف
     */
    public static function select($sql, $params = [], $fetchFirst = false) {
        $stmt = self::connect()->prepare($sql);
        $stmt->execute($params);
        return $fetchFirst ? $stmt->fetch() : $stmt->fetchAll();
    }

    /**
     * ۲. درج داده‌های جدید (INSERT)
     * مقدار بازگشتی: آخرین ID ثبت شده در دیتابیس
     */
    public static function insert($table, $data) {
        $fields = array_keys($data);
        $placeholders = array_map(fn($field) => ":$field", $fields);
        
        $sql = "INSERT INTO `{$table}` (`" . implode("`, `", $fields) . "`) VALUES (" . implode(", ", $placeholders) . ")";
        
        $db = self::connect();
        $stmt = $db->prepare($sql);
        $stmt->execute($data);
        
        return $db->lastInsertId();
    }

    /**
     * ۳. به‌روزرسانی داده‌ها (UPDATE)
     * مقدار بازگشتی: تعداد ردیف‌های تاثیر پذیرفته
     */
    public static function update($table, $data, $where, $whereParams = []) {
        $fields = array_keys($data);
        $setClauses = array_map(fn($field) => "`{$field}` = :set_{$field}", $fields);
        
        $sql = "UPDATE `{$table}` SET " . implode(", ", $setClauses) . " WHERE {$where}";
        
        // ادغام پارامترهای SET و WHERE برای جلوگیری از تداخل نام‌ها
        $finalParams = [];
        foreach ($data as $key => $val) {
            $finalParams["set_{$key}"] = $val;
        }
        $finalParams = array_merge($finalParams, $whereParams);
        
        $stmt = self::connect()->prepare($sql);
        $stmt->execute($finalParams);
        
        return $stmt->rowCount();
    }

    /**
     * ۴. حذف داده‌ها (DELETE)
     * مقدار بازگشتی: تعداد ردیف‌های حذف شده
     */
    public static function delete($table, $where, $params = []) {
        $sql = "DELETE FROM `{$table}` WHERE {$where}";
        $stmt = self::connect()->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }

    /* =========================================================================
     * ✨ بخش جدید: توابع پیشرفته و بومی‌سازی شده مشابه وردپرس و لاراول
     * ========================================================================= */

    /**
     * 🔍 تابع شبیه get_row_by وردپرس
     * دریافت سریع یک ردیف کامل از جدول بر اساس یک ستون و مقدار مشخص
     */
    public static function get_row_by($table, $field, $value) {
        $sql = "SELECT * FROM `{$table}` WHERE `{$field}` = :check_val LIMIT 1";
        return self::select($sql, ['check_val' => $value], true);
    }

    /**
     * 🔄 تابع جادویی ثبت یا به‌روزرسانی هوشمند (Upsert / update_or_insert)
     * کاملاً هماهنگ با ساختار الگوهای آرایه‌ای متد آپدیت خودتان
     */
    public static function update_or_insert($table, $data, $whereConditions = []) {
        if (!empty($whereConditions)) {
            $whereClauses = [];
            $checkParams = [];
            
            foreach ($whereConditions as $key => $value) {
                // نام‌گذاری پارامترها با پیشوند اختصاصی برای جلوگیری از تداخل با متد اصلی
                $whereClauses[] = "`{$key}` = :where_{$key}";
                $checkParams["where_{$key}"] = $value;
            }
            
            $whereString = implode(" AND ", $whereClauses);

            // بررسی موجود بودن رکورد
            $sql = "SELECT COUNT(*) as count FROM `{$table}` WHERE {$whereString}";
            $result = self::select($sql, $checkParams, true);

            // اگر رکورد از قبل وجود داشت -> متد آپدیت خودتان را فراخوانی کن
            if ($result && intval($result['count']) > 0) {
                return self::update($table, $data, $whereString, $checkParams);
            }
        }

        // اگر نبود -> ترکیب دیتای شرطی و اصلی را اینسرت کن
        $finalData = array_merge($whereConditions, $data);
        return self::insert($table, $finalData);
    }

    /**
     * 🏁 شروع لایه تراکنش امن (Transaction)
     */
    public static function beginTransaction() {
        return self::connect()->beginTransaction();
    }

    /**
     * 🎉 تایید و قطعی کردن تمام تغییرات همزمان در دیتابیس
     */
    public static function commit() {
        return self::connect()->commit();
    }

    /**
     * 🚨 بازگرداندن دیتابیس به حالت قبل در صورت کراش یا ارور یکی از کوئری‌ها
     */
    public static function rollBack() {
        return self::connect()->rollBack();
    }

    /**
     * 🛡️ متد خودکار و جادویی کلوژر تراکنش (مشابه ساختار سیستم‌های بزرگی مثل لاراول)
     */
    public static function transaction(callable $callback) {
        try {
            self::beginTransaction();
            $result = $callback();
            self::commit();
            return $result;
        } catch (\Throwable $e) {
            self::rollBack();
            error_log("Zomorod CRM - Transaction Failed: " . $e->getMessage());
            throw $e;
        }
    }
}