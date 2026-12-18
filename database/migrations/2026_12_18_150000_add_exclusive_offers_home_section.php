<?php

use Database\Seeders\ExclusiveOffersSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        (new ExclusiveOffersSeeder)->run();
    }

    public function down(): void
    {
        // Preserve CMS content when rolling back the code release.
    }
};