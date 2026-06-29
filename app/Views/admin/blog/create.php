<?php
/**
 * افزودن مقاله - ادمین
 */
?>

<div class="max-w-3xl mx-auto px-4 sm:px-6 py-8">
    <div class="mb-8">
        <a href="<?= url('admin/blog') ?>" class="text-muted text-sm hover:text-gold">← بازگشت به لیست</a>
        <h1 class="text-2xl font-bold text-cream mt-2">افزودن مقاله جدید</h1>
    </div>
    
    <form method="POST" action="<?= url('admin/blog/store') ?>" class="space-y-6">
        <?= csrf_field() ?>
        
        <div class="gold-border rounded-2xl bg-bg-card p-6 space-y-4">
            <div>
                <label class="block text-muted text-sm mb-1">عنوان مقاله *</label>
                <input type="text" name="title" required
                       class="w-full bg-bg border border-border rounded-xl px-4 py-3 text-cream text-sm focus:border-gold focus:outline-none">
            </div>
            <div>
                <label class="block text-muted text-sm mb-1">اسلاگ (URL) *</label>
                <input type="text" name="slug" required dir="ltr"
                       class="w-full bg-bg border border-border rounded-xl px-4 py-3 text-cream text-sm focus:border-gold focus:outline-none"
                       placeholder="article-name">
            </div>
            <div>
                <label class="block text-muted text-sm mb-1">تصویر کاور (URL)</label>
                <input type="url" name="cover_image" dir="ltr"
                       class="w-full bg-bg border border-border rounded-xl px-4 py-3 text-cream text-sm focus:border-gold focus:outline-none">
            </div>
            <div>
                <label class="block text-muted text-sm mb-1">محتوای مقاله (HTML)</label>
                <textarea name="body" rows="15"
                          class="w-full bg-bg border border-border rounded-xl px-4 py-3 text-cream text-sm focus:border-gold focus:outline-none resize-none"
                          placeholder="<h2>عنوان</h2><p>متن...</p>"></textarea>
            </div>
            <div>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="publish" value="1" class="w-4 h-4 accent-gold">
                    <span class="text-cream text-sm">انتشار فوری</span>
                </label>
            </div>
        </div>
        
        <div class="flex items-center gap-4">
            <button type="submit" class="bg-gold hover:bg-gold-light text-bg font-bold px-6 py-3 rounded-xl transition-colors">ذخیره مقاله</button>
            <a href="<?= url('admin/blog') ?>" class="text-muted hover:text-cream transition-colors">انصراف</a>
        </div>
    </form>
</div>
