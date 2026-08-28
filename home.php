<?php
$page_title = 'المعرض الرئيسي للمنتجات';
$products = get_products();
$orders = get_orders();

// Get unique categories
$categories = array_values(array_unique(array_filter(array_column($products, 'category'))));

// Calculate stats
$total_products = count($products);
$in_stock_count = count(array_filter($products, fn($p) => ($p['stock'] ?? 0) > 0));
$total_orders = count($orders);

// Handle category filter if set in URL
$selected_category = $_GET['category'] ?? 'all';
if ($selected_category !== 'all') {
    $filtered_products = array_filter($products, fn($p) => ($p['category'] ?? '') === $selected_category);
} else {
    $filtered_products = $products;
}
?>

<div class="container">
    <!-- Hero Banner -->
    <div class="hero-banner">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="fw-bold mb-2">مرحباً بك في نظام إدارة المنتجات والمتجر</h1>
                <p class="lead mb-4 text-white-50">تصفح المنتجات المتوفرة، قم بإدارتها وإضافتها للسلة، أو أكمل عمليات الشراء بسهولة تامة.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="index.php?page=add_product" class="btn btn-light text-primary fw-bold px-4 py-2 rounded-3">
                        <i class="fa-solid fa-plus-circle me-1"></i> إضافة منتج جديد
                    </a>
                    <a href="index.php?page=products_table" class="btn btn-outline-light px-4 py-2 rounded-3">
                        <i class="fa-solid fa-table me-1"></i> جدول الإدارة الشامل
                    </a>
                </div>
            </div>
            <div class="col-lg-4 d-none d-lg-block text-center">
                <div class="d-flex justify-content-center gap-3">
                    <div class="bg-white bg-opacity-10 p-3 rounded-4 backdrop-blur text-center" style="min-width: 100px;">
                        <span class="d-block fs-3 fw-bold"><?= $total_products ?></span>
                        <small class="text-white-50">منتج مسجل</small>
                    </div>
                    <div class="bg-white bg-opacity-10 p-3 rounded-4 backdrop-blur text-center" style="min-width: 100px;">
                        <span class="d-block fs-3 fw-bold"><?= $in_stock_count ?></span>
                        <small class="text-white-50">متوفر بالمخزن</small>
                    </div>
                    <div class="bg-white bg-opacity-10 p-3 rounded-4 backdrop-blur text-center" style="min-width: 100px;">
                        <span class="d-block fs-3 fw-bold"><?= $total_orders ?></span>
                        <small class="text-white-50">طلب مكتمل</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters & Search Toolbar -->
    <div class="row g-3 mb-4 align-items-center">
        <div class="col-md-6">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0 rounded-start-3">
                    <i class="fa-solid fa-magnifying-glass text-muted"></i>
                </span>
                <input type="text" id="searchInput" class="form-control border-start-0 rounded-end-3 py-2" placeholder="ابحث باسم المنتج أو الوصف أو الفئة...">
            </div>
        </div>
        <div class="col-md-6">
            <div class="d-flex flex-wrap gap-2 justify-content-md-end">
                <a href="index.php?page=home&category=all" class="btn btn-sm <?= ($selected_category === 'all') ? 'btn-primary' : 'btn-outline-secondary' ?> rounded-pill px-3">
                    الكل (<?= count($products) ?>)
                </a>
                <?php foreach ($categories as $cat): ?>
                    <?php 
                    $cat_count = count(array_filter($products, fn($p) => ($p['category'] ?? '') === $cat));
                    ?>
                    <a href="index.php?page=home&category=<?= urlencode($cat) ?>" class="btn btn-sm <?= ($selected_category === $cat) ? 'btn-primary' : 'btn-outline-secondary' ?> rounded-pill px-3">
                        <?= htmlspecialchars($cat) ?> (<?= $cat_count ?>)
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Products Grid -->
    <?php if (empty($filtered_products)): ?>
        <div class="text-center py-5 bg-white rounded-4 border my-4">
            <i class="fa-solid fa-box-open fs-1 text-muted mb-3 d-block"></i>
            <h4 class="fw-bold text-secondary">لا توجد منتجات حالياً</h4>
            <p class="text-muted">ابدأ بإضافة أول منتج إلى النظام الآن بسهولة.</p>
            <a href="index.php?page=add_product" class="btn btn-primary mt-2">
                <i class="fa-solid fa-plus me-1"></i> إضافة منتج جديد
            </a>
        </div>
    <?php else: ?>
        <div class="row g-4" id="productsContainer">
            <?php foreach ($filtered_products as $product): ?>
                <div class="col-sm-6 col-lg-4 card-search-item">
                    <div class="product-card">
                        <div class="card-img-wrapper">
                            <?php 
                            $image_src = !empty($product['image']) ? $product['image'] : 'assets/images/default-product.jpg';
                            ?>
                            <img src="<?= htmlspecialchars($image_src) ?>" alt="<?= htmlspecialchars($product['name']) ?>" onerror="this.src='https://placehold.co/600x400/e2e8f0/475569?text=No+Image';">
                            
                            <?php if (!empty($product['category'])): ?>
                                <span class="badge-category"><?= htmlspecialchars($product['category']) ?></span>
                            <?php endif; ?>

                            <?php if ($product['stock'] > 5): ?>
                                <span class="badge-stock badge bg-success">متوفر (<?= $product['stock'] ?>)</span>
                            <?php elseif ($product['stock'] > 0): ?>
                                <span class="badge-stock badge bg-warning text-dark">متبقي قليل (<?= $product['stock'] ?>)</span>
                            <?php else: ?>
                                <span class="badge-stock badge bg-danger">نفذ المخزون</span>
                            <?php endif; ?>
                        </div>

                        <div class="card-body-custom">
                            <h5 class="product-title" title="<?= htmlspecialchars($product['name']) ?>">
                                <a href="index.php?page=product_details&id=<?= $product['id'] ?>" class="text-decoration-none text-dark">
                                    <?= htmlspecialchars($product['name']) ?>
                                </a>
                            </h5>

                            <p class="product-desc"><?= htmlspecialchars($product['description'] ?? 'لا يوجد وصف للمنتج') ?></p>

                            <div class="d-flex align-items-center justify-content-between mt-auto pt-3 border-top">
                                <div>
                                    <span class="small text-muted d-block">السعر</span>
                                    <span class="product-price"><?= format_price($product['price']) ?></span>
                                </div>
                                <div class="d-flex gap-1">
                                    <a href="index.php?page=product_details&id=<?= $product['id'] ?>" class="btn btn-light btn-icon text-secondary" title="عرض التفاصيل">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="index.php?page=edit_product&id=<?= $product['id'] ?>" class="btn btn-light btn-icon text-primary" title="تعديل">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <?php if ($product['stock'] > 0): ?>
                                        <form action="actions/add_to_cart.php" method="POST" class="d-inline">
                                            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                            <input type="hidden" name="quantity" value="1">
                                            <button type="submit" class="btn btn-primary btn-icon" title="إضافة إلى السلة">
                                                <i class="fa-solid fa-cart-plus"></i>
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <button class="btn btn-secondary btn-icon" disabled title="غير متوفر">
                                            <i class="fa-solid fa-ban"></i>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
