// مسیر پروژه: public/assets/js/zomorod-ajax.js

/**
 * 🌐 موتور پیشرفته و ادغام‌یافته ارسال درخواست‌های API زمرد CRM
 * ترکیبی از ساختار منعطف گزینه‌ها و مدیریت خطاهای ساختاری سرور
 * @param {string} url - آدرس متد API سرور
 * @param {FormData} formData - اطلاعات فیلدهای فرم
 * @param {object} options - تنظیمات سفارشی (پیام موفقیت، توابع کال‌بک خطا و موفقیت)
 */
async function zomorodFetch(url, formData = null, options = {}) {
  const config = {
      successMessage: options.successMessage || 'عملیات با موفقیت انجام شد.',
      onSuccess: options.onSuccess || null,
      onError: options.onError || null,
      autoToast: options.autoToast !== false
  };

  const fetchOptions = {
      method: formData ? 'POST' : 'GET',
      headers: {
          'X-Requested-With': 'XMLHttpRequest'
      }
  };

  if (formData) {
      fetchOptions.body = formData;
  }

  try {
      const response = await fetch(url, fetchOptions);
      
      let result = {};
      let isJson = true;

      try {
          result = await response.json();
      } catch (e) {
          isJson = false;
      }

      // 🚨 مدیریت خطاهای سرور (کدهای 422، 400، 500 و وضعیت‌های status: false)
      if (!response.ok || (isJson && result.status === false)) {
          
          // استخراج پیام خطای واقعی فرستاده شده از سمت PHP
          const errorMessage = (isJson && result.message) 
              ? result.message 
              : `خطایی با کد ${response.status} در سرور رخ داده است.`;
          
          // 🌟 راه حل استاندارد: نمایش عمومی خطا به کاربر تحت هر شرایطی
          if (typeof window.zomorodAlert === 'function') {
              window.zomorodAlert(errorMessage, 'error');
          }

          // پاس دادن به کال‌بک اختصاصی جهت کارهای جانبی (مثل خاموش کردن لودینگ دکمه)
          if (config.onError) {
              config.onError(result || { message: errorMessage });
          }
          
          return null;
      }

      // 🎉 عملیات موفقیت‌آمیز بود
      if (config.autoToast && config.successMessage && typeof window.zomorodAlert === 'function') {
          window.zomorodAlert(config.successMessage, 'success');
      }

      if (config.onSuccess) {
          config.onSuccess(result.data || result);
      }

      return result.data || result;

  } catch (error) {
      // خطاهای مربوط به قطع شبکه یا کراش مرورگر
      if (typeof window.zomorodAlert === 'function') {
          window.zomorodAlert('ارتباط با سرور برقرار نشد. لطفا اتصال اینترنت خود را بررسی کنید.', 'error');
      }
      
      if (config.onError) {
          config.onError(error);
      }
      return null;
  }
}


/**
* 🔑 دکمه تایید کد ۵ رقمی و ورود نهایی (فاز دوم ورود)
*/
// function submitVerifyStep(btn) {
//   const inputOtp = document.querySelector('input[name="otp_code"]');
//   const otpCode = inputOtp ? inputOtp.value.trim() : '';
//   const phone = window.zomorodUserContext ? window.zomorodUserContext.data.phone : '';

//   if (otpCode.length < 5) {
//       if (typeof window.zomorodAlert === 'function') {
//           window.zomorodAlert('لطفاً کد ۵ رقمی تایید را به طور کامل وارد کنید.', 'error');
//       }
//       return;
//   }

//   zomorodStartLoading(btn);

//   const formData = new FormData();
//   formData.append('mobile', phone);
//   formData.append('otp_code', otpCode);

//   // فراخوانی موتور ادغام‌یافته برای تایید نهایی و ریدایرکت
//   zomorodFetch('/api/auth/verify-otp', formData, {
//       successMessage: 'خوش آمدید! در حال انتقال به داشبورد...',
//       onSuccess: function(response) {
//           zomorodStopLoading(btn);
//           window.location.href = response.redirect_to;
//       },
//       onError: function(err) {
//           zomorodStopLoading(btn);
//       }
//   });
// }

// انیمیشن شروع لودینگ دکمه‌ها
function zomorodStartLoading(btn) {
  if (!btn) return;
  btn.disabled = true;
  btn.dataset.oldText = btn.innerHTML;
  btn.innerHTML = `<span class="flex items-center justify-center gap-2">
      <svg class="animate-spin h-4 w-4 text-current" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
      </svg>
      لطفاً منتظر بمانید...
  </span>`;
}

// خاتمه انیمیشن لودینگ دکمه‌ها
function zomorodStopLoading(btn) {
  if (!btn) return;
  btn.disabled = false;
  if (btn.dataset.oldText) {
      btn.innerHTML = btn.dataset.oldText;
  }
}