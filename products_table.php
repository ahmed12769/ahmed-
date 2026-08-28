<?php
$page_title = 'جدول إدارة المنتجات (CRUD)';
$products = get_products();
?>

<div class="container">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1"><i class="fa-solid fa-list-check text-primary me-2"></i> إدارة المنتجات (CRUD)</h2>
            <p class="text-muted mb-0">عرض وتعديل وحذف المنتجات أو إضافة منتجات جديدة للنظام</p>
        </div>
        <div class="d-flex gap-2">
            <a href="index.php?page=add_product" class="btn btn-primary d-flex align-items-center gap-2">
                <i class="fa-solid fa-plus-circle"></i>
                <span>إضافة منتج جديد</span>
            </a>
        </div>
    </div>

    <!-- Search and Count Info -->
    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                <input type="text" id="searchInput" class="form-control" placeholder="بحث سريع في الجدول بالاسم أو الفئة...">
            </div>
        </div>
        <div class="col-md-6 text-md-end d-flex align-items-center justify-content-md-end">
            <span class="badge bg-light text-dark border p-2 fs-6">
                إجمالي المنتجات: <strong><?= count($products) ?></strong>
            </span>
        </div>
    </div>

    <!-- Table Card -->
    <div class="custom-table-card shadow-sm">
        <div class="table-responsive">
            <table class="table table-custom align-middle">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 70px;">#</th>
                        <th style="width: 80px;">الصورة</th>
                        <th>اسم المنتج</th>
                        <th>الفئة</th>
                        <th>السعر</th>
                        <th>المخزون</th>
                        <th>تاريخ الإضافة</th>
                        <th class="text-center" style="width: 170px;">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($products)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-inbox fs-2 mb-2 d-block"></i>
                                لا توجد منتجات مسجلة حتى الآن.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($products as $product): ?>
                            <tr class="table-search-row">
                                <td class="text-center fw-bold text-muted"><?= $product['id'] ?></td>
                                <td>
                                    <?php 
                                    $img_src = !empty($product['image']) ? $product['image'] : 'assets/images/default-product.jpg';
                                    ?>
                                    <img src="<?= htmlspecialchars($img_src) ?>" alt="" class="table-product-img" onerror="this.src='https://placehold.co/100x100/e2e8f0/475569?text=IMG';">
                                </td>
                                <td>
                                    <a href="index.php?page=product_details&id=<?= $product['id'] ?>" class="fw-bold text-dark text-decoration-none d-block">
                                        <?= htmlspecialchars($product['name']) ?>
                                    </a>
                                    <small class="text-muted text-truncate d-inline-block" style="max-width: 250px;">
                                        <?= htmlspecialchars($product['description'] ?? '') ?>
                                    </small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-secondary border">
                                        <?= htmlspecialchars($product['category'] ?? 'عام') ?>
                                    </span>
                                </td>
                                <td>
                                    <strong class="text-primary"><?= format_price($product['price']) ?></strong>
                                </td>
                                <td>
                                    <?php if ($product['stock'] > 5): ?>
                                        <span class="badge badge-soft-success"><?= $product['stock'] ?> قطعة</span>
                                    <?php elseif ($product['stock'] > 0): ?>
                                        <span class="badge badge-soft-warning"><?= $product['stock'] ?> قطعة</span>
                                    <?php else: ?>
                                        <span class="badge badge-soft-danger">نفذ المخزون</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <small class="text-muted"><?= !empty($product['created_at']) ? date('Y-m-d', strtotime($product['created_at'])) : '-' ?></small>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="index.php?page=product_details&id=<?= $product['id'] ?>" class="btn btn-sm btn-outline-info btn-icon" title="عرض التفاصيل">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                        <a href="index.php?page=edit_product&id=<?= $product['id'] ?>" class="btn btn-sm btn-outline-primary btn-icon" title="تعديل">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <form action="actions/delete_product.php" method="POST" class="d-inline">
                                            <input type="hidden" name="id" value="<?= $product['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger btn-icon btn-delete-confirm" data-name="<?= htmlspecialchars($product['name']) ?>" title="حذف">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
