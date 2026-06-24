<?php $__env->startSection('title','مشتریان'); ?>
<?php $__env->startSection('heading','مشتریان'); ?>
<?php $__env->startSection('subtitle','مدیریت پایگاه مشتریان'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <form method="get" class="row">
        <div style="flex:1">
            <label>جستجو (نام، ایمیل، موبایل)</label>
            <input name="search" value="<?php echo e(request('search')); ?>" placeholder="مثلاً علی یا ۰۹۱۲...">
        </div>
        <button class="btn">جستجو</button>
        <a class="btn btn-ghost" href="<?php echo e(url('/app/customers/export')); ?>">⬇ دریافت فایل خروجی</a>
    </form>
</div>

<div class="card">
    <div class="table-wrap">
    <table>
        <thead><tr>
            <th>نام</th>
            <th>ایمیل</th>
            <th>موبایل</th>
            <th>منبع</th>
            <th>سفارش</th>
            <th>ارزش طول عمر</th>
            <th>عملیات</th>
        </tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($c->full_name); ?></td>
                <td><span class="email"><?php echo e($c->email ?? '—'); ?></span></td>
                <td class="ltr"><?php echo \Modules\Core\Support\Num::fa($c->phone ?? '—'); ?></td>
                <td>
                    <?php if($c->source==='woocommerce'): ?><span class="badge b-ok">ووکامرس</span>
                    <?php elseif($c->source==='manual'): ?><span class="badge b-mut">دستی</span>
                    <?php elseif($c->source==='club_portal'): ?><span class="badge b-ok">باشگاه</span>
                    <?php elseif($c->source==='form'): ?><span class="badge b-warn">فرم سایت</span>
                    <?php else: ?><span class="badge b-warn"><?php echo e($c->source ?: 'نامشخص'); ?></span><?php endif; ?>
                </td>
                <td><?php echo \Modules\Core\Support\Num::fa($c->orders_count ?? 0); ?></td>
                <td><?php echo \Modules\Core\Support\Money::show($c->lifetime_value); ?></td>
                <td>
                    <a href="<?php echo e(url('/app/customers/'.$c->id)); ?>" class="btn" style="padding:5px 12px;font-size:13px;">نمای ۳۶۰ ←</a>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="7" class="empty">مشتری‌ای یافت نشد.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
    <div style="margin-top:14px"><?php echo e($customers->withQueryString()->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/demohwir/public_html/crm/resources/views/app/customers.blade.php ENDPATH**/ ?>