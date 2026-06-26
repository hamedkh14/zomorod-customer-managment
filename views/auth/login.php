<?php // مسیر: zomorod-crm/views/auth/login.php ?>

<style>
.timer-circle-anim {
    stroke-dasharray: 283;
    stroke-dashoffset: 0;
    transition: stroke-dashoffset 1s linear, stroke 0.5s ease;
}
.fluid-step-transition {
    transition: opacity 350ms cubic-bezier(0.4, 0, 0.2, 1), transform 350ms cubic-bezier(0.4, 0, 0.2, 1);
}
</style>

<div class="w-full h-full flex items-center justify-center min-h-[550px] px-4">
    
    <div id="auth-card" class="relative w-full max-w-md bg-white dark:bg-zgold-darkCard rounded-3xl p-8 shadow-2xl border border-gray-100/50 dark:border-gray-800/30 transition-all duration-500 overflow-hidden">
        
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">
                <?php echo __('welcome_to_system'); ?>
            </h1>
            <p id="auth-subtitle" class="text-sm text-gray-500 dark:text-gray-400 transition-all duration-300">
                <?php echo __('enter_mobile_to_continue'); ?>
            </p>
        </div>

        <form id="auth-form" method="POST" action="/auth/process" onsubmit="event.preventDefault();" class="space-y-6">
            
            <div id="step-mobile" class="fluid-step-transition space-y-4 opacity-100 transform translate-x-0">
                <?php component('input', [
                    'mode' => 'phone',
                    'name' => 'mobile',
                    'label' => __('mobile_number') . ' *',
                    'placeholder' => '09123456789'
                ]); ?>
                
                <div class="pt-2">
                    <button type="button" id="btn-send-mobile" onclick="submitMobileStep(this)" class="w-full bg-amber-500 hover:bg-amber-600 text-white font-bold py-3 px-4 rounded-xl transition-all duration-300 transform active:scale-[0.98]">
                        <?php echo __('send_verification_code'); ?> ➔
                    </button>
                </div>
            </div>

            <div id="step-otp" class="fluid-step-transition hidden space-y-6 opacity-0 transform translate-x-10">
                
                <div class="flex flex-col items-center justify-center space-y-2 select-none relative">
                    <div class="w-6 h-2 bg-gray-400 dark:bg-gray-600 rounded-t-md mb-[-6px] shadow-sm"></div>
                    <div class="w-4 h-1.5 bg-gray-300 dark:bg-gray-500 mb-[-4px]"></div>
                    
                    <div class="relative w-28 h-28 flex items-center justify-center bg-gray-50 dark:bg-gray-800 rounded-full border-4 border-gray-200 dark:border-gray-700 shadow-inner">
                        <svg class="absolute inset-0 w-full h-full transform -rotate-90" viewBox="0 0 100 100">
                            <circle cx="50" cy="50" r="45" stroke="transparent" stroke-width="4" fill="transparent" />
                            <circle id="timer-progress-bar" cx="50" cy="50" r="45" stroke="#f59e0b" stroke-width="4" fill="transparent" class="timer-circle-anim" stroke-linecap="round"/>
                        </svg>
                        <span id="otp-timer" class="text-xl font-black font-mono text-gray-800 dark:text-amber-400 z-10 transition-all duration-300">02:00</span>
                    </div>
                </div>

                <div class="w-full space-y-3">
                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 text-center">
                        <?php echo __('enter_otp_code'); ?> *
                    </label>
                    
                    <?php component('digit_group', [
                        'name' => 'otp_code',
                        'length' => 5
                    ]); ?>
                </div>
                
                <div class="flex items-center justify-center px-1 text-xs select-none">
                    <button type="button" onclick="goToStep(1)" class="flex items-center gap-1.5 text-gray-500 hover:text-amber-500 dark:text-gray-400 dark:hover:text-amber-400 font-medium bg-gray-100 dark:bg-gray-800 hover:bg-amber-500/10 dark:hover:bg-amber-500/10 px-3 py-1.5 rounded-xl transition-all duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125" />
                        </svg>
                        <?php echo __('edit_mobile_number'); ?>
                    </button>
                </div>

                <button type="button" id="btn-verify-otp" onclick="submitVerifyStep(this)" class="w-full bg-amber-500 hover:bg-amber-600 text-white font-bold py-3 px-4 rounded-xl transition-all duration-300 transform active:scale-[0.98]">
                    <?php echo __('verify_and_continue'); ?>
                </button>
            </div>

            <div id="step-register" class="fluid-step-transition hidden space-y-4 opacity-0 transform translate-x-10">
                <?php component('input', ['mode' => 'text', 'name' => 'first_name', 'label' => __('first_name') . ' *']); ?>
                <?php component('input', ['mode' => 'text', 'name' => 'last_name', 'label' => __('last_name') . ' *']); ?>
                <?php component('input', ['mode' => 'text', 'name' => 'business_name', 'label' => __('business_name') . ' *']); ?>

                <div class="pt-2">
                    <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-600 text-white font-bold py-3 px-4 rounded-xl transition-all duration-300">
                        🚀 <?php echo __('complete_registration_and_login'); ?>
                    </button>
                </div>
            </div>

        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const mobileInput = document.getElementsByName('mobile')[0];
    if (mobileInput) {
        mobileInput.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    }

    // ⚡ بررسی و شلیک خودکار اطلاعات پس از پر شدن رقم پنجم OTP
    document.addEventListener('input', function(e) {
        if (e.target.classList.contains('z-digit-input')) {
            setTimeout(() => {
                const digitInputs = Array.from(document.querySelectorAll('.z-digit-input'));
                const fullCode = digitInputs.map(inp => inp.value.trim()).join('');
                
                // بررسی اینکه تمام هر ۵ فیلد با ارقام پر شده باشند
                if (fullCode.length === 5 && !digitInputs.some(inp => inp.value === '')) {
                    const verifyBtn = document.getElementById('btn-verify-otp');
                    submitVerifyStep(verifyBtn);
                }
            }, 50);
        }
    });
});

