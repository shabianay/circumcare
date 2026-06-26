<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('parent_name');
            $table->string('whatsapp');
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->string('patient_name');
            $table->date('birth_date');
            $table->decimal('weight', 5, 2)->nullable();
            $table->text('allergy_history')->nullable();
            $table->text('disease_history')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
