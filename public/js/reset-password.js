
document.addEventListener('DOMContentLoaded', function () {
    const toggleButtons = document.querySelectorAll(
        '[data-password-toggle]'
    );

    const eyeIcon = `
        <svg
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
        >
            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
            <circle cx="12" cy="12" r="3"/>
        </svg>
    `;

    const eyeOffIcon = `
        <svg
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
        >
            <path d="M3 3l18 18"/>
            <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
            <path d="M9.9 5.1A10.7 10.7 0 0 1 12 5c6.5 0 10 7 10 7a18.2 18.2 0 0 1-3.1 3.9"/>
            <path d="M6.1 6.1C3.5 8 2 12 2 12s3.5 7 10 7a10.7 10.7 0 0 0 4.1-.8"/>
        </svg>
    `;

    toggleButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            const inputId = button.getAttribute(
                'data-password-toggle'
            );

            const input = document.getElementById(inputId);

            if (!input) {
                return;
            }

            const shouldShow = input.type === 'password';

            input.type = shouldShow ? 'text' : 'password';

            button.setAttribute(
                'aria-label',
                shouldShow
                    ? 'إخفاء كلمة المرور'
                    : 'إظهار كلمة المرور'
            );

            button.setAttribute(
                'aria-pressed',
                shouldShow ? 'true' : 'false'
            );

            button.innerHTML = shouldShow
                ? eyeOffIcon
                : eyeIcon;
        });
    });
});