function submitMobileStep(btn) {
    const inputMobile = document.querySelector('input[name="mobile"]');
    if (!inputMobile || !inputMobile.value.trim()) {
        if (typeof window.zomorodAlert === 'function') window.zomorodAlert('لطفاً شماره موبایل خود را وارد کنید.', 'error');
        return;
    }

    let mobileNumber = inputMobile.value.trim();
    mobileNumber = mobileNumber.replace(/[٠-٩]/g, d => d.charCodeAt(0) - 1632).replace(/[۰-۹]/g, d => d.charCodeAt(0) - 1776);

    if (!/^09[0-9]{9}$/.test(mobileNumber)) {
        if (typeof window.zomorodAlert === 'function') window.zomorodAlert('فرمت شماره موبایل نامعتبر است. نمونه صحیح: 09123456789', 'error');
        return;
    }

    // فراخوانی لودینگ بومی فریم‌ورک شما بر روی دکمه کلیک شده
    if (typeof window.zomorodStartLoading === 'function') window.zomorodStartLoading(btn);

    const formData = new FormData();
    formData.append('mobile', mobileNumber);

    zomorodFetch('/api/auth/sendOtp', formData, {
        successMessage: 'کد تایید ۵ رقمی با موفقیت ارسال شد.',
        onSuccess: function(data) {
            if (typeof window.zomorodStopLoading === 'function') window.zomorodStopLoading(btn);
            window.zomorodUserContext = data; 
            goToStep(2);
        },
        onError: function(err) {
            if (typeof window.zomorodStopLoading === 'function') window.zomorodStopLoading(btn);
        }
    });
}

function submitVerifyStep(btn) {
    const digitInputs = Array.from(document.querySelectorAll('.z-digit-input'));
    let otpCode = '';
    
    if (digitInputs.length > 0) {
        otpCode = digitInputs.map(inp => inp.value.trim()).join('');
    } else {
        const fallbackOtp = document.querySelector('input[name="otp_code"]');
        otpCode = fallbackOtp ? fallbackOtp.value.trim() : '';
    }
    
    const inputMobile = document.querySelector('input[name="mobile"]');
    
    if (!otpCode || otpCode.length < 5) {
        if (typeof window.zomorodAlert === 'function') window.zomorodAlert('لطفاً کد تایید ۵ رقمی را کامل وارد کنید.', 'error');
        return;
    }

    if (typeof window.zomorodStartLoading === 'function') window.zomorodStartLoading(btn);

    const formData = new FormData();
    formData.append('mobile', inputMobile.value.trim());
    formData.append('otp_code', otpCode);

    zomorodFetch('/api/auth/verifyOtp', formData, {
        onSuccess: function(response) {
            if (typeof window.zomorodStopLoading === 'function') window.zomorodStopLoading(btn);
            
            // 🌟 اگر سرور سیگنال تکمیل اطلاعات فرستاد، برو به گام سوم
            if (response.action === 'complete_registration') {
                goToStep(3);
            } else if (response.redirect_to) {
                if (typeof window.zomorodAlert === 'function') window.zomorodAlert('خوش آمدید! ورود با موفقیت انجام شد.', 'success');
                window.location.href = response.redirect_to;
            } else {
                window.location.href = '/dashboard';
            }
        },
        onError: function(err) {
            if (typeof window.zomorodStopLoading === 'function') window.zomorodStopLoading(btn);
        }
    });
}

