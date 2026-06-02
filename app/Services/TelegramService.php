<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Services\SmsService as sms;

class TelegramService
{
    private $botToken;
    private $chatId;

    public function __construct()
    {
        $this->botToken = config('services.telegram.bot_token');
        $this->chatId = config('services.telegram.chat_id');
    }

    

    public function sendPaymentNotification($payment, $user )
    {
        $message = "🔔 درخواست پرداخت جدید\n\n";
        $message .= "👤 نام: {$user->name} {$user->family}\n";
        $message .= "📱 تلفن: {$user->phone}\n";
        $message .= "💰 مبلغ: " . number_format($payment->amount) . " تومان\n";
        $message .= "📚 دوره: {$payment->course->name}\n";
        $message .= "🆔 شناسه پرداخت: {$payment->id}\n";
        $message .= "📅 تاریخ: " . $payment->created_at->format('Y/m/d H:i');


        $keyboard = [
            'inline_keyboard' => [
                [
                    [
                        'text' => '✅ تایید رسید',
                        'callback_data' => "approve_payment_{$payment->id}"
                    ],
                    [
                        'text' => '❌ رد رسید',
                        'callback_data' => "reject_payment_{$payment->id}"
                    ]
                ]
            ]
        ];
    $sentMessage = $this->sendMessage($message, $keyboard);

    if ($sentMessage && $payment->receipt_image) {
        $this->sendPhoto($payment->receipt_image, "رسید پرداخت برای درخواست #{$payment->id}");
    }
        if ($payment->receipt_image) {
            $this->sendPhoto(asset('storage/' . $payment->receipt_image), 'رسید پرداخت');
        }
    }

    private function sendMessage($text, $keyboard = null)
    {
        $data = [
            'chat_id' => $this->chatId,
            'text' => $text,
            'parse_mode' => 'HTML'
        ];

        if ($keyboard) {
            $data['reply_markup'] = json_encode($keyboard);
        }

        try {
            $response = Http::post("https://api.telegram.org/bot{$this->botToken}/sendMessage", $data);
            
            if (!$response->successful()) {
                Log::error('Telegram message failed', ['response' => $response->body()]);
            }
            
            return $response->json();
        } catch (\Exception $e) {
            Log::error('Telegram service error', ['error' => $e->getMessage()]);
            return false;
        }
    }

private function sendPhoto($photoPath, $caption = '')
{
    // مسیر کامل فایل روی سرور
    $fullPath = storage_path('app/public/' . $photoPath); // فرض اینکه receipt_image نسبت به public هست

    if (!file_exists($fullPath)) {
        Log::error('Receipt image not found', ['path' => $fullPath]);
        return false;
    }

    $data = [
        'chat_id' => $this->chatId,
        'caption' => $caption,
    ];

    try {
        $response = Http::attach(
            'photo', file_get_contents($fullPath), basename($fullPath)
        )->post("https://api.telegram.org/bot{$this->botToken}/sendPhoto", $data);

        if (!$response->successful()) {
            Log::error('Telegram photo failed', ['response' => $response->body()]);
        }

        return $response->json();
    } catch (\Exception $e) {
        Log::error('Telegram service error', ['error' => $e->getMessage()]);
        return false;
    }
}
public function handleCallback($callbackData, $paymentId)
{
    $payment = \App\Models\Payment::find($paymentId);

    if (!$payment) {
        $this->sendMessage("❌ پرداخت با شناسه {$paymentId} یافت نشد.");
        return false;
    }

    // تأیید پرداخت
    if ($callbackData === "approve_payment_{$paymentId}") {
        // تغییر وضعیت پرداخت به پرداخت‌شده (فرض می‌کنیم متد markAsPaid این کار را انجام می‌دهد)
        $payment->markAsPaid();

        // اعطای دسترسی به دوره
        \App\Models\CourseUser::updateOrCreate(
            [
                'user_id'   => $payment->user_id,
                'course_id' => $payment->course_id,
            ],
            [
                'status' => 'active'
            ]
        );

        // ارسال پیام تأیید به تلگرام (به همان چت ادمین)
        $this->sendMessage(
            "✅ پرداخت شناسه <b>{$paymentId}</b> با موفقیت تأیید شد.\n" .
            "👤 کاربر: {$payment->user->name} {$payment->user->family}\n" .
            "📚 دوره: {$payment->course->name}\n" .
            "دسترسی کاربر فعال گردید."
        );

        // ارسال پیامک به کاربر
        try {
            $sms = new sms(); // یا app(SMSService::class) اگر از سرویس کانتینر استفاده می‌کنید

            $course_name = $payment->course->name;
            $phone       = $payment->user->phone; // شماره تلفن کاربر
            $pattern_id  = config('services.melipayamak.pattern_id_approval');
            $Name = $payment->user->name;
            $sms->sendPaymentApprovalSMS($Name, $phone, $course_name, $pattern_id);

            // اگر متد شما پارامترهای دیگری هم نیاز دارد (مثل نام کاربر یا مبلغ) آن‌ها را هم اضافه کنید
        } catch (\Exception $e) {
            Log::error('خطا در ارسال پیامک تأیید پرداخت', [
                'payment_id' => $paymentId,
                'error'      => $e->getMessage()
            ]);
        }

    }
    // رد پرداخت
    elseif ($callbackData === "reject_payment_{$paymentId}") {
        $payment->update(['status' => 'rejected']);

        $this->sendMessage(
            "❌ پرداخت شناسه <b>{$paymentId}</b> رد شد.\n" .
            "👤 کاربر: {$payment->user->name} {$payment->user->family}\n" .
            "📚 دوره: {$payment->course->name}"
        );

    }

    return true;
}
}

