<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExclusiveOffersSeeder extends Seeder
{
    public function run(): void
    {
        $homeId = DB::table('pages')->where('slug', 'home')->value('id');
        if (!$homeId || DB::table('sections')->where('page_id', $homeId)->where('key', 'exclusive_offers')->exists()) {
            return;
        }

        DB::table('sections')->insert([
            'page_id' => $homeId,
            'key' => 'exclusive_offers',
            'title' => 'Exclusive Offers',
            'order' => 3,
            'is_active' => false,
            'content' => json_encode(['description' => 'Discover selected offers for your stay in Ubud.', 'items' => []], JSON_THROW_ON_ERROR),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}