<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ImageService
{
    private const DISK = 'public';

    private const CATEGORY_DIRECTORY = 'categories';

    private const MAX_WIDTH = 1200;

    private const MAX_HEIGHT = 1200;

    private const QUALITY = 80;

    private ImageManager $manager;

    public function __construct()
    {
        $this->manager = new ImageManager(
            new Driver()
        );
    }

    /**
     * Store a processed public image.
     */
    public function storeCategoryImage(
        UploadedFile $file
    ): string {
        $image = $this->manager->read(
            $file->getRealPath()
        );

        /*
         * Use EXIF orientation when available.
         * Intervention handles this during orient().
         */
        $image->orient();

        /*
         * Do not enlarge smaller images.
         */
        $image->scaleDown(
            width: self::MAX_WIDTH,
            height: self::MAX_HEIGHT
        );

        /*
         * Convert the processed image to WebP.
         */
        $encoded = $image->toWebp(
            quality: self::QUALITY
        );

        /*
         * Generate an unpredictable filename.
         */
        $filename = Str::random(40) . '.webp';

        $path = self::CATEGORY_DIRECTORY . '/' . $filename;

        Storage::disk(self::DISK)->put(
            $path,
            (string) $encoded
        );

        return $path;
    }

    /**
     * Delete an image from public storage.
     */
    public function delete(?string $path): void
    {
        if (! $path) {
            return;
        }

        Storage::disk(self::DISK)->delete($path);
    }

    /**
     * Check whether an image exists.
     */
    public function exists(?string $path): bool
    {
        if (! $path) {
            return false;
        }

        return Storage::disk(self::DISK)->exists($path);
    }
}
