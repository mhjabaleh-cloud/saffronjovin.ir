<?php
/**
 * لیست سفارشات - ادمین
 * @var array $orders
 */
?>

<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8">
    <h1 class="text-2xl font-bold text-cream mb-8">مدیریت سفارشات</h1>
    
    <?php if (empty($orders)): ?>
        <div class="text-center py-16">
            <p class="text-muted">هنوز سفارشی ثبت نشده است</p>
        </div>
    <?php else: ?>
        <div class="gold-border rounded-2xl bg-bg-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-muted border-b border-border bg-bg-elevated">
                            <th class="text-right py-4 px-4">شماره</th>
                            <th class="text-right py-4 px-4">مبلغ کل</th>
                            <th class="text-right py-4 px-4">هزینه ارسال</th>
                            <th class="text-right py-4 px-4">روش ارسال</th>
                            <th class="text-right py-4 px-4">وضعیت</th>
                            <th class="text-right py-4 px-4">شماره مرجع</th>
                            <th class="text-right py-4 px-4">تاریخ</th>
                            <th class="text-right py-4 px-4">عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr class="border-b border-border/50 hover:bg-white/[0.02]">
                                <td class="py-3 px-4 text-cream font-bold"><?= to_persian_num($order['id']) ?></td>
                                <td class="py-3 px-4 text-gold"><?= format_price_fa($order['total']) ?> تومان</td>
                                <td class="py-3 px-4 text-muted"><?= format_price_fa($order['shipping_cost'] ?? 0) ?></td>
                                <td class="py-3 px-4 text-muted"><?= e($order['shipping_method'] ?? '-') ?></td>
                                <td class="py-3 px-4">
                                    <?php
                                    $statusClass = match($order['status']) {
                                        'paid' => 'bg-green-900/30 text-green-400',
                                        'failed' => 'bg-red-900/30 text-red-400',
                                        'processing' => 'bg-blue-900/30 text-blue-400',
                                        'shipped' => 'bg-purple-900/30 text-purple-400',
                                        'delivered' => 'bg-green-900/30 text-green-400',
                                        default => 'bg-yellow-900/30 text-yellow-400',
                                    };
                                    $statusText = match($order['status']) {
                                        'paid' => 'پرداخت شده',
                                        'failed' => 'ناموفق',
                                        'processing' => 'در حال پردازش',
                                        'shipped' => 'ارسال شده',
                                        'delivered' => 'تحویل شده',
                                        'cancelled' => 'لغو شده',
                                        default => 'در انتظار',
                                    };
                                    ?>
                                    <span class="text-xs px-2 py-1 rounded-full <?= $statusClass ?>"><?= $statusText ?></span>
                                </td>
                                <td class="py-3 px-4 text-muted text-xs"><?= e($order['ref_no'] ?? '-') ?></td>
                                <td class="py-3 px-4 text-muted"><?= to_jalali($order['created_at']) ?></td>
                                <td class="py-3 px-4">
                                    <a href="<?= url('admin/orders/' . $order['id']) ?>" class="text-gold hover:text-gold-light">مشاهده</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>
