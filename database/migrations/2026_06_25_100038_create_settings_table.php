<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 100)->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        // Default settings
        DB::table('settings')->insert([
            ['key' => 'clinic_name', 'value' => 'CircumCare'],
            ['key' => 'clinic_phone', 'value' => '0800-1234-5678'],
            ['key' => 'clinic_email', 'value' => 'info@circumcare.id'],
            ['key' => 'clinic_address', 'value' => 'Jakarta, Bekasi, Depok'],
            ['key' => 'clinic_whatsapp', 'value' => '628001234567'],
            ['key' => 'clinic_logo', 'value' => 'logo.webp'],
            ['key' => 'clinic_hours', 'value' => 'Senin–Sabtu, 08.00–17.00'],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
