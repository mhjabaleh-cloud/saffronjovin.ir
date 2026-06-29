<?php
/**
 * داشبورد ادمین
 * @var array $stats
 * @var array $recentOrders
 */
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
    <h1 class="text-2xl sm:text-3xl font-bold text-cream mb-8">داشبورد</h1>
    
    <!-- آمار -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 sm:gap-6 mb-12">
        <a href="<?= url('admin/products') ?>" class="gold-border rounded-2xl bg-bg-card p-6 hover:border-gold/50 transition-colors">
            <div class="flex items-center justify-between mb-4">
                <span class="text-3xl">📦</span>
                <span class="text-gold text-3xl font-bold"><?= to_persian_num($stats['products']) ?></span>
            </div>
            <h3 class="text-cream font-bold">محصولات</h3>
        </a>
        
        <a href="<?= url('admin/categories') ?>" class="gold-border rounded-2xl bg-bg-card p-6 hover:border-gold/50 transition-colors">
            <div class="flex items-center justify-between mb-4">
                <span class="text-3xl">🏷️</span>
                <span class="text-gold text-3xl font-bold"><?= to_persian_num($stats['categories']) ?></span>
            </div>
            <h3 class="text-cream font-bold">دسته‌بندی‌ها</h3>
        </a>
        
        <a href="<?= url('admin/orders') ?>" class="gold-border rounded-2xl bg-bg-card p-6 hover:border-gold/50 transition-colors">
            <div class="flex items-center justify-between mb-4">
                <span class="text-3xl">🛒</span>
                <span class="text-gold text-3xl font-bold"><?= to_persian_num($stats['orders']) ?></span>
            </div>
            <h3 class="text-cream font-bold">سفارشات</h3>
        </a>
        
        <div class="gold-border rounded-2xl bg-bg-card p-6">
            <div class="flex items-center justify-between mb-4">
                <span class="text-3xl">⏳</span>
                <span class="text-yellow-400 text-3xl font-bold"><?= to_persian_num($stats['pendingOrders']) ?></span>
            </div>
            <h3 class="text-cream font-bold">در انتظار</h3>
        </div>
    </div>
    
    <!-- دسترسی سریع -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-12">
        <a href="<?= url('admin/products/create') ?>" class="gold-border rounded-xl bg-bg-card p-4 text-center hover:border-gold/50 transition-colors">
            <span class="text-2xl block mb-2">➕</span>
            <span class="text-cream text-sm">محصول جدید</span>
        </a>
        <a href="<?= url('admin/categories/create') ?>" class="gold-border rounded-xl bg-bg-card p-4 text-center hover:border-gold/50 transition-colors">
            <span class="text-2xl block mb-2">🏷️</span>
            <span class="text-cream text-sm">دسته جدید</span>
        </a>
        <a href="<?= url('admin/blog/create') ?>" class="gold-border rounded-xl bg-bg-card p-4 text-center hover:border-gold/50 transition-colors">
            <span class="text-2xl block mb-2">📝</span>
            <span class="text-cream text-sm">مقاله جدید</span>
        </a>
        <a href="<?= url() ?>" target="_blank" class="gold-border rounded-xl bg-bg-card p-4 text-center hover:border-gold/50 transition-colors">
            <span class="text-2xl block mb-2">🌐</span>
            <span class="text-cream text-sm">مشاهده سایت</span>
        </a>
    </div>
    
    <!-- سفارشات اخیر -->
    <div class="gold-border rounded-2xl bg-bg-card p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-cream font-bold text-lg">آخرین سفارشات</h2>
            <a href="<?= url('admin/orders') ?>" class="text-gold text-sm hover:text-gold-light">مشاهده همه</a>
        </div>
        
        <?php if (empty($recentOrders)): ?>
            <p class="text-muted text-sm">هنوز سفارشی ثبت نشده است</p>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-muted border-b border-border">
                            <th class="text-right py-3 px-2">شماره</th>
                            <th class="text-right py-3 px-2">مبلغ</th>
                            <th class="text-right py-3 px-2">وضعیت</th>
                            <th class="text-right py-3 px-2">تاریخ</th>
                            <th class="text-right py-3 px-2">عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentOrders as $order): ?>
                            <tr class="border-b border-border/50">
                                <td class="py-3 px-2 text-cream"><?= to_persian_num($order['id']) ?></td>
                                <td class="py-3 px-2 text-gold"><?= format_price_fa($order['total']) ?> تومان</td>
                                <td class="py-3 px-2">
                                    <?php
                                    $statusClass = match($order['status']) {
                                        'paid' => 'bg-green-900/30 text-green-400',
                                        'failed' => 'bg-red-900/30 text-red-400',
                                        default => 'bg-yellow-900/30 text-yellow-400',
                                    };
                                    $statusText = match($order['status']) {
                                        'paid' => 'پرداخت شده',
                                        'failed' => 'ناموفق',
                                        'processing' => 'در حال پردازش',
                                        'shipped' => 'ارسال شده',
                                        'delivered' => 'تحویل شده',
                                        default => 'در انتظار',
                                    };
                                    ?>
                                    <span class="text-xs px-2 py-1 rounded-full <?= $statusClass ?>"><?= $statusText ?></span>
                                </td>
                                <td class="py-3 px-2 text-muted"><?= to_jalali($order['created_at']) ?></td>
                                <td class="py-3 px-2">
                                    <a href="<?= url('admin/orders/' . $order['id']) ?>" class="text-gold hover:text-gold-light">مشاهده</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
