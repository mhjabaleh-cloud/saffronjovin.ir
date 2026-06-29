<?php
/**
 * ویرایش محصول - ادمین
 * @var array $product
 * @var array $categories
 */
?>

<div class="max-w-4xl mx-auto px-4 sm:px-6 py-8">
    <div class="mb-8">
        <a href="<?= url('admin/products') ?>" class="text-muted text-sm hover:text-gold">← بازگشت به لیست محصولات</a>
        <h1 class="text-2xl font-bold text-cream mt-2">ویرایش: <?= e($product['title']) ?></h1>
        <a href="<?= url('p/' . e($product['slug'])) ?>" target="_blank" class="text-gold text-xs hover:text-gold-light">مشاهده در سایت ↗</a>
    </div>
    
    <!-- ═══════════════════════════════════════ -->
    <!-- بخش ۱: اطلاعات اصلی محصول              -->
    <!-- ═══════════════════════════════════════ -->
    <form method="POST" action="<?= url('admin/products/' . $product['id'] . '/update') ?>" class="mb-10">
        <?= csrf_field() ?>
        
        <div class="gold-border rounded-2xl bg-bg-card p-6 space-y-4">
            <h2 class="text-gold font-bold text-lg mb-2">📝 اطلاعات محصول</h2>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-muted text-sm mb-1">عنوان محصول *</label>
                    <input type="text" name="title" required value="<?= e($product['title']) ?>"
                           class="w-full bg-bg border border-border rounded-xl px-4 py-3 text-cream text-sm focus:border-gold focus:outline-none">
                </div>
                
                <div>
                    <label class="block text-muted text-sm mb-1">اسلاگ (URL) *</label>
                    <input type="text" name="slug" required dir="ltr" value="<?= e($product['slug']) ?>"
                           class="w-full bg-bg border border-border rounded-xl px-4 py-3 text-cream text-sm focus:border-gold focus:outline-none">
                </div>
            </div>
            
            <div>
                <label class="block text-muted text-sm mb-1">زیرعنوان</label>
                <input type="text" name="subtitle" value="<?= e($product['subtitle'] ?? '') ?>"
                       class="w-full bg-bg border border-border rounded-xl px-4 py-3 text-cream text-sm focus:border-gold focus:outline-none">
            </div>
            
            <div>
                <label class="block text-muted text-sm mb-1">توضیحات</label>
                <textarea name="description" rows="4"
                          class="w-full bg-bg border border-border rounded-xl px-4 py-3 text-cream text-sm focus:border-gold focus:outline-none resize-none"><?= e($product['description'] ?? '') ?></textarea>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-muted text-sm mb-1">قیمت پایه (تومان)</label>
                    <input type="number" name="base_price" value="<?= $product['base_price'] ?>"
                           class="w-full bg-bg border border-border rounded-xl px-4 py-3 text-cream text-sm focus:border-gold focus:outline-none">
                </div>
                
                <div>
                    <label class="block text-muted text-sm mb-1">دسته‌بندی</label>
                    <select name="category_id"
                            class="w-full bg-bg border border-border rounded-xl px-4 py-3 text-cream text-sm focus:border-gold focus:outline-none">
                        <option value="">بدون دسته</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= ($product['current_category_id'] ?? 0) == $cat['id'] ? 'selected' : '' ?>>
                                <?= e($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div>
                    <label class="block text-muted text-sm mb-1">وضعیت</label>
                    <select name="status"
                            class="w-full bg-bg border border-border rounded-xl px-4 py-3 text-cream text-sm focus:border-gold focus:outline-none">
                        <option value="active" <?= $product['status'] === 'active' ? 'selected' : '' ?>>✅ فعال</option>
                        <option value="inactive" <?= $product['status'] === 'inactive' ? 'selected' : '' ?>>❌ غیرفعال</option>
                        <option value="draft" <?= $product['status'] === 'draft' ? 'selected' : '' ?>>📝 پیش‌نویس</option>
                    </select>
                </div>
            </div>
            
            <div class="pt-2">
                <button type="submit" class="bg-gold hover:bg-gold-light text-bg font-bold px-6 py-3 rounded-xl transition-colors">
                    💾 ذخیره اطلاعات محصول
                </button>
            </div>
        </div>
    </form>
    
    
    <!-- ═══════════════════════════════════════ -->
    <!-- بخش ۲: واریانت‌ها (قیمت + موجودی)       -->
    <!-- ═══════════════════════════════════════ -->
    <div class="mb-10">
        <div class="gold-border rounded-2xl bg-bg-card p-6">
            <h2 class="text-gold font-bold text-lg mb-4">💰 واریانت‌ها (قیمت و موجودی)</h2>
            
            <!-- واریانت‌های موجود -->
            <?php if (!empty($product['variants'])): ?>
                <div class="space-y-4 mb-6">
                    <?php foreach ($product['variants'] as $v): 
                        $opts = json_decode($v['options_json'] ?? '{}', true) ?: [];
                    ?>
                        <form method="POST" action="<?= url('admin/variant/' . $v['id'] . '/update') ?>"
                              class="p-4 rounded-xl bg-bg-elevated border border-border">
                            <?= csrf_field() ?>
                            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                            
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-cream font-bold text-sm">SKU: <?= e($v['sku']) ?></span>
                                <span class="text-xs px-2 py-1 rounded-full <?= $v['status'] === 'active' ? 'bg-green-900/30 text-green-400' : 'bg-red-900/30 text-red-400' ?>">
                                    <?= $v['status'] === 'active' ? 'فعال' : 'غیرفعال' ?>
                                </span>
                            </div>
                            
                            <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
                                <div>
                                    <label class="block text-muted text-xs mb-1">💵 قیمت (تومان)</label>
                                    <input type="number" name="price" value="<?= $v['price'] ?>" required
                                           class="w-full bg-bg border border-border rounded-lg px-3 py-2 text-cream text-sm focus:border-gold focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-muted text-xs mb-1">📦 موجودی</label>
                                    <input type="number" name="stock" value="<?= $v['stock'] ?>"
                                           class="w-full bg-bg border border-border rounded-lg px-3 py-2 text-cream text-sm focus:border-gold focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-muted text-xs mb-1">⚖️ وزن (گرم)</label>
                                    <input type="number" name="weight_gr" value="<?= $v['weight_gr'] ?>"
                                           class="w-full bg-bg border border-border rounded-lg px-3 py-2 text-cream text-sm focus:border-gold focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-muted text-xs mb-1">🏷️ وزن/حجم</label>
                                    <input type="text" name="opt_weight" value="<?= e($opts['weight'] ?? '') ?>"
                                           class="w-full bg-bg border border-border rounded-lg px-3 py-2 text-cream text-sm focus:border-gold focus:outline-none"
                                           placeholder="مثلاً ۱ مثقال">
                                </div>
                                <div>
                                    <label class="block text-muted text-xs mb-1">📦 بسته‌بندی</label>
                                    <input type="text" name="opt_pack" value="<?= e($opts['pack'] ?? '') ?>"
                                           class="w-full bg-bg border border-border rounded-lg px-3 py-2 text-cream text-sm focus:border-gold focus:outline-none"
                                           placeholder="مثلاً شیشه‌ای">
                                </div>
                            </div>
                            
                            <div class="flex items-center justify-between mt-3">
                                <select name="variant_status" class="bg-bg border border-border rounded-lg px-3 py-1.5 text-cream text-xs focus:border-gold focus:outline-none">
                                    <option value="active" <?= $v['status'] === 'active' ? 'selected' : '' ?>>فعال</option>
                                    <option value="inactive" <?= $v['status'] === 'inactive' ? 'selected' : '' ?>>غیرفعال</option>
                                </select>
                                
                                <div class="flex gap-2">
                                    <button type="submit" class="bg-gold hover:bg-gold-light text-bg font-bold px-4 py-1.5 rounded-lg transition-colors text-xs">
                                        ذخیره
                                    </button>
                                </div>
                            </div>
                        </form>
                        
                        <!-- دکمه حذف جدا -->
                        <form method="POST" action="<?= url('admin/variant/' . $v['id'] . '/delete') ?>" class="mt-1 text-left"
                              onsubmit="return confirm('آیا از حذف این واریانت مطمئن هستید؟')">
                            <?= csrf_field() ?>
                            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                            <button type="submit" class="text-red-400 hover:text-red-300 text-xs">🗑️ حذف این واریانت</button>
                        </form>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-6 mb-6">
                    <p class="text-muted">هنوز واریانتی اضافه نشده</p>
                    <p class="text-muted text-xs mt-1">واریانت = قیمت و موجودی بر اساس وزن و بسته‌بندی</p>
                </div>
            <?php endif; ?>
            
            <!-- فرم افزودن واریانت جدید -->
            <div class="border-t border-border pt-4">
                <h3 class="text-cream font-bold text-sm mb-3">➕ افزودن واریانت جدید</h3>
                <form method="POST" action="<?= url('admin/products/' . $product['id'] . '/variant/add') ?>">
                    <?= csrf_field() ?>
                    
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-muted text-xs mb-1">SKU (کد یکتا) *</label>
                            <input type="text" name="sku" required dir="ltr"
                                   class="w-full bg-bg border border-border rounded-lg px-3 py-2 text-cream text-sm focus:border-gold focus:outline-none"
                                   placeholder="مثلاً SRG-2G">
                        </div>
                        <div>
                            <label class="block text-muted text-xs mb-1">💵 قیمت (تومان) *</label>
                            <input type="number" name="price" required
                                   class="w-full bg-bg border border-border rounded-lg px-3 py-2 text-cream text-sm focus:border-gold focus:outline-none"
                                   placeholder="415000">
                        </div>
                        <div>
                            <label class="block text-muted text-xs mb-1">📦 موجودی</label>
                            <input type="number" name="stock" value="100"
                                   class="w-full bg-bg border border-border rounded-lg px-3 py-2 text-cream text-sm focus:border-gold focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-muted text-xs mb-1">⚖️ وزن (گرم)</label>
                            <input type="number" name="weight_gr" value="0"
                                   class="w-full bg-bg border border-border rounded-lg px-3 py-2 text-cream text-sm focus:border-gold focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-muted text-xs mb-1">🏷️ وزن/حجم</label>
                            <input type="text" name="opt_weight"
                                   class="w-full bg-bg border border-border rounded-lg px-3 py-2 text-cream text-sm focus:border-gold focus:outline-none"
                                   placeholder="مثلاً ۱ مثقال">
                        </div>
                        <div>
                            <label class="block text-muted text-xs mb-1">📦 بسته‌بندی</label>
                            <input type="text" name="opt_pack"
                                   class="w-full bg-bg border border-border rounded-lg px-3 py-2 text-cream text-sm focus:border-gold focus:outline-none"
                                   placeholder="مثلاً شیشه‌ای">
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <button type="submit" class="bg-green-700 hover:bg-green-600 text-cream font-bold px-4 py-2 rounded-lg transition-colors text-sm">
                            ➕ افزودن واریانت
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    
    <!-- ═══════════════════════════════════════ -->
    <!-- بخش ۳: تصاویر محصول                    -->
    <!-- ═══════════════════════════════════════ -->
    <div class="mb-10">
        <div class="gold-border rounded-2xl bg-bg-card p-6">
            <h2 class="text-gold font-bold text-lg mb-4">🖼️ تصاویر محصول</h2>
            
            <!-- تصاویر موجود -->
            <?php if (!empty($product['images'])): ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                    <?php foreach ($product['images'] as $img): ?>
                        <div class="p-4 rounded-xl bg-bg-elevated border border-border">
                            <div class="flex gap-4">
                                <!-- پیش‌نمایش -->
                                <div class="w-24 h-24 rounded-lg overflow-hidden shrink-0">
                                    <img src="<?= e($img['url']) ?>" alt="" class="w-full h-full object-cover">
                                </div>
                                
                                <!-- فرم ویرایش -->
                                <div class="flex-1">
                                    <form method="POST" action="<?= url('admin/image/' . $img['id'] . '/update') ?>">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                        
                                        <div class="space-y-2">
                                            <div>
                                                <label class="text-muted text-xs">آدرس تصویر</label>
                                                <input type="url" name="image_url" value="<?= e($img['url']) ?>" dir="ltr"
                                                       class="w-full bg-bg border border-border rounded-lg px-3 py-1.5 text-cream text-xs focus:border-gold focus:outline-none">
                                            </div>
                                            <div class="flex gap-2">
                                                <div class="flex-1">
                                                    <input type="text" name="image_alt" value="<?= e($img['alt'] ?? '') ?>" placeholder="متن alt"
                                                           class="w-full bg-bg border border-border rounded-lg px-3 py-1.5 text-cream text-xs focus:border-gold focus:outline-none">
                                                </div>
                                                <div class="w-16">
                                                    <input type="number" name="image_sort" value="<?= $img['sort'] ?>" placeholder="ترتیب"
                                                           class="w-full bg-bg border border-border rounded-lg px-2 py-1.5 text-cream text-xs focus:border-gold focus:outline-none">
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center justify-between mt-2">
                                            <button type="submit" class="text-gold hover:text-gold-light text-xs">💾 ذخیره</button>
                                        </div>
                                    </form>
                                    
                                    <form method="POST" action="<?= url('admin/image/' . $img['id'] . '/delete') ?>" class="mt-1"
                                          onsubmit="return confirm('حذف این تصویر؟')">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                        <button type="submit" class="text-red-400 hover:text-red-300 text-xs">🗑️ حذف</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-6 mb-6">
                    <p class="text-muted">هنوز تصویری اضافه نشده</p>
                </div>
            <?php endif; ?>
            
            <!-- فرم افزودن تصویر -->
            <div class="border-t border-border pt-4">
                <h3 class="text-cream font-bold text-sm mb-3">➕ افزودن تصویر</h3>
                <form method="POST" action="<?= url('admin/products/' . $product['id'] . '/image/add') ?>" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- آپلود فایل -->
                        <div>
                            <label class="block text-muted text-xs mb-1">📁 آپلود فایل</label>
                            <input type="file" name="image_file" accept="image/*"
                                   class="w-full bg-bg border border-border rounded-lg px-3 py-2 text-cream text-sm focus:border-gold focus:outline-none file:bg-gold file:text-bg file:border-0 file:px-3 file:py-1 file:rounded file:ml-2 file:text-xs file:cursor-pointer">
                        </div>
                        
                        <!-- یا آدرس URL -->
                        <div>
                            <label class="block text-muted text-xs mb-1">🔗 یا آدرس URL</label>
                            <input type="url" name="image_url" dir="ltr"
                                   class="w-full bg-bg border border-border rounded-lg px-3 py-2 text-cream text-sm focus:border-gold focus:outline-none"
                                   placeholder="https://...">
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4 mt-3">
                        <div>
                            <label class="block text-muted text-xs mb-1">متن Alt (توضیح تصویر)</label>
                            <input type="text" name="image_alt"
                                   class="w-full bg-bg border border-border rounded-lg px-3 py-2 text-cream text-sm focus:border-gold focus:outline-none"
                                   placeholder="توضیح تصویر برای سئو">
                        </div>
                        <div>
                            <label class="block text-muted text-xs mb-1">ترتیب نمایش</label>
                            <input type="number" name="image_sort" value="0"
                                   class="w-full bg-bg border border-border rounded-lg px-3 py-2 text-cream text-sm focus:border-gold focus:outline-none">
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <button type="submit" class="bg-green-700 hover:bg-green-600 text-cream font-bold px-4 py-2 rounded-lg transition-colors text-sm">
                            ➕ افزودن تصویر
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    
    <!-- ═══════════════════════════════════════ -->
    <!-- بخش ۴: حذف محصول                       -->
    <!-- ═══════════════════════════════════════ -->
    <div class="gold-border rounded-2xl bg-bg-card p-6 border-red-900/30">
        <h2 class="text-red-400 font-bold text-lg mb-4">⚠️ منطقه خطر</h2>
        <p class="text-muted text-sm mb-4">حذف محصول غیرقابل بازگشت است و تمام واریانت‌ها و تصاویر هم حذف می‌شوند.</p>
        <form method="POST" action="<?= url('admin/products/' . $product['id'] . '/delete') ?>"
              onsubmit="return confirm('⚠️ آیا واقعاً می‌خواهید این محصول را حذف کنید؟\n\nاین عمل قابل بازگشت نیست!')">
            <?= csrf_field() ?>
            <button type="submit" class="bg-red-900/50 hover:bg-red-800 text-red-300 font-bold px-6 py-2 rounded-xl transition-colors text-sm border border-red-700/50">
                🗑️ حذف کامل محصول
            </button>
        </form>
    </div>
</div>
