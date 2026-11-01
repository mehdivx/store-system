
document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    const config = document.getElementById('favorites-config');
    const grid = document.getElementById('favoritesGrid');
    const emptyState = document.getElementById('emptyFavorites');
    const count = document.getElementById('favoritesCount');
    const clearButton = document.getElementById('clearFavorites');

    const modal = document.getElementById('clearConfirmModal');
    const cancelButton = document.getElementById('cancelClear');
    const cancelTopButton = document.getElementById('cancelClearTop');
    const confirmButton = document.getElementById('confirmClear');

    if (!config || !grid || !emptyState || !count || !clearButton || !modal) {
        return;
    }

    const csrfToken = config.dataset.csrfToken;
    const loginUrl = config.dataset.loginUrl;
    const clearUrl = config.dataset.clearUrl;

    let totalFavorites = Number(config.dataset.initialCount) || 0;
    let clearInProgress = false;

    function updateCount(value) {
        totalFavorites = Math.max(0, Number(value) || 0);
        count.textContent = `(${totalFavorites})`;

        if (typeof window.updateFavoriteCount === 'function') {
            window.updateFavoriteCount(totalFavorites);
        }
    }

    function updateFavoritesState() {
        const cards = grid.querySelectorAll('.favorite-card');

        if (cards.length === 0) {
            grid.style.display = 'none';
            clearButton.style.display = 'none';
            emptyState.classList.add('show');
        } else {
            grid.style.display = '';
            clearButton.style.display = 'flex';
            emptyState.classList.remove('show');
        }

        count.textContent = `(${totalFavorites})`;
    }

    function openModal() {
        modal.classList.add('show');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';

        window.setTimeout(function () {
            confirmButton?.focus();
        }, 100);
    }

    function closeModal() {
        modal.classList.remove('show');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    async function sendDeleteRequest(url) {
        const response = await fetch(url, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        if (response.status === 401) {
            window.location.href = loginUrl;
            throw new Error('يجب تسجيل الدخول أولاً.');
        }

        if (response.status === 419) {
            throw new Error('انتهت صلاحية الجلسة. حدّث الصفحة وحاول مجدداً.');
        }

        let data = {};

        try {
            data = await response.json();
        } catch {
            throw new Error('استجابة الخادم غير صالحة.');
        }

        if (!response.ok) {
            throw new Error(data.message || 'تعذر تنفيذ الطلب.');
        }

        return data;
    }

    /*
    |--------------------------------------------------------------------------
    | Remove One Favorite
    |--------------------------------------------------------------------------
    */

    grid.addEventListener('click', async function (event) {
        const button = event.target.closest('.remove-favorite');

        if (!button || button.disabled || clearInProgress) {
            return;
        }

        const card = button.closest('.favorite-card');
        const url = button.dataset.destroyUrl;

        if (!card || !url) {
            return;
        }

        button.disabled = true;

        try {
            const data = await sendDeleteRequest(url);

            if (typeof data.favorite_count !== 'undefined') {
                updateCount(data.favorite_count);
            } else {
                updateCount(totalFavorites - 1);
            }

            card.style.opacity = '0';
            card.style.transform = 'scale(.95)';

            window.setTimeout(function () {
                card.remove();
                updateFavoritesState();
            }, 250);

        } catch (error) {
            button.disabled = false;
            console.error(error);
            window.alert(error.message || 'تعذر إزالة المنتج من المفضلة.');
        }
    });

    /*
    |--------------------------------------------------------------------------
    | Clear All Modal
    |--------------------------------------------------------------------------
    */

    clearButton.addEventListener('click', function () {
        if (grid.querySelector('.favorite-card')) {
            openModal();
        }
    });

    cancelButton?.addEventListener('click', closeModal);
    cancelTopButton?.addEventListener('click', closeModal);

    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            closeModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && modal.classList.contains('show')) {
            closeModal();
        }
    });

    /*
    |--------------------------------------------------------------------------
    | Clear All Favorites
    |--------------------------------------------------------------------------
    */

    confirmButton?.addEventListener('click', async function () {
        if (clearInProgress || !grid.querySelector('.favorite-card')) {
            return;
        }

        clearInProgress = true;

        confirmButton.disabled = true;

        if (cancelButton) cancelButton.disabled = true;
        if (cancelTopButton) cancelTopButton.disabled = true;

        grid.querySelectorAll('button').forEach(function (button) {
            button.disabled = true;
        });

        try {
            const data = await sendDeleteRequest(clearUrl);

            updateCount(data.favorite_count ?? 0);
            closeModal();

            const cards = Array.from(grid.querySelectorAll('.favorite-card'));

            cards.forEach(function (card, index) {
                window.setTimeout(function () {
                    card.style.opacity = '0';
                    card.style.transform = 'scale(.95)';
                }, index * 40);
            });

            window.setTimeout(function () {
                grid.innerHTML = '';
                updateFavoritesState();
            }, cards.length * 40 + 300);

        } catch (error) {
            console.error(error);
            window.alert(error.message || 'تعذر إزالة المفضلة.');

            grid.querySelectorAll('button').forEach(function (button) {
                button.disabled = false;
            });

        } finally {
            clearInProgress = false;
            confirmButton.disabled = false;

            if (cancelButton) cancelButton.disabled = false;
            if (cancelTopButton) cancelTopButton.disabled = false;
        }
    });

    /*
    |--------------------------------------------------------------------------
    | Initial State
    |--------------------------------------------------------------------------
    */

    updateFavoritesState();
});
