<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Convert existing comma-separated open_days to JSON array
        DB::table('branches')
            ->where('open_days', 'not like', '[%')
            ->whereNotNull('open_days')
            ->get()
            ->each(function ($branch) {
                $days = array_map('trim', explode(',', $branch->open_days));
                DB::table('branches')
                    ->where('id', $branch->id)
                    ->update(['open_days' => json_encode($days)]);
            });
    }

    public function down(): void
    {
        // Convert back from JSON to comma-separated
        DB::table('branches')
            ->where('open_days', 'like', '[%')
            ->get()
            ->each(function ($branch) {
                $days = json_decode($branch->open_days);
                if (is_array($days)) {
                    DB::table('branches')
                        ->where('id', $branch->id)
                        ->update(['open_days' => implode(',', $days)]);
                }
            });
    }
};
