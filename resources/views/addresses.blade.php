@extends('layouts.app')

@section('title', 'عناويني')

@section('content')

<div class="addresses-page">

    <div class="page-header">
        <div>
            <div class="breadcrumb">
                <a href="/">الرئيسية</a>
                <span>/</span>
                <span>عناويني</span>
            </div>

            <h1>عناويني</h1>
            <p>إدارة عناوين التوصيل الخاصة بك</p>
        </div>

        <button class="add-address-btn" onclick="openAddressModal()">
            <span>+</span>
            إضافة عنوان
        </button>
    </div>


    <div class="addresses-grid" id="addressesGrid">

        <!-- Address 1 -->
        <div class="address-card default-address" data-id="1">

            <div class="address-card-header">
                <div class="address-title">
                    <span class="address-icon">⌂</span>

                    <div>
                        <h3>البيت</h3>
                        <span class="default-badge">العنوان الافتراضي</span>
                    </div>
                </div>

                <div class="address-actions">
                    <button onclick="editAddress(1)" title="تعديل">✎</button>
                    <button onclick="deleteAddress(1)" title="حذف">×</button>
                </div>
            </div>

            <div class="address-info">

                <div class="info-row">
                    <span>👤</span>
                    <p>محمد مسلم</p>
                </div>

                <div class="info-row">
                    <span>📞</span>
                    <p>0770 123 4567</p>
                </div>

                <div class="info-row">
                    <span>📍</span>
                    <p>البصرة - الجزائر - شارع 14 تموز قرب المستشفى</p>
                </div>

                <div class="info-row">
                    <span>📝</span>
                    <p>الطابق الثاني</p>
                </div>

            </div>

            <button class="default-button active">
                ✓ العنوان الافتراضي
            </button>

        </div>


        <!-- Address 2 -->
        <div class="address-card" data-id="2">

            <div class="address-card-header">
                <div class="address-title">
                    <span class="address-icon">⌂</span>

                    <div>
                        <h3>العمل</h3>
                    </div>
                </div>

                <div class="address-actions">
                    <button onclick="editAddress(2)" title="تعديل">✎</button>
                    <button onclick="deleteAddress(2)" title="حذف">×</button>
                </div>
            </div>

            <div class="address-info">

                <div class="info-row">
                    <span>👤</span>
                    <p>محمد مسلم</p>
                </div>

                <div class="info-row">
                    <span>📞</span>
                    <p>0770 123 4567</p>
                </div>

                <div class="info-row">
                    <span>📍</span>
                    <p>البصرة - العشار - شارع الوطن</p>
                </div>

                <div class="info-row">
                    <span>📝</span>
                    <p>قرب السوق</p>
                </div>

            </div>

            <button class="default-button" onclick="setDefaultAddress(2)">
                جعل العنوان افتراضي
            </button>

        </div>

    </div>


    <!-- Empty State -->
    <div class="empty-addresses" id="emptyAddresses" style="display:none;">
        <div class="empty-icon">📍</div>

        <h2>ما عندك عناوين محفوظة</h2>

        <p>
            أضف عنوانك حتى تقدر تستخدمه بسهولة عند إتمام الطلب
        </p>

        <button onclick="openAddressModal()">
            إضافة عنوان
        </button>
    </div>

</div>


