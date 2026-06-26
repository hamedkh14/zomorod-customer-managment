<?php
// مسیر: zomorod-crm/views/components/modal.php
// Props: $id (شناسه منحصربه‌فرد برای باز کردن)، $title, $size ('md', 'lg', 'xl'), $content

$id      = $props['id'] ?? 'zmodal';
$title   = $props['title'] ?? 'عنوان پنجره';
$size    = $props['size'] ?? 'md';
$content = $props['content'] ?? '';

$sizeClass = "max-w-md";
if ($size === 'lg') $sizeClass = "max-w-2xl";
if ($size === 'xl') $sizeClass = "max-w-5xl";
?>

<div id="<?php echo $id; ?>" class="z-zomorod-modal hidden fixed inset-0 z-50 overflow-y-auto bg-gray-900/60 backdrop-blur-sm items-center justify-center p-4 transition-all duration-300">
    
    <div class="bg-white w-full <?php echo $sizeClass; ?> rounded-2xl border border-gray-100 shadow-2xl flex flex-col transform transition-transform scale-95 duration-300">
        
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-base font-bold text-gray-900"><?php echo $title; ?></h3>
            <button onclick="closeZomorodModal('<?php echo $id; ?>')" class="text-gray-400 hover:text-gray-600 text-xl font-bold transition-colors outline-none">×</button>
        </div>

        <div class="p-6 overflow-y-auto max-h-[75vh]">
            <?php echo $content; ?>
        </div>

    </div>
</div>

<script>
// توابع جهانی مدیریت لایو مودال‌ها بدون تکرار کد
function openZomorodModal(modalId) {
    const m = document.getElementById(modalId);
    if(m) {
        m.classList.remove('hidden');
        m.classList.add('flex');
        setTimeout(() => { m.querySelector('.transform').classList.remove('scale-95'); m.querySelector('.transform').classList.add('scale-100'); }, 10);
    }
}

function closeZomorodModal(modalId) {
    const m = document.getElementById(modalId);
    if(m) {
        m.querySelector('.transform').classList.remove('scale-100');
        m.querySelector('.transform').classList.add('scale-95');
        setTimeout(() => { m.classList.remove('flex'); m.classList.add('hidden'); }, 150);
    }
}

// بستن مودال در صورت کلیک روی فضای تاریک بک‌دراپ
document.querySelectorAll('.z-zomorod-modal').forEach(m => {
    m.addEventListener('click', function(e) {
        if(e.target === m) closeZomorodModal(m.id);
    });
});
</script>