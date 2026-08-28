</main>

<footer class="footer-custom mt-auto">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-md-6 text-center text-md-start">
                <div class="d-flex align-items-center justify-content-center justify-content-md-start gap-2 mb-2">
                    <i class="fa-solid fa-boxes-stacked text-info fs-5"></i>
                    <span class="text-white fw-bold">نظام إدارة المنتجات المتكامل</span>
                </div>
                <p class="small text-muted mb-0">نظام CRUD احترافي لإدارة المنتجات وسلة التسوق وتخزين الطلبات والعملاء في ملفات JSON بلغة PHP.</p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <ul class="list-inline mb-0">
                    <li class="list-inline-item me-3"><a href="index.php?page=home">المعرض</a></li>
                    <li class="list-inline-item me-3"><a href="index.php?page=products_table">الإدارة</a></li>
                    <li class="list-inline-item me-3"><a href="index.php?page=cart">السلة</a></li>
                    <li class="list-inline-item"><a href="index.php?page=orders">الطلبات</a></li>
                </ul>
                <div class="small text-muted mt-2">
                    &copy; <?= date('Y') ?> جميع الحقوق محفوظة - تم التطوير بلغة PHP
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap 5 Bundle with Popper JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Custom Application Scripts -->
<script src="assets/js/main.js"></script>
</body>
</html>
