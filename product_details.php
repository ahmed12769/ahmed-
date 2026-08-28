<?php
$product_id = $_GET['id'] ?? null;
$product = $product_id ? get_product_by_id($product_id) : null;

if (!$product) {
    set_flash('danger', 'المنتج المطلوب غير موجود!');
    header('Location: index.php?page=home');
    exit;
}

$page_title = $product['name'];
$image_src = !empty($product['image']) ? $product['image'] : 'assets/images/default-product.jpg';
?>

<div class="container">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php?page=home" class="text-decoration-none">المعرض</a></li>
            <li class="breadcrumb-item"><a href="index.php?page=home&category=<?= urlencode($product['category'] ?? '') ?>" class="text-decoration-none"><?= htmlspecialchars($product['category'] ?? 'عام') ?></a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($product['name']) ?></li>
        </ol>
    </nav>

    <div class="row g-4">
        <!-- Product Image Gallery -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white p-3 text-center">
                <img src="<?= htmlspecialchars($image_src) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="img-fluid rounded-3" style="max-height: 480px; object-fit: contain; width: 100%;" onerror="this.src='https://placehold.co/600x600/e2e8f0/475569?text=No+Image';">
            </div>
        </div>

        <!-- Product Information & Actions -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fs-6">
                        <?= htmlspecialchars($product['category'] ?? 'عام') ?>
                    </span>
                    <div class="d-flex gap-1">
                        <a href="index.php?page=edit_product&id=<?= $product['id'] ?>" class="btn btn-sm btn-outline-primary rounded-3" title="تعديل المنتج">
                            <i class="fa-solid fa-pen me-1"></i> تعديل
                        </a>
                        <form action="actions/delete_product.php" method="POST" class="d-inline">
                            <input type="hidden" name="id" value="<?= $product['id'] ?>">
                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-3 btn-delete-confirm" data-name="<?= htmlspecialchars($product['name']) ?>" title="حذف المنتج">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>

                <h2 class="fw-bold text-dark mb-3"><?= htmlspecialchars($product['name']) ?></h2>

                <div class="d-flex align-items-baseline gap-3 mb-4">
                    <span class="fs-1 fw-bold text-primary"><?= format_price($product['price']) ?></span>
                    <?php if ($product['stock'] > 5): ?>
                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">
                            <i class="fa-solid fa-circle-check me-1"></i> متوفر في المخزون (<?= $product['stock'] ?> قطعة)
                        </span>
                    <?php elseif ($product['stock'] > 0): ?>
                        <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill">
                            <i class="fa-solid fa-triangle-exclamation me-1"></i> متبقي كمية محدودة (<?= $product['stock'] ?> قطعة)
                        </span>
                    <?php else: ?>
                        <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill">
                            <i class="fa-solid fa-ban me-1"></i> نفذ المخزون حالياً
                        </span>
                    <?php endif; ?>
                </div>

                <h6 class="fw-bold text-secondary mb-2">وصف ومواصفات المنتج:</h6>
                <p class="text-muted lh-lg mb-4 flex-grow-1" style="white-space: pre-line;">
                    <?= htmlspecialchars($product['description'] ?? 'لا يوجد وصف مفصل لهذا المنتج بعد.') ?>
                </p>

                <!-- Add to Cart Form -->
                <?php if ($product['stock'] > 0): ?>
                    <form action="actions/add_to_cart.php" method="POST" class="border-top pt-4 mt-auto">
                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                        <div class="row g-3 align-items-center">
                            <div class="col-sm-5">
                                <label class="form-label small text-muted">الكمية المطلوبة:</label>
                                <div class="input-group">
                                    <button class="btn btn-outline-secondary btn-qty-minus" type="button"><i class="fa-solid fa-minus"></i></button>
                                    <input type="number" name="quantity" class="form-control text-center qty-input" value="1" min="1" max="<?= $product['stock'] ?>">
                                    <button class="btn btn-outline-secondary btn-qty-plus" type="button"><i class="fa-solid fa-plus"></i></button>
                                </div>
                            </div>
                            <div class="col-sm-7 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary w-100 py-2 d-flex align-items-center justify-content-center gap-2 rounded-3">
                                    <i class="fa-solid fa-cart-shopping fs-5"></i>
                                    <span class="fw-bold">إضافة إلى سلة الشراء</span>
                                </button>
                            </div>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="alert alert-secondary text-center mb-0 mt-auto rounded-3">
                        <i class="fa-solid fa-circle-exclamation me-1"></i> هذا المنتج غير متوفر للطلب حالياً لانتهاء المخزون.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
