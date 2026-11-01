<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class DemoProductsSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'الإلكترونيات',
                'slug' => 'electronics',
                'icon' => '📱',
                'count' => 140,
                'items' => [
                    ['هاتف ذكي', 250000],
                    ['سماعة لاسلكية', 35000],
                    ['شاحن سريع', 15000],
                    ['لوحة مفاتيح', 30000],
                    ['فأرة حاسوب', 12000],
                    ['شاشة حاسوب', 180000],
                    ['ساعة ذكية', 65000],
                    ['كاميرا رقمية', 220000],
                    ['مكبر صوت', 45000],
                    ['قرص تخزين خارجي', 55000],
                ],
            ],
            [
                'name' => 'الملابس والأحذية',
                'slug' => 'clothing-shoes',
                'icon' => '👕',
                'count' => 140,
                'items' => [
                    ['قميص قطني', 20000],
                    ['بنطال جينز', 35000],
                    ['حذاء رياضي', 55000],
                    ['حذاء يومي', 40000],
                    ['سترة شتوية', 65000],
                    ['تيشيرت', 15000],
                    ['حقيبة ظهر', 30000],
                    ['محفظة جلدية', 25000],
                    ['حزام جلدي', 18000],
                    ['ملابس رياضية', 45000],
                ],
            ],
            [
                'name' => 'المنزل والمطبخ',
                'slug' => 'home-kitchen',
                'icon' => '🏠',
                'count' => 140,
                'items' => [
                    ['خلاط كهربائي', 45000],
                    ['غلاية ماء', 25000],
                    ['طقم أواني مطبخ', 75000],
                    ['مصباح منزلي', 12000],
                    ['مروحة كهربائية', 55000],
                    ['آلة تحضير القهوة', 85000],
                    ['منظم أدوات', 18000],
                    ['وعاء تخزين', 10000],
                    ['ميزان مطبخ', 20000],
                    ['مكواة ملابس', 35000],
                ],
            ],
            [
                'name' => 'الساعات والإكسسوارات',
                'slug' => 'watches-accessories',
                'icon' => '⌚',
                'count' => 100,
                'items' => [
                    ['ساعة يد', 45000],
                    ['نظارة شمسية', 30000],
                    ['سوار أنيق', 15000],
                    ['قلادة', 25000],
                    ['خاتم', 18000],
                    ['محفظة نقود', 22000],
                    ['حقيبة يد', 50000],
                    ['سلسلة مفاتيح', 8000],
                    ['حامل ساعة', 12000],
                    ['حافظة بطاقات', 14000],
                ],
            ],
            [
                'name' => 'الجمال والعناية الشخصية',
                'slug' => 'beauty-personal-care',
                'icon' => '🧴',
                'count' => 100,
                'items' => [
                    ['عطر', 35000],
                    ['شامبو', 12000],
                    ['كريم مرطب', 18000],
                    ['غسول وجه', 15000],
                    ['فرشاة شعر', 10000],
                    ['مجفف شعر', 45000],
                    ['مجموعة عناية بالبشرة', 55000],
                    ['مرآة تجميل', 20000],
                    ['ماكينة حلاقة', 30000],
                    ['حقيبة مستحضرات', 25000],
                ],
            ],
            [
                'name' => 'الرياضة والسفر',
                'slug' => 'sports-travel',
                'icon' => '⚽',
                'count' => 100,
                'items' => [
                    ['حقيبة سفر', 65000],
                    ['حقيبة رياضية', 35000],
                    ['كرة قدم', 25000],
                    ['بساط تمارين', 30000],
                    ['قارورة ماء رياضية', 12000],
                    ['حبل قفز', 10000],
                    ['أوزان رياضية', 45000],
                    ['حذاء رياضي', 55000],
                    ['خيمة رحلات', 120000],
                    ['مصباح تخييم', 22000],
                ],
            ],
            [
                'name' => 'الأطفال والألعاب',
                'slug' => 'kids-toys',
                'icon' => '🧸',
                'count' => 100,
                'items' => [
                    ['لعبة تعليمية', 18000],
                    ['سيارة ألعاب', 12000],
                    ['دمية أطفال', 20000],
                    ['مكعبات تركيب', 25000],
                    ['حقيبة مدرسية', 30000],
                    ['لعبة ألغاز', 15000],
                    ['كرة أطفال', 10000],
                    ['لوحة رسم', 22000],
                    ['لعبة إلكترونية', 35000],
                    ['مجموعة أدوات مدرسية', 14000],
                ],
            ],
            [
                'name' => 'الكتب والقرطاسية',
                'slug' => 'books-stationery',
                'icon' => '📚',
                'count' => 60,
                'items' => [
                    ['دفتر ملاحظات', 5000],
                    ['قلم حبر', 3000],
                    ['مجموعة أقلام', 8000],
                    ['حقيبة كتب', 25000],
                    ['منظم مكتبي', 12000],
                    ['آلة حاسبة', 18000],
                    ['دفتر رسم', 7000],
                    ['مصباح مكتب', 15000],
                    ['ملف مستندات', 6000],
                    ['لوحة كتابة', 22000],
                ],
            ],
            [
                'name' => 'السيارات ومستلزماتها',
                'slug' => 'automotive',
                'icon' => '🚗',
                'count' => 60,
                'items' => [
                    ['شاحن سيارة', 12000],
                    ['حامل هاتف للسيارة', 10000],
                    ['منظم مقعد سيارة', 18000],
                    ['مكنسة سيارة', 35000],
                    ['كاميرا سيارة', 65000],
                    ['غطاء مقود', 15000],
                    ['مصباح سيارة', 22000],
                    ['منفاخ إطارات', 45000],
                    ['منظف سيارات', 10000],
                    ['حقيبة أدوات سيارة', 30000],
                ],
            ],
            [
                'name' => 'منتجات متنوعة',
                'slug' => 'miscellaneous',
                'icon' => '🛍️',
                'count' => 60,
                'items' => [
                    ['مصباح يدوي', 12000],
                    ['مظلة مطر', 15000],
                    ['حافظة طعام', 10000],
                    ['وسادة سفر', 18000],
                    ['منظم أغراض', 12000],
                    ['قارورة حرارية', 20000],
                    ['ميزان رقمي', 22000],
                    ['حقيبة متعددة الاستخدام', 28000],
                    ['أداة متعددة الوظائف', 25000],
                    ['مصباح طوارئ', 18000],
                ],
            ],
        ];

        $variants = [
            'الإصدار 01',
            'الإصدار 02',
            'الإصدار 03',
            'الإصدار 04',
            'الإصدار 05',
            'الإصدار 06',
            'الإصدار 07',
            'الإصدار 08',
            'الإصدار 09',
            'الإصدار 10',
            'الإصدار 11',
            'الإصدار 12',
            'الإصدار 13',
            'الإصدار 14',
        ];

        $total = array_sum(array_column($categories, 'count'));

        if ($total !== 1000) {
            throw new RuntimeException('The product distribution must equal 1000.');
        }

        $disk = Storage::disk('public');

        // Verify all images before creating any products.
        for ($number = 1; $number <= 1000; $number++) {
            $imagePath = sprintf('products/demo/%04d.jpg', $number);

            if (! $disk->exists($imagePath)) {
                throw new RuntimeException(
                    "Missing demo product image: {$imagePath}"
                );
            }
        }

        DB::transaction(function () use ($categories, $variants) {
            $number = 0;

            foreach ($categories as $categoryData) {
                $category = Category::firstOrCreate(
                    ['slug' => $categoryData['slug']],
                    [
                        'name' => $categoryData['name'],
                        'description' => 'مجموعة متنوعة من منتجات '
                            . $categoryData['name'] . '.',
                        'icon' => $categoryData['icon'],
                        'sort_order' => 1,
                        'is_visible' => true,
                    ]
                );

                for ($i = 0; $i < $categoryData['count']; $i++) {
                    $number++;

                    $itemIndex = $i % count($categoryData['items']);
                    $variantIndex = intdiv(
                        $i,
                        count($categoryData['items'])
                    );

                    $item = $categoryData['items'][$itemIndex];
                    $variant = $variants[$variantIndex];

                    $price = $item[1] + (($variantIndex % 4) * 1000);
                    $sku = sprintf('DEMO-%04d', $number);

                    $name = $item[0] . ' - ' . $variant;

                    $description = sprintf(
                        'منتج %s ضمن قسم %s. يتميز بتصميم عملي واستخدام مناسب للاحتياجات اليومية. رقم المنتج: %04d.',
                        $item[0],
                        $categoryData['name'],
                        $number
                    );

                    Product::firstOrCreate(
                        ['sku' => $sku],
                        [
                            'category_id' => $category->getKey(),
                            'name' => $name,
                            'slug' => 'demo-product-' . sprintf('%04d', $number),
                            'description' => $description,
                            'price' => $price,
                            'old_price' => $number % 4 === 0
                                ? (int) round($price * 1.15)
                                : null,
                            'stock' => 5 + (($number * 13) % 46),
                            'reserved_stock' => 0,
                            'image_path' => sprintf(
                                'products/demo/%04d.jpg',
                                $number
                            ),
                            'icon' => null,
                            'is_featured' => $number % 25 === 0,
                            'is_visible' => true,
                        ]
                    );
                }
            }
        });

        $this->command->info('Demo products seeding completed.');
        $this->command->info('Total products processed: 1000');
    }
}
