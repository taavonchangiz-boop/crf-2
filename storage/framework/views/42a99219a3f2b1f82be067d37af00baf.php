<?php $__env->startSection('title','تحلیل هوشمند'); ?>
<?php $__env->startSection('heading','تحلیل هوشمند مشتریان'); ?>
<?php $__env->startSection('subtitle','سگمنت‌بندی، ریزش و مشتریان وفادار'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $colors = ['مشتری وفادار ویژه'=>'#10b981','مشتری خوب'=>'#38bdf8','عادی'=>'#a78bfa','در خطر ریزش'=>'#f59e0b','کم‌فعال'=>'#ef4444','غیرفعال'=>'#94a3b8'];
    $total = array_sum($distribution) ?: 1;
    // ساخت conic-gradient برای نمودار دایره‌ای
    $stops = []; $acc = 0;
    foreach ($distribution as $seg => $cnt) {
        $start = $acc / $total * 360; $acc += $cnt; $end = $acc / $total * 360;
        $col = $colors[$seg] ?? '#64748b';
        $stops[] = "{$col} {$start}deg {$end}deg";
    }
    $gradient = count($stops) ? 'conic-gradient('.implode(',', $stops).')' : '#334155';
?>

<div class="grid grid-2">
    <div class="card">
        <h3 style="margin-top:0">گروه‌بندی مشتریان بر پایه رفتار خرید</h3>
        <div style="display:flex;gap:20px;align-items:center;flex-wrap:wrap">
            <div style="width:160px;height:160px;border-radius:50%;background:<?php echo e($gradient); ?>;flex-shrink:0;
                        display:flex;align-items:center;justify-content:center">
                <div style="width:90px;height:90px;border-radius:50%;background:var(--panel);display:flex;flex-direction:column;align-items:center;justify-content:center">
                    <b style="font-size:1.3rem"><?php echo \Modules\Core\Support\Num::fa(number_format($total)); ?></b><span class="muted" style="font-size:.72rem">مشتری</span>
                </div>
            </div>
            <div style="flex:1;min-width:180px">
                <?php $__empty_1 = true; $__currentLoopData = $distribution; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $seg => $cnt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div style="display:flex;justify-content:space-between;align-items:center;padding:5px 0">
                        <span><span style="display:inline-block;width:10px;height:10px;border-radius:3px;background:<?php echo e($colors[$seg] ?? '#64748b'); ?>;margin-left:6px"></span><?php echo e($seg); ?></span>
                        <span class="muted"><?php echo \Modules\Core\Support\Num::fa($cnt); ?> (<?php echo \Modules\Core\Support\Num::fa(round($cnt/$total*100)); ?>٪)</span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="empty">داده‌ای موجود نیست.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="card">
        <h3 style="margin-top:0">💡 این بخش چه می‌گوید؟</h3>
        <p class="muted" style="line-height:2">این تحلیل بر اساس سه معیار انجام می‌شود:
        <b>تازگی آخرین خرید</b>، <b>تعداد خرید</b> و <b>مجموع مبلغ خرید</b>.
        مشتریان به‌صورت خودکار در گروه‌های وفادار، خوب، عادی، در خطر ریزش و کم‌فعال دسته‌بندی می‌شوند
        تا بدانید روی چه کسانی تمرکز کنید.</p>
    </div>
</div>

<div class="grid grid-2">
    <div class="card">
        <h3 style="margin-top:0">⚠️ مشتریان در خطر ریزش</h3>
        <div class="table-wrap"><table>
            <thead><tr><th>مشتری</th><th>ریسک ریزش</th><th>آخرین خرید</th></tr></thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $atRisk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><a href="<?php echo e(url('/app/customers/'.$row['c']->id)); ?>"><?php echo e($row['c']->full_name); ?></a></td>
                    <td>
                        <div style="background:#172033;border-radius:6px;height:8px;width:80px;overflow:hidden;display:inline-block;vertical-align:middle">
                            <div style="height:100%;width:<?php echo e($row['i']['churn_risk']); ?>%;background:#ef4444"></div>
                        </div>
                        <span class="muted" style="margin-right:6px"><?php echo \Modules\Core\Support\Num::fa($row['i']['churn_risk']); ?>٪</span>
                    </td>
                    <td class="muted"><?php echo \Modules\Core\Support\Num::fa($row['i']['rfm']['recency_days']); ?> روز پیش</td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="3" class="empty">مشتری پرخطری شناسایی نشد.</td></tr>
            <?php endif; ?>
            </tbody>
        </table></div>
    </div>

    <div class="card">
        <h3 style="margin-top:0">⭐ مشتریان وفادار ویژه</h3>
        <div class="table-wrap"><table>
            <thead><tr><th>مشتری</th><th>تعداد خرید</th><th>مجموع خرید</th></tr></thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $vip; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><a href="<?php echo e(url('/app/customers/'.$row['c']->id)); ?>"><?php echo e($row['c']->full_name); ?></a></td>
                    <td class="ltr"><?php echo \Modules\Core\Support\Num::fa($row['i']['rfm']['frequency']); ?></td>
                    <td><?php echo \Modules\Core\Support\Money::show($row['i']['rfm']['monetary']); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="3" class="empty">مشتری وفاداری شناسایی نشد.</td></tr>
            <?php endif; ?>
            </tbody>
        </table></div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/demohwir/public_html/crm/resources/views/app/insights.blade.php ENDPATH**/ ?>