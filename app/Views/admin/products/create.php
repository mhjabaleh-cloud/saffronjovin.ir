<?php
/**
 * افزودن محصول - ادمین
 * @var array $categories
 */
?>

<div class="max-w-3xl mx-auto px-4 sm:px-6 py-8">
    <div class="mb-8">
        <a href="<?= url('admin/products') ?>" class="text-muted text-sm hover:text-gold">← بازگشت به لیست</a>
        <h1 class="text-2xl font-bold text-cream mt-2">افزودن محصول جدید</h1>
        <p class="text-muted text-xs mt-1">ابتدا اطلاعات اصلی را وارد کنید، سپس در صفحه ویرایش قیمت و تصاویر اضافه کنید.</p>
    </div>
    
    <form method="POST" action="<?= url('admin/products/store') ?>" class="space-y-6">
        <?= csrf_field() ?>
        
        <div class="gold-border rounded-2xl bg-bg-card p-6 space-y-4">
            <div>
                <label class="block text-muted text-sm mb-1">عنوان محصول *</label>
                <input type="text" name="title" required
                       class="w-full bg-bg border border-border rounded-xl px-4 py-3 text-cream text-sm focus:border-gold focus:outline-none"
                       placeholder="مثلاً: زعفران سرگل ممتاز ۱ مثقالی">
            </div>
            
            <div>
                <label class="block text-muted text-sm mb-1">اسلاگ (URL) *</label>
                <input type="text" name="slug" required dir="ltr"
                       class="w-full bg-bg border border-border rounded-xl px-4 py-3 text-cream text-sm focus:border-gold focus:outline-none"
                       placeholder="sargol-momtaz-1mesghal">
                <p class="text-muted text-xs mt-1">فقط حروف انگلیسی، اعداد و خط‌تیره. مثلاً: sargol-2g</p>
            </div>
            
            <div>
                <label class="block text-muted text-sm mb-1">زیرعنوان</label>
                <input type="text" name="subtitle"
                       class="w-full bg-bg border border-border rounded-xl px-4 py-3 text-cream text-sm focus:border-gold focus:outline-none"
                       placeholder="توضیح کوتاه زیر عنوان">
            </div>
            
            <div>
                <label class="block text-muted text-sm mb-1">توضیحات</label>
                <textarea name="description" rows="4"
                          class="w-full bg-bg border border-border rounded-xl px-4 py-3 text-cream text-sm focus:border-gold focus:outline-none resize-none"
                          placeholder="توضیحات کامل محصول"></textarea>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-muted text-sm mb-1">قیمت پایه (تومان)</label>
                    <input type="number" name="base_price" value="0"
                           class="w-full bg-bg border border-border rounded-xl px-4 py-3 text-cream text-sm focus:border-gold focus:outline-none">
                </div>
                
                <div>
                    <label class="block text-muted text-sm mb-1">دسته‌بندی</label>
                    <select name="category_id"
                            class="w-full bg-bg border border-border rounded-xl px-4 py-3 text-cream text-sm focus:border-gold focus:outline-none">
                        <option value="">انتخاب کنید</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>"><?= e($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div>
                    <label class="block text-muted text-sm mb-1">وضعیت</label>
                    <select name="status"
                            class="w-full bg-bg border border-border rounded-xl px-4 py-3 text-cream text-sm focus:border-gold focus:outline-none">
                        <option value="active">✅ فعال</option>
                        <option value="inactive">❌ غیرفعال</option>
                        <option value="draft">📝 پیش‌نویس</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="flex items-center gap-4">
            <button type="submit" class="bg-gold hover:bg-gold-light text-bg font-bold px-6 py-3 rounded-xl transition-colors">
                ذخیره و رفتن به ویرایش (افزودن قیمت و تصاویر)
            </button>
            <a href="<?= url('admin/products') ?>" class="text-muted hover:text-cream transition-colors">انصراف</a>
        </div>
    </form>
</div>
