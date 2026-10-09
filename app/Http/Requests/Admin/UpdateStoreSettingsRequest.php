<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStoreSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:150',
            ],

            'site_name' => [
                'nullable',
                'string',
                'max:150',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'phone' => [
                'nullable',
                'string',
                'max:30',
            ],

            'whatsapp' => [
                'nullable',
                'string',
                'max:30',
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
            ],

            'address' => [
                'nullable',
                'string',
                'max:255',
            ],

            /*
            |--------------------------------------------------------------------------
            | Social Media
            |--------------------------------------------------------------------------
            */

            'instagram_url' => [
                'nullable',
                'url',
                'max:500',
            ],

            'facebook_url' => [
                'nullable',
                'url',
                'max:500',
            ],

            'tiktok_url' => [
                'nullable',
                'url',
                'max:500',
            ],

            'telegram_url' => [
                'nullable',
                'url',
                'max:500',
            ],

            'x_url' => [
                'nullable',
                'url',
                'max:500',
            ],

            /*
            |--------------------------------------------------------------------------
            | Legal Pages
            |--------------------------------------------------------------------------
            */

            'terms' => [
                'nullable',
                'string',
            ],

            'privacy_policy' => [
                'nullable',
                'string',
            ],

            /*
            |--------------------------------------------------------------------------
            | Store Settings
            |--------------------------------------------------------------------------
            */

            'currency' => [
                'required',
                'string',
                'in:IQD,USD',
            ],

            'delivery_fee' => [
                'required',
                'integer',
                'min:0',
                'max:100000000',
            ],

            'minimum_order' => [
                'required',
                'integer',
                'min:0',
                'max:100000000',
            ],

            'accept_orders' => [
                'nullable',
                'boolean',
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],

            /*
            |--------------------------------------------------------------------------
            | Logo
            |--------------------------------------------------------------------------
            */

            'logo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'اسم المتجر',
            'site_name' => 'اسم الموقع',
            'description' => 'وصف المتجر',
            'phone' => 'رقم الهاتف',
            'whatsapp' => 'رقم WhatsApp',
            'email' => 'البريد الإلكتروني',
            'address' => 'العنوان',

            'instagram_url' => 'رابط Instagram',
            'facebook_url' => 'رابط Facebook',
            'tiktok_url' => 'رابط TikTok',
            'telegram_url' => 'رابط Telegram',
            'x_url' => 'رابط X',

            'terms' => 'الشروط والأحكام',
            'privacy_policy' => 'سياسة الخصوصية',

            'currency' => 'العملة',
            'delivery_fee' => 'أجور التوصيل',
            'minimum_order' => 'الحد الأدنى للطلب',
            'accept_orders' => 'استقبال الطلبات',
            'is_active' => 'ظهور المتجر',
            'logo' => 'شعار المتجر',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'اسم المتجر مطلوب.',

            'email.email' => 'البريد الإلكتروني غير صالح.',

            'instagram_url.url' => 'رابط Instagram غير صالح.',
            'facebook_url.url' => 'رابط Facebook غير صالح.',
            'tiktok_url.url' => 'رابط TikTok غير صالح.',
            'telegram_url.url' => 'رابط Telegram غير صالح.',
            'x_url.url' => 'رابط X غير صالح.',

            'currency.in' => 'العملة المختارة غير صالحة.',

            'delivery_fee.integer' =>
                'أجور التوصيل يجب أن تكون رقماً صحيحاً.',

            'delivery_fee.min' =>
                'أجور التوصيل لا يمكن أن تكون سالبة.',

            'minimum_order.integer' =>
                'الحد الأدنى للطلب يجب أن يكون رقماً صحيحاً.',

            'minimum_order.min' =>
                'الحد الأدنى للطلب لا يمكن أن يكون سالباً.',

            'logo.image' =>
                'الملف المرفوع يجب أن يكون صورة.',

            'logo.mimes' =>
                'صيغة الشعار يجب أن تكون JPG أو PNG أو WebP.',

            'logo.max' =>
                'حجم الشعار يجب ألا يتجاوز 2 ميجابايت.',
        ];
    }
}