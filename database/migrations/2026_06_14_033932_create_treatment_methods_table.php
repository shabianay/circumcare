<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('treatment_methods', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();      // slug unik: laser, klem, dst
            $table->string('name');                  // Laser CO2
            $table->text('description')->nullable();
            $table->decimal('price', 12, 2);
            $table->string('icon')->default('⚡');   // emoji icon
            $table->string('tag')->nullable();       // "Paling Populer"
            $table->integer('duration_minutes')->nullable(); // estimasi durasi
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('treatment_methods');
    }
};
