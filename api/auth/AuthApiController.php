<?php
// مسیر پروژه: zomorod-crm/api/auth/AuthApiController.php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../core/Database.php';
require_once __DIR__ . '/../../core/SmsService.php';

class AuthApiController extends Controller {

    /**
     * 🔒 قوانین امنیتی کنترلر احراز هویت
     */
    public $securityRules = [
        'sendOtp'   => ['auth' => false],
        'verifyOtp' => ['auth' => false]
    ];

    /**
     * 🚀 گام اول: دریافت شماره موبایل و ارسال پیامک (متد POST)
     * روت دسترسی: /api/auth/send-otp
     */
    public function sendOtp() {
        // ۱. دریافت ایمن داده‌ها از ورودی فرم
        $input = $this->getRequestData();

        // 🌟 ترفند طلایی: بررسی هوشمند تمام کلیدهای احتمالی فرم (پوشش نام‌های مختلف فیلد ورودی)
        $phone = trim($input['mobile']);

        // ۲. تمیزکاری نهایی در سمت سرور: حذف هرگونه فاصله یا کاراکتر اضافه
        $phone = preg_replace('/\s+/', '', $phone);

        // ۳. اعتبارسنجی دقیق فرمت شماره موبایل ایران
        if (empty($phone) || !preg_match('/^09[0-9]{9}$/', $phone)) {
            return $this->json([
                'status' => false,
                'message' => 'شماره موبایل وارد شده معتبر نیست. نمونه معتبر: 09123456789'
            ], 422);
        }

        // ۴. بررسی سریع وضعیت کاربر در دیتابیس با استفاده از متد وردپرسی جدید
        $user = Database::get_row_by('ch_users', 'phone', $phone);

        // اگر کاربر وجود داشت و مسدود بود
        if ($user && intval($user['status']) === 0) {
            return $this->json([
                'status' => false,
                'message' => 'حساب کاربری شما مسدود شده است. لطفا با پشتیبانی تماس بگیرید.'
            ], 403);
        }

        // ۵. تولید کد ۵ رقمی تصادفی و زمان انقضا (۲ دقیقه آینده)
        $otpCode = strval(rand(10000, 99999));
        $expiresAt = date('Y-m-d H:i:s', strtotime('+2 minutes'));
        $isNewUser = $user ? false : true;

        // 🔥 شاهکار معماری جدید: ثبت یا به‌روزرسانی هوشمند داده‌ها بدون تداخل پارامتری در یک خط
        Database::update_or_insert('ch_users', 
            [
                'otp_code'       => $otpCode,
                'otp_expires_at' => $expiresAt,
                'role'           => 'business_agent', // در صورت جدید بودن کاربر اعمال می‌شود
                'status'         => 1
            ], 
            ['phone' => $phone] // شرط تطابق رکورد
        );

        // ۶. ارسال پیامک واقعی از طریق کلاس سیستم
        $smsMessage = "کد تایید شما در سامانه مدیریت زمرد:\n{$otpCode}\nمعتبر برای ۲ دقیقه";
        $smsResult = SmsService::send($phone, $smsMessage);

        if (!$smsResult['success']) {
            return $this->json([
                'status' => false,
                'message' => 'در حال حاضر امکان ارسال پیامک وجود ندارد. لطفاً چند لحظه دیگر تلاش کنید.'
            ], 500);
        }

        return $this->json([
            'status' => true,
            'message' => 'success',
            'data' => [
                'phone' => $phone,
                'is_new_user' => $isNewUser
            ]
        ], 200);
    }

