
/* =========================================================
   AUTH STATE
========================================================= */

const config = document.getElementById('offersConfig');

const isAuthenticated =
    config?.dataset.authenticated === '1';

const isEmailVerified =
    config?.dataset.emailVerified === '1';

const loginUrl =
    config?.dataset.loginUrl ?? '/login';

const verificationUrl =
    config?.dataset.verificationUrl ?? '/email/verify';

const csrfToken =
    config?.dataset.csrfToken ?? '';


/* =========================================================
   TOAST
   يستخدم للمفضلة فقط
========================================================= */

const toast =
    document.getElementById('offersToast');

const toastIcon =
    document.getElementById('offersToastIcon');

const toastTitle =
    document.getElementById('offersToastTitle');

const toastMessage =
    document.getElementById('offersToastMessage');

const toastClose =
    document.getElementById('offersToastClose');

let toastTimer = null;


function showOffersToast(
    message,
    type = 'success',
    title = null
) {
    if (!toast) {
        return;
    }

    clearTimeout(toastTimer);

    toast.classList.remove('error');

    if (type === 'error') {
        toast.classList.add('error');

        if (toastIcon) {
            toastIcon.textContent = '!';
        }

        if (toastTitle) {
            toastTitle.textContent =
                title || 'تعذر تنفيذ العملية';
        }
    } else {
        if (toastIcon) {
            toastIcon.textContent = '✓';
        }

        if (toastTitle) {
            toastTitle.textContent =
                title || 'تمت العملية';
        }
    }

    if (toastMessage) {
        toastMessage.textContent = message;
    }

    toast.classList.add('show');

    toastTimer = setTimeout(function () {
        toast.classList.remove('show');
    }, 3000);
}


/* =========================================================
   UPDATE ALL FAVORITE BUTTONS
========================================================= */

function updateOfferFavoriteButtons(
    productId,
    favorited
) {
    document
        .querySelectorAll('.offer-favorite')
        .forEach(function (button) {
            if (button.dataset.productId !== productId) {
                return;
            }

            if (favorited) {
                button.classList.add('active');

                button.textContent = '♥';

                button.setAttribute(
                    'aria-label',
                    'إزالة المنتج من المفضلة'
                );
            } else {
                button.classList.remove('active');

                button.textContent = '♡';

                button.setAttribute(
                    'aria-label',
                    'إضافة المنتج إلى المفضلة'
                );
            }
        });
}


/* =========================================================
   FAVORITES
========================================================= */

document
    .querySelectorAll('.offer-favorite')
    .forEach(function (button) {
        button.addEventListener(
            'click',
            async function (event) {
                event.preventDefault();
                event.stopPropagation();

                /* =========================
                   GUEST
                ========================= */

                if (!isAuthenticated) {
                    window.location.href = loginUrl;
                    return;
                }

                /* =========================
                   EMAIL NOT VERIFIED
                ========================= */

                if (!isEmailVerified) {
                    window.location.href = verificationUrl;
                    return;
                }

                /* =========================
                   PREVENT DOUBLE CLICK
                ========================= */

                if (button.disabled) {
                    return;
                }

                const productId =
                    button.dataset.productId;

                if (!productId) {
                    showOffersToast(
                        'تعذر تحديد المنتج',
                        'error'
                    );

                    return;
                }

                const isFavorite =
                    button.classList.contains('active');

                const url = isFavorite
                    ? button.dataset.destroyUrl
                    : button.dataset.storeUrl;

                if (!url) {
                    showOffersToast(
                        'تعذر تنفيذ العملية حالياً',
                        'error'
                    );

                    return;
                }

                button.disabled = true;

                try {
                    const response = await fetch(url, {
                        method: isFavorite ? 'DELETE' : 'POST',

                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    /* =========================
                       AUTH / CSRF
                    ========================= */

                    if (
                        response.status === 401 ||
                        response.status === 419
                    ) {
                        window.location.href = loginUrl;
                        return;
                    }

                    let data = {};

                    try {
                        data = await response.json();
                    } catch (jsonError) {
                        throw new Error(
                            'تعذر قراءة استجابة الخادم'
                        );
                    }

                    if (!response.ok) {
                        throw new Error(
                            data.message ||
                            'تعذر تنفيذ العملية'
                        );
                    }

                    /* =========================
                       UPDATE BUTTON
                    ========================= */

                    updateOfferFavoriteButtons(
                        productId,
                        Boolean(data.favorited)
                    );

                    /* =========================
                       UPDATE NAVBAR COUNT
                    ========================= */

                    if (
                        typeof data.favorite_count !== 'undefined' &&
                        typeof window.updateFavoriteCount === 'function'
                    ) {
                        window.updateFavoriteCount(
                            data.favorite_count
                        );
                    }

                    /* =========================
                       TOAST
                    ========================= */

                    if (data.favorited) {
                        showOffersToast(
                            data.message ||
                            'تمت إضافة المنتج إلى المفضلة'
                        );
                    } else {
                        showOffersToast(
                            data.message ||
                            'تمت إزالة المنتج من المفضلة'
                        );
                    }
                } catch (error) {
                    showOffersToast(
                        error.message ||
                        'تعذر تنفيذ العملية حالياً',
                        'error'
                    );
                } finally {
                    button.disabled = false;
                }
            }
        );
    });


/* =========================================================
   TOAST CLOSE
========================================================= */

if (toast && toastClose) {
    toastClose.addEventListener('click', function () {
        clearTimeout(toastTimer);

        toast.classList.remove('show');
    });
}
