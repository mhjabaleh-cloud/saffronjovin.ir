<?php
/**
 * لیست مقالات - ادمین
 * @var array $posts
 */
?>

<div class="max-w-5xl mx-auto px-4 sm:px-6 py-8">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-2xl font-bold text-cream">مدیریت وبلاگ</h1>
        <a href="<?= url('admin/blog/create') ?>" class="bg-gold hover:bg-gold-light text-bg font-bold px-4 py-2 rounded-lg transition-colors text-sm">
            + مقاله جدید
        </a>
    </div>
    
    <?php if (empty($posts)): ?>
        <div class="text-center py-16">
            <p class="text-muted mb-4">مقاله‌ای وجود ندارد</p>
            <a href="<?= url('admin/blog/create') ?>" class="text-gold hover:text-gold-light">اولین مقاله را بنویسید</a>
        </div>
    <?php else: ?>
        <div class="space-y-3">
            <?php foreach ($posts as $post): ?>
                <div class="flex items-center justify-between p-5 rounded-xl gold-border bg-bg-card">
                    <div class="flex items-center gap-4">
                        <?php if ($post['cover_image']): ?>
                            <img src="<?= e($post['cover_image']) ?>" alt="" class="w-16 h-12 rounded-lg object-cover">
                        <?php else: ?>
                            <div class="w-16 h-12 rounded-lg bg-bg-elevated flex items-center justify-center text-muted">📝</div>
                        <?php endif; ?>
                        <div>
                            <h3 class="text-cream font-bold text-sm"><?= e($post['title']) ?></h3>
                            <p class="text-muted text-xs">/blog/<?= e($post['slug']) ?></p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <?php if ($post['published_at']): ?>
                            <span class="text-xs px-2 py-1 rounded-full bg-green-900/30 text-green-400">منتشر شده</span>
                            <span class="text-muted text-xs"><?= to_jalali($post['published_at']) ?></span>
                        <?php else: ?>
                            <span class="text-xs px-2 py-1 rounded-full bg-yellow-900/30 text-yellow-400">پیش‌نویس</span>
                        <?php endif; ?>
                        <a href="<?= url('admin/blog/' . $post['id'] . '/edit') ?>" class="text-gold hover:text-gold-light text-sm">ویرایش</a>
                        <a href="<?= url('blog/' . $post['slug']) ?>" target="_blank" class="text-muted hover:text-cream text-sm">مشاهده</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
