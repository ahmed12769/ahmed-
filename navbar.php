<?php
$current_page = $_GET['page'] ?? 'home';
$cart_count = get_cart_count();
?>
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="index.php?page=home">
            <div class="bg-primary bg-opacity-25 p-2 rounded-3 text-info">
                <i class="fa-solid fa-boxes-stacked fs-4"></i>
            </div>
            <div>
                <span class="text-white fw-bold">نظام المنتجات</span>
                <span class="badge bg-primary text-white ms-1 fw-normal" style="font-size: 0.7rem;">PRO</span>
            </div>
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-1">
                <li class="nav-item">
                    <a class="nav-link <?= ($current_page === 'home') ? 'active' : '' ?>" href="index.php?page=home">
                        <i class="fa-solid fa-store me-1"></i> المعرض
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($current_page === 'products_table') ? 'active' : '' ?>" href="index.php?page=products_table">
                        <i class="fa-solid fa-list-check me-1"></i> جدول الإدارة (CRUD)
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($current_page === 'add_product') ? 'active' : '' ?>" href="index.php?page=add_product">
                        <i class="fa-solid fa-plus-circle me-1"></i> إضافة منتج
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($current_page === 'orders') ? 'active' : '' ?>" href="index.php?page=orders">
                        <i class="fa-solid fa-receipt me-1"></i> سجل الطلبات
                    </a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-3">
                <a href="index.php?page=cart" class="btn btn-outline-light position-relative px-3 py-2 rounded-3">
                    <i class="fa-solid fa-cart-shopping me-1"></i> السلة
                    <?php if ($cart_count > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            <?= $cart_count ?>
                            <span class="visually-hidden">عناصر في السلة</span>
                        </span>
                    <?php endif; ?>
                </a>

                <a href="index.php?page=add_product" class="btn btn-primary d-none d-md-inline-flex align-items-center gap-1">
                    <i class="fa-solid fa-plus"></i> منتج جديد
                </a>
            </div>
        </div>
    </div>
</nav>
