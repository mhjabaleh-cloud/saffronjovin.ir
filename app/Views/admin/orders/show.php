<?php
/**
 * جزئیات سفارش - ادمین
 * @var array $order
 * @var array $items
 * @var array|null $address
 */
?>

<div class="max-w-4xl mx-auto px-4 sm:px-6 py-8">
    <div class="mb-8">
        <a href="<?= url('admin/orders') ?>" class="text-muted text-sm hover:text-gold">← بازگشت به لیست</a>
        <h1 class="text-2xl font-bold text-cream mt-2">سفارش #<?= to_persian_num($order['id']) ?></h1>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- اطلاعات سفارش -->
        <div class="lg:col-span-2 space-y-6">
            <!-- آیتم‌ها -->
            <div class="gold-border rounded-2xl bg-bg-card p-6">
                <h2 class="text-cream font-bold mb-4">آیتم‌های سفارش</h2>
                <div class="space-y-3">
                    <?php foreach ($items as $item): 
                        $opts = json_decode_safe($item['options_json']);
                    ?>
                        <div class="flex items-center justify-between p-3 rounded-lg bg-bg-elevated">
                            <div>
                                <span class="text-cream"><?= e($item['product_title']) ?></span>
                                <span class="text-muted text-xs mr-2">
                                    <?php foreach ($opts as $val): ?>
                                        <?= e($val) ?>
                                    <?php endforeach; ?>
                                </span>
                            </div>
                            <div class="text-left">
                                <span class="text-muted text-sm">×<?= to_persian_num($item['qty']) ?></span>
                                <span class="text-gold mr-2"><?= format_price_fa($item['unit_price'] * $item['qty']) ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="mt-4 pt-4 border-t border-border space-y-2">
                    <div class="flex justify-between text-sm">
                        <span class="text-muted">هزینه ارسال:</span>
                        <span class="text-cream"><?= format_price_fa($order['shipping_cost'] ?? 0) ?> تومان</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-muted">تخفیف:</span>
                        <span class="text-cream"><?= format_price_fa($order['discount'] ?? 0) ?> تومان</span>
                    </div>
                    <div class="flex justify-between font-bold">
                        <span class="text-cream">جمع کل:</span>
                        <span class="text-gold text-lg"><?= format_price_fa($order['total']) ?> تومان</span>
                    </div>
                </div>
            </div>
            
            <!-- آدرس -->
            <?php if ($address): ?>
                <div class="gold-border rounded-2xl bg-bg-card p-6">
                    <h2 class="text-cream font-bold mb-4">آدرس تحویل</h2>
                    <div class="space-y-2 text-sm">
                        <p class="text-cream"><?= e($address['full_name']) ?></p>
                        <p class="text-muted"><?= e($address['phone']) ?></p>
                        <p class="text-muted"><?= e($address['province']) ?> - <?= e($address['city']) ?></p>
                        <p class="text-muted"><?= e($address['address_line']) ?></p>
                        <?php if ($address['postal_code']): ?>
                            <p class="text-muted">کد پستی: <?= e($address['postal_code']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- ساید بار -->
        <div class="space-y-6">
            <!-- وضعیت -->
            <div class="gold-border rounded-2xl bg-bg-card p-6">
                <h2 class="text-cream font-bold mb-4">وضعیت سفارش</h2>
                <form method="POST" action="<?= url('admin/orders/' . $order['id'] . '/status') ?>">
                    <?= csrf_field() ?>
                    <select name="status" onchange="this.form.submit()"
                            class="w-full bg-bg border border-border rounded-xl px-4 py-3 text-cream text-sm focus:border-gold focus:outline-none">
                        <option value="pending" <?= $order['status'] === 'pending' ? 'selected' : '' ?>>در انتظار</option>
                        <option value="paid" <?= $order['status'] === 'paid' ? 'selected' : '' ?>>پرداخت شده</option>
                        <option value="processing" <?= $order['status'] === 'processing' ? 'selected' : '' ?>>در حال پردازش</option>
                        <option value="shipped" <?= $order['status'] === 'shipped' ? 'selected' : '' ?>>ارسال شده</option>
                        <option value="delivered" <?= $order['status'] === 'delivered' ? 'selected' : '' ?>>تحویل شده</option>
                        <option value="cancelled" <?= $order['status'] === 'cancelled' ? 'selected' : '' ?>>لغو شده</option>
                        <option value="failed" <?= $order['status'] === 'failed' ? 'selected' : '' ?>>ناموفق</option>
                    </select>
                </form>
            </div>
            
            <!-- اطلاعات -->
            <div class="gold-border rounded-2xl bg-bg-card p-6">
                <h2 class="text-cream font-bold mb-4">اطلاعات</h2>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-muted">تاریخ ثبت:</span>
                        <span class="text-cream"><?= to_jalali($order['created_at'], 'Y/m/d H:i') ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-muted">روش ارسال:</span>
                        <span class="text-cream"><?= e($order['shipping_method'] ?? '-') ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-muted">درگاه پرداخت:</span>
                        <span class="text-cream"><?= e($order['gateway'] ?? '-') ?></span>
                    </div>
                    <?php if ($order['ref_no']): ?>
                        <div class="flex justify-between">
                            <span class="text-muted">شماره مرجع:</span>
                            <span class="text-cream text-xs"><?= e($order['ref_no']) ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
