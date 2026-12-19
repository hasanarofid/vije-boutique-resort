<?php

use App\Services\ImageOptimizer;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('images:optimize {scope=assets : assets or uploads} {--apply : Write WebP files and activate the URL map}', function (ImageOptimizer $optimizer) {
    $scope = $this->argument('scope');
    if (!in_array($scope, ['assets', 'uploads'], true)) {
        $this->error('Use assets or uploads.');
        return 1;
    }

    $assets = $scope === 'assets';
    $apply = $this->option('apply');
    $root = $assets ? public_path('images') : storage_path('app/public');
    $manifest = $assets ? resource_path('images-webp.json') : storage_path('app/images-webp.json');
    $folders = $assets ? ['hero', 'rooms'] : ['hero', 'rooms', 'offers', 'menus', 'posts'];
    $prefix = $assets ? '/images/' : '/storage/';
    $map = [];
    $failed = 0;
    $lock = $apply ? fopen(storage_path("app/{$scope}-webp.lock"), 'c') : null;
    if ($apply && (!$lock || !flock($lock, LOCK_EX | LOCK_NB))) {
        $this->error('Another image optimization run is active, or the manifest directory is not writable.');
        return 1;
    }

    foreach ($folders as $folder) {
        foreach (glob("{$root}/{$folder}/*") ?: [] as $source) {
            if (!is_file($source) || !preg_match('/\.(jpe?g|png)$/i', $source)) {
                continue;
            }

            try {
                $name = basename($source);
                $widths = $folder === 'hero' ? [960, 1920] : ($folder === 'rooms' ? [640, 960, 1440] : [1440]);
                // Keep variants content-addressed, so caches never serve an older photo at a new URL.
                $hash = substr(hash_file('sha256', $source), 0, 10);
                $variants = [];
                foreach ($widths as $width) {
                    $webp = $optimizer->encode($source, $width, $folder === 'hero' ? 74 : 78, byWidth: true);
                    $actual = getimagesizefromstring($webp)[0];
                    if (strlen($webp) >= filesize($source) || isset($variants[$actual])) {
                        continue;
                    }
                    $output = "{$folder}/{$name}-{$hash}-{$actual}.webp";
                    if ($apply && !is_file("{$root}/{$output}")) {
                        $temp = tempnam(dirname("{$root}/{$output}"), '.webp-');
                        if (!$temp) {
                            throw new RuntimeException('Cannot create temporary file.');
                        }
                        try {
                            if (file_put_contents($temp, $webp) !== strlen($webp) || !chmod($temp, 0644) || !rename($temp, "{$root}/{$output}")) {
                                throw new RuntimeException('Cannot publish WebP file.');
                            }
                        } finally {
                            if (is_file($temp)) {
                                unlink($temp);
                            }
                        }
                    }
                    $variants[$actual] = $prefix . $output;
                    $this->line("{$folder}/{$name}: " . filesize($source) . ' → ' . strlen($webp) . " bytes ({$actual}w)");
                }
                if ($variants) {
                    $map[$prefix . "{$folder}/{$name}"] = $variants;
                }
            } catch (Throwable $e) {
                $this->warn(basename($source) . ': ' . $e->getMessage());
                $failed++;
            }
        }
    }

    if ($apply && !$failed) {
        // Publish only after all variants succeed. The original URLs remain untouched for rollback.
        \Illuminate\Support\Facades\File::replace($manifest, json_encode((object) $map, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR) . "\n");
    }
    if ($lock) {
        fclose($lock);
    }
    $this->info(count($map) . ($apply && !$failed ? ' image mappings published.' : ' image mappings planned; existing URL map unchanged.'));

    return $failed ? 1 : 0;
})->purpose('Create smaller WebP variants while preserving existing image URLs');
