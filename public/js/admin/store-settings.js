

    /*
    |--------------------------------------------------------------------------
    | Elements
    |--------------------------------------------------------------------------
    */

    const settingsForm =
        document.getElementById('settingsForm');

    const logoInput =
        document.getElementById('logoInput');

    const logoPreview =
        document.getElementById('logoPreview');

    const logoPlaceholder =
        document.getElementById('logoPlaceholder');

    const saveButton =
        document.getElementById('saveSettings');

    const resetButton =
        document.getElementById('resetSettings');

    const saveToast =
        document.getElementById('saveToast');

    const saveToastIcon =
        document.getElementById('saveToastIcon');

    const saveToastTitle =
        document.getElementById('saveToastTitle');

    const saveToastMessage =
        document.getElementById('saveToastMessage');

    const saveToastClose =
        document.getElementById('saveToastClose');

    let saveToastTimer = null;


    /*
    |--------------------------------------------------------------------------
    | Logo Preview
    |--------------------------------------------------------------------------
    */

    logoInput.addEventListener(
        'change',
        function () {

            const file = this.files[0];

            if (!file) {
                return;
            }

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!allowedTypes.includes(file.type)) {

                this.value = '';

                showMessage(
                    'صيغة الشعار غير مدعومة.',
                    true
                );

                return;
            }

            if (
                file.size >
                2 * 1024 * 1024
            ) {

                this.value = '';

                showMessage(
                    'حجم الشعار يجب ألا يتجاوز 2 ميجابايت.',
                    true
                );

                return;
            }

            const reader =
                new FileReader();

            reader.onload =
                function (event) {

                    logoPreview.src =
                        event.target.result;

                    logoPreview.style.display =
                        'block';

                    logoPlaceholder.style.display =
                        'none';
                };

            reader.readAsDataURL(file);
        }
    );


    /*
    |--------------------------------------------------------------------------
    | Show Toast
    |--------------------------------------------------------------------------
    */

    function showMessage(
        message,
        isError = false
    ) {

        clearTimeout(saveToastTimer);

        saveToast.classList.toggle(
            'error',
            isError
        );


        if (isError) {

            saveToastIcon.textContent =
                '×';

            saveToastTitle.textContent =
                'تعذر الحفظ';

        } else {

            saveToastIcon.textContent =
                '✓';

            saveToastTitle.textContent =
                'تم الحفظ';
        }


        saveToastMessage.textContent =
            message;


        saveToast.classList.add(
            'show'
        );


        saveToastTimer =
            setTimeout(
                function () {

                    saveToast.classList.remove(
                        'show'
                    );

                },
                3000
            );
    }


    /*
    |--------------------------------------------------------------------------
    | Close Toast
    |--------------------------------------------------------------------------
    */

    saveToastClose.addEventListener(
        'click',
        function () {

            clearTimeout(
                saveToastTimer
            );

            saveToast.classList.remove(
                'show'
            );
        }
    );


    /*
    |--------------------------------------------------------------------------
    | Save Settings
    |--------------------------------------------------------------------------
    */

    settingsForm.addEventListener(
        'submit',
        async function (event) {

            event.preventDefault();


            saveButton.disabled =
                true;

            saveButton.textContent =
                'جاري الحفظ...';


            const formData =
                new FormData(settingsForm);


            try {

                const response =
                    await fetch(
                        settingsForm.action,
                        {
                            method: 'POST',

                            body: formData,

                            headers: {
                                'Accept':
                                    'application/json'
                            }
                        }
                    );


                const data =
                    await response.json();


                if (!response.ok) {

                    let message =
                        data.message ||
                        'تعذر حفظ الإعدادات.';


                    if (
                        response.status === 422 &&
                        data.errors
                    ) {

                        const firstError =
                            Object.values(
                                data.errors
                            )[0];


                        if (
                            Array.isArray(firstError) &&
                            firstError.length > 0
                        ) {

                            message =
                                firstError[0];
                        }
                    }


                    throw new Error(
                        message
                    );
                }


                /*
                |--------------------------------------------------------------------------
                | Success Toast
                |--------------------------------------------------------------------------
                */

                showMessage(
                    data.message ||
                    'تم حفظ إعدادات المتجر بنجاح.'
                );


                /*
                |--------------------------------------------------------------------------
                | Replace Current Logo
                |--------------------------------------------------------------------------
                */

                if (
                    data.store &&
                    data.store.logo_path
                ) {

                    logoPreview.src =
                        '/storage/' +
                        data.store.logo_path;

                    logoPreview.style.display =
                        'block';

                    logoPlaceholder.style.display =
                        'none';
                }

            } catch (error) {

                showMessage(
                    error.message ||
                    'حدث خطأ غير متوقع. حاول مرة أخرى.',
                    true
                );

            } finally {

                saveButton.disabled =
                    false;

                saveButton.textContent =
                    'حفظ التغييرات';
            }

        }
    );


    /*
    |--------------------------------------------------------------------------
    | Reset
    |--------------------------------------------------------------------------
    */

    resetButton.addEventListener(
        'click',
        function () {

            const confirmed =
                confirm(
                    'هل تريد إلغاء التغييرات الحالية وإعادة تحميل البيانات المحفوظة؟'
                );


            if (!confirmed) {
                return;
            }


            window.location.reload();
        }
    );
