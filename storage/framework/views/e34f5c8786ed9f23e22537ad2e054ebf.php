
<?php if(isset($loyalty) && $loyalty['member']): ?>
<div class="card mb-6">
    <h3 style="margin:0 0 12px; display:flex; align-items:center; gap:8px;">
        🏆 باشگاه مشتریان
    </h3>

    <div style="display:flex; gap:24px; flex-wrap:wrap; align-items:center;">
        <div>
            <div class="muted" style="font-size:12px;">امتیاز فعلی</div>
            <div style="font-size:26px; font-weight:700; color:#eab308;"><?php echo \Modules\Core\Support\Num::fa($loyalty['points'] ?? 0); ?></div>
        </div>

        <?php if($loyalty['tier']): ?>
            <div>
                <div class="muted" style="font-size:12px;">سطح</div>
                <span class="badge" style="background:#854d0e22; color:#facc15; padding:4px 14px; font-size:13px;">
                    <?php echo e($loyalty['tier']); ?>

                </span>
            </div>
        <?php endif; ?>

        <div>
            <div class="muted" style="font-size:12px;">کیف پول</div>
            <div style="font-weight:600;"><?php echo \Modules\Core\Support\Money::show($loyalty['member']->wallet_balance ?? 0); ?></div>
        </div>

        <?php if($loyalty['badges'] && $loyalty['badges']->count()): ?>
            <div style="flex:1; min-width:200px;">
                <div class="muted" style="font-size:12px; margin-bottom:4px;">نشان‌های اخیر</div>
                <div style="display:flex; gap:6px; flex-wrap:wrap;">
                    <?php $__currentLoopData = $loyalty['badges']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <span class="badge" style="background:#334155; font-size:11px; padding:2px 8px;">
                            <?php echo e($mb->badge->name ?? 'نشان'); ?>

                        </span>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>
<?php /**PATH /home/demohwir/public_html/crm/resources/views/partials/360/loyalty.blade.php ENDPATH**/ ?>