<?php
/**
 * لیست دسته‌بندی‌ها - ادمین
 * @var array $categories
 */
?>

<div class="max-w-4xl mx-auto px-4 sm:px-6 py-8">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-2xl font-bold text-cream">مدیریت دسته‌بندی‌ها</h1>
        <a href="<?= url('admin/categories/create') ?>" class="bg-gold hover:bg-gold-light text-bg font-bold px-4 py-2 rounded-lg transition-colors text-sm">
            + افزودن دسته
        </a>
    </div>
    
    <div class="space-y-3">
        <?php foreach ($categories as $cat): ?>
            <div class="flex items-center justify-between p-5 rounded-xl gold-border bg-bg-card">
                <div class="flex items-center gap-4">
                    <?php if ($cat['image']): ?>
                        <img src="<?= e($cat['image']) ?>" alt="" class="w-12 h-12 rounded-lg object-cover">
                    <?php else: ?>
                        <div class="w-12 h-12 rounded-lg bg-bg-elevated flex items-center justify-center text-muted">🏷️</div>
                    <?php endif; ?>
                    <div>
                        <h3 class="text-cream font-bold"><?= e($cat['name']) ?></h3>
                        <p class="text-muted text-xs">/c/<?= e($cat['slug']) ?></p>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <span class="text-muted text-sm"><?= to_persian_num($cat['product_count']) ?> محصول</span>
                    <a href="<?= url('admin/categories/' . $cat['id'] . '/edit') ?>" class="text-gold hover:text-gold-light text-sm">ویرایش</a>
                    <a href="<?= url('c/' . $cat['slug']) ?>" target="_blank" class="text-muted hover:text-cream text-sm">مشاهده</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
