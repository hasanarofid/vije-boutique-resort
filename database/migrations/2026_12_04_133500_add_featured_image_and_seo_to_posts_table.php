<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            if (!Schema::hasColumn('posts', 'featured_image')) {
                $table->string('featured_image', 500)->nullable()->after('status');
            }
            if (!Schema::hasColumn('posts', 'meta_title')) {
                $table->string('meta_title', 255)->nullable()->after('content');
            }
            if (!Schema::hasColumn('posts', 'meta_description')) {
                $table->text('meta_description')->nullable()->after('meta_title');
            }
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn(array_filter([
                Schema::hasColumn('posts', 'featured_image') ? 'featured_image' : null,
                Schema::hasColumn('posts', 'meta_title') ? 'meta_title' : null,
                Schema::hasColumn('posts', 'meta_description') ? 'meta_description' : null,
            ]));
        });
    }
};

