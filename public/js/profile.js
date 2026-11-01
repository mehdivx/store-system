
document.addEventListener('DOMContentLoaded', function () {
    const profileForm = document.getElementById('profileForm');
    const successModal = document.getElementById('successModal');
    const passwordModal = document.getElementById('passwordModal');
    const passwordModalClose = document.getElementById('passwordModalClose');
    const changePasswordForm = document.getElementById('changePasswordForm');

    let previousFocus = null;

    function getCsrfToken(form) {
        return form?.querySelector('input[name="_token"]')?.value || '';
    }

    async function readResponse(response) {
        const contentType = response.headers.get('content-type') || '';

        if (contentType.includes('application/json')) {
            return await response.json();
        }

        return {
            message: response.ok
                ? 'تم تنفيذ العملية بنجاح'
                : 'حدث خطأ أثناء تنفيذ العملية'
        };
    }

    function showModal(modal) {
        if (!modal) return;

        previousFocus = document.activeElement;
        modal.style.display = 'flex';
    }

    function hideModal(modal) {
        if (!modal) return;

        modal.style.display = 'none';

        if (previousFocus && typeof previousFocus.focus === 'function') {
            previousFocus.focus();
        }
    }

    function showSuccess(title, message) {
        if (!successModal) return;

        const titleElement = successModal.querySelector('h3');
        const messageElement = successModal.querySelector('p');

        if (titleElement) {
            titleElement.textContent = title;
        }

        if (messageElement) {
            messageElement.textContent = message || '';
        }

        showModal(successModal);
    }

    function clearProfileErrors() {
        document.querySelectorAll('.profile-field-error').forEach(function (error) {
            error.textContent = '';
        });

        document.querySelectorAll('#profileForm input').forEach(function (input) {
            input.classList.remove('input-error');
            input.removeAttribute('aria-invalid');
        });
    }

    function showProfileError(inputId, errorId, message) {
        const input = document.getElementById(inputId);
        const error = document.getElementById(errorId);

        if (input) {
            input.classList.add('input-error');
            input.setAttribute('aria-invalid', 'true');
        }

        if (error) {
            error.textContent = message;
        }
    }

    function clearPasswordErrors() {
        document.querySelectorAll('.password-error').forEach(function (error) {
            error.textContent = '';
        });

        document.querySelectorAll('#changePasswordForm input').forEach(function (input) {
            input.classList.remove('input-error');
            input.removeAttribute('aria-invalid');
        });
    }

    function showPasswordError(inputId, errorId, message) {
        const input = document.getElementById(inputId);
        const error = document.getElementById(errorId);

        if (input) {
            input.classList.add('input-error');
            input.setAttribute('aria-invalid', 'true');
        }

        if (error) {
            error.textContent = message;
        }
    }

    function editProfile() {
        const nameInput = document.getElementById('name');

        if (!nameInput) return;

        nameInput.focus();

        nameInput.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });
    }

    function changePassword() {
        if (!passwordModal || !changePasswordForm) return;

        clearPasswordErrors();
        changePasswordForm.reset();

        changePasswordForm.querySelectorAll('.password-toggle').forEach(function (button) {
            const target = document.getElementById(button.dataset.target);

            if (target) {
                target.type = 'password';
            }

            button.textContent = '👁';
            button.setAttribute('aria-label', 'إظهار كلمة المرور');
        });

        showModal(passwordModal);

        window.setTimeout(function () {
            document.getElementById('currentPassword')?.focus();
        }, 100);
    }

    function closePasswordModal() {
        hideModal(passwordModal);
        clearPasswordErrors();

        if (changePasswordForm) {
            changePasswordForm.reset();
        }
    }

    // Keep the existing inline onclick handlers working.
    window.editProfile = editProfile;
    window.changePassword = changePassword;
    window.closeModal = function () {
        hideModal(successModal);
    };

    // Profile information update.
    profileForm?.addEventListener('submit', async function (event) {
        event.preventDefault();

        clearProfileErrors();

        const button = this.querySelector('.save-btn');

        if (!button) return;

        const originalButtonText = button.textContent;

        button.disabled = true;
        button.textContent = 'جاري الحفظ...';

        try {
            const response = await fetch(this.action, {
                method: 'PUT',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken(this),
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    name: document.getElementById('name')?.value.trim() || '',
                    phone: document.getElementById('phone')?.value.trim() || '',
                    email: document.getElementById('email')?.value || ''
                })
            });

            const data = await readResponse(response);

            if (!response.ok) {
                if (data.errors) {
                    if (data.errors.name) {
                        showProfileError('name', 'nameError', data.errors.name[0]);
                    }

                    if (data.errors.phone) {
                        showProfileError('phone', 'phoneError', data.errors.phone[0]);
                    }

                    if (data.errors.email) {
                        showProfileError('email', 'emailError', data.errors.email[0]);
                    }

                    const firstInvalidInput = document.querySelector(
                        '#profileForm .input-error'
                    );

                    firstInvalidInput?.focus();
                    return;
                }

                throw new Error(data.message || 'حدث خطأ أثناء حفظ المعلومات.');
            }

            // Update the visible profile only when the server returns user data.
            if (data.user) {
                const headerTitle = document.querySelector('.profile-header-title');
                const profileName = document.querySelector('.profile-name');
                const profileAvatar = document.querySelector('.profile-avatar');
                const profileEmail = document.querySelector('.profile-info p');

                if (headerTitle) {
                    headerTitle.textContent = `مرحباً بك، ${data.user.name} 👋`;
                }

                if (profileName) {
                    profileName.textContent = data.user.name;
                }

                if (profileAvatar) {
                    profileAvatar.textContent =
                        data.user.initial ||
                        Array.from(data.user.name || '')[0] ||
                        '';
                }

                if (profileEmail) {
                    profileEmail.textContent = data.user.email;
                }

                if (data.user.name) {
                    const nameInput = document.getElementById('name');

                    if (nameInput) {
                        nameInput.value = data.user.name;
                    }
                }

                if (data.user.phone !== undefined) {
                    const phoneInput = document.getElementById('phone');

                    if (phoneInput) {
                        phoneInput.value = data.user.phone || '';
                    }
                }
            }

            showSuccess(
                'تم الحفظ بنجاح',
                data.message || 'تم تحديث معلومات حسابك بنجاح'
            );
        } catch (error) {
            window.alert(error.message || 'حدث خطأ أثناء حفظ المعلومات.');
        } finally {
            button.disabled = false;
            button.textContent = originalButtonText;
        }
    });

    // Password modal controls.
    passwordModalClose?.addEventListener('click', closePasswordModal);

    // Clicking the backdrop does not close the password modal.
    passwordModal?.addEventListener('click', function (event) {
        if (event.target === passwordModal) {
            event.stopPropagation();
        }
    });

    // Toggle password visibility.
    document.querySelectorAll('.password-toggle').forEach(function (button) {
        button.addEventListener('click', function () {
            const input = document.getElementById(this.dataset.target);

            if (!input) return;

            const showPassword = input.type === 'password';

            input.type = showPassword ? 'text' : 'password';

            this.textContent = showPassword ? '🙈' : '👁';

            this.setAttribute(
                'aria-label',
                showPassword ? 'إخفاء كلمة المرور' : 'إظهار كلمة المرور'
            );
        });
    });

    // Client-side password checks. Server-side validation remains authoritative.
    function validatePassword(password) {
        if (password.length < 12) {
            return 'كلمة المرور يجب أن تحتوي على 12 حرفاً على الأقل';
        }

        if (!/[a-z]/.test(password)) {
            return 'يجب أن تحتوي كلمة المرور على حرف صغير واحد على الأقل';
        }

        if (!/[A-Z]/.test(password)) {
            return 'يجب أن تحتوي كلمة المرور على حرف كبير واحد على الأقل';
        }

        if (!/[0-9]/.test(password)) {
            return 'يجب أن تحتوي كلمة المرور على رقم واحد على الأقل';
        }

        if (!/[^A-Za-z0-9]/.test(password)) {
            return 'يجب أن تحتوي كلمة المرور على رمز واحد على الأقل';
        }

        return null;
    }

    // Password update.
    changePasswordForm?.addEventListener('submit', async function (event) {
        event.preventDefault();

        clearPasswordErrors();

        const currentPassword = document.getElementById('currentPassword')?.value || '';
        const newPassword = document.getElementById('newPassword')?.value || '';
        const confirmPassword = document.getElementById('confirmPassword')?.value || '';

        let valid = true;

        if (!currentPassword) {
            showPasswordError(
                'currentPassword',
                'currentPasswordError',
                'يرجى كتابة كلمة المرور الحالية'
            );

            valid = false;
        }

        if (!newPassword) {
            showPasswordError(
                'newPassword',
                'newPasswordError',
                'يرجى كتابة كلمة المرور الجديدة'
            );

            valid = false;
        } else {
            const passwordError = validatePassword(newPassword);

            if (passwordError) {
                showPasswordError(
                    'newPassword',
                    'newPasswordError',
                    passwordError
                );

                valid = false;
            }
        }

        if (!confirmPassword) {
            showPasswordError(
                'confirmPassword',
                'confirmPasswordError',
                'يرجى إعادة كتابة كلمة المرور الجديدة'
            );

            valid = false;
        } else if (newPassword !== confirmPassword) {
            showPasswordError(
                'confirmPassword',
                'confirmPasswordError',
                'كلمتا المرور غير متطابقتين'
            );

            valid = false;
        }

        if (!valid) return;

        const submitButton = document.getElementById('changePasswordSubmit');

        if (!submitButton) return;

        const originalButtonText = submitButton.textContent;

        submitButton.disabled = true;
        submitButton.textContent = 'جاري تغيير كلمة المرور...';

        try {
            const response = await fetch(this.action, {
                method: 'PUT',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken(this),
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    current_password: currentPassword,
                    new_password: newPassword,
                    new_password_confirmation: confirmPassword
                })
            });

            const data = await readResponse(response);

            if (!response.ok) {
                if (data.errors) {
                    if (data.errors.current_password) {
                        showPasswordError(
                            'currentPassword',
                            'currentPasswordError',
                            data.errors.current_password[0]
                        );
                    }

                    if (data.errors.new_password) {
                        showPasswordError(
                            'newPassword',
                            'newPasswordError',
                            data.errors.new_password[0]
                        );
                    }

                    if (data.errors.new_password_confirmation) {
                        showPasswordError(
                            'confirmPassword',
                            'confirmPasswordError',
                            data.errors.new_password_confirmation[0]
                        );
                    }

                    const firstInvalidInput = document.querySelector(
                        '#changePasswordForm .input-error'
                    );

                    firstInvalidInput?.focus();
                    return;
                }

                throw new Error(data.message || 'تعذر تغيير كلمة المرور.');
            }

            hideModal(passwordModal);
            this.reset();
            clearPasswordErrors();

            this.querySelectorAll('.password-toggle').forEach(function (button) {
                button.textContent = '👁';
                button.setAttribute('aria-label', 'إظهار كلمة المرور');
            });

            showSuccess(
                'تم تغيير كلمة المرور',
                data.message || 'تم تغيير كلمة المرور بنجاح'
            );
        } catch (error) {
            window.alert(error.message || 'تعذر تغيير كلمة المرور.');
        } finally {
            submitButton.disabled = false;
            submitButton.textContent = originalButtonText;
        }
    });

    // Close success modal when clicking its backdrop.
    successModal?.addEventListener('click', function (event) {
        if (event.target === successModal) {
            hideModal(successModal);
        }
    });

    // Keep Escape from closing the password modal, as in the original page.
    document.addEventListener('keydown', function (event) {
        if (
            event.key === 'Escape' &&
            passwordModal &&
            passwordModal.style.display === 'flex'
        ) {
            event.preventDefault();
            event.stopPropagation();
        }
    });
});
