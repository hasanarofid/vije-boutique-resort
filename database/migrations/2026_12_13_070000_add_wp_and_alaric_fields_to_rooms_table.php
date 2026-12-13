<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            if (!Schema::hasColumn('rooms', 'wp_post_id')) {
                $table->unsignedBigInteger('wp_post_id')->nullable()->index()->after('id');
            }
            if (!Schema::hasColumn('rooms', 'room_code')) {
                $table->string('room_code', 50)->nullable()->index()->after('slug');
            }
            if (!Schema::hasColumn('rooms', 'view_type')) {
                $table->string('view_type', 100)->nullable()->after('category');
            }
            if (!Schema::hasColumn('rooms', 'max_adults')) {
                $table->unsignedTinyInteger('max_adults')->default(2)->after('capacity');
            }
            if (!Schema::hasColumn('rooms', 'max_children')) {
                $table->unsignedTinyInteger('max_children')->default(0)->after('max_adults');
            }
            if (!Schema::hasColumn('rooms', 'gallery')) {
                $table->json('gallery')->nullable()->after('image_url');
            }
            if (!Schema::hasColumn('rooms', 'sort_order')) {
                $table->integer('sort_order')->default(0)->after('is_available');
            }
        });
    }

    public function down(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $columns = ['wp_post_id', 'room_code', 'view_type', 'max_adults', 'max_children', 'gallery', 'sort_order'];
            foreach ($columns as $col) {
                if (Schema::hasColumn('rooms', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
