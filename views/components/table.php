<?php
// مسیر: zomorod-crm/views/components/table.php
$tableId = $props['id'] ?? 'ztable_' . uniqid();
$headers = $props['headers'] ?? [];
$rows    = $props['rows'] ?? [];
?>

<div class="w-full space-y-3" id="<?php echo $tableId; ?>">
    <div class="flex flex-wrap items-center gap-3 bg-gray-100 p-3 rounded-xl text-xs">
        <span class="font-bold text-gray-500">⚙️ نمایش ستون‌ها:</span>
        <?php foreach ($headers as $key => $title): ?>
            <label class="flex items-center gap-1.5 cursor-pointer select-none">
                <input type="checkbox" checked data-column="<?php echo $key; ?>" class="z-col-toggle rounded text-zyellow bg-gray-100 border-gray-300 focus:ring-zyellow accent-zyellow">
                <span class="text-gray-700"><?php echo $title; ?></span>
            </label>
        <?php endforeach; ?>
    </div>

    <div class="w-full bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
        <table class="w-full text-right text-sm border-collapse block md:table">
            
            <thead class="hidden md:table-header-group">
                <tr class="bg-gray-50/80 text-gray-600 text-xs font-bold border-b border-gray-200">
                    <?php foreach ($headers as $key => $title): ?>
                        <th class="p-4" data-col-head="<?php echo $key; ?>"><?php echo $title; ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            
            <tbody class="divide-y divide-gray-100 block md:table-row-group p-3 md:p-0 space-y-4 md:space-y-0">
                <?php foreach ($rows as $row): ?>
                    <tr class="hover:bg-gray-50/50 transition-all block md:table-row p-4 md:p-0 border border-gray-100 md:border-none bg-white rounded-2xl shadow-sm md:shadow-none">
                        <?php foreach ($headers as $key => $title): 
                            $cellValue = $row[$key] ?? '';
                        ?>
                            <td class="p-2 md:p-4 block md:table-cell flex items-center justify-between md:justify-start before:content-[attr(data-label)] md:before:content-none before:text-xs before:font-bold before:text-gray-400 before:ml-4" data-col-cell="<?php echo $key; ?>" data-label="<?php echo $title; ?>:">
                                <span class="text-gray-900"><?php echo $cellValue; ?></span>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>

        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tableContainer = document.getElementById('<?php echo $tableId; ?>');
    if (!tableContainer) return;

    tableContainer.querySelectorAll('.z-col-toggle').forEach(chk => {
        chk.addEventListener('change', function() {
            const colKey = this.getAttribute('data-column');
            const isChecked = this.checked;
            const isMobile = window.innerWidth < 768; // تشخیص وضعیت مرورگر کاربر

            // ۱. مدیریت هدر دسکتاپ
            const head = tableContainer.querySelector(`[data-col-head="${colKey}"]`);
            if (head) {
                head.style.display = isChecked ? '' : 'none';
            }

            // ۲. مدیریت تمام خانه‌های ستون در دسکتاپ و موبایل به صورت مستقیم و بدون تداخل کلس‌ها
            tableContainer.querySelectorAll(`[data-col-cell="${colKey}"]`).forEach(td => {
                if (!isChecked) {
                    // پنهان‌سازی مطلق با جاوااسکریپت که بر تمامی کلس‌های CSS اولویت دارد
                    td.style.setProperty('display', 'none', 'important');
                } else {
                    // بازگرداندن به حالت نمایش پیش‌فرض بر اساس سایز صفحه صفحه
                    if (window.innerWidth >= 768) {
                        td.style.display = 'table-cell'; // استایل استاندارد دسکتاپ
                    } else {
                        td.style.display = 'flex'; // استایل کارتی موبایل شما
                    }
                }
            });
        });
    });

    // اضافه کردن یک شنونده تغییر سایز برای اینکه اگر کاربر مرورگر دسکتاپ را کوچک و بزرگ کرد دیزاین خراب نشود
    window.addEventListener('resize', () => {
        tableContainer.querySelectorAll('.z-col-toggle').forEach(chk => {
            const colKey = chk.getAttribute('data-column');
            if (chk.checked) {
                tableContainer.querySelectorAll(`[data-col-cell="${colKey}"]`).forEach(td => {
                    if (window.innerWidth >= 768) {
                        td.style.display = 'table-cell';
                    } else {
                        td.style.display = 'flex';
                    }
                });
            }
        });
    });
});
</script>