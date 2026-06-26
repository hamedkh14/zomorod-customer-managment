<?php
// مسیر پروژه: zomorod-crm/core/AuthMiddleware.php

require_once __DIR__ . '/Database.php';

class AuthMiddleware {

    /**
     * 🕵️‍♂️ بررسی هوشمند وضعیت سشن و توکن پایدار دیتابیس
     */
    public static function handleRememberMe() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // ۱. اگر سشن از قبل فعال است، نیازی به بررسی توکن کوکی نیست
        if (isset($_SESSION['user_id'])) {
            return;
        }

        // ۲. بررسی وجود کوکی یادآوری
        if (!isset($_COOKIE['zomorod_remember'])) {
            return;
        }

        $cookieValue = $_COOKIE['zomorod_remember'];
        $parts = explode(':', $cookieValue);
        
        if (count($parts) !== 2) {
            self::clearCookie();
            return;
        }

        list($selector, $validator) = $parts;

        // ۳. جستجوی سلکتور در دیتابیس برای جلوگیری از زمان‌بندی حملات بروت‌فورس
        $dbSession = Database::select("SELECT * FROM `ch_user_sessions` WHERE `selector` = :selector LIMIT 1", ['selector' => $selector], true);

        if (!$dbSession) {
            self::clearCookie();
            return;
        }

        // ۴. بررسی منقضی شدن زمان توکن
        if (date('Y-m-d H:i:s') > $dbSession['expires_at']) {
            Database::select("DELETE FROM `ch_user_sessions` WHERE `id` = :id", ['id' => $dbSession['id']]);
            self::clearCookie();
            return;
        }

        // ۵. بررسی اثر انگشت مرورگر (حفظ امنیت در برابر کپی شدن کوکی)
        $currentUserAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        if ($dbSession['user_agent'] !== $currentUserAgent) {
            // توکن کپی شده است! جهت امنیت این ردیف مشکوک را پاک کن
            Database::select("DELETE FROM `ch_user_sessions` WHERE `id` = :id", ['id' => $dbSession['id']]);
            self::clearCookie();
            return;
        }

        // ۶. بررسی صحت هَش توکن اصلی
        if (!hash_equals($dbSession['token_hash'], hash('sha256', $validator))) {
            self::clearCookie();
            return;
        }

        // ۷. توکن معتبر است! دریافت زنده اطلاعات کاربر و احیای سشن
        $user = Database::get_row_by('ch_users', 'id', $dbSession['user_id']);
        if ($user && intval($user['status']) === 1) {
            $_SESSION['user_id']    = $user['id'];
            $_SESSION['user_phone'] = $user['phone'];
            $_SESSION['user_role']  = $user['role'];
            
            // تمدید جزئی زمان انقضای توکن در دیتابیس و کوکی برای روان کار کردن سیستم
            $newExpiresAt = date('Y-m-d H:i:s', strtotime('+30 days'));
            Database::update('ch_user_sessions', ['expires_at' => $newExpiresAt], "`id` = :id", ['id' => $dbSession['id']]);
            setcookie('zomorod_remember', $cookieValue, time() + (30 * 24 * 60 * 60), "/", "", false, true);
        }
    }

    private static function clearCookie() {
        setcookie('zomorod_remember', '', time() - 3600, "/", "", false, true);
    }
}