<?php
// مسیر: zomorod-crm/views/components/select.php
$label       = $props['label'] ?? null;
$name        = $props['name'] ?? 'select_name';
$options     = $props['options'] ?? [];
$selected    = $props['selected'] ?? [];
$multiple    = $props['multiple'] ?? false;
$alwaysOpen  = $props['always_open'] ?? false;
$uid         = 'zsel_' . uniqid();

// 🌟 اصلاح منطق کلس‌ها برای پایداری کامل بوردرها و لبه‌های گرد در هر دو وضعیت
if ($alwaysOpen) {
    // حالت همیشه باز: هدر مرز پایینی دارد تا بخش عنوان را از گزینه‌ها جدا کند
    $triggerRadiusClass = "rounded-t-xl border-b border-gray-200";
    $boxPositionClass   = "relative shadow-none rounded-b-xl border border-t-0 border-gray-200";
} else {
    // حالت منوی کشویی عادی (بسته): در زمان بسته بودن کاملاً چهارطرف گرد (rounded-xl) است
    $triggerRadiusClass = "rounded-xl";
    $boxPositionClass   = "absolute hidden shadow-2xl z-50 mt-1.5 rounded-xl border border-gray-200";
}
?>

<div class="w-full z-zomorod-select" id="<?php echo $uid; ?>" data-multiple="<?php echo $multiple ? 'true' : 'false'; ?>" data-always-open="<?php echo $alwaysOpen ? 'true' : 'false'; ?>">
    <?php if ($label): ?>
        <label class="block text-xs font-semibold text-gray-600 mb-2"><?php echo $label; ?></label>
    <?php endif; ?>

    <div class="relative">
        <div class="z-select-trigger w-full min-h-[44px] px-4 py-2 bg-white border border-gray-200 flex items-center justify-between cursor-pointer gap-2 select-none focus:ring-2 focus:ring-zyellow-light/30 transition-all <?php echo $triggerRadiusClass; ?>">
            <div class="z-selected-tags flex flex-wrap gap-1.5 text-sm text-gray-500">
                انتخاب کنید...
            </div>
            <span class="z-arrow text-gray-400 transition-transform duration-200 text-xs <?php echo $alwaysOpen ? 'rotate-180' : ''; ?>">▼</span>
        </div>

        <div class="z-options-box w-full bg-white overflow-hidden transition-all <?php echo $boxPositionClass; ?>">
            
            <?php if (count($options) > 10): ?>
                <div class="p-2 border-b border-gray-100">
                    <input type="text" placeholder="جستجو در گزینه‌ها..." class="z-search-input w-full px-3 py-1.5 text-xs bg-gray-50 border border-gray-200 rounded-lg outline-none focus:border-zyellow">
                </div>
            <?php endif; ?>

            <div class="max-h-60 overflow-y-auto divide-y divide-gray-100">
                <?php foreach ($options as $val => $txt): 
                    $isCheck = in_array($val, $selected) ? 'checked' : '';
                ?>
                    <label class="z-option-item flex items-center justify-between md:justify-start gap-3 px-4 py-3 text-sm text-gray-700 hover:bg-gray-50 cursor-pointer select-none transition-colors">
                        <div class="flex items-center gap-3">
                            <input type="checkbox" name="<?php echo $name; ?>[]" value="<?php echo $val; ?>" <?php echo $isCheck; ?> class="z-checkbox w-4 h-4 rounded text-zyellow bg-gray-100 border-gray-300 focus:ring-zyellow focus:ring-2 accent-zyellow">
                            <span class="z-text"><?php echo $txt; ?></span>
                        </div>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<script>
