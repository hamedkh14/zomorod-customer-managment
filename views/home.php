<?php 
// مسیر: zomorod-crm/views/home.php
require_once 'layouts/header.php'; 
?>

<div class="space-y-8 pb-12">

    <div class="flex items-center justify-between">
        <?php component('addons', ['type' => 'breadcrumb', 'links' => ['مدیریت مشتریان' => '#', 'لیست کل مشتریان زمرد' => null]]); ?>
        
        <?php component('button', [
            'text' => '🔔 شبیه‌سازی درخواست Fetch (نمایش Toast)',
            'variant' => 'secondary',
            'attr' => 'onclick="showZomorodToast()"'
        ]); ?>
    </div>

    <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl p-6 shadow-sm space-y-4">
        <h3 class="text-sm font-bold text-gray-400">📝 فیلدهای ورودی پیشرفته سامانه (پاپینز + یکان بخ محلی)</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <?php component('input', ['mode' => 'text', 'label' => 'نام کارشناس فروش', 'placeholder' => 'فاطمه محمدی نسب']); ?>
            <?php component('input', ['mode' => 'phone', 'label' => 'شماره همراه کارفرما (Poppins LTR)', 'placeholder' => '09123456789']); ?>
            <?php component('input', ['mode' => 'toggle', 'label' => 'وضعیت دسترسی موقت به CRM', 'name' => 'access', 'value' => true]); ?>
        </div>
        <?php component('input', ['mode' => 'textarea', 'label' => 'آدرس محل سکونت / توضیحات تکمیلی پرونده مالی', 'placeholder' => 'بنویسید...']); ?>
    </div>

    <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl p-6 shadow-sm space-y-6">
        <h3 class="text-sm font-bold text-gray-400">💎 تست دراپ‌دان‌های اختصاصی با متدولوژی Props</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
            
            <?php component('select', [
                'label' => 'فیلتر دسترسی‌ها (چند انتخابی + مقادیر اولیه فرم ویرایش)',
                'name' => 'permissions',
                'multiple' => true,
                'selected' => ['edit', 'delete'], // این دو گزینه از قبل تیک خورده و در عنوان بالا لود میشوند
                'options' => ['create' => 'ایجاد مشتری', 'edit' => 'ویرایش اطلاعات', 'delete' => 'حذف کامل رکورد', 'sms' => 'ارسال پیامک انبوه']
            ]); ?>

            <?php component('select', [
                'label' => 'انتخاب واحد سازمانی (تک انتخابی)',
                'name' => 'department',
                'multiple' => false,
                'options' => ['hq' => 'دفتر مرکزی تهران', 'qom' => 'شعبه استان قم', 'support' => 'مرکز پشتیبانی تلفنی']
            ]); ?>

            <div class="bg-gray-50/50 dark:bg-gray-900/30 p-3 rounded-xl border border-gray-100 dark:border-gray-700">
                <span class="block text-xs font-bold text-amber-500 mb-2">💡 کادر سایدباری همیشه باز (مشابه کادر دسته‌بندی وردپرس):</span>
                <?php component('select', [
                    'label' => 'دسته‌بندی فایل‌های ملکی Najafabad',
                    'name' => 'categories',
                    'multiple' => true,
                    'always_open' => true,
                    'options' => ['apartment' => 'آپارتمان مسکونی', 'villa' => 'ویلا / باغچه', 'land' => 'زمین تجاری', 'opt1' => 'گزینه خوب', 'opt2' => 'گزینه بد']
                ]); ?>
                <div class="mt-3 text-center text-xs text-gray-400 bg-white dark:bg-gray-800 p-2 rounded-lg border border-gray-100 dark:border-gray-700">
                    من المان برادر زیرین هستم و با بسته شدن دراپ‌دان بالا می‌آیم!
                </div>
            </div>

        </div>
    </div>

    <div class="space-y-2">
        <h3 class="text-sm font-bold text-gray-400">📊 جدول مدیریت مشتریان (کامپیوتر ستونی / موبایل کارتی بدون اسکرول)</h3>
        <?php component('table', [
            'id' => 'crm_customers',
            'headers' => ['id' => 'شناسه', 'name' => 'نام مشتری', 'agent' => 'مشاور مسئول', 'status' => 'وضعیت'],
            'rows' => [
                ['id' => '💎 ۱', 'name' => 'فاطمه محمدی نسب', 'agent' => 'املاک زمرد مرکزی', 'status' => '<span class="px-2.5 py-0.5 text-xs bg-emerald-50 dark:bg-emerald-950 text-emerald-500 rounded-full font-bold">VIP لوکس</span>'],
                ['id' => '💎 ۲', 'name' => 'علیرضا کریمی', 'agent' => 'کارشناس بخش مستغلات', 'status' => '<span class="px-2.5 py-0.5 text-xs bg-amber-50 dark:bg-amber-950 text-amber-500 rounded-full font-bold">در انتظار تماس</span>']
            ]
        ]); ?>
        
        <?php component('addons', ['type' => 'pagination']); ?>
    </div>

</div>


<?php 
require_once 'layouts/footer.php'; 
?>