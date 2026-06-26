<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->boolean('remaining_paid')->default(false)->after('discount_amount');
            $table->timestamp('remaining_paid_at')->nullable()->after('remaining_paid');
            $table->string('remaining_payment_method', 50)->nullable()->after('remaining_paid_at');
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn(['remaining_paid', 'remaining_paid_at', 'remaining_payment_method']);
        });
    }
};
