
document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    const form = document.getElementById('forgotForm');
    const resetButton = document.getElementById('resetButton');

    if (!form || !resetButton) {
        return;
    }

    let submitting = false;

    form.addEventListener('submit', function (event) {
        // منع إرسال النموذج أكثر من مرة بالنقر المتكرر.
        if (submitting) {
            event.preventDefault();
            return;
        }

        // دع المتصفح يتحقق من الحقول المطلوبة وصيغة البريد أولاً.
        if (!form.checkValidity()) {
            return;
        }

        submitting = true;
        resetButton.classList.add('loading');
        resetButton.setAttribute('aria-busy', 'true');
        resetButton.disabled = true;
    });
});
