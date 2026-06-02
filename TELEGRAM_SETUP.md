# راهنمای تنظیم تلگرام بات

## مراحل تنظیم

### 1. ایجاد بات تلگرام
1. به [@BotFather](https://t.me/BotFather) در تلگرام پیام دهید
2. دستور `/newbot` را ارسال کنید
3. نام بات را وارد کنید
4. username بات را وارد کنید (باید به bot ختم شود)
5. Token بات را کپی کنید

### 2. دریافت Chat ID
1. بات خود را در تلگرام پیدا کنید
2. پیام `/start` را برای بات ارسال کنید
3. به آدرس زیر بروید (TOKEN را با token بات جایگزین کنید):
   ```
   https://api.telegram.org/bot{TOKEN}/getUpdates
   ```
4. Chat ID را از پاسخ JSON کپی کنید

### 3. تنظیم Webhook
```bash
curl -X POST "https://api.telegram.org/bot{TOKEN}/setWebhook" \
     -H "Content-Type: application/json" \
     -d '{"url": "https://yourdomain.com/telegram/webhook"}'
```

### 4. تنظیم متغیرهای محیطی
در فایل `.env`:
```env
TELEGRAM_BOT_TOKEN=1234567890:ABCdefGHIjklMNOpqrsTUVwxyz
TELEGRAM_CHAT_ID=123456789
```

## تست عملکرد

### 1. تست ارسال پیام
```php
use App\Services\TelegramService;

$telegram = new TelegramService();
$telegram->sendMessage('تست پیام');
```

### 2. تست Webhook
1. یک پرداخت جدید ثبت کنید
2. بررسی کنید که پیام در تلگرام دریافت شده
3. روی دکمه‌های تایید/رد کلیک کنید
4. بررسی کنید که وضعیت پرداخت تغییر کرده

## نکات مهم

- بات باید در گروه یا کانال مورد نظر عضو باشد
- Chat ID می‌تواند مربوط به کاربر، گروه یا کانال باشد
- برای گروه‌ها، Chat ID منفی است
- Webhook باید HTTPS باشد
- بات نمی‌تواند پیام‌های قدیمی‌تر از 24 ساعت را پردازش کند

## عیب‌یابی

### خطای "Chat not found"
- Chat ID اشتباه است
- بات در گروه/کانال عضو نیست

### خطای "Webhook failed"
- URL webhook اشتباه است
- سرور HTTPS ندارد
- Route تعریف نشده

### پیام ارسال نمی‌شود
- Token اشتباه است
- بات مسدود شده
- محدودیت rate limit