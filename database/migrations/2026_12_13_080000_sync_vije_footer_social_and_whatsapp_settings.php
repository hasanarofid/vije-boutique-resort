<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $updates = [
            'footer_instagram' => 'https://www.instagram.com/vijeboutiqueresort/',
            'footer_facebook'  => 'https://www.facebook.com/vijeboutiqueresort/',
            'footer_whatsapp'  => 'https://wa.me/6281138117814',
            'geo_phone'        => '+62 811 3811 7814',
            'geo_address'      => 'Jalan Suweta, Ubud, Gianyar, Bali 80571',
        ];

        foreach ($updates as $key => $value) {
            Setting::setValue($key, $value);
        }
    }

    public function down(): void
    {
        //
    }
};
