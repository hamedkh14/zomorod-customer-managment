<?php
// مسیر: zomorod-crm/views/components/addons.php
$type = $props['type'] ?? 'badge';
?>

<?php if ($type === 'badge'): 
    // برچسب‌های رنگی وضعیت
    $variant = $props['variant'] ?? 'info'; // success, warning, danger, info
    $text    = $props['text'] ?? '';
    $classes = "px-2.5 py-1 text-xs font-bold rounded-full";
    if($variant === 'success') $classes .= "bg-emerald-50 text-emerald-600";
    if($variant === 'warning') $classes .= "bg-amber-50 text-amber-600";
    if($variant === 'danger')  $classes .= "bg-red-50 text-red-600 ";
    if($variant === 'info')    $classes .= "bg-blue-50 text-blue-600";
?>
    <span class="<?php echo $classes; ?>"><?php echo $text; ?></span>

<?php elseif ($type === 'breadcrumb'): 
    // مسیر راهنمای بالای صفحات
    $links = $props['links'] ?? []; // ['عنوان' => 'لینک']
?>
    <nav class="flex items-center gap-2 text-xs font-medium text-gray-400">
        <a href="/zomorod-crm" class="hover:text-zyellow transition-colors">💎 خانه</a>
        <?php foreach ($links as $title => $url): ?>
            <span>/</span>
            <?php if($url): ?><a href="<?php echo $url; ?>" class="hover:text-zyellow transition-colors"><?php echo $title; ?></a><?php else: ?><span class="text-gray-600"><?php echo $title; ?></span><?php endif; ?>
        <?php endforeach; ?>
    </nav>

<?php elseif ($type === 'pagination'): 
    // صفحه‌بندی هوشمند جداول داده
?>
    <div class="flex items-center justify-between bg-white p-4 rounded-xl border border-gray-100 text-xs">
        <button class="px-3 py-1.5 border border-gray-200 rounded-lg disabled:opacity-50" disabled>قبلی</button>
        <div class="flex items-center gap-1">
            <span class="w-7 h-7 bg-zyellow text-gray-900 rounded-lg flex items-center justify-center font-bold">۱</span>
            <span class="w-7 h-7 hover:bg-gray-100 rounded-lg flex items-center justify-center cursor-pointer">۲</span>
        </div>
        <button class="px-3 py-1.5 border border-gray-200 rounded-lg hover:bg-gray-50">بعدی</button>
    </div>

<?php elseif ($type === 'toast'): 
    // لایه اعلان شناور (Toast Notification) هوشمند و پویا
?>
    <?php if (!defined('TOAST_CONTAINER_RENDERED')): ?>
        <div id="zomorod-toast-container" class="fixed bottom-5 left-5 z-50 flex flex-col gap-3 max-w-sm" style="direction: rtl;"></div>
        <?php define('TOAST_CONTAINER_RENDERED', true); ?>
    <?php endif; ?>

    <script>
    // 💎 ساخت تابع جهانی برای صدا زدن راحت توست در هر کجای پروژه
    if (typeof window.zomorodAlert === 'undefined') {
        window.zomorodAlert = function(message, type = 'success') {
            const container = document.getElementById('zomorod-toast-container');
            if (!container) return;

            // تعیین رنگ مرز کناری و آیکون بر اساس نوع وضعیت (دقیقاً منطبق بر کلاس‌های تلویند شما)
            const borderColorClass = type === 'success' ? 'border-emerald-500' : 'border-red-500';
            const icon = type === 'success' ? '✅' : '❌';

            // ۱. ساخت المان HTML جدید توست در حافظه مرورگر
            const toastItem = document.createElement('div');
            toastItem.className = `z-toast-item bg-white border-r-4 ${borderColorClass} shadow-2xl rounded-xl p-4 flex items-center gap-3 transition-all duration-300 transform translate-y-10 opacity-0`;
            
            toastItem.innerHTML = `
                <span class="text-lg">${icon}</span>
                <div class="text-xs font-semibold text-gray-800">${message}</div>
            `;

            // ۲. تزریق المان به کانتینر اصلی در صفحه
            container.appendChild(toastItem);

            // ۳. اجرای انیمیشن ورود (ظاهر شدن روان)
            setTimeout(() => {
                toastItem.classList.remove('translate-y-10', 'opacity-0');
                toastItem.classList.add('translate-y-0', 'opacity-100');
            }, 50);

            // ۴. محو شدن و حذف فیزیکی خودکار پس از 3.5 ثانیه
            setTimeout(() => {
                toastItem.classList.remove('translate-y-0', 'opacity-100');
                toastItem.classList.add('translate-y-10', 'opacity-0');
                
                // حذف کامل از کدهای صفحه پس از اتمام انیمیشن خروج
                setTimeout(() => { toastItem.remove(); }, 300);
            }, 3500);
        };
    }
    </script>
<?php endif; ?>