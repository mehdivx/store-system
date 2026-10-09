<?php

namespace App\Http\Controllers;

use App\Models\Store;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

class FaviconController extends Controller
{
    public function show(): Response
    {
        $store = Store::query()->first();

        if (
            ! $store ||
            ! $store->logo_path ||
            ! Storage::disk('public')->exists($store->logo_path)
        ) {
            return $this->defaultFavicon();
        }

        $path = Storage::disk('public')->path($store->logo_path);

        $imageInfo = @getimagesize($path);

        if (! $imageInfo) {
            return $this->defaultFavicon();
        }

        $source = match ($imageInfo['mime']) {
            'image/jpeg' => @imagecreatefromjpeg($path),

            'image/png' => @imagecreatefrompng($path),

            'image/webp' => function_exists('imagecreatefromwebp')
                ? @imagecreatefromwebp($path)
                : false,

            default => false,
        };

        if (! $source) {
            return $this->defaultFavicon();
        }

        /*
        |--------------------------------------------------------------------------
        | حجم الفافيكون
        |--------------------------------------------------------------------------
        */

        $size = 256;

        /*
        |--------------------------------------------------------------------------
        | أبعاد الصورة الأصلية
        |--------------------------------------------------------------------------
        */

        $sourceWidth = imagesx($source);
        $sourceHeight = imagesy($source);

        /*
        |--------------------------------------------------------------------------
        | إنشاء Canvas مربع
        |--------------------------------------------------------------------------
        */

        $canvas = imagecreatetruecolor(
            $size,
            $size
        );

        imagealphablending(
            $canvas,
            false
        );

        imagesavealpha(
            $canvas,
            true
        );

        $transparent = imagecolorallocatealpha(
            $canvas,
            0,
            0,
            0,
            127
        );

        imagefill(
            $canvas,
            0,
            0,
            $transparent
        );

        /*
        |--------------------------------------------------------------------------
        | Cover
        |
        | الصورة تملأ المربع بالكامل.
        | إذا كانت مستطيلة، نقص الزائد من الأطراف.
        |--------------------------------------------------------------------------
        */

        $scale = max(
            $size / $sourceWidth,
            $size / $sourceHeight
        );

        $newWidth = (int) ceil(
            $sourceWidth * $scale
        );

        $newHeight = (int) ceil(
            $sourceHeight * $scale
        );

        $sourceX = (int) round(
            ($newWidth - $size) / 2
        );

        $sourceY = (int) round(
            ($newHeight - $size) / 2
        );

        /*
        |--------------------------------------------------------------------------
        | صورة مؤقتة بعد تطبيق Cover
        |--------------------------------------------------------------------------
        */

        $covered = imagecreatetruecolor(
            $newWidth,
            $newHeight
        );

        imagealphablending(
            $covered,
            false
        );

        imagesavealpha(
            $covered,
            true
        );

        imagefill(
            $covered,
            0,
            0,
            $transparent
        );

        imagecopyresampled(
            $covered,
            $source,
            0,
            0,
            0,
            0,
            $newWidth,
            $newHeight,
            $sourceWidth,
            $sourceHeight
        );

        /*
        |--------------------------------------------------------------------------
        | قص الجزء الأوسط
        |--------------------------------------------------------------------------
        */

        imagecopy(
            $canvas,
            $covered,
            0,
            0,
            $sourceX,
            $sourceY,
            $size,
            $size
        );

        /*
        |--------------------------------------------------------------------------
        | حذف الصورة الأصلية والمؤقتة
        |--------------------------------------------------------------------------
        */

        imagedestroy($source);
        imagedestroy($covered);

        /*
        |--------------------------------------------------------------------------
        | تحويل الصورة إلى دائرة كاملة
        |--------------------------------------------------------------------------
        */

        imagealphablending(
            $canvas,
            false
        );

        imagesavealpha(
            $canvas,
            true
        );

        $center = $size / 2;

        /*
        | نستخدم نصف قطر أقل بقليل من الحجم حتى تكون
        | الحواف نظيفة وما تبقى أي زوايا.
        */

        $radius = ($size / 2) - 1;

        for ($y = 0; $y < $size; $y++) {
            for ($x = 0; $x < $size; $x++) {

                $dx = ($x + 0.5) - $center;
                $dy = ($y + 0.5) - $center;

                $distanceSquared =
                    ($dx * $dx) +
                    ($dy * $dy);

                if (
                    $distanceSquared >
                    ($radius * $radius)
                ) {
                    imagesetpixel(
                        $canvas,
                        $x,
                        $y,
                        $transparent
                    );
                }
            }
        }

        /*
        |--------------------------------------------------------------------------
        | إخراج PNG
        |--------------------------------------------------------------------------
        */

        ob_start();

        imagepng(
            $canvas,
            null,
            6
        );

        $output = ob_get_clean();

        imagedestroy($canvas);

        return response($output)
            ->header(
                'Content-Type',
                'image/png'
            )
            ->header(
                'Cache-Control',
                'public, max-age=86400'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Fallback إذا ماكو شعار
    |--------------------------------------------------------------------------
    */

    private function defaultFavicon(): Response
    {
        $size = 256;

        $image = imagecreatetruecolor(
            $size,
            $size
        );

        imagealphablending(
            $image,
            false
        );

        imagesavealpha(
            $image,
            true
        );

        $transparent = imagecolorallocatealpha(
            $image,
            0,
            0,
            0,
            127
        );

        imagefill(
            $image,
            0,
            0,
            $transparent
        );

        imagealphablending(
            $image,
            true
        );

        $background = imagecolorallocate(
            $image,
            20,
            20,
            20
        );

        imagefilledellipse(
            $image,
            128,
            128,
            254,
            254,
            $background
        );

        ob_start();

        imagepng($image);

        $output = ob_get_clean();

        imagedestroy($image);

        return response($output)
            ->header(
                'Content-Type',
                'image/png'
            )
            ->header(
                'Cache-Control',
                'public, max-age=86400'
            );
    }
}