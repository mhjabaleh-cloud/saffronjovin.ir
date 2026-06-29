<?php
/**
 * ویرایش دسته‌بندی - ادمین
 * @var array $category
 * @var array $categories
 */
?>

<div class="max-w-2xl mx-auto px-4 sm:px-6 py-8">
    <div class="mb-8">
        <a href="<?= url('admin/categories') ?>" class="text-muted text-sm hover:text-gold">← بازگشت به لیست</a>
        <h1 class="text-2xl font-bold text-cream mt-2">ویرایش: <?= e($category['name']) ?></h1>
    </div>
    
    <form method="POST" action="<?= url('admin/categories/' . $category['id'] . '/update') ?>" class="space-y-6">
        <?= csrf_field() ?>
        
        <div class="gold-border rounded-2xl bg-bg-card p-6 space-y-4">
            <div>
                <label class="block text-muted text-sm mb-1">نام دسته *</label>
                <input type="text" name="name" required value="<?= e($category['name']) ?>"
                       class="w-full bg-bg border border-border rounded-xl px-4 py-3 text-cream text-sm focus:border-gold focus:outline-none">
            </div>
            <div>
                <label class="block text-muted text-sm mb-1">اسلاگ (URL) *</label>
                <input type="text" name="slug" required dir="ltr" value="<?= e($category['slug']) ?>"
                       class="w-full bg-bg border border-border rounded-xl px-4 py-3 text-cream text-sm focus:border-gold focus:outline-none">
            </div>
            <div>
                <label class="block text-muted text-sm mb-1">تصویر (URL)</label>
                <input type="url" name="image" dir="ltr" value="<?= e($category['image'] ?? '') ?>"
                       class="w-full bg-bg border border-border rounded-xl px-4 py-3 text-cream text-sm focus:border-gold focus:outline-none">
            </div>
            <?php if ($category['image']): ?>
                <img src="<?= e($category['image']) ?>" alt="" class="w-24 h-24 rounded-lg object-cover">
            <?php endif; ?>
            <div>
                <label class="block text-muted text-sm mb-1">ترتیب نمایش</label>
                <input type="number" name="sort" value="<?= $category['sort'] ?>"
                       class="w-full bg-bg border border-border rounded-xl px-4 py-3 text-cream text-sm focus:border-gold focus:outline-none">
            </div>
        </div>
        
        <div class="flex items-center gap-4">
            <button type="submit" class="bg-gold hover:bg-gold-light text-bg font-bold px-6 py-3 rounded-xl transition-colors">ذخیره تغییرات</button>
            <a href="<?= url('admin/categories') ?>" class="text-muted hover:text-cream transition-colors">انصراف</a>
        </div>
    </form>
</div>
