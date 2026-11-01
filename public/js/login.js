
document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    const password = document.getElementById('password');
    const passwordToggle = document.getElementById('passwordToggle');
    const form = document.getElementById('loginForm');
    const loginButton = document.getElementById('loginButton');

    // إظهار وإخفاء كلمة المرور
    if (password && passwordToggle) {
        passwordToggle.addEventListener('click', function () {
            const isPasswordHidden = password.type === 'password';

            password.type = isPasswordHidden ? 'text' : 'password';

            passwordToggle.textContent = isPasswordHidden ? '🙈' : '👁️';

            passwordToggle.setAttribute(
                'aria-label',
                isPasswordHidden
                    ? 'إخفاء كلمة المرور'
                    : 'إظهار كلمة المرور'
            );
        });
    }

    // منع تكرار إرسال النموذج وإظهار حالة التحميل
    if (form && loginButton) {
        let submitting = false;

        form.addEventListener('submit', function (event) {
            if (submitting) {
                event.preventDefault();
                return;
            }

            // اترك تحقق HTML الطبيعي يعمل
            if (!form.checkValidity()) {
                return;
            }

            submitting = true;

            loginButton.classList.add('loading');
            loginButton.disabled = true;
            loginButton.setAttribute('aria-busy', 'true');
        });
    }
});
