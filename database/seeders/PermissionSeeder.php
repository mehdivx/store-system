<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            [
                'name' => 'عرض الأقسام',
                'slug' => 'categories.view',
                'description' => 'السماح بعرض الأقسام',
            ],
            [
                'name' => 'إنشاء الأقسام',
                'slug' => 'categories.create',
                'description' => 'السماح بإنشاء الأقسام',
            ],
            [
                'name' => 'تعديل الأقسام',
                'slug' => 'categories.update',
                'description' => 'السماح بتعديل الأقسام',
            ],
            [
                'name' => 'حذف الأقسام',
                'slug' => 'categories.delete',
                'description' => 'السماح بحذف الأقسام',
            ],
            [
                'name' => 'تغيير ظهور الأقسام',
                'slug' => 'categories.toggle',
                'description' => 'السماح بإظهار وإخفاء الأقسام',
            ],

            [
                'name' => 'عرض المنتجات',
                'slug' => 'products.view',
                'description' => 'السماح بعرض المنتجات',
            ],
            [
                'name' => 'إنشاء المنتجات',
                'slug' => 'products.create',
                'description' => 'السماح بإنشاء المنتجات',
            ],
            [
                'name' => 'تعديل المنتجات',
                'slug' => 'products.update',
                'description' => 'السماح بتعديل المنتجات',
            ],
            [
                'name' => 'حذف المنتجات',
                'slug' => 'products.delete',
                'description' => 'السماح بحذف المنتجات',
            ],
            [
                'name' => 'تغيير ظهور المنتجات',
                'slug' => 'products.toggle',
                'description' => 'السماح بإظهار وإخفاء المنتجات',
            ],

            // Inventory
            [
                'name' => 'عرض المخزون',
                'slug' => 'inventory.view',
                'description' => 'السماح بعرض وإدارة صفحة المخزون',
            ],
            [
                'name' => 'تعديل المخزون',
                'slug' => 'inventory.update',
                'description' => 'السماح بتعديل كميات المخزون',
            ],
            [
    'slug' => 'discounts.view',
    'name' => 'عرض الخصومات',
    'description' => 'السماح بعرض الخصومات',
],

[
    'slug' => 'discounts.create',
    'name' => 'إنشاء الخصومات',
    'description' => 'السماح بإنشاء الخصومات',
],

[
    'slug' => 'discounts.update',
    'name' => 'تعديل الخصومات',
    'description' => 'السماح بتعديل الخصومات',
],

[
    'slug' => 'discounts.delete',
    'name' => 'حذف الخصومات',
    'description' => 'السماح بحذف الخصومات',
],

[
    'slug' => 'discounts.toggle',
    'name' => 'تشغيل وإيقاف الخصومات',
    'description' => 'السماح بتشغيل وإيقاف الخصومات',
],
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['slug' => $permission['slug']],
                [
                    'name' => $permission['name'],
                    'description' => $permission['description'],
                ]
            );
        }
    }
}