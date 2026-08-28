<?php
$product_id = $_GET['id'] ?? null;
$product = $product_id ? get_product_by_id($product_id) : null;

if (!$product) {
    set_flash('danger', 'المنتج المطلوب تعديله غير موجود!');
    header('Location: index.php?page=products_table');
    exit;
}

$page_title = 'تعديل المنتج: ' . $product['name'];
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h2 class="fw-bold mb-1"><i class="fa-solid fa-pen-to-square text-primary me-2"></i> تعديل بيانات المنتج</h2>
                    <p class="text-muted mb-0">تعديل معلومات ومخزون المنتج رقم #<?= $product['id'] ?></p>
                </div>
                <a href="index.php?page=products_table" class="btn btn-outline-secondary">
                    <i class="fa-solid fa-arrow-right me-1"></i> العودة للقائمة
                </a>
            </div>

            <div class="form-card">
                <form action="actions/edit_product.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?= $product['id'] ?>">
                    <input type="hidden" name="existing_image" value="<?= htmlspecialchars($product['image'] ?? '') ?>">

                    <div class="row g-3">
                        <!-- Product Name -->
                        <div class="col-md-12">
                            <label for="name" class="form-label">اسم المنتج <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" required value="<?= htmlspecialchars($product['name']) ?>">
                        </div>

                        <!-- Category -->
                        <div class="col-md-6">
                            <label for="category" class="form-label">فئة المنتج <span class="text-danger">*</span></label>
                            <select class="form-select" id="category" name="category" required>
                                <?php
                                $cats = ['إلكترونيات', 'أجهزة ذكية', 'كاميرات', 'أحذية ورياضة', 'إكسسوارات', 'ملابس', 'أخرى'];
                                foreach ($cats as $c):
                                ?>
                                    <option value="<?= $c ?>" <?= ($product['category'] === $c) ? 'selected' : '' ?>><?= $c ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Price -->
                        <div class="col-md-3">
                            <label for="price" class="form-label">السعر ($) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" class="form-control" id="price" name="price" required value="<?= $product['price'] ?>">
                        </div>

                        <!-- Stock -->
                        <div class="col-md-3">
                            <label for="stock" class="form-label">الكمية / المخزون <span class="text-danger">*</span></label>
                            <input type="number" min="0" class="form-control" id="stock" name="stock" required value="<?= $product['stock'] ?>">
                        </div>

                        <!-- Description -->
                        <div class="col-md-12">
                            <label for="description" class="form-label">وصف المنتج</label>
                            <textarea class="form-control" id="description" name="description" rows="4"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
                        </div>

                        <!-- Image Upload or URL -->
                        <div class="col-md-6">
                            <label class="form-label">تغيير الصورة (رفع ملف جديد)</label>
                            <input type="file" class="form-control" id="productImageFile" name="image_file" accept="image/*">
                            <small class="text-muted d-block mt-1">اتركه فارغاً إذا أردت الاحتفاظ بالصورة الحالية</small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">أو رابط صورة بديل (Image URL)</label>
                            <input type="url" class="form-control" id="productImageUrl" name="image_url" value="<?= (!empty($product['image']) && filter_var($product['image'], FILTER_VALIDATE_URL)) ? htmlspecialchars($product['image']) : '' ?>" placeholder="https://example.com/image.jpg">
                        </div>

                        <!-- Current Image Preview -->
                        <div class="col-md-12 mt-3">
                            <label class="form-label">معاينة الصورة الحالية / الجديدة</label>
                            <div class="img-preview-box">
                                <?php if (!empty($product['image'])): ?>
                                    <img id="imagePreview" src="<?= htmlspecialchars($product['image']) ?>" alt="صورة المنتج" style="display: block;">
                                    <span id="imagePlaceholder" class="text-muted" style="display: none;"><i class="fa-regular fa-image fs-1 d-block text-center mb-1"></i> لا توجد صورة</span>
                                <?php else: ?>
                                    <span id="imagePlaceholder" class="text-muted"><i class="fa-regular fa-image fs-1 d-block text-center mb-1"></i> لا توجد صورة</span>
                                    <img id="imagePreview" src="#" alt="صورة المنتج" style="display: none;">
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="col-md-12 mt-4 d-flex justify-content-end gap-2 border-top pt-3">
                            <a href="index.php?page=products_table" class="btn btn-light px-4">إلغاء</a>
                            <button type="submit" class="btn btn-primary px-5 d-flex align-items-center gap-2">
                                <i class="fa-solid fa-save"></i>
                                <span>حفظ التعديلات</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