<!-- Address Modal -->
<div class="modal-overlay" id="addressModal">

    <div class="address-modal">

        <div class="modal-header">
            <div>
                <h2 id="modalTitle">إضافة عنوان جديد</h2>
                <p>أدخل معلومات عنوان التوصيل</p>
            </div>

            <button class="close-modal" onclick="closeAddressModal()">×</button>
        </div>


        <form id="addressForm">

            <input type="hidden" id="addressId">


            <div class="form-grid">

                <div class="form-group">
                    <label>الاسم الكامل</label>

                    <input
                        type="text"
                        id="fullName"
                        placeholder="مثال: محمد مسلم"
                        required
                    >
                </div>


                <div class="form-group">
                    <label>رقم الهاتف</label>

                    <input
                        type="tel"
                        id="phone"
                        placeholder="07xxxxxxxxx"
                        required
                    >
                </div>


                <div class="form-group">
                    <label>المحافظة</label>

                    <select id="province" required>

                        <option value="">اختر المحافظة</option>

                        <option>البصرة</option>
                        <option>بغداد</option>
                        <option>ذي قار</option>
                        <option>ميسان</option>
                        <option>واسط</option>
                        <option>الديوانية</option>
                        <option>المثنى</option>
                        <option>بابل</option>
                        <option>كربلاء</option>
                        <option>النجف</option>
                        <option>الأنبار</option>
                        <option>نينوى</option>
                        <option>صلاح الدين</option>
                        <option>كركوك</option>
                        <option>ديالى</option>
                        <option>أربيل</option>
                        <option>السليمانية</option>
                        <option>دهوك</option>
                        <option>حلبجة</option>

                    </select>
                </div>


                <div class="form-group">
                    <label>المدينة / المنطقة</label>

                    <input
                        type="text"
                        id="city"
                        placeholder="مثال: الجزائر"
                        required
                    >
                </div>


                <div class="form-group full-width">
                    <label>العنوان بالتفصيل</label>

                    <textarea
                        id="address"
                        rows="3"
                        placeholder="الشارع، المحلة، الزقاق، رقم الدار..."
                        required
                    ></textarea>
                </div>


                <div class="form-group full-width">
                    <label>ملاحظة إضافية <span>(اختياري)</span></label>

                    <input
                        type="text"
                        id="note"
                        placeholder="مثال: قرب المستشفى"
                    >
                </div>

            </div>


            <label class="default-checkbox">

                <input type="checkbox" id="makeDefault">

                <span>
                    جعل هذا العنوان افتراضي
                </span>

            </label>


            <div class="modal-actions">

                <button
                    type="button"
                    class="cancel-btn"
                    onclick="closeAddressModal()"
                >
                    إلغاء
                </button>

                <button type="submit" class="save-btn">
                    حفظ العنوان
                </button>

            </div>

        </form>

    </div>

</div>


<style>

* {
    box-sizing: border-box;
}

.addresses-page {
    max-width: 1180px;
    margin: 0 auto;
    padding: 35px 20px 70px;
    direction: rtl;
}


/* Header */

.page-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 35px;
}

.breadcrumb {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #888;
    font-size: 14px;
    margin-bottom: 15px;
}

.breadcrumb a {
    color: #555;
    text-decoration: none;
}

.page-header h1 {
    margin: 0 0 8px;
    font-size: 32px;
    color: #171717;
}

.page-header p {
    margin: 0;
    color: #777;
    font-size: 15px;
}

.add-address-btn {
    border: none;
    background: #111827;
    color: white;
    padding: 13px 20px;
    border-radius: 12px;
    cursor: pointer;
    font-size: 15px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: .2s;
}

.add-address-btn:hover {
    transform: translateY(-2px);
    background: #000;
}

.add-address-btn span {
    font-size: 22px;
    line-height: 1;
}


/* Grid */

.addresses-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
}

.address-card {
    background: white;
    border: 1px solid #e8e8e8;
    border-radius: 18px;
    padding: 22px;
    box-shadow: 0 5px 20px rgba(0,0,0,.04);
    transition: .2s;
}

.address-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 28px rgba(0,0,0,.07);
}

.default-address {
    border-color: #111827;
}


/* Card Header */

.address-card-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 22px;
}

.address-title {
    display: flex;
    align-items: center;
    gap: 12px;
}

.address-icon {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    background: #f3f4f6;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 21px;
}

.address-title h3 {
    margin: 0 0 6px;
    font-size: 17px;
    color: #171717;
}

.default-badge {
    display: inline-block;
    background: #eef2ff;
    color: #3730a3;
    padding: 4px 9px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
}

.address-actions {
    display: flex;
    gap: 5px;
}

.address-actions button {
    width: 34px;
    height: 34px;
    border: 1px solid #e5e5e5;
    background: white;
    border-radius: 9px;
    cursor: pointer;
    font-size: 17px;
    color: #555;
    transition: .2s;
}

.address-actions button:hover {
    background: #f5f5f5;
}


/* Info */

.address-info {
    display: flex;
    flex-direction: column;
    gap: 13px;
    margin-bottom: 20px;
}