if (typeof zomorodSelectEngineInitialized === 'undefined') {
    window.zomorodSelectEngineInitialized = true;

    document.addEventListener('DOMContentLoaded', function() {
        initAllZomorodSelects();
    });

    function initAllZomorodSelects() {
        document.querySelectorAll('.z-zomorod-select').forEach(el => {
            const trigger = el.querySelector('.z-select-trigger');
            const box = el.querySelector('.z-options-box');
            const arrow = el.querySelector('.z-arrow');
            const searchInput = el.querySelector('.z-search-input');
            const isMultiple = el.getAttribute('data-multiple') === 'true';
            const isAlwaysOpen = el.getAttribute('data-always-open') === 'true';

            updateSelectValues(el);

            trigger.addEventListener('click', () => {
                if (isAlwaysOpen) {
                    const isHidden = box.classList.contains('hidden');
                    if (isHidden) {
                        box.classList.remove('hidden');
                        trigger.classList.add('rounded-t-xl', 'border-b');
                        trigger.classList.remove('rounded-xl');
                        box.classList.add('border-t-0');
                        arrow.style.transform = 'rotate(180deg)';
                    } else {
                        box.classList.add('hidden');
                        trigger.classList.add('rounded-xl');
                        trigger.classList.remove('rounded-t-xl', 'border-b');
                        box.classList.remove('border-t-0');
                        arrow.style.transform = 'rotate(0deg)';
                    }
                    return;
                }
                
                const isOpen = !box.classList.contains('hidden');
                closeAllSelects(el);
                
                if (!isOpen) {
                    box.classList.remove('hidden');
                    box.classList.add('border', 'border-gray-200', 'shadow-2xl');
                    // 🌟 ایجاد خط جداکننده و مدیریت لبه‌ها در حالت دراپ‌دان بازشوی معمولی
                    trigger.classList.add('rounded-t-xl', 'border-b');
                    trigger.classList.remove('rounded-xl');
                    arrow.style.transform = 'rotate(180deg)';
                } else {
                    box.classList.add('hidden');
                    box.classList.remove('border', 'shadow-2xl');
                    trigger.classList.add('rounded-xl');
                    trigger.classList.remove('rounded-t-xl', 'border-b');
                    arrow.style.transform = 'rotate(0deg)';
                }
            });

            el.querySelectorAll('.z-option-item').forEach(item => {
                const chk = item.querySelector('.z-checkbox');
                item.addEventListener('click', function(e) {
                    e.preventDefault();
                    if (!isMultiple) {
                        el.querySelectorAll('.z-checkbox').forEach(c => { if(c !== chk) c.checked = false; });
                        chk.checked = !chk.checked;
                        if (!isAlwaysOpen) { 
                            box.classList.add('hidden'); 
                            box.classList.remove('border','shadow-2xl'); 
                            trigger.classList.add('rounded-xl');
                            trigger.classList.remove('rounded-t-xl', 'border-b');
                            arrow.style.transform = 'rotate(0deg)'; 
                        }
                    } else {
                        chk.checked = !chk.checked;
                    }
                    updateSelectValues(el);
                });

                chk.addEventListener('click', function(e) {
                    e.stopPropagation();
                    if (!isMultiple) { el.querySelectorAll('.z-checkbox').forEach(c => { if(c !== chk) c.checked = false; }); }
                    updateSelectValues(el);
                    if (!isMultiple && !isAlwaysOpen) { 
                        box.classList.add('hidden'); 
                        box.classList.remove('border','shadow-2xl'); 
                        trigger.classList.add('rounded-xl');
                        trigger.classList.remove('rounded-t-xl', 'border-b');
                        arrow.style.transform = 'rotate(0deg)'; 
                    }
                });
            });

            if (searchInput) {
                searchInput.addEventListener('click', (e) => e.stopPropagation());
                searchInput.addEventListener('input', (e) => {
                    const term = e.target.value.toLowerCase().trim();
                    el.querySelectorAll('.z-option-item').forEach(item => {
                        const txt = item.querySelector('.z-text').textContent.toLowerCase();
                        item.style.display = txt.includes(term) ? 'flex' : 'none';
                    });
                });
            }
        });

        document.addEventListener('click', (e) => {
            if (!e.target.closest('.z-zomorod-select')) { closeAllSelects(); }
        });
    }

    function closeAllSelects(exceptEl = null) {
        document.querySelectorAll('.z-zomorod-select').forEach(el => {
            if (el === exceptEl) return;
            if (el.getAttribute('data-always-open') === 'true') return;
            const box = el.querySelector('.z-options-box');
            const trigger = el.querySelector('.z-select-trigger');
            box.classList.add('hidden');
            box.classList.remove('border', 'shadow-2xl');
            // 🌟 بازگرداندن لبه‌های گرد کامل به تریگر در هنگام بسته شدن سراسری
            trigger.classList.add('rounded-xl');
            trigger.classList.remove('rounded-t-xl', 'border-b');
            el.querySelector('.z-arrow').style.transform = 'rotate(0deg)';
        });
    }

    function updateSelectValues(el) {
        const tagsBox = el.querySelector('.z-selected-tags');
        const checkedBoxes = el.querySelectorAll('.z-checkbox:checked');
        
        if (checkedBoxes.length === 0) {
            tagsBox.innerHTML = 'انتخاب کنید...';
            return;
        }

        tagsBox.innerHTML = '';
        checkedBoxes.forEach(chk => {
            const labelText = chk.closest('.z-option-item').querySelector('.z-text').textContent;
            const tag = document.createElement('span');
            tag.className = 'inline-flex items-center gap-1 px-2 py-0.5 bg-zyellow/20 text-xs font-medium text-gray-800 rounded-lg border border-zyellow/30';
            tag.innerHTML = `${labelText} <span class="text-red-500 font-bold cursor-pointer hover:text-red-700 mx-1 z-remove-tag">×</span>`;
            
            tag.querySelector('.z-remove-tag').addEventListener('click', (e) => {
                e.stopPropagation();
                chk.checked = false;
                updateSelectValues(el);
            });
            tagsBox.appendChild(tag);
        });
    }
}
</script>