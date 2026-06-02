<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        // Insert default settings
        DB::table('settings')->insert([
            ['key' => 'site_name', 'value' => 'سیستم آموزشی', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'site_email', 'value' => 'info@example.com', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'site_phone', 'value' => '021-12345678', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'site_address', 'value' => 'تهران، خیابان ولیعصر', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
