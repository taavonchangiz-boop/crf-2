<?php $__env->startSection('title','پرداخت‌ها'); ?>
<?php $__env->startSection('heading','تراکنش‌های پرداخت'); ?>
<?php $__env->startSection('subtitle','زرین‌پال و زیبال'); ?>

<?php $__env->startSection('content'); ?>
<?php
  $st=['pending'=>['در انتظار','b-warn'],'paid'=>['موفق','b-ok'],'failed'=>['ناموفق','b-bad'],'canceled'=>['لغو','b-mut']];
  $gw=['zarinpal'=>'زرین‌پال','zibal'=>'زیبال'];
?>
<div class="card">
    <div class="table-wrap">
    <table>
        <thead><tr><th>ردیف</th><th>سفارش</th><th>درگاه</th><th>مبلغ </th><th>وضعیت</th><th>کد رهگیری</th><th>تاریخ</th></tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo \Modules\Core\Support\Num::fa($p->id); ?></td>
                <td>#<?php echo \Modules\Core\Support\Num::fa($p->order->number ?? '—'); ?></td>
                <td><?php echo e($gw[$p->gateway] ?? $p->gateway); ?></td>
                <td><?php echo \Modules\Core\Support\Money::show($p->amount); ?></td>
                <td><?php [$l,$c]=$st[$p->status]??[$p->status,'b-mut']; ?><span class="badge <?php echo e($c); ?>"><?php echo e($l); ?></span></td>
                <td class="ltr"><?php echo \Modules\Core\Support\Num::fa($p->ref_id ?? '—'); ?></td>
                <td class="muted ltr"><?php echo \Modules\Core\Support\Jalali::datetime($p->paid_at ?? $p->created_at); ?></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="7" class="empty">تراکنشی ثبت نشده است.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
    <div style="margin-top:14px"><?php echo e($payments->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/demohwir/public_html/crm/resources/views/app/payments.blade.php ENDPATH**/ ?>