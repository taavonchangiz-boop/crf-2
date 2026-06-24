<?php $__env->startSection('title', 'نمای ۳۶۰'); ?>
<?php $__env->startSection('heading', $customer->full_name ?? 'مشتری'); ?>
<?php $__env->startSection('subtitle', 'پروفایل کامل مشتری'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto" dir="rtl">

    
    <?php echo $__env->make('partials.360.header', ['customer' => $customer, 'rfm' => $rfm ?? []], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <?php echo $__env->make('partials.360.stats', ['stats' => $stats ?? []], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="grid grid-2" style="gap:18px; margin-bottom:18px;">
        
        <div class="card">
            <h3 style="margin:0 0 12px;">🎯 گروه رفتاری (RFM)</h3>
            <div style="display:flex; align-items:center; gap:12px;">
                <div>
                    <div style="font-size:24px; font-weight:800; color:<?php echo e($rfm['color'] ?? '#64748b'); ?>;">
                        <?php echo e($rfm['segment'] ?? 'نامشخص'); ?>

                    </div>
                    <div class="muted" style="font-size:13px;">امتیاز: <?php echo \Modules\Core\Support\Num::fa($rfm['score'] ?? 0); ?></div>
                </div>
                <div style="margin-right:auto; text-align:left;">
                    <div class="muted" style="font-size:12px;">ریسک ریزش</div>
                    <div style="font-size:22px; font-weight:700; color:#f59e0b;"><?php echo \Modules\Core\Support\Num::fa($churn_risk ?? 0); ?>٪</div>
                </div>
            </div>
        </div>

        
        <?php echo $__env->make('partials.360.loyalty', ['loyalty' => $loyalty ?? []], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>

    <div class="grid grid-2" style="gap:18px; margin-bottom:18px;">
        <?php echo $__env->make('partials.360.journeys', ['journeys' => $journeys ?? collect()], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php echo $__env->make('partials.360.timeline', ['timeline' => $timeline ?? collect()], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>

    <?php echo $__env->make('partials.360.quick-actions', ['customer' => $customer, 'quick_actions' => $quick_actions ?? []], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div style="margin-top:20px; text-align:center;">
        <a href="<?php echo e(url('/app/customers')); ?>" class="btn btn-ghost">بازگشت به لیست مشتریان</a>
    </div>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/demohwir/public_html/crm/resources/views/app/customer360.blade.php ENDPATH**/ ?>