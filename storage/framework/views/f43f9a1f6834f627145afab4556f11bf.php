<?php $__env->startSection('title','باشگاه مشتریان'); ?>
<?php $__env->startSection('heading','باشگاه مشتریان'); ?>
<?php $__env->startSection('subtitle','اعضا، امتیازها و کیف پول'); ?>

<?php $__env->startSection('content'); ?>
<div class="grid grid-4">
    <div class="card stat" style="padding:14px;min-height:auto;background:linear-gradient(135deg,rgba(56,189,248,.16),var(--panel))"><div class="lbl">اعضای باشگاه</div><div class="num"><?php echo \Modules\Core\Support\Num::fa(number_format($stats['members'])); ?></div></div>
    <div class="card stat" style="padding:14px;min-height:auto;background:linear-gradient(135deg,rgba(16,185,129,.14),var(--panel))"><div class="lbl">مجموع امتیازها</div><div class="num"><?php echo \Modules\Core\Support\Num::fa(number_format($stats['points'])); ?></div></div>
    <div class="card stat" style="padding:14px;min-height:auto;background:linear-gradient(135deg,rgba(245,158,11,.14),var(--panel))"><div class="lbl">مجموع کیف پول (<?php echo \Modules\Core\Support\Money::unitLabel(); ?>)</div><div class="num"><?php echo \Modules\Core\Support\Money::show($stats['wallet']); ?></div></div>
    <div class="card" style="padding:14px;display:flex;gap:8px;align-items:center;flex-wrap:wrap;justify-content:center">
        <a class="btn btn-ghost" href="<?php echo e(url('/app/loyalty/reports')); ?>">📊 گزارش</a>
        <a class="btn btn-ghost" href="<?php echo e(url('/app/loyalty/campaigns')); ?>">📣 کمپین</a>
        <a class="btn btn-ghost" href="<?php echo e(url('/app/loyalty/settings')); ?>">قوانین</a>
        <a class="btn btn-ghost" href="<?php echo e(url('/app/loyalty/wheel')); ?>">🎡 گردونه</a>
    </div>
</div>

<div class="card">
    <div class="table-wrap">
    <table>
        <thead><tr><th>مشتری</th><th>سطح</th><th>امتیاز</th><th>کیف پول</th><th>کد معرف</th><th></th></tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($m->customer->full_name ?? '—'); ?></td>
                <td><?php if($m->tier): ?><span class="badge" style="background:<?php echo e($m->tier->color); ?>22;color:<?php echo e($m->tier->color); ?>"><?php echo e($m->tier->name); ?></span><?php else: ?><span class="muted">—</span><?php endif; ?></td>
                <td><?php echo \Modules\Core\Support\Num::fa(number_format($m->points)); ?></td>
                <td><?php echo \Modules\Core\Support\Money::show($m->wallet_balance); ?></td>
                <td class="ltr muted"><?php echo e($m->referral_code); ?></td>
                <td><a href="<?php echo e(url('/app/loyalty/'.$m->id)); ?>">پرونده ←</a></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="6" class="empty">هنوز عضوی در باشگاه نیست. با اولین خرید مشتریان، خودکار عضو می‌شوند.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
    <div style="margin-top:14px"><?php echo e($members->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/demohwir/public_html/crm/Modules/Loyalty/Providers/../Resources/views/members.blade.php ENDPATH**/ ?>