// مدیریت ارسال فرم نهایی ثبت‌نام (گام سوم)
document.getElementById('auth-form').addEventListener('submit', function(e) {
    // اگر فرم در گام سوم نبود، هندل نشود (چون گام‌های قبلی با دکمه‌های مجزا کار می‌کنند)
    const registerDiv = document.getElementById('step-register');
    if (registerDiv.classList.contains('hidden')) {
        return;
    }
    
    const submitBtn = this.querySelector('button[type="submit"]');
    if (typeof window.zomorodStartLoading === 'function') window.zomorodStartLoading(submitBtn);

    const formData = new FormData(this);
    // شماره موبایل را هم مطمئن می‌شویم ارسال می‌شود
    const inputMobile = document.querySelector('input[name="mobile"]');
    if (inputMobile) formData.append('mobile', inputMobile.value.trim());

    // ارسال به روت تکمیل ثبت‌نام در کنترلر شما
    zomorodFetch('/api/auth/register', formData, {
        successMessage: 'ثبت‌نام شما با موفقیت تکمیل شد.',
        onSuccess: function(response) {
            if (typeof window.zomorodStopLoading === 'function') window.zomorodStopLoading(submitBtn);
            window.location.href = response.redirect_to || '/dashboard';
        },
        onError: function(err) {
            if (typeof window.zomorodStopLoading === 'function') window.zomorodStopLoading(submitBtn);
        }
    });
});

// 🎬 انیمیشن فلوید سینمایی جابجایی گام‌ها (Fade + Smooth Translate)
function goToStep(step) {
    const mobileDiv = document.getElementById('step-mobile');
    const otpDiv = document.getElementById('step-otp');
    const registerDiv = document.getElementById('step-register');
    const subtitle = document.getElementById('auth-subtitle');

    const allSteps = [mobileDiv, otpDiv, registerDiv];
    
    allSteps.forEach(div => {
        if (!div.classList.contains('hidden')) {
            div.classList.add('opacity-0', 'translate-x-10');
            setTimeout(() => div.classList.add('hidden'), 350);
        }
    });

    setTimeout(() => {
        if (step === 1) {
            mobileDiv.classList.remove('hidden');
            setTimeout(() => mobileDiv.classList.remove('opacity-0', 'translate-x-10'), 50);
            subtitle.innerText = "<?php echo __('enter_mobile_to_continue'); ?>";
        } else if (step === 2) {
            otpDiv.classList.remove('hidden');
            setTimeout(() => otpDiv.classList.remove('opacity-0', 'translate-x-10'), 50);
            const userMobile = document.getElementsByName('mobile')[0].value || '';
            subtitle.innerText = "<?php echo __('otp_code_sent_to'); ?> " + userMobile;
            startOtpTimer();
            setTimeout(() => {
                const firstInp = document.querySelector('.z-digit-input');
                if (firstInp) firstInp.focus();
            }, 250);
        } else if (step === 3) {
            registerDiv.classList.remove('hidden');
            setTimeout(() => registerDiv.classList.remove('opacity-0', 'translate-x-10'), 50);
            subtitle.innerText = "<?php echo __('complete_your_information_to_register'); ?>";
        }
    }, 350);
}

let timerInterval;
function startOtpTimer() {
    clearInterval(timerInterval);
    let duration = 120; 
    const totalCircumference = 283; 
    
    const timerDisplay = document.getElementById('otp-timer');
    const progressBar = document.getElementById('timer-progress-bar');
    
    if (progressBar) {
        progressBar.style.stroke = "#f59e0b";
        progressBar.style.strokeDashoffset = 0;
    }
    
    timerInterval = setInterval(() => {
        let minutes = Math.floor(duration / 60);
        let seconds = duration % 60;
        
        minutes = minutes < 10 ? "0" + minutes : minutes;
        seconds = seconds < 10 ? "0" + seconds : seconds;
        
        timerDisplay.textContent = minutes + ":" + seconds;
        
        if (progressBar) {
            const offset = totalCircumference - (duration / 120) * totalCircumference;
            progressBar.style.strokeDashoffset = offset;
        }
        
        if (--duration < 0) {
            clearInterval(timerInterval);
            if (progressBar) progressBar.style.stroke = "#ef4444"; 
            
            // جایگزینی دایره داخلی با دکمه ارسال مجدد شیک با افکت تپش قلب
            timerDisplay.innerHTML = `<button type="button" onclick="goToStep(1)" class="text-xs font-bold text-amber-500 hover:text-amber-600 dark:text-amber-400 underline transition-all duration-300 animate-pulse">ارسال مجدد</button>`;
        }
    }, 1000);
}
</script>