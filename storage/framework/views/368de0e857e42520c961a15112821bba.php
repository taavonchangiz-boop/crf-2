<?php $__env->startSection('title','قیف فروش'); ?>
<?php $__env->startSection('heading','قیف فروش'); ?>
<?php $__env->startSection('subtitle','مدیریت سرنخ‌ها'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <h3 style="margin-top:0">افزودن سرنخ</h3>
    <form method="post" action="<?php echo e(url('/app/pipeline')); ?>" class="row">
        <?php echo csrf_field(); ?>
        <div style="flex:1;min-width:140px"><label>نام</label><input name="name" required></div>
        <div style="min-width:120px"><label>موبایل</label><input name="phone" class="ltr"></div>
        <div style="min-width:120px"><label>ارزش </label><input name="value" class="ltr"></div>
        <div style="min-width:130px"><label>مرحله</label>
            <select name="status_id"><?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($st->id); ?>"><?php echo e($st->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
        </div>
        <button class="btn">افزودن</button>
    </form>
</div>

<div style="display:flex;gap:14px;overflow-x:auto;padding-bottom:8px;align-items:flex-start">
    <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div style="min-width:260px;flex:1">
            <div class="card" style="margin-bottom:10px;border-top:3px solid <?php echo e($st->color); ?>">
                <div style="display:flex;justify-content:space-between;align-items:center">
                    <b><?php echo e($st->name); ?></b>
                    <span class="badge b-mut"><?php echo \Modules\Core\Support\Num::fa($totals[$st->id]['count'] ?? 0); ?></span>
                </div>
                <div class="muted" style="font-size:.8rem;margin-top:4px"><?php echo \Modules\Core\Support\Money::show($totals[$st->id]['value'] ?? 0); ?> <?php echo \Modules\Core\Support\Money::unitLabel(); ?></div>
            </div>
            <?php $__empty_1 = true; $__currentLoopData = $leads->get($st->id, collect()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lead): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="card" style="padding:12px;margin-bottom:8px">
                    <a href="<?php echo e(url('/app/pipeline/'.$lead->id)); ?>" style="font-weight:700;font-size:.95rem"><?php echo e($lead->name); ?></a>
                    <?php if($lead->phone): ?>
                    <div style="margin-top:6px">
                        <span style="display:inline-flex;align-items:center;gap:5px;background:#172033;border:1px solid var(--line);border-radius:8px;padding:3px 10px;font-size:.8rem">
                            <span>📱</span><span class="ltr"><?php echo \Modules\Core\Support\Num::fa($lead->phone); ?></span>
                        </span>
                    </div>
                    <?php endif; ?>
                    <div style="font-size:.85rem;margin-top:8px;color:var(--acc)"><?php echo \Modules\Core\Support\Money::show($lead->value); ?> <?php echo \Modules\Core\Support\Money::unitLabel(); ?></div>
                    <form method="post" action="<?php echo e(url('/app/pipeline/'.$lead->id.'/move')); ?>" style="margin-top:8px;display:flex;gap:6px">
                        <?php echo csrf_field(); ?>
                        <select name="status_id" style="padding:5px 8px;font-size:.78rem">
                            <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($s->id); ?>" <?php if($s->id==$lead->status_id): echo 'selected'; endif; ?>><?php echo e($s->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <button class="btn btn-ghost" style="padding:5px 10px;font-size:.78rem">انتقال</button>
                    </form>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="muted" style="text-align:center;padding:14px;font-size:.8rem">خالی</div>
            <?php endif; ?>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/demohwir/public_html/crm/resources/views/app/pipeline.blade.php ENDPATH**/ ?>