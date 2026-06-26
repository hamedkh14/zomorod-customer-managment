<?php
// مسیر: zomorod-crm/views/components/digit_group.php
$name   = $props['name'] ?? 'digit_data';
$length = $props['length'] ?? 5;
$value  = $props['value'] ?? '';

// تبدیل مقدار ورودی به آرایه‌ای از تک‌ارقام برای زمان ویرایش فرم
$digits = str_split(strval($value));
?>

<div class="z-digit-group flex flex-row justify-center gap-2" dir="ltr" data-length="<?php echo $length; ?>" data-name="<?php echo $name; ?>">
    <input type="hidden" name="<?php echo $name; ?>" class="z-final-digits" value="<?php echo $value; ?>">
    
    <?php for ($i = 0; $i < $length; $i++): 
        $currentDigit = $digits[$i] ?? '';
    ?>
        <input type="text" 
               maxlength="1" 
               inputmode="numeric" 
               value="<?php echo $currentDigit; ?>"
               class="z-digit-input w-12 h-12 text-center text-lg font-bold bg-white border border-gray-200 focus:border-zyellow focus:ring-2 focus:ring-zyellow-light/30 rounded-xl outline-none transition-all"
               autocomplete="off">
    <?php endfor; ?>
</div>

<script>
if (typeof zomorodDigitEngineInitialized === 'undefined') {
    window.zomorodDigitEngineInitialized = true;

    document.addEventListener('DOMContentLoaded', function() {
        initAllDigitGroups();
    });

    function initAllDigitGroups() {
        document.querySelectorAll('.z-digit-group').forEach(group => {
            // دریافت اینپوت‌ها به ترتیب استاندارد از چپ به راست
            const inputs = Array.from(group.querySelectorAll('.z-digit-input'));
            const finalInput = group.querySelector('.z-final-digits');

            inputs.forEach((input, index) => {
                
                // الف) وارد کردن کاراکتر: پرش به باکس سمت راست (بعدی)
                input.addEventListener('input', function() {
                    this.value = this.value.replace(/[^0-9]/g, '');
                    
                    if (this.value.length >= 1) {
                        if (index < inputs.length - 1) {
                            inputs[index + 1].focus();
                        }
                    }
                    updateFinalValue(inputs, finalInput);
                });

                // ب) فشردن دکمه پاک کردن (Backspace): حرکت به باکس سمت چپ (قبلی)
                input.addEventListener('keydown', function(e) {
                    if (e.key === 'Backspace') {
                        if (this.value === '') {
                            if (index > 0) {
                                inputs[index - 1].focus();
                                inputs[index - 1].value = '';
                            }
                        } else {
                            this.value = '';
                        }
                        e.preventDefault();
                        updateFinalValue(inputs, finalInput);
                    }
                });

                // ج) مدیریت فوکوس هوشمند: اجبار کاربر به پر کردن از چپ به راست بدون جا انداختن باکس‌ها
                input.addEventListener('focus', function() {
                    for (let i = 0; i < index; i++) {
                        if (inputs[i].value === '') {
                            inputs[i].focus();
                            break;
                        }
                    }
                });

                // د) مدیریت کپی-پیست (Paste) کاملاً هماهنگ با جهت چپ به راست
                input.addEventListener('paste', function(e) {
                    e.preventDefault();
                    const pastedData = (e.clipboardData || window.clipboardData).getData('text').trim().replace(/[^0-9]/g, '');
                    if (!pastedData) return;

                    const chars = pastedData.split('');
                    
                    let startIdx = 0;
                    for (let i = 0; i < inputs.length; i++) {
                        if (inputs[i].value === '') {
                            startIdx = i;
                            break;
                        }
                    }
                    
                    if(startIdx === inputs.length - 1 && inputs[startIdx].value !== '') startIdx = 0;

                    let charPos = 0;
                    for (let i = startIdx; i < inputs.length; i++) {
                        if (chars[charPos]) {
                            inputs[i].value = chars[charPos];
                            charPos++;
                        }
                    }

                    const nextFocus = Math.min(startIdx + charPos, inputs.length - 1);
                    inputs[nextFocus].focus();
                    
                    updateFinalValue(inputs, finalInput);
                });
            });
        });
    }

    function updateFinalValue(inputs, finalInput) {
        let fullNameValue = '';
        inputs.forEach(inp => { fullNameValue += inp.value; });
        finalInput.value = fullNameValue;
    }
}
</script>