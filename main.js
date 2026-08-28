/**
 * main.js - Client Side Script for Product Management System
 */

document.addEventListener('DOMContentLoaded', function () {
    // 1. Auto dismiss alerts after 4 seconds
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 4000);
    });

    // 2. Image Preview for File Input
    const imageFileInput = document.getElementById('productImageFile');
    const imagePreview = document.getElementById('imagePreview');
    const imageUrlInput = document.getElementById('productImageUrl');

    if (imageFileInput && imagePreview) {
        imageFileInput.addEventListener('change', function () {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    imagePreview.src = e.target.result;
                    imagePreview.style.display = 'block';
                    const placeholder = document.getElementById('imagePlaceholder');
                    if (placeholder) placeholder.style.display = 'none';
                };
                reader.readAsDataURL(file);
            }
        });
    }

    if (imageUrlInput && imagePreview) {
        imageUrlInput.addEventListener('input', function () {
            if (this.value.trim() !== '' && (!imageFileInput || !imageFileInput.files.length)) {
                imagePreview.src = this.value.trim();
                imagePreview.style.display = 'block';
                const placeholder = document.getElementById('imagePlaceholder');
                if (placeholder) placeholder.style.display = 'none';
            }
        });
    }

    // 3. Confirm Delete Handler
    const deleteButtons = document.querySelectorAll('.btn-delete-confirm');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function (e) {
            const productName = this.getAttribute('data-name') || 'هذا المنتج';
            if (!confirm(`هل أنت متأكد من رغبتك في حذف "${productName}"؟ لن يمكنك التراجع عن هذا الإجراء.`)) {
                e.preventDefault();
            }
        });
    });

    // 4. Live Search for Products Table / Cards
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('keyup', function () {
            const query = this.value.toLowerCase().trim();
            
            // Search in table
            const tableRows = document.querySelectorAll('.table-search-row');
            tableRows.forEach(row => {
                const text = row.innerText.toLowerCase();
                row.style.display = text.includes(query) ? '' : 'none';
            });

            // Search in card grid
            const cardItems = document.querySelectorAll('.card-search-item');
            cardItems.forEach(card => {
                const text = card.innerText.toLowerCase();
                card.style.display = text.includes(query) ? '' : 'none';
            });
        });
    }

    // 5. Quantity Stepper Controls
    const qtyDecrements = document.querySelectorAll('.btn-qty-minus');
    const qtyIncrements = document.querySelectorAll('.btn-qty-plus');

    qtyDecrements.forEach(btn => {
        btn.addEventListener('click', function () {
            const input = this.closest('.input-group').querySelector('.qty-input');
            if (input) {
                let val = parseInt(input.value) || 1;
                if (val > 1) {
                    input.value = val - 1;
                    const form = input.closest('form');
                    if (form && form.classList.contains('auto-submit-form')) {
                        form.submit();
                    }
                }
            }
        });
    });

    qtyIncrements.forEach(btn => {
        btn.addEventListener('click', function () {
            const input = this.closest('.input-group').querySelector('.qty-input');
            if (input) {
                let val = parseInt(input.value) || 1;
                const max = parseInt(input.getAttribute('max')) || 999;
                if (val < max) {
                    input.value = val + 1;
                    const form = input.closest('form');
                    if (form && form.classList.contains('auto-submit-form')) {
                        form.submit();
                    }
                } else {
                    alert(`الحد الأقصى للكمية المتاحة هو ${max}`);
                }
            }
        });
    });
});
