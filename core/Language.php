<?php
// مسیر: zomorod-crm/core/Language.php

class Language {
    private static $translations = [];
    private static $currentLang = 'fa'; // زبان پیش‌فرض سیستم

    /**
     * بارگذاری اولیه زبان سیستم از روی سشن یا کوکی
     */
    public static function load() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // اگر کاربر قبلاً زبانی را انتخاب کرده باشد، آن را ست کن؛ در غیر این صورت 'fa'
        if (isset($_SESSION['lang'])) {
            self::$currentLang = $_SESSION['lang'];
        }

        $filePath = __DIR__ . '/../lang/' . self::$currentLang . '.php';

        if (file_exists($filePath)) {
            self::$translations = require $filePath;
        } else {
            self::$translations = require __DIR__ . '/../lang/fa.php';
        }
    }

    /**
     * تغییر زبان سیستم به صورت داینامیک
     */
    public static function setLocale($lang) {
        if (in_array($lang, ['fa', 'en'])) {
            $_SESSION['lang'] = $lang;
            self::$currentLang = $lang;
            self::load();
        }
    }

    /**
     * گرفتن متن ترجمه شده بر اساس کلید
     */
    public static function get($key, $default = '') {
        return self::$translations[$key] ?? ($default ?: $key);
    }

    /**
     * گرفتن جهت چیدمان صفحه (RTL یا LTR) بر اساس زبان جاری
     */
    public static function getDirection() {
        return self::$currentLang === 'fa' ? 'rtl' : 'ltr';
    }
}

/**
 * 🛠️ تابع کمکی جهانی (Global Helper) برای فراخوانی سریع ترجمه در کدهای فرانت‌اَند
 */
function __($key, $default = '') {
    return Language::get($key, $default);
}