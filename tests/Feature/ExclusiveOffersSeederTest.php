<?php

namespace Tests\Feature;

use Database\Seeders\ExclusiveOffersSeeder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ExclusiveOffersSeederTest extends TestCase
{
    public function test_migration_creates_a_draft_and_reseeding_preserves_it(): void
    {
        config([
            'database.default' => 'offers_test',
            'database.connections.offers_test' => ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => ''],
        ]);

        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug');
        });
        Schema::create('sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_id');
            $table->string('key');
            $table->string('title');
            $table->integer('order');
            $table->boolean('is_active');
            $table->json('content');
            $table->timestamps();
        });

        $home = DB::table('pages')->insertGetId(['slug' => 'home']);
        $migration = require database_path('migrations/2026_12_18_150000_add_exclusive_offers_home_section.php');
        $migration->up();

        $section = DB::table('sections')->where('key', 'exclusive_offers');
        $this->assertEquals($home, $section->value('page_id'));
        $this->assertFalse((bool) $section->value('is_active'));
        $this->assertSame([], json_decode($section->value('content'), true)['items']);

        $section->update(['title' => 'Offers curated by marketing', 'is_active' => true]);
        (new ExclusiveOffersSeeder)->run();
        $migration->down();

        $rows = DB::table('sections')->where('key', 'exclusive_offers')->get();
        $this->assertCount(1, $rows);
        $this->assertSame('Offers curated by marketing', $rows->first()->title);
        $this->assertTrue((bool) $rows->first()->is_active);
    }
}