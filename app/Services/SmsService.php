<?php

namespace App\Services;

use SoapClient;
use Exception;
use Illuminate\Support\Facades\Log;

class SmsService
{
    private $username;
    private $password;
    private $patternId;
    private $client;

    public function __construct()
    {
        $this->username = config('services.melipayamak.username');
        $this->password = config('services.melipayamak.password');
        $this->patternId = config('services.melipayamak.otp_pattern_id');
        
        
        // Initialize SOAP client
        ini_set("soap.wsdl_cache_enabled", "0");
        try {
            $this->client = new SoapClient("http://api.payamak-panel.com/post/Send.asmx?wsdl", [
                "encoding" => "UTF-8"
            ]);
        } catch (Exception $e) {
            Log::error('SMS SOAP client initialization failed: ' . $e->getMessage());
        }
    }

    /**
     * Send payment approval SMS
     * 
     * @param string $phone
     * @param string $courseName
     * @return bool
     */
    public function sendPaymentApprovalSMS($name,$phone, $courseName,$patternId)
    {
        $text = "@{$patternId}@{$name};{$courseName}";


                try {
            $data = [
                "username" => $this->username,
                "password" => $this->password,
                "text" => "$text",
                "to" => $phone,
            ];

            $result = $this->client->SendByBaseNumber3($data)->SendByBaseNumber3Result;

            Log::info('SMS sent via pattern', [
                'mobile' => $phone,
                'result' => $result
            ]);

            return $result;
        } catch (Exception $e) {
            Log::error('SMS sending failed: ' . $e->getMessage());
            return false;
        }


        
        

    }




    

    /**
     * Send SMS using pattern (recommended method)
     * 
     * @param string $mobile
     * @param string $text
     * @return mixed
     */
    public function sendByPattern($mobile, $text )
    {
        if (!$this->client) {
            Log::error('SMS client not initialized');
            return false;
        }

        try {
            $data = [
                "username" => $this->username,
                "password" => $this->password,
                "text" => "@$this->patternId@$text",
                "to" => $mobile,
            ];

            $result = $this->client->SendByBaseNumber3($data)->SendByBaseNumber3Result;

            Log::info('SMS sent via pattern', [
                'mobile' => $mobile,
                'result' => $result
            ]);

            return $result;
        } catch (Exception $e) {
            Log::error('SMS sending failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send simple SMS (fallback method)
     * 
     * @param string $mobile
     * @param string $message
     * @return mixed
     */
    public function sendSimpleSMS($mobile, $message)
    {
        if (!$this->client) {
            Log::error('SMS client not initialized');
            return false;
        }

        try {
            $data = [
                "username" => $this->username,
                "password" => $this->password,
                "text" => $message,
                "to" => $mobile,
                "from" => "50004001" // Default sender number
            ];

            $result = $this->client->SendSms($data)->SendSmsResult;

            Log::info('Simple SMS sent', [
                'mobile' => $mobile,
                'result' => $result
            ]);

            return $result;
        } catch (Exception $e) {
            Log::error('Simple SMS sending failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Validate SMS result
     * 
     * @param mixed $result
     * @return bool
     */
    public function isSuccessful($result): bool
    {
        // If result is a number greater than 15 digits, it's successful
        return is_numeric($result) && strlen((string)$result) > 15;
    }

    /**
     * Get error message from result code
     * 
     * @param mixed $result
     * @return string
     */
    public function getErrorMessage($result): string
    {
        $errors = [
            '-10' => 'در متن ارسالی لینک وجود دارد',
            '-8' => 'متن ارسالی باید با @ شروع شود',
            '-7' => 'خطای داخلی رخ داده است',
            '-6' => 'متن ارسالی با متغیرهای مشخص شده همخوانی ندارد',
            '-5' => 'کد متن صحیح نیست یا تأیید نشده است',
            '-4' => 'خط ارسالی تعریف نشده است',
            '-9' => 'خط ارسالی تعریف نشده است',
            '-3' => 'محدودیت تعداد شماره',
            '-2' => 'مقدار bodyId درج نشده است',
            '-1' => 'دسترسی غیرفعال است',
            '0' => 'نام کاربری یا رمزعبور صحیح نیست',
            '2' => 'اعتبار کافی نیست',
            '6' => 'سامانه در حال بروزرسانی است',
            '7' => 'متن حاوی کلمه فیلتر شده است',
            '10' => 'کاربر فعال نیست',
            '11' => 'ارسال نشده',
            '12' => 'مدارک کاربر کامل نیست',
            '18' => 'شماره گیرنده نامعتبر است',
            '19' => 'از محدودیت ساعتی فراتر رفته‌اید',
            '110' => 'الزام استفاده از ApiKey',
            '109' => 'الزام تنظیم IP مجاز',
            '108' => 'مسدود شدن IP',
        ];

        return $errors[(string)$result] ?? 'خطای نامشخص در ارسال پیامک';
    }

    /**
     * Check account credit
     * 
     * @return mixed
     */
    public function getCredit()
    {
        if (!$this->client) {
            return false;
        }

        try {
            $data = [
                "username" => $this->username,
                "password" => $this->password
            ];

            return $this->client->GetCredit($data)->GetCreditResult;
        } catch (Exception $e) {
            Log::error('Failed to get SMS credit: ' . $e->getMessage());
            return false;
        }
    }
}