
<?php if(isset($journeys) && $journeys->isNotEmpty()): ?>
<div class="card mb-6">
    <h3 style="margin:0 0 10px;">🚀 سفرهای فعال مشتری</h3>
    <div style="display:flex; flex-direction:column; gap:8px;">
        <?php $__currentLoopData = $journeys; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div style="padding:10px 14px; background:#1e2937; border-radius:8px; display:flex; justify-content:space-between; align-items:center;">
                <div>
                    <strong><?php echo e($j->workflow->name ?? 'سفر خودکار'); ?></strong>
                    <div class="muted" style="font-size:12px; margin-top:1px;">
                        مرحله <?php echo e($j->current_step_order ?? 1); ?> • از <?php echo e($j->created_at->diffForHumans()); ?>

                    </div>
                </div>
                <span class="badge b-ok" style="font-size:11px;"><?php echo e($j->status); ?></span>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>
<?php endif; ?>
<?php /**PATH /home/demohwir/public_html/crm/resources/views/partials/360/journeys.blade.php ENDPATH**/ ?>