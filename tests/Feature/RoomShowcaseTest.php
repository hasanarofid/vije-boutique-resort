<?php

namespace Tests\Feature;

use App\Models\Room;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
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
                'image_url' => $image, 'gallery' => ["/images/rooms/{$photo}-2.jpg", $image, $image], 'max_adults' => 2,
                'amenities' => ['Wi-Fi', 'Balcony'],
                'sort_order' => array_search($code, array_keys($rooms), true) + 1,
            ]);
        }

        $legacy = Room::create([
            'name' => 'Test Room', 'slug' => 'test-room', 'wp_post_id' => 4088,
            'is_available' => false, 'price_per_night' => 100,
        ]);

        $this->get('/en')->assertInertia(fn (Assert $page) => $page->component('Welcome')
            ->has('rooms', 6)
            ->where('rooms.0.price_per_night', '100.00')
            ->where('rooms.0.amenities', ['Wi-Fi', 'Balcony'])
            ->where('rooms.0.gallery', ['/images/rooms/suite-jungle-view.jpg', '/images/rooms/suite-jungle-view-2.jpg'])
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
                    ->where('room.price_per_night', '100.00')
                    ->where('room.amenities', ['Wi-Fi', 'Balcony'])
                    ->where('room.gallery', ["/images/rooms/{$photo}.jpg", "/images/rooms/{$photo}-2.jpg"]));
        }

        $this->get('/en' . $legacy->editorialPath())->assertNotFound();
        $room = Room::where('room_code', 'SGV')->firstOrFail();
        $room->update(['is_available' => false]);
        $this->get('/en' . $room->editorialPath())->assertNotFound();
    }

    public function test_admin_can_update_and_clear_room_gallery_and_amenities(): void
    {
        Storage::fake('public');
        Role::create(['name' => 'admin']);
        $this->actingAs(User::factory()->create()->assignRole('admin'));
        $data = [
            'name' => 'Garden Suite', 'category' => 'Suite', 'size_sqm' => '40', 'capacity' => '2 Adults',
            'bed_type' => 'Double', 'total_units' => 1, 'price_per_night' => 0,
        ];
        $room = Room::create($data + ['slug' => 'garden', 'image_url' => '/cover.jpg', 'gallery' => ['/cover.jpg', '/second.jpg']]);
        $url = route('admin.rooms.update', $room);
        $this->put($url, $data + ['gallery_order' => ['/other.jpg']])->assertSessionHasErrors('gallery_order');
        $this->put($url, $data + [
            'gallery_order' => ['upload:0', '/second.jpg'], 'gallery_files' => [UploadedFile::fake()->image('room.jpg')],
            'image_file' => UploadedFile::fake()->image('cover.jpg'), 'amenities' => ['Wi-Fi', 'Wi-Fi', 'Pool'],
        ])->assertSessionHasNoErrors()->assertRedirect(route('admin.rooms.index'));
        $room->refresh();
        $this->assertSame(['Wi-Fi', 'Pool'], $room->amenities);
        $this->assertSame('/second.jpg', $room->gallery[1]);
        $this->assertCount(3, $room->photos());
        foreach ([$room->image_url, $room->gallery[0]] as $photo) {
            $this->assertStringEndsWith('.webp', $photo);
            Storage::disk('public')->assertExists(substr($photo, strlen('/storage/')));
        }
        $this->put($url, $data + ['gallery_order' => '', 'amenities' => ''])->assertSessionHasNoErrors();
        $room->refresh();
        $this->assertSame([$room->image_url], $room->photos());
        $this->assertSame([], $room->amenities);
    }
}