.info-row {
    display: flex;
    align-items: flex-start;
    gap: 10px;
}

.info-row span {
    width: 22px;
    flex-shrink: 0;
}

.info-row p {
    margin: 0;
    color: #555;
    font-size: 14px;
    line-height: 1.7;
}


/* Default Button */

.default-button {
    width: 100%;
    border: 1px solid #ddd;
    background: white;
    color: #555;
    padding: 11px;
    border-radius: 10px;
    cursor: pointer;
    font-size: 13px;
    transition: .2s;
}

.default-button:hover {
    border-color: #111827;
    color: #111827;
}

.default-button.active {
    background: #f5f5f5;
    color: #111827;
    cursor: default;
    font-weight: 600;
}


/* Empty */

.empty-addresses {
    text-align: center;
    padding: 70px 20px;
    background: white;
    border: 1px solid #eee;
    border-radius: 18px;
}

.empty-icon {
    font-size: 50px;
    margin-bottom: 15px;
}

.empty-addresses h2 {
    margin: 0 0 10px;
}

.empty-addresses p {
    color: #777;
    margin-bottom: 22px;
}

.empty-addresses button {
    background: #111827;
    color: white;
    border: none;
    padding: 12px 22px;
    border-radius: 10px;
    cursor: pointer;
}


/* Modal */

.modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,.55);
    display: none;
    align-items: center;
    justify-content: center;
    padding: 20px;
    z-index: 9999;
}

.modal-overlay.show {
    display: flex;
}

.address-modal {
    width: min(650px, 100%);
    max-height: 90vh;
    overflow-y: auto;
    background: white;
    border-radius: 20px;
    padding: 25px;
    box-shadow: 0 25px 70px rgba(0,0,0,.2);
}

.modal-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    margin-bottom: 25px;
}

.modal-header h2 {
    margin: 0 0 6px;
    font-size: 22px;
}

.modal-header p {
    margin: 0;
    color: #777;
    font-size: 13px;
}

.close-modal {
    width: 36px;
    height: 36px;
    border: none;
    background: #f3f3f3;
    border-radius: 10px;
    font-size: 22px;
    cursor: pointer;
}


/* Form */

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 17px;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.form-group.full-width {
    grid-column: 1 / -1;
}

.form-group label {
    font-size: 13px;
    color: #333;
    font-weight: 600;
}

.form-group label span {
    color: #999;
    font-weight: normal;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    border: 1px solid #ddd;
    border-radius: 10px;
    padding: 12px 13px;
    font-family: inherit;
    font-size: 14px;
    outline: none;
    transition: .2s;
    background: white;
}

.form-group textarea {
    resize: vertical;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: #111827;
    box-shadow: 0 0 0 3px rgba(17,24,39,.06);
}

.default-checkbox {
    margin-top: 18px;
    display: flex;
    align-items: center;
    gap: 8px;
    color: #555;
    font-size: 13px;
    cursor: pointer;
}

.default-checkbox input {
    width: 16px;
    height: 16px;
}


/* Modal Actions */

.modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 25px;
}

.cancel-btn,
.save-btn {
    border: none;
    padding: 12px 22px;
    border-radius: 10px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 600;
}

.cancel-btn {
    background: #f2f2f2;
    color: #444;
}

.save-btn {
    background: #111827;
    color: white;
}


/* Responsive */

@media (max-width: 750px) {

    .page-header {
        align-items: stretch;
        flex-direction: column;
    }

    .add-address-btn {
        width: 100%;
        justify-content: center;
    }

    .addresses-grid {
        grid-template-columns: 1fr;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }

    .form-group.full-width {
        grid-column: auto;
    }

    .page-header h1 {
        font-size: 27px;
    }

}

@media (max-width: 480px) {

    .addresses-page {
        padding: 25px 14px 50px;
    }

    .address-card {
        padding: 17px;
    }

    .address-modal {
        padding: 19px;
        border-radius: 16px;
    }

    .modal-actions {
        flex-direction: column-reverse;
    }

    .cancel-btn,
    .save-btn {
        width: 100%;
    }

}

</style>


<script>

let editingAddressId = null;


/* Open modal */

