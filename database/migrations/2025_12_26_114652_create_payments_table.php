<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            // ارتباط‌ها
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();

            // اطلاعات مالی
            $table->unsignedBigInteger('amount');

            // نوع پرداخت
            $table->enum('method', [
                'gateway',      // درگاه پرداخت
                'card_to_card', // کارت به کارت
                'wallet'
            ]);

            // وضعیت پرداخت
            $table->enum('status', [
                'pending',   // در انتظار
                'paid',      // پرداخت موفق
                'failed',    // ناموفق
                'rejected'   // رد شده (برای کارت به کارت)
            ])->default('pending');

            // اطلاعات درگاه
            $table->string('gateway')->nullable();       // zarinpal, payir, ...
            $table->string('authority')->nullable();     // authority / token
            $table->string('ref_id')->nullable();         // ref id درگاه

            // اطلاعات کارت به کارت
            $table->string('tracking_code')->nullable(); // کد پیگیری کاربر
            $table->string('card_number')->nullable();   // 4 رقم آخر کارت
            $table->timestamp('paid_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
