<?php
// مسیر: zomorod-crm/views/layouts/components.php
// این فایل به عنوان مرجع کامپوننت‌های رابط کاربری سامانه زمرد است.
?>

<div class="space-y-12">

    <section class="border-b border-gray-200 dark:border-gray-700 pb-6">
        <h3 class="text-sm font-bold text-gray-400 mb-4">۱. ساختار تیترها (Typography)</h3>
        <div class="space-y-2">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">تیتر بزرگ صفحه اصلی (text-3xl)</h1>
            <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">تیتر بخش‌ها و کارت‌ها (text-xl)</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400">متن بدنه و توضیحات عمومی سیستم (text-sm)</p>
            <p class="text-xs en-text text-gray-400" dir="ltr">English text standard display using Poppins Font (1234567890)</p>
        </div>
    </section>

    <section class="border-b border-gray-200 dark:border-gray-700 pb-6">
        <h3 class="text-sm font-bold text-gray-400 mb-4">۲. دکمه‌های واکنش‌گرا (Buttons)</h3>
        <div class="flex flex-wrap gap-4">
            <button class="px-5 py-2.5 text-sm font-medium bg-zyellow hover:bg-zyellow-dark text-gray-900 rounded-xl shadow-sm focus:ring-4 focus:ring-zyellow-light/50 transition-all">
                دکمه اصلی سیستم
            </button>
            <button class="px-5 py-2.5 text-sm font-medium bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl transition-all">
                دکمه ثانویه
            </button>
            <button disabled class="px-5 py-2.5 text-sm font-medium bg-gray-100 dark:bg-gray-800 text-gray-400 dark:text-gray-600 rounded-xl cursor-not-allowed">
                غیرقابل کلیک
            </button>
        </div>
    </section>

    <section class="border-b border-gray-200 dark:border-gray-700 pb-6">
        <h3 class="text-sm font-bold text-gray-400 mb-4">۳. فیلدهای فرم (Form Inputs)</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-2">نام و نام خانوادگی مشتری</label>
                <input type="text" placeholder="مثلاً: فاطمه محمدی" class="w-full px-4 py-2.5 text-sm bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl focus:border-zyellow focus:ring-2 focus:ring-zyellow-light/30 outline-none transition-all">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-2">دسته بندی</label>
                <select class="w-full px-4 py-2.5 text-sm bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl focus:border-zyellow focus:ring-2 focus:ring-zyellow-light/30 outline-none transition-all">
                    <option>مشتری عادی</option>
                    <option>VIP لوکس</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-red-500 mb-2">شماره موبایل اشتباه است</label>
                <input type="text" value="0912000" class="w-full px-4 py-2.5 text-sm bg-white dark:bg-gray-800 border border-red-500 rounded-xl outline-none focus:ring-2 focus:ring-red-200">
            </div>
        </div>
    </section>

    <section class="border-b border-gray-200 dark:border-gray-700 pb-6">
        <h3 class="text-sm font-bold text-gray-400 mb-4">۴. جدول هوشمند لیوت (Data Table)</h3>
        <div class="overflow-x-auto w-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl shadow-sm">
            <table class="w-full text-right text-sm border-collapse">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-700/50 text-gray-600 dark:text-gray-400 text-xs font-bold border-b border-gray-200 dark:border-gray-700">
                        <th class="p-4">شناسه</th>
                        <th class="p-4">نام کاربر</th>
                        <th class="p-4">نقش دسترسی</th>
                        <th class="p-4">وضعیت</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    <tr class="hover:bg-gray-50/80 dark:hover:bg-gray-700/30 transition-all">
                        <td class="p-4 font-mono text-xs">1</td>
                        <td class="p-4 font-medium text-gray-900 dark:text-white">فاطمه محمدی نسب</td>
                        <td class="p-4 text-gray-500 dark:text-gray-400">مدیر ارشد</td>
                        <td class="p-4"><span class="px-2.5 py-1 text-xs font-semibold bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 rounded-full">فعال</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <section class="pb-6">
        <h3 class="text-sm font-bold text-gray-400 mb-4">۵. پاپ‌آپ و مودال‌های هشدار (Modals)</h3>
        <div class="inline-block w-full max-w-md bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700 rounded-2xl shadow-xl p-6 text-center">
            <div class="w-12 h-12 bg-amber-50 dark:bg-amber-900/20 text-amber-500 rounded-full flex items-center justify-center mx-auto mb-4 text-xl">⚠️</div>
            <h4 class="text-lg font-bold text-gray-900 dark:text-white mb-2">آیا از حذف مطمئن هستید؟</h4>
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">این عملیات غیرقابل بازگشت است و داده مشتری کاملاً پاک می‌شود.</p>
            <div class="flex justify-center gap-3">
                <button class="px-4 py-2 text-xs font-medium bg-red-500 hover:bg-red-600 text-white rounded-xl transition-colors">بله، حذف کن</button>
                <button class="px-4 py-2 text-xs font-medium bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-xl transition-colors">انصراف</button>
            </div>
        </div>
    </section>

</div>