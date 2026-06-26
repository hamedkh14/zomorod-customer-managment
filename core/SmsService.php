<?php
// مسیر: zomorod-crm/core/SmsService.php

class SmsService {
    
    /**
     * ارسال پیامک از طریق وب‌سرویس پیام‌رسان
     */
    public static function send($phone, $message) {
        // اگر در محیط لوکال هستید، می‌توانید برای تست بدون مصرف شارژ پیامک، خط زیر را فعال کنید:
        // return ['success' => true, 'result' => 'local_test'];

        try {
            $client = new SoapClient('https://www.payam-resan.com/ws/v2/ws.asmx?WSDL', [
                'connection_timeout' => 10,
                'exceptions' => true
            ]);
        
            // استفاده از مقادیر پیش‌فرض یا خواندن مستقیم از تنظیمات در صورت تمایل
            $parameters['Username']         = '09139308789'; 
            $parameters['PassWord']         = '40272620';
            $parameters['SenderNumber']     = '50004075505000';
            $parameters['RecipientNumbers'] = [$phone];
            $parameters['MessageBodie']     = $message;
            $parameters['Type']             = 1;
            $parameters['AllowedDelay']     = 0;
            
            $send_result = $client->SendMessage($parameters);
            
            if (isset($send_result->SendMessageResult->long)) {
                $result_code = intval($send_result->SendMessageResult->long);
                
                if ($result_code > 0) {
                    return ['success' => true, 'result' => $result_code];
                } else {
                    return ['success' => false, 'error' => 'خطای پنل پیامک - کد: ' . $result_code];
                }
            }
            return ['success' => false, 'error' => 'ساختار پاسخ نامعتبر از سرور پیامک'];
            
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
}