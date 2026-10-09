<?php

namespace App\Http\Requests\Admin;

use App\Models\Coupon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateCouponRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin') === true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'code' => strtoupper(
                trim((string) $this->input('code'))
            ),
        ]);
    }

    public function rules(): array
    {
        $coupon = $this->route('coupon');

        $couponId = $coupon instanceof Coupon
            ? $coupon->getKey()
            : $coupon;

        return [
            'code' => [
                'required',
                'string',
                'max:30',
                'regex:/^[A-Z0-9_-]{3,30}$/',
                Rule::unique(
                    'coupons',
                    'code'
                )->ignore($couponId),
            ],

            'type' => [
                'required',
                'in:percentage,fixed',
            ],

            'value' => [
                'required',
                'integer',
                'min:1',
            ],

            'minimum_order' => [
                'required',
                'integer',
                'min:0',
            ],

            'usage_limit' => [
                'required',
                'integer',
                'min:1',
            ],

            'customer_usage_limit' => [
                'required',
                'integer',
                'min:1',
            ],

            'starts_at' => [
                'required',
                'date_format:Y-m-d',
            ],

            'ends_at' => [
                'required',
                'date_format:Y-m-d',
            ],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {

                if (
                    $this->filled('starts_at') &&
                    $this->filled('ends_at')
                ) {
                    if (
                        $this->input('ends_at') <
                        $this->input('starts_at')
                    ) {
                        $validator->errors()->add(
                            'ends_at',
                            'تاريخ الانتهاء يجب أن يكون بعد أو مساوي لتاريخ البداية.'
                        );
                    }
                }

                if (
                    $this->input('type') === 'percentage' &&
                    $this->filled('value') &&
                    (int) $this->input('value') > 100
                ) {
                    $validator->errors()->add(
                        'value',
                        'نسبة الخصم يجب أن تكون بين 1 و100.'
                    );
                }
            },
        ];
    }
}