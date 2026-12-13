<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('settings')) {
            return;
        }

        $liveUrl = 'https://booking.vijeboutiqueresort.com/rates/index';

        foreach (['alaric_booking_url', 'alaric_modify_url'] as $key) {
            $existing = DB::table('settings')->where('key', $key)->first();
            if ($existing) {
                if (
                    empty($existing->value) ||
                    str_contains($existing->value, 'example.com') ||
                    str_contains($existing->value, 'booking.com/hotel')
                ) {
                    DB::table('settings')->where('key', $key)->update(['value' => $liveUrl]);
                }
            } else {
                DB::table('settings')->insert([
                    'key' => $key,
                    'value' => $liveUrl,
                    'type' => 'text',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        // No destructive rollback needed
    }
};