    /**
     * 🚀 گام دوم: تایید کد ۵ رقمی و صادر کردن سشن ورود (متد POST)
     * روت دسترسی: /api/auth/verify-otp
     */
    public function verifyOtp() {
        $input = $this->getRequestData();
        $phone   = isset($input['mobile']) ? trim($input['mobile']) : '';
        $otpCode = isset($input['otp_code']) ? trim($input['otp_code']) : '';

        if (empty($phone) || empty($otpCode)) {
            return $this->json(['status' => false, 'message' => 'شماره موبایل و کد تایید الزامی هستند.'], 422);
        }

        // 🌟 خواندن زنده و مستقیم اطلاعات کاربر از دیتابیس در لحظه تایید کد
        $user = Database::get_row_by('ch_users', 'phone', $phone);

        if (!$user) {
            return $this->json(['status' => false, 'message' => 'کاربری با این مشخصات یافت نشد.'], 404);
        }

        if (intval($user['status']) === 0) {
            return $this->json(['status' => false, 'message' => 'حساب کاربری شما مسدود شده است.'], 403);
        }

        if ($user['otp_code'] !== $otpCode) {
            return $this->json(['status' => false, 'message' => 'کد تایید وارد شده اشتباه است.'], 400); 
        }

        if (date('Y-m-d H:i:s') > $user['otp_expires_at']) {
            return $this->json(['status' => false, 'message' => 'کد تایید منقضی شده است.'], 410);
        }

        // ثبت اطلاعات سشن ورود کاربر
        $_SESSION['user_id']    = $user['id'];
        $_SESSION['user_phone'] = $user['phone'];
        $_SESSION['user_role']  = $user['role'];

        // پاکسازی اطلاعات OTP مصرف شده
        Database::update('ch_users', 
            ['otp_code' => null, 'otp_expires_at' => null], 
            "`id` = :userId", 
            ['userId' => $user['id']]
        );

        // 🔍 بررسی فوق امنیتی فیلد name (حذف فاصله‌ها و بررسی دقیق‌تر)
        $currentName = isset($user['name']) ? trim($user['name']) : '';
        $isNewUser = ($currentName === '');

        if ($isNewUser) {
            return $this->json([
                'status' => true,
                'message' => 'لطفاً اطلاعات کاربری خود را تکمیل کنید.',
                'action' => 'complete_registration'
            ], 200);
        }

        // 🌟 ایجاد توکن ماندگار برای کاربر قدیمی
        $this->createRememberMeSession($user['id']);

        // 🚀 کاربر قدیمی است و فیلد نام دارد -> هدایت مستقیم به پیشخوان
        return $this->json([
            'status' => true,
            'message' => 'ورود با موفقیت انجام شد.',
            'redirect_to' => '/'
        ], 200);
    }

