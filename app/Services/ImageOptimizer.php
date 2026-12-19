<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class ImageOptimizer
{
    public function store(UploadedFile $file, string $directory, string $field, int $edge = 1600, ?int $maxBytes = null, int $quality = 80): string
    {
        try {
            $image = $this->encode($file->getPathname(), $edge, $quality);
            if ($maxBytes !== null && strlen($image) > $maxBytes) {
                $image = $this->encode($file->getPathname(), min($edge, 800), 72);
            }
            if ($maxBytes !== null && strlen($image) > $maxBytes) {
                throw new RuntimeException('Hasil optimasi melebihi batas ukuran file.');
            }

            $path = $directory . '/' . Str::uuid() . '.webp';
            if (!Storage::disk('public')->put($path, $image)) {
                throw new RuntimeException('Penyimpanan gambar gagal.');
            }

            return $path;
        } catch (RuntimeException $e) {
            throw ValidationException::withMessages([$field => $e->getMessage()]);
        }
    }

    public function encode(string $path, int $edge, int $quality = 80, bool $byWidth = false): string
    {
        if (!function_exists('imagewebp')) {
            throw new RuntimeException('Encoder WebP belum tersedia.');
        }

        $size = @getimagesize($path);
        // Bound decoded memory, including the second buffer used by rotate or resize.
        if (!$size || $size[0] < 1 || $size[1] < 1 || max($size[0], $size[1]) > 10000 || $size[0] * $size[1] > 12000000) {
            throw new RuntimeException('Gambar tidak valid atau melebihi 12 megapiksel.');
        }

        $image = match ($size[2]) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($path),
            IMAGETYPE_PNG => @imagecreatefrompng($path),
            IMAGETYPE_WEBP => @imagecreatefromwebp($path),
            default => false,
        };
        if (!$image) {
            throw new RuntimeException('Gunakan gambar JPG, PNG, atau WebP statis yang dapat dibuka.');
        }

        if ($size[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $orientation = (int) (@exif_read_data($path)['Orientation'] ?? 1);
            if (in_array($orientation, [2, 4, 5, 7], true)) {
                imageflip($image, in_array($orientation, [2, 5, 7], true) ? IMG_FLIP_HORIZONTAL : IMG_FLIP_VERTICAL);
            }
            $angle = match ($orientation) { 3 => 180, 5, 8 => 90, 6, 7 => -90, default => 0 };
            if ($angle !== 0) {
                $image = imagerotate($image, $angle, 0);
                if (!$image) {
                    throw new RuntimeException('Orientasi gambar gagal dikoreksi.');
                }
            }
        }

        imagepalettetotruecolor($image);
        imagealphablending($image, false);
        imagesavealpha($image, true);
        $scale = min(1, $edge / ($byWidth ? imagesx($image) : max(imagesx($image), imagesy($image))));
        if ($scale < 1) {
            $image = imagescale($image, max(1, (int) round(imagesx($image) * $scale)), max(1, (int) round(imagesy($image) * $scale)));
            if (!$image) {
                throw new RuntimeException('Ukuran gambar gagal disesuaikan.');
            }
        }

        ob_start();
        try {
            $encoded = @imagewebp($image, null, $quality);
            $bytes = ob_get_contents();
        } finally {
            ob_end_clean();
        }

        if (!$encoded || !$bytes || (@getimagesizefromstring($bytes)[2] ?? null) !== IMAGETYPE_WEBP) {
            throw new RuntimeException('Gambar gagal dikonversi ke WebP.');
        }

        return $bytes;
    }
}