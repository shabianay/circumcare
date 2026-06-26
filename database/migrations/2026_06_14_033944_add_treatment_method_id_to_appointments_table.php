<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->foreignId('treatment_method_id')
                ->nullable()
                ->after('method')
                ->constrained('treatment_methods')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropForeignIdFor(\App\Models\TreatmentMethod::class, 'treatment_method_id');
            $table->dropColumn('treatment_method_id');
        });
    }
};