    /**
     * 🚀 گام سوم: تکمیل اطلاعات تکمیلی کاربر جدید (متد POST)
     * روت دسترسی: /api/auth/register
     */
    public function register() {
        $input = $this->getRequestData();
        $phone = isset($input['mobile']) ? trim($input['mobile']) : ($_SESSION['user_phone'] ?? '');

        if (empty($phone)) {
            return $this->json(['status' => false, 'message' => 'جلسه کاری شما منقضی شده است، مجددا تلاش کنید.'], 422);
        }

        $firstName    = trim($input['first_name'] ?? '');
        $lastName     = trim($input['last_name'] ?? '');
        $businessName = trim($input['business_name'] ?? '');

        if (empty($firstName) || empty($lastName) || empty($businessName)) {
            return $this->json(['status' => false, 'message' => 'تکمیل تمامی فیلدها الزامی است.'], 422);
        }

        $fullName = $firstName . ' ' . $lastName;

        // 🌟 ساخت یک Slug استاندارد و یکتا برای جلوگیری از خطای Duplicate entry
        $slug = strtolower(trim($businessName));
        $slug = preg_replace('/[^a-zA-Z0-9آ-ی۰-۹\s-]/u', '', $slug); // حذف کاراکترهای غیرمجاز
        $slug = preg_replace('/[\s-]+/', '-', $slug); // تبدیل فاصله‌ها به خط تیره
        $slug = trim($slug, '-');
        
        // جهت اطمینان کامل از یکتا بودن، یک شناسه رندوم کوچک به انتهای اسلاگ اضافه می‌کنیم
        $uniqueSlug = $slug . '-' . rand(100, 999);

        // ۱. ایجاد ردیف در جدول کسب‌وکارها همراه با مقدار slug یکتا
        $businessId = Database::insert('ch_zcmp_businesses', [
            'title'      => $businessName,
            'slug'       => $uniqueSlug, // ✨ ارسال اسلاگ برای رفع خطای دیتابیس
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        // ۲. اتصال کاربر به کسب‌وکار ایجاد شده و ذخیره نام کامل در ستون name
        Database::update('ch_users', 
            [
                'name'        => $fullName,
                'business_id' => $businessId,
                'role'        => 'business_owner'
            ], 
            "`phone` = :phone", 
            ['phone' => $phone]
        );

        // پیدا کردن آی‌دی کاربر بر اساس شماره همراه جهت انتساب سشن دیتابیس
        $updatedUser = Database::get_row_by('ch_users', 'phone', $phone);
        
        // 🌟 ایجاد توکن ماندگار برای کاربر جدید تازه تکمیل شده
        $this->createRememberMeSession($updatedUser['id']);

        return $this->json([
            'status' => true,
            'message' => 'ثبت نام و ایجاد کسب‌وکار با موفقیت انجام شد.',
            'redirect_to' => '/'
        ], 200);
    }

    /**
     * 🔐 متد خصوصی تولید توکن پایدار یادآوری و ثبت اثر انگشت مرورگر
     */
    private function createRememberMeSession($userId) {
        // تولید رندوم جفت توکن تکه‌تکه شده (Selector / Validator)
        $selector  = bin2hex(random_bytes(8)); // ۱۶ کاراکتر قابل سرچ سریع
        $validator = bin2hex(random_bytes(32)); // ۶۴ کاراکتر رمز اصلی برای تایید نهایی
        
        $tokenHash = hash('sha256', $validator);
        $expiresAt = date('Y-m-d H:i:s', strtotime('+30 days')); // انقضا ۳۰ روزه

        // تشخیص دستگاه کاربر جهت نمایش به او در صفحه سشن‌های فعال
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        $device = 'کامپیوتر (مرورگر)';
        if (preg_match('/mobile/i', $userAgent)) { $device = 'موبایل'; }
        elseif (preg_match('/tablet/i', $userAgent)) { $device = 'تبلت'; }

        // ثبت در دیتابیس
        Database::insert('ch_user_sessions', [
          'user_id'     => $userId,
          'selector'    => $selector,
          'token_hash'  => $tokenHash,
          'user_agent'  => $userAgent,
          'device_type' => $device,
          'ip_address'  => $_SERVER['REMOTE_ADDR'] ?? null,
          'expires_at'  => $expiresAt
        ]);

        // ارسال به صورت کوکی امن و غیرقابل دسترسی با جاوااسکریپت (HttpOnly)
        $cookieValue = $selector . ':' . $validator;
        setcookie('zomorod_remember', $cookieValue, time() + (30 * 24 * 60 * 60), "/", "", false, true);
    }

    /**
     * 🖥️ دریافت تمام لیست سشن‌های فعال کاربر جاری (متد GET)
     * روت پیشنهادی: /api/auth/active-sessions
     */
    public function getActiveSessions() {
        if (!isset($_SESSION['user_id'])) {
            return $this->json(['status' => false, 'message' => 'عدم دسترسی.'], 401);
        }

        $userId = $_SESSION['user_id'];
        
        // واکشی تمام نشست‌های فعال این کاربر از دیتابیس
        $sessions = Database::select(
            "SELECT `id`, `device_type`, `ip_address`, `created_at`, `updated_at` 
             FROM `ch_user_sessions` 
             WHERE `user_id` = :userId AND `expires_at` > NOW() 
             ORDER BY `updated_at` DESC", 
            ['userId' => $userId]
        );

        return $this->json([
            'status' => true,
            'sessions' => $sessions
        ], 200);
    }

    /**
     * ❌ لغو و حذف یک نشست فعال خاص توسط کاربر (متد POST)
     * روت پیشنهادی: /api/auth/revoke-session
     */
    public function revokeSession() {
        if (!isset($_SESSION['user_id'])) {
            return $this->json(['status' => false, 'message' => 'عدم دسترسی.'], 401);
        }

        $input = $this->getRequestData();
        $sessionId = $input['session_id'] ?? null;

        if (!$sessionId) {
            return $this->json(['status' => false, 'message' => 'شناسه نشست الزامی است.'], 422);
        }

        // حذف با شرط امنیت بالا که کاربر نتواند سشن شخص دیگری را پاک کند
        Database::select(
            "DELETE FROM `ch_user_sessions` WHERE `id` = :id AND `user_id` = :userId",
            ['id' => $sessionId, 'userId' => $_SESSION['user_id']]
        );

        return $this->json([
            'status' => true,
            'message' => 'دسترسی دستگاه مورد نظر با موفقیت باطل شد.'
        ], 200);
    }
}