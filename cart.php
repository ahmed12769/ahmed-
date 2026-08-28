<?php
$page_title = 'سلة المشتريات';
$cart_details = get_cart_details();
?>

<div class="container">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h2 class="fw-bold mb-1"><i class="fa-solid fa-cart-shopping text-primary me-2"></i> سلة المشتريات</h2>
            <p class="text-muted mb-0">راجع المنتجات المضافة وعدّل الكميات قبل إتمام عملية الشراء</p>
        </div>
        <?php if (!empty($cart_details['items'])): ?>
            <form action="actions/clear_cart.php" method="POST" onsubmit="return confirm('هل أنت متأكد من رغبتك في تفريغ سلة المشتريات بالكامل؟');">
                <button type="submit" class="btn btn-outline-danger btn-sm rounded-3">
                    <i class="fa-solid fa-trash-can me-1"></i> تفريغ السلة
                </button>
            </form>
        <?php endif; ?>
    </div>

    <?php if (empty($cart_details['items'])): ?>
        <div class="text-center py-5 bg-white rounded-4 border my-4 shadow-sm">
            <div class="bg-primary bg-opacity-10 d-inline-flex p-4 rounded-circle mb-3">
                <i class="fa-solid fa-cart-arrow-down fs-1 text-primary"></i>
            </div>
            <h4 class="fw-bold text-dark">سلة المشتريات فارغة حالياً</h4>
            <p class="text-muted mb-4">لم تقم بإضافة أي منتجات إلى السلة بعد. تصفح المتجر واختر المنتجات التي تعجبك!</p>
            <a href="index.php?page=home" class="btn btn-primary px-4 py-2 rounded-3">
                <i class="fa-solid fa-store me-1"></i> الذهاب إلى المعرض
            </a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <!-- Items List -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white mb-3">
                    <div class="table-responsive">
                        <table class="table table-custom align-middle">
                            <thead>
                                <tr>
                                    <th>المنتج</th>
                                    <th>السعر الفردي</th>
                                    <th style="width: 150px;">الكمية</th>
                                    <th>الإجمالي</th>
                                    <th class="text-center" style="width: 60px;">حذف</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cart_details['items'] as $item): 
                                    $p = $item['product'];
                                    $img_src = !empty($p['image']) ? $p['image'] : 'assets/images/default-product.jpg';
                                ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="<?= htmlspecialchars($img_src) ?>" alt="" class="table-product-img" onerror="this.src='https://placehold.co/100x100/e2e8f0/475569?text=IMG';">
                                                <div>
                                                    <a href="index.php?page=product_details&id=<?= $p['id'] ?>" class="fw-bold text-dark text-decoration-none d-block">
                                                        <?= htmlspecialchars($p['name']) ?>
                                                    </a>
                                                    <span class="badge bg-light text-secondary border small">
                                                        <?= htmlspecialchars($p['category'] ?? 'عام') ?>
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="fw-semibold text-secondary">
                                            <?= format_price($p['price']) ?>
                                        </td>
                                        <td>
                                            <form action="actions/update_cart.php" method="POST" class="auto-submit-form">
                                                <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                                                <div class="input-group input-group-sm">
                                                    <button class="btn btn-outline-secondary btn-qty-minus" type="button"><i class="fa-solid fa-minus"></i></button>
                                                    <input type="number" name="quantity" class="form-control text-center qty-input" value="<?= $item['quantity'] ?>" min="1" max="<?= $p['stock'] ?>" onchange="this.form.submit()">
                                                    <button class="btn btn-outline-secondary btn-qty-plus" type="button"><i class="fa-solid fa-plus"></i></button>
                                                </div>
                                            </form>
                                        </td>
                                        <td class="fw-bold text-primary">
                                            <?= format_price($item['item_total']) ?>
                                        </td>
                                        <td class="text-center">
                                            <form action="actions/remove_from_cart.php" method="POST">
                                                <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                                                <button type="submit" class="btn btn-link text-danger p-0" title="إزالة من السلة">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <a href="index.php?page=home" class="btn btn-outline-secondary rounded-3">
                        <i class="fa-solid fa-arrow-right me-1"></i> متابعة التسوق
                    </a>
                </div>
            </div>

            <!-- Cart Summary & Checkout Card -->
            <div class="col-lg-4">
                <div class="summary-card">
                    <h5 class="fw-bold mb-3 pb-2 border-bottom">ملخص الطلب</h5>

                    <div class="d-flex justify-content-between mb-2 text-muted">
                        <span>المجموع الفرعي (<?= count($cart_details['items']) ?> منتج)</span>
                        <span><?= format_price($cart_details['subtotal']) ?></span>
                    </div>

                    <div class="d-flex justify-content-between mb-3 text-muted">
                        <span>الشحن والتوصيل</span>
                        <span class="text-success fw-bold">مجاني</span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center py-3 my-2 border-top border-bottom">
                        <span class="fw-bold fs-5">الإجمالي الكلي:</span>
                        <span class="fw-bold fs-4 text-primary"><?= format_price($cart_details['total']) ?></span>
                    </div>

                    <a href="index.php?page=checkout" class="btn btn-primary w-100 py-3 rounded-3 mt-3 d-flex align-items-center justify-content-center gap-2">
                        <i class="fa-solid fa-lock"></i>
                        <span class="fw-bold">متابعة إلى إتمام الشراء</span>
                    </a>

                    <div class="text-center mt-3 text-muted small">
                        <i class="fa-solid fa-shield-halved me-1 text-success"></i> عملية دفع آمنة 100%
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
