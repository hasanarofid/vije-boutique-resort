<?php

namespace Tests\Feature;

use App\Models\Room;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class RoomShowcaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_showcase_and_detail_use_active_wordpress_backed_rooms(): void
    {
        $rooms = [
            'SGV' => [2430, 'suite-room-garden-view', 'suite-garden-view', 'DRGB'],
            'SJV' => [2422, 'suite-with-valley-view', 'suite-jungle-view', 'SRRV'],
            'PVG' => [2418, 'private-pool-villa-garden-view', 'pool-villa-garden-view', 'PPGV'],
            'PVJ' => [2412, 'private-pool-villa-valley-view', 'pool-villa-jungle-view', 'PRPV'],
            '1BFJV' => [2435, 'one-bedroom-family-jungle-view', 'one-bedroom-family-jungle', 'PRS'],
            '2BRFJV' => [2426, 'two-bedroom-family-jungle-view', 'two-bedroom-royal-family', 'TBRF'],
        ];

        foreach ($rooms as $code => [$id, $slug, $photo]) {
            $image = "/images/rooms/{$photo}.jpg";
            $this->assertFileExists(public_path($image));
            Room::create([
                'wp_post_id' => $id, 'room_code' => $code, 'name' => $slug, 'slug' => $slug,
                'price_per_night' => 100, 'description' => "Room copy for {$code}",
                'image_url' => $image, 'gallery' => [$image], 'max_adults' => 2,
                'sort_order' => array_search($code, array_keys($rooms), true) + 1,
            ]);
        }

        $legacy = Room::create([
            'name' => 'Test Room', 'slug' => 'test-room', 'wp_post_id' => 4088,
            'is_available' => false, 'price_per_night' => 100,
        ]);

        $this->get('/en')->assertInertia(fn (Assert $page) => $page->component('Welcome')
            ->has('rooms', 6)
            ->where('rooms.0.room_code', 'SJV')
            ->where('rooms.1.room_code', 'PVJ')
            ->where('rooms.2.room_code', '1BFJV')
            ->where('rooms.3.room_code', 'SGV')
            ->where('rooms.4.room_code', 'PVG')
            ->where('rooms.5.room_code', '2BRFJV'));

        foreach ($rooms as $code => [, , $photo, $alaricId]) {
            $this->get('/en' . Room::where('room_code', $code)->firstOrFail()->editorialPath())
                ->assertInertia(fn (Assert $page) => $page->component('EditorialPage')
                    ->where('pageData.room_code', $code)
                    ->where('pageData.description', "Room copy for {$code}")
                    ->where('room.alaric_room_id', $alaricId)
                    ->where('room.gallery.0', "/images/rooms/{$photo}.jpg"));
        }

        $this->get('/en' . $legacy->editorialPath())->assertNotFound();
        $room = Room::where('room_code', 'SGV')->firstOrFail();
        $room->update(['is_available' => false]);
        $this->get('/en' . $room->editorialPath())->assertNotFound();
    }
}