
document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    /*
    |--------------------------------------------------------------------------
    | Elements
    |--------------------------------------------------------------------------
    */

    const couponInput = document.getElementById('coupon_code');
    const couponButton = document.getElementById('check-coupon');
    const couponResult = document.getElementById('coupon-result');

    const couponSummaryRow = document.getElementById('coupon-summary-row');
    const couponSummaryDiscount = document.getElementById('coupon-summary-discount');

    const subtotalElement = document.getElementById('checkout-subtotal');
    const shippingElement = document.getElementById('checkout-shipping');
    const totalElement = document.getElementById('checkout-total');

    const checkoutForm = document.getElementById('checkout-form');
    const desktopSubmitButton = document.getElementById('desktop-submit-button');
    const mobileSubmitButton = document.getElementById('mobile-submit-button');

    /*
    |--------------------------------------------------------------------------
    | Configuration
    |--------------------------------------------------------------------------
    | تُمرر هذه القيم من ملف Blade عبر data attributes.
    */

    const checkoutConfig = document.getElementById('checkout-config');

    const originalSubtotal = Number(checkoutConfig?.dataset.subtotal ?? 0);
    const originalShipping = Number(checkoutConfig?.dataset.shipping ?? 0);
    const couponValidateUrl = checkoutConfig?.dataset.couponValidateUrl ?? '';

    /*
    |--------------------------------------------------------------------------
    | State
    |--------------------------------------------------------------------------
    */

    let appliedCoupon = null;
    let couponRequestInProgress = false;
    let checkoutSubmitting = false;

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    function formatPrice(value) {
        return new Intl.NumberFormat('en-US').format(value) + ' د.ع';
    }

    function showCouponMessage(message, type) {
        if (!couponResult) return;

        couponResult.textContent = message;
        couponResult.className = 'coupon-result ' + type;
    }

    function clearCoupon() {
        appliedCoupon = null;

        if (couponSummaryRow) {
            couponSummaryRow.style.display = 'none';
        }

        if (couponSummaryDiscount) {
            couponSummaryDiscount.textContent = '0 د.ع';
        }

        if (subtotalElement) {
            subtotalElement.textContent = formatPrice(originalSubtotal);
        }

        if (shippingElement) {
            shippingElement.textContent = formatPrice(originalShipping);
        }

        if (totalElement) {
            totalElement.textContent = formatPrice(
                originalSubtotal + originalShipping
            );
        }
    }

    function normalizeCouponInput() {
        if (couponInput) {
            couponInput.value = couponInput.value.trim().toUpperCase();
        }
    }

    function getCsrfToken() {
        return document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute('content') ?? '';
    }

    /*
    |--------------------------------------------------------------------------
    | Coupon Input
    |--------------------------------------------------------------------------
    */

    if (couponInput && couponButton && couponResult) {
        couponInput.addEventListener('input', function () {
            normalizeCouponInput();

            if (appliedCoupon) {
                clearCoupon();
            }

            couponResult.className = 'coupon-result';
            couponResult.textContent = '';
        });

        couponInput.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                couponButton.click();
            }
        });

        /*
        |--------------------------------------------------------------------------
        | Validate Coupon
        |--------------------------------------------------------------------------
        */

        couponButton.addEventListener('click', async function () {
            if (couponRequestInProgress) return;

            normalizeCouponInput();

            const code = couponInput.value;

            if (!code) {
                clearCoupon();
                showCouponMessage('اكتب كود الخصم أولاً.', 'error');
                return;
            }

            const pattern = /^[A-Z0-9_-]{3,30}$/;

            if (!pattern.test(code)) {
                clearCoupon();
                showCouponMessage('صيغة كود الخصم غير صحيحة.', 'error');
                return;
            }

            if (!couponValidateUrl) {
                showCouponMessage(
                    'تعذر تحديد رابط التحقق من الكوبون.',
                    'error'
                );
                return;
            }

            couponRequestInProgress = true;
            couponButton.disabled = true;
            couponButton.textContent = 'جاري التحقق...';

            try {
                const response = await fetch(couponValidateUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken(),
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify({
                        coupon_code: code,
                    }),
                });

                let data = {};

                try {
                    data = await response.json();
                } catch {
                    throw new Error('استجابة الخادم غير صالحة.');
                }

                if (!response.ok) {
                    const message =
                        data.errors?.coupon_code?.[0] ||
                        data.message ||
                        'تعذر التحقق من الكوبون.';

                    clearCoupon();
                    showCouponMessage(message, 'error');
                    return;
                }

                if (!data.valid) {
                    clearCoupon();
                    showCouponMessage(
                        data.message || 'كود الخصم غير صالح.',
                        'error'
                    );
                    return;
                }

                const discount = Math.max(
                    0,
                    Number(data.discount) || 0
                );

                const subtotal = Number.isFinite(Number(data.subtotal))
                    ? Number(data.subtotal)
                    : originalSubtotal;

                const shipping = Number.isFinite(Number(data.shipping_fee))
                    ? Number(data.shipping_fee)
                    : originalShipping;

                const total = Math.max(
                    0,
                    subtotal + shipping - discount
                );

                appliedCoupon = {
                    code: data.code || code,
                    discount,
                    subtotal,
                    shipping,
                    total,
                };

                if (subtotalElement) {
                    subtotalElement.textContent = formatPrice(subtotal);
                }

                if (shippingElement) {
                    shippingElement.textContent = formatPrice(shipping);
                }

                if (couponSummaryDiscount) {
                    couponSummaryDiscount.textContent =
                        '-' + formatPrice(discount);
                }

                if (couponSummaryRow) {
                    couponSummaryRow.style.display = 'flex';
                }

                if (totalElement) {
                    totalElement.textContent = formatPrice(total);
                }

                showCouponMessage(
                    'تم تطبيق الكوبون. الخصم: ' + formatPrice(discount),
                    'success'
                );
            } catch (error) {
                clearCoupon();

                showCouponMessage(
                    error.message || 'تعذر الاتصال بالخادم. حاول مرة أخرى.',
                    'error'
                );
            } finally {
                couponRequestInProgress = false;
                couponButton.disabled = false;
                couponButton.textContent = 'تحقق';
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Prevent Duplicate Checkout Submission
    |--------------------------------------------------------------------------
    */

    if (checkoutForm) {
        checkoutForm.addEventListener('submit', function (event) {
            if (checkoutSubmitting) {
                event.preventDefault();
                return;
            }

            checkoutSubmitting = true;

            if (desktopSubmitButton) {
                desktopSubmitButton.disabled = true;
                desktopSubmitButton.textContent = 'جاري إنشاء الطلب...';
            }

            if (mobileSubmitButton) {
                mobileSubmitButton.disabled = true;
                mobileSubmitButton.textContent = 'جاري إنشاء الطلب...';
            }
        });
    }
});