function openAddressModal(id = null) {

    const modal = document.getElementById('addressModal');
    const form = document.getElementById('addressForm');

    form.reset();

    editingAddressId = id;

    if (id) {

        document.getElementById('modalTitle').textContent = 'تعديل العنوان';

        document.getElementById('addressId').value = id;

        if (id === 1) {

            document.getElementById('fullName').value = 'محمد مسلم';
            document.getElementById('phone').value = '0770 123 4567';
            document.getElementById('province').value = 'البصرة';
            document.getElementById('city').value = 'الجزائر';
            document.getElementById('address').value = 'شارع 14 تموز قرب المستشفى';
            document.getElementById('note').value = 'الطابق الثاني';
            document.getElementById('makeDefault').checked = true;

        }

        if (id === 2) {

            document.getElementById('fullName').value = 'محمد مسلم';
            document.getElementById('phone').value = '0770 123 4567';
            document.getElementById('province').value = 'البصرة';
            document.getElementById('city').value = 'العشار';
            document.getElementById('address').value = 'شارع الوطن';
            document.getElementById('note').value = 'قرب السوق';

        }

    } else {

        document.getElementById('modalTitle').textContent = 'إضافة عنوان جديد';

        document.getElementById('addressId').value = '';

    }

    modal.classList.add('show');
}


/* Close modal */

function closeAddressModal() {

    document
        .getElementById('addressModal')
        .classList.remove('show');

}


/* Edit */

function editAddress(id) {

    openAddressModal(id);

}


/* Delete */

function deleteAddress(id) {

    const card = document.querySelector(
        `.address-card[data-id="${id}"]`
    );

    if (!card) return;

    if (!confirm('هل أنت متأكد من حذف هذا العنوان؟')) {
        return;
    }

    card.remove();

    checkEmptyState();

}


/* Set default */

function setDefaultAddress(id) {

    document.querySelectorAll('.address-card').forEach(card => {

        card.classList.remove('default-address');

        const badge = card.querySelector('.default-badge');

        if (badge) {
            badge.remove();
        }

        const button = card.querySelector('.default-button');

        if (button) {
            button.classList.remove('active');
            button.textContent = 'جعل العنوان افتراضي';

            const cardId = card.dataset.id;

            if (cardId !== String(id)) {
                button.onclick = function () {
                    setDefaultAddress(Number(cardId));
                };
            }
        }

    });


    const selectedCard = document.querySelector(
        `.address-card[data-id="${id}"]`
    );

    if (!selectedCard) return;

    selectedCard.classList.add('default-address');

    const title = selectedCard.querySelector('.address-title > div');

    const badge = document.createElement('span');

    badge.className = 'default-badge';
    badge.textContent = 'العنوان الافتراضي';

    title.appendChild(badge);


    const button = selectedCard.querySelector('.default-button');

    button.classList.add('active');
    button.textContent = '✓ العنوان الافتراضي';
    button.onclick = null;

}


/* Save */

document
    .getElementById('addressForm')
    .addEventListener('submit', function (event) {

        event.preventDefault();

        const fullName =
            document.getElementById('fullName').value.trim();

        const phone =
            document.getElementById('phone').value.trim();

        const province =
            document.getElementById('province').value;

        const city =
            document.getElementById('city').value.trim();

        const address =
            document.getElementById('address').value.trim();

        if (
            !fullName ||
            !phone ||
            !province ||
            !city ||
            !address
        ) {
            alert('يرجى ملء جميع الحقول المطلوبة');
            return;
        }


        if (editingAddressId) {

            alert('تم تعديل العنوان بنجاح');

        } else {

            alert('تمت إضافة العنوان بنجاح');

        }

        closeAddressModal();

    });


/* Empty state */

function checkEmptyState() {

    const cards =
        document.querySelectorAll('.address-card');

    const grid =
        document.getElementById('addressesGrid');

    const empty =
        document.getElementById('emptyAddresses');

    if (cards.length === 0) {

        grid.style.display = 'none';
        empty.style.display = 'block';

    } else {

        grid.style.display = 'grid';
        empty.style.display = 'none';

    }

}


/* Close by clicking outside */

document
    .getElementById('addressModal')
    .addEventListener('click', function (event) {

        if (event.target === this) {
            closeAddressModal();
        }

    });


</script>

@endsection