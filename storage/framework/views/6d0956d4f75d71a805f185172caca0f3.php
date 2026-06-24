<?php $__env->startSection('title','سفارش‌ها'); ?>
<?php $__env->startSection('heading','سفارش‌ها'); ?>
<?php $__env->startSection('subtitle','همه سفارش‌ها، چه از فروشگاه و چه از ثبت دستی'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $statuses = [
        'pending'=>'در انتظار','processing'=>'در حال آماده‌سازی','on_hold'=>'معلق',
        'completed'=>'تکمیل‌شده','cancelled'=>'لغو شده','refunded'=>'مرجوعی','failed'=>'ناموفق',
    ];
    $sources = [
        'woocommerce' => 'ووکامرس',
        'manual_pricing' => 'ثبت سریع از روی محاسبه',
        'manual' => 'دستی',
    ];
?>
<div class="card">
    <div class="row" style="justify-content:space-between">
        <p class="muted" style="margin:0">در این بخش هم سفارش‌های فروشگاه را می‌بینید و هم سفارش‌هایی که از روی محاسبه مستقیم ثبت شده‌اند.</p>
        <a class="btn btn-ghost" href="<?php echo e(url('/app/orders/export')); ?>">⬇ دریافت فایل خروجی</a>
    </div>
</div>
<div class="card">
    <div class="table-wrap">
    <table>
        <thead><tr><th>شماره</th><th>مشتری</th><th>روش ثبت</th><th>وضعیت</th><th>مبلغ</th><th>پرداخت</th><th>فاکتور رسمی</th><th>نمایش فاکتور</th><th>جزئیات</th><th>تاریخ</th></tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td>#<?php echo \Modules\Core\Support\Num::fa($o->number); ?></td>
                <td><a href="<?php echo e(url('/app/customers/'.$o->customer_id)); ?>"><?php echo e($o->customer->full_name ?? '—'); ?></a></td>
                <td><?php echo e($sources[$o->source] ?? $o->source); ?></td>
                <td>
                    <form method="post" action="<?php echo e(url('/app/orders/'.$o->id.'/status')); ?>" style="display:flex;gap:6px;align-items:center">
                        <?php echo csrf_field(); ?>
                        <select name="status" style="width:auto;padding:6px 10px">
                            <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($key); ?>" <?php if($o->status===$key): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <button class="btn btn-ghost" style="padding:6px 12px">ثبت</button>
                    </form>
                </td>
                <td><?php echo \Modules\Core\Support\Money::show($o->total); ?> <?php echo \Modules\Core\Support\Money::unitLabel(); ?></td>
                <td>
                    <form method="post" action="<?php echo e(url('/app/orders/'.$o->id.'/pay')); ?>" style="display:flex;gap:6px;align-items:center">
                        <?php echo csrf_field(); ?>
                        <select name="gateway" style="width:auto;padding:6px 8px">
                            <option value="zarinpal">زرین‌پال</option>
                            <option value="zibal">زیبال</option>
                        </select>
                        <button class="btn" style="padding:6px 12px">پرداخت</button>
                    </form>
                </td>
                <td>
                    <form method="post" action="<?php echo e(url('/app/orders/'.$o->id.'/tax-invoice')); ?>" style="display:inline">
                        <?php echo csrf_field(); ?>
                        <button class="btn btn-ghost" style="padding:6px 12px">صدور فاکتور</button>
                    </form>
                </td>
                <td><a href="<?php echo e(url('/app/orders/'.$o->id.'/invoice')); ?>">فاکتور</a></td>
                <td><a href="<?php echo e(url('/app/orders/'.$o->id)); ?>">مشاهده</a></td>
                <td class="muted ltr"><?php echo \Modules\Core\Support\Jalali::date($o->placed_at); ?></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="10" class="empty">سفارشی ثبت نشده.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
    <div style="margin-top:14px"><?php echo e($orders->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/demohwir/public_html/crm/resources/views/app/orders.blade.php ENDPATH**/ ?>