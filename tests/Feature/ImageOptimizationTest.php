<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\NavigationMenuController;
use App\Services\ImageOptimizer;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class ImageOptimizationTest extends TestCase
{
    public function test_admin_editorial_upload_stores_a_resized_transparent_webp(): void
    {
        Storage::fake('public');
        $source = imagecreatetruecolor(1800, 900);
        imagealphablending($source, false);
        imagesavealpha($source, true);
        imagefill($source, 0, 0, imagecolorallocatealpha($source, 10, 20, 30, 127));
        ob_start();
        imagepng($source);
        $png = ob_get_clean();

        $request = Request::create('/upload-image', 'POST', files: [
            'image' => UploadedFile::fake()->createWithContent('photo.png', $png),
        ]);
        $url = app(NavigationMenuController::class)->uploadBlockImage($request)->getData()->url;
        $this->assertMatchesRegularExpression('~^/storage/menus/[a-f\d-]+\.webp$~', $url);
        $data = Storage::disk('public')->get(substr($url, strlen('/storage/')));
        $size = getimagesizefromstring($data);

        $this->assertSame([1600, 800, IMAGETYPE_WEBP], array_slice($size, 0, 3));
        $this->assertSame(127, imagecolorat(imagecreatefromstring($data), 0, 0) >> 24);
    }

    public function test_corrupt_image_reports_field_error_without_publishing_a_file(): void
    {
        Storage::fake('public');

        try {
            app(ImageOptimizer::class)->store(UploadedFile::fake()->createWithContent('fake.png', 'not a PNG'), 'rooms', 'image_file');
            $this->fail('Corrupt image was accepted.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('image_file', $e->errors());
            $this->assertSame([], Storage::disk('public')->allFiles());
        }
    }

    public function test_published_variants_are_smaller_valid_webp_files_with_originals_retained(): void
    {
        $map = json_decode(file_get_contents(resource_path('images-webp.json')), true, flags: JSON_THROW_ON_ERROR);
        $this->assertArrayHasKey('/images/hero/hero-1-jungle-sanctuary.jpg', $map);
        foreach ($map as $original => $variants) {
            $this->assertFileExists(public_path($original));
            foreach ($variants as $width => $variant) {
                $this->assertFileExists(public_path($variant));
                $size = getimagesize(public_path($variant));
                $this->assertSame([$width, IMAGETYPE_WEBP], [$size[0], $size[2]]);
                $this->assertLessThan(filesize(public_path($original)), filesize(public_path($variant)));
            }
        }
    }

    public function test_legacy_upload_conversion_requires_apply_and_preserves_original(): void
    {
        $originalStorage = storage_path();
        $temp = sys_get_temp_dir() . '/vije-images-' . bin2hex(random_bytes(6));
        File::ensureDirectoryExists($temp . '/app/public/offers');
        $source = $temp . '/app/public/offers/legacy.jpg';
        copy(public_path('images/rooms/pool-villa-jungle-view.jpg'), $source);
        $hash = hash_file('sha256', $source);
        $this->app->useStoragePath($temp);

        try {
            $this->artisan('images:optimize uploads')->assertSuccessful();
            $this->assertFileDoesNotExist(storage_path('app/images-webp.json'));
            $this->assertSame([], glob($temp . '/app/public/offers/*.webp'));
            $this->artisan('images:optimize uploads --apply')->assertSuccessful();
            $map = json_decode(file_get_contents(storage_path('app/images-webp.json')), true, flags: JSON_THROW_ON_ERROR);
            $this->assertSame($hash, hash_file('sha256', $source));
            $this->assertCount(1, $map['/storage/offers/legacy.jpg']);
            $variant = array_values($map['/storage/offers/legacy.jpg'])[0];
            $this->assertFileExists($temp . '/app/public/' . substr($variant, strlen('/storage/')));
        } finally {
            $this->app->useStoragePath($originalStorage);
            File::deleteDirectory($temp);
        }
    }
}