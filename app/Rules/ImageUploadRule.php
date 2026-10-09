<?php
namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;

class ImageUploadRule implements ValidationRule
{
    public function validate(
        string $attribute,
        mixed $value,
        Closure $fail
    ): void {
        if (! $value instanceof UploadedFile) {
            $fail('الملف المرفوع غير صالح.');
            return;
        }

        if (! $value->isValid()) {
            $fail('تعذر رفع الصورة. حاول مرة أخرى.');
            return;
        }

        $allowedExtensions = [
            'jpg',
            'jpeg',
            'png',
            'webp',
        ];

        $extension = strtolower(
            $value->getClientOriginalExtension()
        );

        if (! in_array($extension, $allowedExtensions, true)) {
            $fail(
                'صيغة الصورة غير مدعومة. الصيغ المسموحة: JPG, JPEG, PNG, WebP.'
            );

            return;
        }

        if ($value->getSize() > 2 * 1024 * 1024) {
            $fail('حجم الصورة يجب ألا يتجاوز 2 ميجابايت.');
            return;
        }

        $imageInfo = @getimagesize(
            $value->getRealPath()
        );

        if ($imageInfo === false) {
            $fail('الملف المرفوع ليس صورة صالحة.');
            return;
        }

        $width = $imageInfo[0];
        $height = $imageInfo[1];

        if ($width > 2000 || $height > 2000) {
            $fail(
                'أبعاد الصورة يجب ألا تتجاوز 2000 × 2000 بكسل.'
            );

            return;
        }
    }
}
