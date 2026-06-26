<?php
// مسیر اصلی پروژه: zomorod-crm/migrate.php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'config/database.php';

try {
    $db = Config::getConnection();
    echo "<div style='direction: rtl; font-family: Tahoma, sans-serif; padding: 25px; line-height: 2; text-align: right; background: #f8fafc; border-radius: 12px; max-width: 950px; margin: 20px auto; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);'>";
    echo "<h2 style='color: #059669; border-bottom: 2px solid #e2e8f0; padding-bottom: 12px; margin-bottom: 20px;'>🚀 موتور پایدارسازی و ارتقای دیتابیس جامع زمرد (نسخه مستقل Enterprise)</h2>";

    // ۱. غیرفعال کردن موقت چک کردن کلیدهای خارجی برای تزریق بدون ارور ساختار متصل بهم
    $db->exec("SET FOREIGN_KEY_CHECKS = 0;");

    // آرایه حاوی ساختار فیزیکی جامع و نهایی کل سیستم زمرد
    $tables = [

        // --- جدول ۱: کسب‌وکارها (تنظیم‌کننده اصلی ساختار چندمستأجری) ---
        "ch_zcmp_businesses" => "
        CREATE TABLE IF NOT EXISTS `ch_zcmp_businesses` (
          `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
          `title` varchar(255) NOT NULL,
          `slug` varchar(255) NOT NULL,
          `logo` varchar(255) DEFAULT NULL,
          `status` enum('active','inactive','suspended') NOT NULL DEFAULT 'active',
          `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
          `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
          PRIMARY KEY (`id`),
          UNIQUE KEY `slug` (`slug`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",


        // --- جدول ۲: کاربران سیستم مستقل از وردپرس با منطق دسترسی جدید ---
        "ch_users" => "
        CREATE TABLE IF NOT EXISTS `ch_users` (
          `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
          `business_id` bigint(20) UNSIGNED DEFAULT NULL,
          `name` varchar(150) DEFAULT NULL,
          `phone` varchar(11) NOT NULL,
          `role` enum('super_admin','manager','business_owner','business_agent') NOT NULL DEFAULT 'business_agent',
          `status` tinyint(1) NOT NULL DEFAULT 1,
          `otp_code` varchar(6) DEFAULT NULL,
          `otp_expires_at` datetime DEFAULT NULL,
          `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
          `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
          PRIMARY KEY (`id`),
          UNIQUE KEY `phone_unique` (`phone`),
          CONSTRAINT `fk_users_business_id` FOREIGN KEY (`business_id`) REFERENCES `ch_zcmp_businesses` (`id`) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",


        // --- جدول ۳: فیلدهای هوشمند و مگافیلدها (ترکیب ساختار افزونه و فایل جدید) ---
        "ch_zcmp_fields" => "
        CREATE TABLE IF NOT EXISTS `ch_zcmp_fields` (
          `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
          `business_id` bigint(20) UNSIGNED NOT NULL,
          `field_key` varchar(100) DEFAULT NULL,
          `name` varchar(255) NOT NULL,
          `type` enum('text','number','textarea','select','date','checkbox','radio','file') NOT NULL,
          `options` longtext DEFAULT NULL,
          `is_required` tinyint(1) NOT NULL DEFAULT 0,
          `category` enum('real','legal') NOT NULL DEFAULT 'real',
          `is_custom` tinyint(1) NOT NULL DEFAULT 0,
          `is_delete` tinyint(1) NOT NULL DEFAULT 0,
          `field_sort` int(10) UNSIGNED DEFAULT 0,
          `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
          PRIMARY KEY (`id`),
          KEY `idx_field_business_id` (`business_id`),
          CONSTRAINT `fk_fields_business_id` FOREIGN KEY (`business_id`) REFERENCES `ch_zcmp_businesses` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",


        // --- جدول ۴: مشتریان (Customers) مستخرج مستقیم از هسته اصلی افزونه شما ---
        "ch_zcmp_customers" => "
        CREATE TABLE IF NOT EXISTS `ch_zcmp_customers` (
          `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
          `business_id` bigint(20) UNSIGNED NOT NULL,
          `type` enum('real','legal') NOT NULL DEFAULT 'real',
          `status` enum('draft','published') NOT NULL DEFAULT 'draft',
          `created_by` bigint(20) UNSIGNED DEFAULT NULL,
          `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
          `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
          PRIMARY KEY (`id`),
          KEY `idx_customer_business_id` (`business_id`),
          CONSTRAINT `fk_customers_business_id` FOREIGN KEY (`business_id`) REFERENCES `ch_zcmp_businesses` (`id`) ON DELETE CASCADE,
          CONSTRAINT `fk_customers_user_created` FOREIGN KEY (`created_by`) REFERENCES `ch_users` (`id`) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",


        // --- جدول ۵: دیتای فیلدهای سفارشی مشتریان (Customer Meta) همراه قفل حذف RESTRICT استراتژیک شما ---
        "ch_zcmp_customer_meta" => "
        CREATE TABLE IF NOT EXISTS `ch_zcmp_customer_meta` (
          `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
          `business_id` bigint(20) UNSIGNED NOT NULL,
          `customer_id` bigint(20) UNSIGNED NOT NULL,
          `field_id` bigint(20) UNSIGNED DEFAULT NULL,
          `title` text DEFAULT NULL,
          `value` text DEFAULT NULL,
          `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
          PRIMARY KEY (`id`),
          UNIQUE KEY `unique_customer_field` (`customer_id`,`field_id`),
          KEY `idx_meta_business_id` (`business_id`),
          CONSTRAINT `fk_meta_business_id` FOREIGN KEY (`business_id`) REFERENCES `ch_zcmp_businesses` (`id`) ON DELETE CASCADE,
          CONSTRAINT `fk_meta_customer_id` FOREIGN KEY (`customer_id`) REFERENCES `ch_zcmp_customers` (`id`) ON DELETE CASCADE,
          CONSTRAINT `fk_meta_field_id` FOREIGN KEY (`field_id`) REFERENCES `ch_zcmp_fields` (`id`) ON DELETE RESTRICT
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",


        // --- جدول ۶: پیش‌نویس موقت اطلاعات مشتریان (Customer Drafts) ---
        "ch_zcmp_customer_drafts" => "
        CREATE TABLE IF NOT EXISTS `ch_zcmp_customer_drafts` (
          `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
          `business_id` bigint(20) UNSIGNED NOT NULL,
          `original_customer_id` bigint(20) UNSIGNED DEFAULT NULL,
          `type` enum('real','legal') NOT NULL DEFAULT 'real',
          `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
          `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
          PRIMARY KEY (`id`),
          KEY `idx_draft_business_id` (`business_id`),
          CONSTRAINT `fk_drafts_business_id` FOREIGN KEY (`business_id`) REFERENCES `ch_zcmp_businesses` (`id`) ON DELETE CASCADE,
          CONSTRAINT `fk_drafts_original_cust` FOREIGN KEY (`original_customer_id`) REFERENCES `ch_zcmp_customers` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",


        // --- جدول ۷: دیتای فیلدهای سفارشی پیش‌نویس‌ها (Customer Meta Drafts) ---
        "ch_zcmp_customer_meta_drafts" => "
        CREATE TABLE IF NOT EXISTS `ch_zcmp_customer_meta_drafts` (
          `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
          `business_id` bigint(20) UNSIGNED NOT NULL,
          `draft_id` bigint(20) UNSIGNED NOT NULL,
          `field_id` bigint(20) UNSIGNED DEFAULT NULL,
          `title` text DEFAULT NULL,
          `value` text DEFAULT NULL,
          `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
          PRIMARY KEY (`id`),
          UNIQUE KEY `unique_draft_field` (`draft_id`,`field_id`),
          KEY `idx_meta_draft_business_id` (`business_id`),
          CONSTRAINT `fk_meta_drafts_business` FOREIGN KEY (`business_id`) REFERENCES `ch_zcmp_businesses` (`id`) ON DELETE CASCADE,
          CONSTRAINT `fk_meta_drafts_id` FOREIGN KEY (`draft_id`) REFERENCES `ch_zcmp_customer_drafts` (`id`) ON DELETE CASCADE,
          CONSTRAINT `fk_meta_drafts_field` FOREIGN KEY (`field_id`) REFERENCES `ch_zcmp_fields` (`id`) ON DELETE RESTRICT
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",


        // --- جدول ۸: دسته‌بندی‌های مخاطبین (Categories) ---
        "ch_zcmp_customer_categories" => "
        CREATE TABLE IF NOT EXISTS `ch_zcmp_customer_categories` (
          `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
          `business_id` bigint(20) UNSIGNED NOT NULL,
          `category_name` varchar(255) NOT NULL,
          `category_type` varchar(255) NOT NULL,
          `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
          `description` text DEFAULT NULL,
          `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
          PRIMARY KEY (`id`),
          KEY `idx_cat_business_id` (`business_id`),
          CONSTRAINT `fk_categories_business_id` FOREIGN KEY (`business_id`) REFERENCES `ch_zcmp_businesses` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",


        // --- جدول ۹: رابطه چند به چند مشتریان و دسته‌بندی‌ها (Category Relation) ---
        "ch_zcmp_customer_category_relation" => "
        CREATE TABLE IF NOT EXISTS `ch_zcmp_customer_category_relation` (
          `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
          `business_id` bigint(20) UNSIGNED NOT NULL,
          `customer_id` bigint(20) UNSIGNED NOT NULL,
          `category_id` bigint(20) UNSIGNED NOT NULL,
          `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
          PRIMARY KEY (`id`),
          UNIQUE KEY `unique_category` (`customer_id`,`category_id`),
          KEY `idx_rel_business_id` (`business_id`),
          CONSTRAINT `fk_rel_business_id` FOREIGN KEY (`business_id`) REFERENCES `ch_zcmp_businesses` (`id`) ON DELETE CASCADE,
          CONSTRAINT `fk_rel_customer_id` FOREIGN KEY (`customer_id`) REFERENCES `ch_zcmp_customers` (`id`) ON DELETE CASCADE,
          CONSTRAINT `fk_rel_category_id` FOREIGN KEY (`category_id`) REFERENCES `ch_zcmp_customer_categories` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",


        // --- جدول ۱۰: قالب‌های پیامک (SMS Templates) قالب کدهای جدید و افزونه قدیمی شما ---
        "ch_zcmp_sms_templates" => "
        CREATE TABLE IF NOT EXISTS `ch_zcmp_sms_templates` (
          `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
          `business_id` bigint(20) UNSIGNED NOT NULL,
          `title` varchar(255) NOT NULL,
          `content` text NOT NULL,
          `customer_type` enum('real','legal','both') NOT NULL DEFAULT 'both',
          `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
          `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
          PRIMARY KEY (`id`),
          KEY `idx_tmpl_business_id` (`business_id`),
          CONSTRAINT `fk_templates_business_id` FOREIGN KEY (`business_id`) REFERENCES `ch_zcmp_businesses` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",


        // --- جدول ۱۱: کمپین‌های انبوه پیامکی (SMS Campaigns) ---
        "ch_zcmp_sms_campaigns" => "
        CREATE TABLE IF NOT EXISTS `ch_zcmp_sms_campaigns` (
          `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
          `business_id` bigint(20) UNSIGNED NOT NULL,
          `title` varchar(255) NOT NULL,
          `message` text NOT NULL,
          `customer_type` enum('real','legal') NOT NULL,
          `total_recipients` int(10) UNSIGNED NOT NULL DEFAULT 0,
          `sent_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
          `failed_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
          `pending_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
          `status` enum('pending','running','paused','completed','failed') NOT NULL DEFAULT 'pending',
          `filters` longtext DEFAULT NULL,
          `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
          `started_at` datetime DEFAULT NULL,
          `completed_at` datetime DEFAULT NULL,
          PRIMARY KEY (`id`),
          KEY `idx_camp_business_id` (`business_id`),
          CONSTRAINT `fk_campaigns_business_id` FOREIGN KEY (`business_id`) REFERENCES `ch_zcmp_businesses` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",


        // --- جدول ۱۲: لاگ‌های صف و ارسال تک تک پیامک‌های هر کمپین (Campaign Logs) ---
        "ch_zcmp_sms_campaign_logs" => "
        CREATE TABLE IF NOT EXISTS `ch_zcmp_sms_campaign_logs` (
          `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
          `campaign_id` bigint(20) UNSIGNED NOT NULL,
          `customer_id` bigint(20) UNSIGNED NOT NULL,
          `customer_name` varchar(255) NOT NULL,
          `phone_number` varchar(20) NOT NULL,
          `message` text NOT NULL,
          `status` enum('pending','sending','success','failed') NOT NULL DEFAULT 'pending',
          `retry_count` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
          `sms_result` varchar(255) DEFAULT NULL,
          `error_message` text DEFAULT NULL,
          `sent_at` datetime DEFAULT NULL,
          `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
          `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
          PRIMARY KEY (`id`),
          KEY `idx_camp_log_campaign` (`campaign_id`),
          CONSTRAINT `fk_camp_logs_campaign_id` FOREIGN KEY (`campaign_id`) REFERENCES `ch_zcmp_sms_campaigns` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",


        // --- جدول ۱۳: تنظیمات کلیدی (Settings) سیستم یا سازمان ---
        "ch_zcmp_settings" => "
        CREATE TABLE IF NOT EXISTS `ch_zcmp_settings` (
          `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
          `business_id` bigint(20) UNSIGNED NOT NULL,
          `key` varchar(255) NOT NULL,
          `value` text DEFAULT NULL,
          `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
          PRIMARY KEY (`id`),
          KEY `idx_sett_business_id` (`business_id`),
          CONSTRAINT `fk_settings_business_id` FOREIGN KEY (`business_id`) REFERENCES `ch_zcmp_businesses` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",


        // --- جدول ۱۴: لاگ‌های ارسال زنده پیامک‌های سیستم (SMS Logs) ---
        "ch_zcmp_sms_logs" => "
        CREATE TABLE IF NOT EXISTS `ch_zcmp_sms_logs` (
          `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
          `business_id` bigint(20) UNSIGNED NOT NULL,
          `customer_id` bigint(20) UNSIGNED NOT NULL,
          `user_id` bigint(20) UNSIGNED DEFAULT NULL,
          `phone` varchar(50) NOT NULL,
          `message` text NOT NULL,
          `status` enum('success','failed','pending') DEFAULT 'pending',
          `error_message` text DEFAULT NULL,
          `retry_count` tinyint(3) UNSIGNED DEFAULT 0,
          `sent_at` timestamp NOT NULL DEFAULT current_timestamp(),
          `api_response` text DEFAULT NULL,
          PRIMARY KEY (`id`),
          KEY `idx_sms_log_business_id` (`business_id`),
          CONSTRAINT `fk_sms_logs_business_id` FOREIGN KEY (`business_id`) REFERENCES `ch_zcmp_businesses` (`id`) ON DELETE CASCADE,
          CONSTRAINT `fk_sms_logs_customer_id` FOREIGN KEY (`customer_id`) REFERENCES `ch_zcmp_customers` (`id`) ON DELETE CASCADE,
          CONSTRAINT `fk_sms_logs_user_id` FOREIGN KEY (`user_id`) REFERENCES `ch_users` (`id`) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",


        // --- جدول ۱۵: لاگ جامع امنیتی و پایش فعالیت کاربران (Activity Logs) ---
        "ch_zcmp_activity_logs" => "
        CREATE TABLE IF NOT EXISTS `ch_zcmp_activity_logs` (
          `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
          `business_id` bigint(20) UNSIGNED NOT NULL,
          `customer_id` bigint(20) UNSIGNED DEFAULT NULL,
          `user_id` bigint(20) UNSIGNED DEFAULT NULL,
          `action` enum('create','update','delete','sms_sent','status_change') NOT NULL,
          `field_name` varchar(255) DEFAULT NULL,
          `old_value` text DEFAULT NULL,
          `new_value` text DEFAULT NULL,
          `log_details` text DEFAULT NULL,
          `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
          PRIMARY KEY (`id`),
          KEY `idx_act_log_business_id` (`business_id`),
          CONSTRAINT `fk_act_logs_business_id` FOREIGN KEY (`business_id`) REFERENCES `ch_zcmp_businesses` (`id`) ON DELETE CASCADE,
          CONSTRAINT `fk_act_logs_customer_id` FOREIGN KEY (`customer_id`) REFERENCES `ch_zcmp_customers` (`id`) ON DELETE SET NULL,
          CONSTRAINT `fk_act_logs_user_id` FOREIGN KEY (`user_id`) REFERENCES `ch_users` (`id`) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",


        // --- جدول ۱۶: پکیج‌های اشتراک تجاری (پیوست بیزینس مدل شما) ---
        "ch_zcmp_subscription_packages" => "
        CREATE TABLE IF NOT EXISTS `ch_zcmp_subscription_packages` (
          `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
          `title` varchar(255) NOT NULL,
          `price` decimal(15,2) NOT NULL,
          `duration_days` int(11) NOT NULL,
          `sms_limit` int(11) NOT NULL,
          `user_limit` int(11) NOT NULL,
          `features` text DEFAULT NULL,
          `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",


        // --- جدول ۱۷: درخواست تمدید اشتراک‌ها ---
        "ch_zcmp_subscription_requests" => "
        CREATE TABLE IF NOT EXISTS `ch_zcmp_subscription_requests` (
          `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
          `business_id` bigint(20) UNSIGNED NOT NULL,
          `package_id` bigint(20) UNSIGNED NOT NULL,
          `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
          `payment_status` enum('unpaid','paid') NOT NULL DEFAULT 'unpaid',
          `amount` decimal(15,2) NOT NULL,
          `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
          PRIMARY KEY (`id`),
          CONSTRAINT `fk_sub_req_business` FOREIGN KEY (`business_id`) REFERENCES `ch_zcmp_businesses` (`id`) ON DELETE CASCADE,
          CONSTRAINT `fk_sub_req_package` FOREIGN KEY (`package_id`) REFERENCES `ch_zcmp_subscription_packages` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",


        // --- جدول ۱۸: ثبت نام دوره‌های تست اولیه (Trial) ---
        "ch_zcmp_trial_registrations" => "
        CREATE TABLE IF NOT EXISTS `ch_zcmp_trial_registrations` (
          `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
          `business_id` bigint(20) UNSIGNED NOT NULL,
          `duration_days` int(11) NOT NULL DEFAULT 7,
          `expires_at` timestamp NOT NULL,
          `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
          PRIMARY KEY (`id`),
          CONSTRAINT `fk_trial_reg_business` FOREIGN KEY (`business_id`) REFERENCES `ch_zcmp_businesses` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",


        // --- جدول ۱۹: کیف پول مالی کسب‌وکارها ---
        "ch_zcmp_wallet" => "
        CREATE TABLE IF NOT EXISTS `ch_zcmp_wallet` (
          `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
          `business_id` bigint(20) UNSIGNED NOT NULL,
          `balance` decimal(15,2) NOT NULL DEFAULT 0.00,
          `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
          PRIMARY KEY (`id`),
          CONSTRAINT `fk_wallet_owner_business` FOREIGN KEY (`business_id`) REFERENCES `ch_zcmp_businesses` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",


        // --- جدول ۲۰: تراکنش‌های کیف پول‌ها ---
        "ch_zcmp_wallet_transactions" => "
        CREATE TABLE IF NOT EXISTS `ch_zcmp_wallet_transactions` (
          `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
          `business_id` bigint(20) UNSIGNED NOT NULL,
          `amount` decimal(15,2) NOT NULL,
          `type` enum('deposit','withdrawal') NOT NULL,
          `description` text DEFAULT NULL,
          `created_by_user` bigint(20) UNSIGNED DEFAULT NULL,
          `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
          PRIMARY KEY (`id`),
          CONSTRAINT `fk_tx_target_business` FOREIGN KEY (`business_id`) REFERENCES `ch_zcmp_businesses` (`id`) ON DELETE CASCADE,
          CONSTRAINT `fk_tx_author_user` FOREIGN KEY (`created_by_user`) REFERENCES `ch_users` (`id`) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",
        

        // --- 🌟 جدول جدید ۲۱: نشست‌های فعال و توکن‌های پایدار امنیتی امضا کلاینت 🌟 ---
        "ch_user_sessions" => "
        CREATE TABLE IF NOT EXISTS `ch_user_sessions` (
          `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
          `user_id` bigint(20) UNSIGNED NOT NULL,
          `selector` varchar(16) NOT NULL,
          `token_hash` varchar(64) NOT NULL,
          `user_agent` varchar(255) DEFAULT NULL,
          `device_type` varchar(50) DEFAULT 'Unknown',
          `ip_address` varchar(45) DEFAULT NULL,
          `expires_at` datetime NOT NULL,
          `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
          `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
          PRIMARY KEY (`id`),
          UNIQUE KEY `selector_unique` (`selector`),
          CONSTRAINT `fk_sessions_user_id` FOREIGN KEY (`user_id`) REFERENCES `ch_users` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;"
    ];

    // ۲. اجرای امن حلقه‌ای روی تک تک ساختارها و چاپ گزارش
    foreach ($tables as $tableName => $sql) {
        $db->exec($sql);
        echo "🔹 وضعیت جدول <strong style='color: #2563eb;'>{$tableName}</strong>: <span style='color: #059669; font-weight: bold;'>پایدار و همگام شد.</span><br>";
    }

    // ۳. فعال‌سازی مجدد و نهایی مکانیزم کلیدهای خارجی دیتابیس
    $db->exec("SET FOREIGN_KEY_CHECKS = 1;");

    echo "<h3 style='color: #059669; margin-top: 25px; border-top: 2px solid #e2e8f0; padding-top: 15px;'>🎉 فوق‌العاده است! تمام ۲۰ جدول با روابط مو به موی نسخه وردپرس و بیزینس مدل جدید با موفقیت مستقر شدند.</h3>";
    echo "</div>";

} catch (PDOException $e) {
    // بازگردانی مکانیزم کلید خارجی در صورت وقوع خطا برای امنیت داده‌ها
    if (isset($db)) {
        $db->exec("SET FOREIGN_KEY_CHECKS = 1;");
    }
    die("<div style='direction: rtl; text-align: right; padding: 25px; color: #dc2626; font-family: Tahoma; background: #fef2f2; border-radius: 8px;'>❌ خطا در اجرای اسکریپت همگام‌سازی: " . $e->getMessage() . "</div>");
}