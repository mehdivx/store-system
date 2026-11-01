
document.addEventListener('DOMContentLoaded', function () {
    const rows = Array.from(
        document.querySelectorAll('#inventoryBody tr')
    );

    const searchInput = document.getElementById('inventorySearch');
    const stockFilter = document.getElementById('stockFilter');
    const categoryFilter = document.getElementById('categoryFilter');
    const resetButton = document.getElementById('resetInventory');
    const inventoryTable = document.getElementById('inventoryTable');
    const emptyInventory = document.getElementById('emptyInventory');
    const visibleCount = document.getElementById('visibleCount');

    const totalProducts = document.getElementById('totalProducts');
    const availableProducts = document.getElementById('availableProducts');
    const lowProducts = document.getElementById('lowProducts');
    const outProducts = document.getElementById('outProducts');

    const modal = document.getElementById('stockModal');
    const closeModalButton = document.getElementById('closeStockModal');
    const modalProductName = document.getElementById('modalProductName');
    const modalProductIcon = document.getElementById('modalProductIcon');
    const modalCurrentStock = document.getElementById('modalCurrentStock');
    const newStockInput = document.getElementById('newStock');
    const saveStockButton = document.getElementById('saveStock');
    const toast = document.getElementById('inventoryToast');

    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        ?.getAttribute('content');

    let selectedRow = null;
    let toastTimeout = null;

    function getStatus(stock) {
        stock = Number(stock);

        if (stock <= 0) return 'out';
        if (stock <= 5) return 'low';

        return 'available';
    }

    function getStatusHTML(status) {
        const statuses = {
            out: {
                className: 'status-out',
                label: 'نافد'
            },
            low: {
                className: 'status-low',
                label: 'مخزون منخفض'
            },
            available: {
                className: 'status-available',
                label: 'متوفر'
            }
        };

        const current = statuses[status] || statuses.available;

        const badge = document.createElement('span');
        badge.className = `status-badge ${current.className}`;

        const dot = document.createElement('span');
        dot.className = 'status-dot';

        badge.append(dot, document.createTextNode(current.label));

        return badge;
    }

    function updateRow(row) {
        const stock = Number(row.dataset.stock);
        const status = getStatus(stock);

        const stockNumber = row.querySelector('.stock-number');
        const statusCell = row.querySelector('.status-cell');
        const bar = row.querySelector('.stock-bar-fill');

        if (stockNumber) {
            stockNumber.textContent = stock;
        }

        if (statusCell) {
            statusCell.replaceChildren(getStatusHTML(status));
        }

        if (bar) {
            const percentage = Math.min((stock / 30) * 100, 100);

            bar.style.width = `${Math.max(percentage, 0)}%`;
            bar.classList.remove('low', 'out');

            if (status === 'low') bar.classList.add('low');
            if (status === 'out') bar.classList.add('out');
        }
    }

    function updateStats() {
        let available = 0;
        let low = 0;
        let out = 0;

        rows.forEach(row => {
            const status = getStatus(row.dataset.stock);

            if (status === 'available') available++;
            if (status === 'low') low++;
            if (status === 'out') out++;
        });

        totalProducts.textContent = rows.length;
        availableProducts.textContent = available;
        lowProducts.textContent = low;
        outProducts.textContent = out;
    }

    function applyFilters() {
        const search = searchInput.value.trim().toLowerCase();
        const stockStatus = stockFilter.value;
        const category = categoryFilter.value;

        let visible = 0;

        rows.forEach(row => {
            const name = (row.dataset.name || '').toLowerCase();
            const sku = (row.dataset.sku || '').toLowerCase();
            const rowCategoryId = row.dataset.categoryId;
            const status = getStatus(row.dataset.stock);

            const matchesSearch =
                name.includes(search) || sku.includes(search);

            const matchesStatus =
                stockStatus === 'all' || stockStatus === status;

            const matchesCategory =
                category === 'all' || category === rowCategoryId;

            const show =
                matchesSearch && matchesStatus && matchesCategory;

            row.style.display = show ? '' : 'none';

            if (show) visible++;
        });

        visibleCount.textContent = `${visible} منتجات`;
        inventoryTable.style.display = visible === 0 ? 'none' : '';
        emptyInventory.style.display = visible === 0 ? 'block' : 'none';
    }

    function showToast(message) {
        if (!toast) return;

        toast.textContent = message;
        toast.classList.add('show');

        clearTimeout(toastTimeout);

        toastTimeout = setTimeout(() => {
            toast.classList.remove('show');
        }, 2200);
    }

    async function getErrorMessage(response) {
        try {
            const data = await response.json();

            if (data.message) return data.message;

            if (data.errors) {
                const firstError = Object.values(data.errors)
                    .flat()
                    .find(Boolean);

                if (firstError) return firstError;
            }
        } catch (error) {
            // الاستجابة ليست JSON صالحًا.
        }

        return 'حدث خطأ أثناء تحديث المخزون';
    }

    function requestHeaders() {
        const headers = {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        };

        if (csrfToken) {
            headers['X-CSRF-TOKEN'] = csrfToken;
        }

        return headers;
    }

    async function readProductResponse(response) {
        if (!response.ok) {
            showToast(await getErrorMessage(response));
            return null;
        }

        let data;

        try {
            data = await response.json();
        } catch (error) {
            showToast('تعذر قراءة استجابة الخادم');
            return null;
        }

        if (!data.product ||
            typeof data.product.stock === 'undefined') {
            showToast('الاستجابة من الخادم غير صحيحة');
            return null;
        }

        const stock = Number(data.product.stock);

        if (!Number.isInteger(stock) || stock < 0) {
            showToast('أعاد الخادم كمية مخزون غير صحيحة');
            return null;
        }

        return { ...data.product, stock };
    }

    window.quickStock = async function (button, amount) {
        const row = button.closest('tr');

        if (!row || ![-1, 1].includes(amount)) return;

        const currentStock = Number(row.dataset.stock);

        if (currentStock + amount < 0) {
            showToast('المخزون ما يكدر يصير أقل من صفر');
            return;
        }

        const adjustUrl = row.dataset.adjustUrl;

        if (!adjustUrl) {
            showToast('رابط تحديث المخزون غير موجود');
            return;
        }

        const actionButtons = row.querySelectorAll('.stock-action-btn');

        actionButtons.forEach(item => {
            item.disabled = true;
        });

        try {
            const response = await fetch(adjustUrl, {
                method: 'PATCH',
                headers: requestHeaders(),
                body: JSON.stringify({ amount })
            });

            const product = await readProductResponse(response);

            if (!product) return;

            row.dataset.stock = product.stock;

            updateRow(row);
            updateStats();
            applyFilters();

            showToast('تم تحديث المخزون');
        } catch (error) {
            showToast('تعذر الاتصال بالخادم');
        } finally {
            actionButtons.forEach(item => {
                item.disabled = false;
            });
        }
    };

    window.openStockModal = function (button) {
        selectedRow = button.closest('tr');

        if (!selectedRow) return;

        const stock = Number(selectedRow.dataset.stock);
        const name = selectedRow.dataset.name || 'المنتج';
        const image = selectedRow.querySelector('.product-image img');

        modalProductName.textContent = name;
        modalCurrentStock.textContent = stock;
        newStockInput.value = stock;

        modalProductIcon.replaceChildren();

        if (image) {
            const modalImage = document.createElement('img');

            modalImage.src = image.src;
            modalImage.alt = name;

            modalProductIcon.appendChild(modalImage);
        } else {
            modalProductIcon.textContent =
                selectedRow.querySelector('.product-image')?.textContent.trim() || '📦';
        }

        modal.classList.add('show');

        setTimeout(() => {
            newStockInput.focus();
            newStockInput.select();
        }, 50);
    };

    function closeStockModal() {
        modal.classList.remove('show');
        selectedRow = null;
        saveStockButton.disabled = false;
        saveStockButton.textContent = 'حفظ الكمية';
    }

    closeModalButton.addEventListener('click', closeStockModal);

    saveStockButton.addEventListener('click', async function () {
        if (!selectedRow) return;

        const value = Number(newStockInput.value);

        if (
            newStockInput.value.trim() === '' ||
            !Number.isInteger(value) ||
            value < 0
        ) {
            showToast('أدخل كمية صحيحة لا تقل عن صفر');
            return;
        }

        const updateUrl = selectedRow.dataset.updateUrl;

        if (!updateUrl) {
            showToast('رابط تحديث المخزون غير موجود');
            return;
        }

        const row = selectedRow;

        saveStockButton.disabled = true;
        saveStockButton.textContent = 'جاري الحفظ...';

        try {
            const response = await fetch(updateUrl, {
                method: 'PUT',
                headers: requestHeaders(),
                body: JSON.stringify({ stock: value })
            });

            const product = await readProductResponse(response);

            if (!product) return;

            row.dataset.stock = product.stock;

            updateRow(row);
            updateStats();
            applyFilters();

            closeStockModal();
            showToast('تم تحديث كمية المخزون بنجاح');
        } catch (error) {
            showToast('تعذر الاتصال بالخادم');
        } finally {
            saveStockButton.disabled = false;
            saveStockButton.textContent = 'حفظ الكمية';
        }
    });

    searchInput.addEventListener('input', applyFilters);
    stockFilter.addEventListener('change', applyFilters);
    categoryFilter.addEventListener('change', applyFilters);

    resetButton.addEventListener('click', function () {
        searchInput.value = '';
        stockFilter.value = 'all';
        categoryFilter.value = 'all';

        applyFilters();
    });

    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            closeStockModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (
            event.key === 'Escape' &&
            modal.classList.contains('show')
        ) {
            closeStockModal();
        }
    });

    rows.forEach(updateRow);

    updateStats();
    applyFilters();
});
