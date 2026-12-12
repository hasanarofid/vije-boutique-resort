<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('navigation_menus', function (Blueprint $table) {
            $table->string('subtitle', 255)->nullable()->after('title');
            $table->json('blocks')->nullable()->after('url');
            $table->boolean('is_layout_locked')->default(false)->after('blocks');
        });
    }

    public function down(): void
    {
        Schema::table('navigation_menus', function (Blueprint $table) {
            $table->dropColumn(['subtitle', 'blocks', 'is_layout_locked']);
        });
    }
};
