<?php
/**
 * ویرایش مقاله - ادمین
 * @var array $post
 */
?>

<div class="max-w-3xl mx-auto px-4 sm:px-6 py-8">
    <div class="mb-8">
        <a href="<?= url('admin/blog') ?>" class="text-muted text-sm hover:text-gold">← بازگشت به لیست</a>
        <h1 class="text-2xl font-bold text-cream mt-2">ویرایش: <?= e($post['title']) ?></h1>
    </div>
    
    <form method="POST" action="<?= url('admin/blog/' . $post['id'] . '/update') ?>" class="space-y-6">
        <?= csrf_field() ?>
        
        <div class="gold-border rounded-2xl bg-bg-card p-6 space-y-4">
            <div>
                <label class="block text-muted text-sm mb-1">عنوان مقاله *</label>
                <input type="text" name="title" required value="<?= e($post['title']) ?>"
                       class="w-full bg-bg border border-border rounded-xl px-4 py-3 text-cream text-sm focus:border-gold focus:outline-none">
            </div>
            <div>
                <label class="block text-muted text-sm mb-1">اسلاگ (URL) *</label>
                <input type="text" name="slug" required dir="ltr" value="<?= e($post['slug']) ?>"
                       class="w-full bg-bg border border-border rounded-xl px-4 py-3 text-cream text-sm focus:border-gold focus:outline-none">
            </div>
            <div>
                <label class="block text-muted text-sm mb-1">تصویر کاور (URL)</label>
                <input type="url" name="cover_image" dir="ltr" value="<?= e($post['cover_image'] ?? '') ?>"
                       class="w-full bg-bg border border-border rounded-xl px-4 py-3 text-cream text-sm focus:border-gold focus:outline-none">
            </div>
            <?php if ($post['cover_image']): ?>
                <img src="<?= e($post['cover_image']) ?>" alt="" class="w-32 h-20 rounded-lg object-cover">
            <?php endif; ?>
            <div>
                <label class="block text-muted text-sm mb-1">محتوای مقاله (HTML)</label>
                <textarea name="body" rows="15"
                          class="w-full bg-bg border border-border rounded-xl px-4 py-3 text-cream text-sm focus:border-gold focus:outline-none resize-none"><?= e($post['body'] ?? '') ?></textarea>
            </div>
            <?php if (empty($post['published_at'])): ?>
                <div>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="publish" value="1" class="w-4 h-4 accent-gold">
                        <span class="text-cream text-sm">انتشار فوری</span>
                    </label>
                </div>
            <?php else: ?>
                <p class="text-green-400 text-sm">✓ منتشر شده در <?= to_jalali($post['published_at']) ?></p>
            <?php endif; ?>
        </div>
        
        <div class="flex items-center gap-4">
            <button type="submit" class="bg-gold hover:bg-gold-light text-bg font-bold px-6 py-3 rounded-xl transition-colors">ذخیره تغییرات</button>
            <a href="<?= url('admin/blog') ?>" class="text-muted hover:text-cream transition-colors">انصراف</a>
        </div>
    </form>
</div>
