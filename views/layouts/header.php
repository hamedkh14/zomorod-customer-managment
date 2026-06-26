<?php // مسیر: zomorod-crm/views/layouts/header.php ?>
<!DOCTYPE html>
<html lang="fa" dir="<?php echo Language::getDirection(); ?>" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $data['title'] ?? __('system_name'); ?></title>
    
    <link rel="stylesheet" href="/public/assets/css/style.css">
    
    <script src="/public/assets/js/tailwindcss.js"></script>
    <script>
      // تنظیمات سفارشی تیلوند کاملاً منطبق بر تم کرم-طلایی لوکس تصویر شما
      tailwind.config = {
          darkMode: 'class',
          theme: {
              extend: {
                  colors: {
                      zyellow: {
                          DEFAULT: '#FFD31A', /* رنگ زرد سازمانی شما */
                          dark: '#e6bd17',
                          light: '#ffe052'
                      },
                      zgold: {
                          bg: '#F4EFE6',      /* پس‌زمینه کرم-طلایی ملایم و گرم تصویر */
                          card: '#FFFFFF',    /* کارت‌های سفید شفاف */
                          darkBg: '#121214',  /* پس‌زمینه تم تاریک */
                          darkCard: '#1E1E22' /* کارت‌های تم تاریک */
                      }
                  },
                  borderRadius: {
                      '3xl': '24px',          /* لبه‌های بسیار گرد بنتو استایل */
                      '4xl': '32px'
                  }
              }
          }
      }
      
      // بررسی وضعیت تم تاریک/روشن بدون پرش صفحه
      if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        //   document.documentElement.classList.add('dark');
          document.documentElement.classList.remove('dark');
      } else {
          document.documentElement.classList.remove('dark');
      }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;700&display=swap');
        body { font-family: 'Vazirmatn', sans-serif; font-size: 14px; }
        
        /* حذف اسکرول‌بار عمومی برای حفظ زیبایی لوکس بنتو استایل */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        html.dark ::-webkit-scrollbar-track { background: #121214; }
        html:not(.dark) ::-webkit-scrollbar-track { background: #F4EFE6; }
        html.dark ::-webkit-scrollbar-thumb { background: #2A2A30; border-radius: 20px; }
        html:not(.dark) ::-webkit-scrollbar-thumb { background: #D1C9BC; border-radius: 20px; }
    </style>
</head>

<body class="min-h-screen bg-zgold-bg text-gray-800 transition-colors duration-300 p-4 md:p-6 flex flex-col gap-5">

    <header class="w-full bg-zgold-card rounded-full px-6 py-3 shadow-sm flex items-center justify-between z-30 transition-all">
        
        <div class="flex items-center gap-3">
            <span class="text-xl">💎</span>
            <span class="font-bold text-base text-gray-900 "><?php echo __('system_name'); ?></span>
        </div>

        <nav class="hidden lg:flex items-center gap-1 bg-gray-50 p-1 rounded-full">
            <a href="/zomorod-crm" class="px-5 py-2 rounded-full bg-gray-900 text-white font-semibold text-xs transition-all">
                📊 <?php echo __('dashboard'); ?>
            </a>
            <a href="#" class="px-5 py-2 rounded-full text-gray-600 hover:text-gray-900 font-medium text-xs transition-all">
                👥 <?php echo __('users_management'); ?>
            </a>
            </nav>

        <div class="flex items-center gap-3">
            <div class="hidden sm:flex items-center gap-2 bg-gray-50 px-3 py-1.5 rounded-full text-xs font-medium text-gray-500 dark:text-gray-400">
                <div class="w-1.5 h-1.5 rounded-full bg-zyellow animate-pulse"></div>
                <span><?php echo __('active_tenant'); ?></span>
            </div>

            <button id="mobile-menu-btn" class="lg:hidden p-2 rounded-full hover:bg-gray-100 transition-all">
                <span class="text-xl">☰</span>
            </button>
        </div>
    </header>

    <div id="mobile-menu" class="hidden lg:hidden w-full bg-zgold-card rounded-3xl p-4 shadow-md flex flex-col gap-2 animate-fadeIn">
        <a href="/zomorod-crm" class="w-full px-4 py-3 rounded-2xl bg-gray-100 font-semibold text-sm">📊 <?php echo __('dashboard'); ?></a>
        <a href="#" class="w-full px-4 py-3 rounded-2xl text-gray-600 text-sm">👥 <?php echo __('users_management'); ?></a>
    </div>

    <main class="flex-1 w-full bg-zgold-card drounded-3xl md:rounded-4xl p-6 md:p-8 shadow-sm overflow-y-auto transition-all">