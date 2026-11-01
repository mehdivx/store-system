
document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    const form = document.getElementById('registerForm');
    const name = document.getElementById('name');
    const email = document.getElementById('email');
    const phone = document.getElementById('phone');
    const password = document.getElementById('password');
    const passwordConfirmation = document.getElementById('password_confirmation');
    const terms = document.getElementById('terms');

    const nameError = document.getElementById('nameError');
    const emailError = document.getElementById('emailError');
    const phoneError = document.getElementById('phoneError');
    const passwordError = document.getElementById('passwordError');
    const confirmPasswordError = document.getElementById('confirmPasswordError');
    const termsError = document.getElementById('termsError');

    const passwordToggle = document.getElementById('passwordToggle');
    const confirmPasswordToggle = document.getElementById('confirmPasswordToggle');

    const passwordStrength = document.getElementById('passwordStrength');
    const strengthText = document.getElementById('strengthText');

    const registerButton = document.getElementById('registerButton');
    const formMessage = document.getElementById('formMessage');

    if (
        !form || !name || !email || !phone || !password ||
        !passwordConfirmation || !terms || !registerButton
    ) {
        return;
    }

    const fields = [
        [name, nameError],
        [email, emailError],
        [phone, phoneError],
        [password, passwordError],
        [passwordConfirmation, confirmPasswordError]
    ];

    let submitting = false;

    function setupPasswordToggle(input, button, label) {
        if (!input || !button) return;

        button.addEventListener('click', function () {
            const showPassword = input.type === 'password';

            input.type = showPassword ? 'text' : 'password';
            button.textContent = showPassword ? '🙈' : '👁️';

            button.setAttribute(
                'aria-label',
                showPassword ? `إخفاء ${label}` : `إظهار ${label}`
            );

            button.setAttribute('aria-pressed', String(showPassword));
        });
    }

    setupPasswordToggle(password, passwordToggle, 'كلمة المرور');
    setupPasswordToggle(
        passwordConfirmation,
        confirmPasswordToggle,
        'تأكيد كلمة المرور'
    );

    function updatePasswordStrength() {
        if (!passwordStrength || !strengthText) return;

        const value = password.value;

        passwordStrength.classList.remove(
            'weak', 'medium', 'good', 'strong'
        );

        if (!value) {
            passwordStrength.classList.remove('visible');
            strengthText.textContent = '';
            return;
        }

        passwordStrength.classList.add('visible');

        let score = 0;

        if (value.length >= 12) score++;
        if (/[a-z]/.test(value)) score++;
        if (/[A-Z]/.test(value)) score++;
        if (/[0-9]/.test(value)) score++;
        if (/[^A-Za-z0-9]/.test(value)) score++;

        if (score <= 2) {
            passwordStrength.classList.add('weak');
            strengthText.textContent = 'كلمة المرور ضعيفة';
        } else if (score === 3) {
            passwordStrength.classList.add('medium');
            strengthText.textContent = 'كلمة المرور متوسطة';
        } else if (score === 4) {
            passwordStrength.classList.add('good');
            strengthText.textContent = 'كلمة المرور جيدة';
        } else {
            passwordStrength.classList.add('strong');
            strengthText.textContent = 'كلمة المرور قوية';
        }
    }

    password.addEventListener('input', updatePasswordStrength);

    function clearError(input, errorElement) {
        input.addEventListener('input', function () {
            if (errorElement) errorElement.textContent = '';
            input.classList.remove('input-error');
        });
    }

    fields.forEach(function ([input, errorElement]) {
        clearError(input, errorElement);
    });

    if (terms && termsError) {
        terms.addEventListener('change', function () {
            termsError.textContent = '';
        });
    }

    function showError(input, errorElement, message) {
        if (errorElement) errorElement.textContent = message;
        input.classList.add('input-error');
    }

    function resetErrors() {
        fields.forEach(function ([input, errorElement]) {
            input.classList.remove('input-error');
            if (errorElement) errorElement.textContent = '';
        });

        if (termsError) termsError.textContent = '';

        if (formMessage) {
            formMessage.className = 'form-message';
            formMessage.textContent = '';
        }
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();

        if (submitting) return;

        resetErrors();

        let valid = true;

        const nameValue = name.value.trim();
        const emailValue = email.value.trim();
        const phoneValue = phone.value.trim().replace(/[\s-]/g, '');

        if (!nameValue) {
            showError(name, nameError, 'يرجى إدخال الاسم الكامل');
            valid = false;
        } else if (nameValue.length < 3) {
            showError(name, nameError, 'الاسم يجب أن يكون 3 أحرف على الأقل');
            valid = false;
        }

        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (!emailValue) {
            showError(email, emailError, 'يرجى إدخال البريد الإلكتروني');
            valid = false;
        } else if (!emailPattern.test(emailValue)) {
            showError(email, emailError, 'يرجى إدخال بريد إلكتروني صحيح');
            valid = false;
        }

        const phonePattern = /^(07\d{9}|009647\d{9}|\+9647\d{9})$/;

        if (!phoneValue) {
            showError(phone, phoneError, 'يرجى إدخال رقم الهاتف');
            valid = false;
        } else if (!phonePattern.test(phoneValue)) {
            showError(phone, phoneError, 'يرجى إدخال رقم عراقي صحيح');
            valid = false;
        }

        if (!password.value) {
            showError(password, passwordError, 'يرجى إدخال كلمة المرور');
            valid = false;
        } else if (password.value.length < 12) {
            showError(
                password,
                passwordError,
                'كلمة المرور يجب أن تكون 12 حرفًا على الأقل'
            );
            valid = false;
        }

        if (!passwordConfirmation.value) {
            showError(
                passwordConfirmation,
                confirmPasswordError,
                'يرجى تأكيد كلمة المرور'
            );
            valid = false;
        } else if (passwordConfirmation.value !== password.value) {
            showError(
                passwordConfirmation,
                confirmPasswordError,
                'كلمتا المرور غير متطابقتين'
            );
            valid = false;
        }

        if (!terms.checked) {
            if (termsError) {
                termsError.textContent = 'يجب الموافقة على الشروط والأحكام';
            }
            valid = false;
        }

        if (!valid) {
            if (formMessage) {
                formMessage.className = 'form-message error';
                formMessage.textContent =
                    'راجع البيانات المطلوبة وحاول مرة ثانية.';
            }
            return;
        }

        submitting = true;

        registerButton.classList.add('loading');
        registerButton.disabled = true;
        registerButton.setAttribute('aria-busy', 'true');

        // إرسال النموذج إلى Laravel بالطريقة المعتادة.
        // لا تُخزّن كلمة المرور في المتصفح.
        form.submit();
    });
});
