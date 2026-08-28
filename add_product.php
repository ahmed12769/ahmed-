<?php
$page_title = 'إضافة منتج جديد';
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h2 class="fw-bold mb-1"><i class="fa-solid fa-plus-circle text-primary me-2"></i> إضافة منتج جديد</h2>
                    <p class="text-muted mb-0">أدخل تفاصيل وبيانات المنتج الجديد لإضافته للمخزون والمتجر</p>
                </div>
                <a href="index.php?page=products_table" class="btn btn-outline-secondary">
                    <i class="fa-solid fa-arrow-right me-1"></i> العودة للقائمة
                </a>
            </div>

            <div class="form-card">
                <form action="actions/add_product.php" method="POST" enctype="multipart/form-data">
                    <div class="row g-3">
                        <!-- Product Name -->
                        <div class="col-md-12">
                            <label for="name" class="form-label">اسم المنتج <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" required placeholder="مثال: سماعة رأس لاسلكية Sony WH-1000XM5">
                        </div>

                        <!-- Category -->
                        <div class="col-md-6">
                            <label for="category" class="form-label">فئة المنتج <span class="text-danger">*</span></label>
                            <select class="form-select" id="category" name="category" required>
                                <option value="" disabled selected>اختر الفئة...</option>
                                <option value="إلكترونيات">إلكترونيات</option>
                                <option value="أجهزة ذكية">أجهزة ذكية</option>
                                <option value="كاميرات">كاميرات</option>
                                <option value="أحذية ورياضة">أحذية ورياضة</option>
                                <option value="إكسسوارات">إكسسوارات</option>
                                <option value="ملابس">ملابس</option>
                                <option value="أخرى">أخرى</option>
                            </select>
                        </div>

                        <!-- Price -->
                        <div class="col-md-3">
                            <label for="price" class="form-label">السعر ($) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" class="form-control" id="price" name="price" required placeholder="0.00">
                        </div>

                        <!-- Stock -->
                        <div class="col-md-3">
                            <label for="stock" class="form-label">الكمية / المخزون <span class="text-danger">*</span></label>
                            <input type="number" min="0" class="form-control" id="stock" name="stock" value="10" required placeholder="10">
                        </div>

                        <!-- Description -->
                        <div class="col-md-12">
                            <label for="description" class="form-label">وصف المنتج</label>
                            <textarea class="form-control" id="description" name="description" rows="4" placeholder="اكتب وصفاً تفصيلياً لمواصفات ومميزات المنتج..."></textarea>
                        </div>

                        <!-- Image Upload or URL -->
                        <div class="col-md-6">
                            <label class="form-label">صورة المنتج (رفع ملف)</label>
                            <input type="file" class="form-control" id="productImageFile" name="image_file" accept="image/*">
                            <small class="text-muted d-block mt-1">الأنواع المسموحة: JPG, PNG, WEBP, GIF</small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">أو رابط صورة خارجية (Image URL)</label>
                            <input type="url" class="form-control" id="productImageUrl" name="image_url" placeholder="https://example.com/image.jpg">
                        </div>

                        <!-- Image Preview -->
                        <div class="col-md-12 mt-3">
                            <label class="form-label">معاينة الصورة</label>
                            <div class="img-preview-box">
                                <span id="imagePlaceholder" class="text-muted"><i class="fa-regular fa-image fs-1 d-block text-center mb-1"></i> لا توجد صورة محددة بعد</span>
                                <img id="imagePreview" src="#" alt="معاينة الصورة" style="display: none;">
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="col-md-12 mt-4 d-flex justify-content-end gap-2 border-top pt-3">
                            <a href="index.php?page=products_table" class="btn btn-light px-4">إلغاء</a>
                            <button type="submit" class="btn btn-primary px-5 d-flex align-items-center gap-2">
                                <i class="fa-solid fa-check"></i>
                                <span>حفظ وإضافة المنتج</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
