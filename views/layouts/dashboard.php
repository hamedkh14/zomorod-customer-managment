<?php
// مسیر: zomorod-crm/views/layouts/dashboard.php
$pageTitle = $props['title'] ?? 'داشبورد مدیریت زمرد';
$content   = $props['content'] ?? '';
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    
    <script>
        (function() {
            // ۱. بررسی انتخاب‌های قبلی کاربر در مرورگر
            const savedTheme = localStorage.getItem('zomorod_theme');
            
            // ۲. بررسی استایل سیستم‌عامل کاربر (اگر قبلاً دستی تنظیم نکرده باشد)
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            
            if (savedTheme === 'dark' || (!savedTheme && prefersDark)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        })();
    </script>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        zyellow: {
                            DEFAULT: '#FBBF24',
                            light: '#FDE68A',
                            dark: '#D97706'
                        },
                        zdark: {
                            bg: '#0F172A',     /* پس‌زمینه اصلی تاریک */
                            card: '#1E293B',   /* پس‌زمینه کارت‌ها و سایدبار */
                            border: '#334155'  /* رنگ بوردرها */
                        }
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;700&display=swap');
        body { font-family: 'Vazirmatn', sans-serif; }
        
        /* اسکرول‌بار هوشمند براساس تم فعال */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        html.dark ::-webkit-scrollbar-track { background: #0f172a; }
        html:not(.dark) ::-webkit-scrollbar-track { background: #f1f5f9; }
        html.dark ::-webkit-scrollbar-thumb { background: #334155; border-radius: 10px; }
        html:not(.dark) ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    </style>
</head>
<body class="bg-gray-50 dark:bg-zdark-bg text-gray-900 dark:text-gray-100 min-h-screen font-medium antialiased transition-colors duration-200">

    <div class="flex h-screen overflow-hidden">
        
        <aside class="w-64 bg-white dark:bg-zdark-card border-l border-gray-200 dark:border-zdark-border flex flex-col justify-between hidden md:flex z-40 transition-all">
            <div>
                <div class="h-16 flex items-center gap-2 px-6 border-b border-gray-100 dark:border-zdark-border">
                    <span class="text-2xl">💎</span>
                    <h1 class="text-lg font-bold text-gray-800 dark:text-white tracking-wide">مدیریت مشتریان <span class="text-zyellow">زمرد</span></h1>
                </div>

                <nav class="p-4 space-y-1.5">
                    <a href="?route=dashboard" class="flex items-center gap-3 px-4 py-3 text-sm text-gray-500 dark:text-gray-400 hover:text-zyellow dark:hover:text-zyellow hover:bg-gray-50 dark:hover:bg-gray-800/50 rounded-xl transition-all group">
                        <span class="text-lg group-hover:scale-110 transition-transform">📊</span>
                        <span>پیشخوان / داشبورد</span>
                    </a>
                    
                    <a href="?route=customers" class="flex items-center gap-3 px-4 py-3 text-sm bg-gray-50 dark:bg-gray-800/60 text-zyellow rounded-xl border border-gray-100 dark:border-zdark-border/40">
                        <span class="text-lg">👥</span>
                        <span>مدیریت مشتریان</span>
                    </a>

                    <a href="?route=realestate" class="flex items-center gap-3 px-4 py-3 text-sm text-gray-500 dark:text-gray-400 hover:text-zyellow dark:hover:text-zyellow hover:bg-gray-50 dark:hover:bg-gray-800/50 rounded-xl transition-all group">
                        <span class="text-lg group-hover:scale-110 transition-transform">🏠</span>
                        <span>املاک و قیمت‌گذاری</span>
                    </a>

                    <a href="?route=users" class="flex items-center gap-3 px-4 py-3 text-sm text-gray-500 dark:text-gray-400 hover:text-zyellow dark:hover:text-zyellow hover:bg-gray-50 dark:hover:bg-gray-800/50 rounded-xl transition-all group">
                        <span class="text-lg group-hover:scale-110 transition-transform">🛡️</span>
                        <span>مدیریت دسترسی‌ها</span>
                    </a>
                </nav>
            </div>

            <div class="p-4 border-t border-gray-100 dark:border-zdark-border/60">
                <div class="flex items-center justify-between p-2 bg-gray-50 dark:bg-gray-800/40 rounded-xl border border-gray-100 dark:border-zdark-border/40">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-full bg-zyellow/20 dark:bg-zyellow/10 border border-zyellow/30 flex items-center justify-center text-zyellow font-bold">مد</div>
                        <div class="flex flex-col">
                            <span class="text-xs font-bold text-gray-700 dark:text-gray-200">مدیر سیستم</span>
                            <span class="text-[10px] text-gray-400">سطح دسترسی کل</span>
                        </div>
                    </div>
                    <a href="?route=logout" class="text-gray-400 hover:text-red-500 transition-colors text-xs" title="خروج">🚪</a>
                </div>
            </div>
        </aside>

        <div class="flex-1 flex flex-col h-screen overflow-hidden">
            
            <header class="h-16 bg-white dark:bg-zdark-card border-b border-gray-200 dark:border-zdark-border flex items-center justify-between px-6 z-30">
                <div class="flex items-center gap-4">
                    <button class="md:hidden text-gray-500 dark:text-gray-400 text-xl">☰</button>
                    <h2 class="text-sm font-bold text-gray-700 dark:text-gray-200"><?php echo $pageTitle; ?></h2>
                </div>
                
                <div class="flex items-center gap-4">
                    <button id="z-theme-toggle" class="p-2 text-gray-500 dark:text-gray-400 hover:text-zyellow dark:hover:text-zyellow transition-colors text-sm bg-gray-50 dark:bg-gray-800/60 border border-gray-200 dark:border-zdark-border/60 rounded-xl w-9 h-9 flex items-center justify-center">
                        <span id="z-theme-icon">☀️</span>
                    </button>
                    
                    <div class="relative p-2 text-gray-400 hover:text-zyellow cursor-pointer text-sm bg-gray-50 dark:bg-gray-800/60 border border-gray-200 dark:border-zdark-border/60 rounded-xl">
                        🔔
                        <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full"></span>
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-6 bg-gray-50 dark:bg-zdark-bg">
                <div class="max-w-7xl mx-auto space-y-6">
                    <?php echo $content; ?>
                </div>
            </main>
            
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const themeToggle = document.getElementById('z-theme-toggle');
            const themeIcon = document.getElementById('z-theme-icon');

            // تابع کمکی برای آپدیت کردن آیکون دکمه بر اساس تم فعلی
            function updateToggleIcon() {
                if (document.documentElement.classList.contains('dark')) {
                    themeIcon.textContent = '🌙'; // آیکون ماه برای تم دارک
                } else {
                    themeIcon.textContent = '☀️'; // آیکون خورشید برای تم لایت
                }
            }

            // تنظیم اولیه آیکون در بدو ورود به صفحه
            updateToggleIcon();

            // مدیریت کلیک روی دکمه تغییر تم
            themeToggle.addEventListener('click', () => {
                if (document.documentElement.classList.contains('dark')) {
                    // تغییر به حالت لایت
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('zomorod_theme', 'lighht'); // ذخیره در حافظه مرورگر
                } else {
                    // تغییر به حالت دارک
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('zomorod_theme', 'dark'); // ذخیره در حافظه مرورگر
                }
                updateToggleIcon();
            });

            // شنونده هوشمند: اگر کاربر تم سیستم عاملش را تغییر داد و ذخیره دستی نداشت، همزمان تغییر کند
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', e => {
                if (!localStorage.getItem('zomorod_theme')) {
                    if (e.matches) {
                        document.documentElement.classList.add('dark');
                    } else {
                        document.documentElement.classList.remove('dark');
                    }
                    updateToggleIcon();
                }
            });
        });
    </script>
</body>
</html>