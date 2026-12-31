<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Intervention\Image\Laravel\Facades\Image;
use RuntimeException;

class HomeImageController extends Controller
{
    private const PRESETS = [
        'product' => ['directory' => 'uploads/products', 'width' => 640, 'height' => 640],
        'category' => ['directory' => 'uploads/categories', 'width' => 800, 'height' => 800],
        'occasion' => ['directory' => 'uploads/categories', 'width' => 900, 'height' => 900],
        'testimonial' => ['directory' => 'uploads/testimonials', 'width' => 240, 'height' => 240],
        'blog' => ['directory' => 'uploads/banners', 'width' => 700, 'height' => 500],
        'banner' => ['directory' => 'uploads/banners', 'width' => 1920, 'height' => 1200],
        'instagram' => [
            'directory' => 'assets/front/8thniqjewells/assets/img/follow',
            'width' => 600,
            'height' => 400,
        ],
    ];

    public function show(Request $request, string $preset)
    {
        abort_unless(isset(self::PRESETS[$preset]), 404);

        $relativePath = $request->query('path');
        abort_unless(is_string($relativePath) && $relativePath !== '', 404);

        $relativePath = str_replace('\\', '/', $relativePath);
        $presetConfig = self::PRESETS[$preset];
        $sourceDirectory = realpath(public_path($presetConfig['directory']));
        abort_unless($sourceDirectory !== false, 404);

        $sourcePath = realpath(
            $sourceDirectory . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath)
        );
        $sourcePrefix = rtrim($sourceDirectory, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
        abort_unless(
            $sourcePath !== false
                && str_starts_with($sourcePath, $sourcePrefix)
                && is_file($sourcePath),
            404
        );
        $canonicalRelativePath = substr($sourcePath, strlen($sourcePrefix));

        $imageInfo = getimagesize($sourcePath);
        abort_unless(
            $imageInfo !== false
                && in_array($imageInfo[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)
                && ($imageInfo[0] * $imageInfo[1]) <= 50000000,
            415
        );

        $cacheKey = hash('sha256', implode('|', [
            $preset,
            $canonicalRelativePath,
            filemtime($sourcePath),
            filesize($sourcePath),
        ]));
        $cacheDirectory = public_path('uploads/home-image-cache');
        $cachePath = $cacheDirectory . DIRECTORY_SEPARATOR . $cacheKey . '.webp';

        if (!is_file($cachePath)) {
            File::ensureDirectoryExists($cacheDirectory);
            $temporaryPath = $cachePath . '.' . bin2hex(random_bytes(8)) . '.tmp';
            $this->ensureImageMemoryLimit();

            try {
                Image::read($sourcePath)
                    ->scaleDown(width: $presetConfig['width'], height: $presetConfig['height'])
                    ->toWebp(quality: 78)
                    ->save($temporaryPath);

                if (!is_file($cachePath) && !rename($temporaryPath, $cachePath) && !is_file($cachePath)) {
                    throw new RuntimeException('Could not save the optimized homepage image.');
                }
            } finally {
                if (is_file($temporaryPath)) {
                    File::delete($temporaryPath);
                }
            }
        }

        return response()->file($cachePath, [
            'Cache-Control' => 'public, max-age=3600',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function ensureImageMemoryLimit(): void
    {
        $memoryLimit = ini_get('memory_limit');
        if ($memoryLimit === false) {
            throw new RuntimeException('Could not read PHP memory limit for homepage image processing.');
        }

        if ($memoryLimit === '-1') {
            return;
        }

        $unit = strtolower(substr(trim($memoryLimit), -1));
        $multiplier = match ($unit) {
            'g' => 1024 ** 3,
            'm' => 1024 ** 2,
            'k' => 1024,
            default => 1,
        };

        if (
            (int) $memoryLimit * $multiplier < 512 * 1024 * 1024
            && ini_set('memory_limit', '512M') === false
        ) {
            throw new RuntimeException('PHP must allow 512M of memory to generate homepage image variants.');
        }
    }
}
