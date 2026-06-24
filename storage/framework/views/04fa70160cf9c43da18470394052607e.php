<?php $__env->startSection('title','گزارش‌های باشگاه'); ?>
<?php $__env->startSection('heading','گزارش‌های پیشرفته باشگاه مشتریان'); ?>
<?php $__env->startSection('subtitle','گزارش خرید، امتیاز، کیف پول و معرفی دوستان'); ?>

<?php $__env->startSection('content'); ?>
<div class="grid grid-4">
    <div class="card stat"><div class="num"><?php echo \Modules\Core\Support\Num::fa(number_format($stats['members'])); ?></div><div class="lbl">اعضا</div></div>
    <div class="card stat"><div class="num"><?php echo \Modules\Core\Support\Num::fa(number_format($stats['points_current'])); ?></div><div class="lbl">امتیاز فعلی</div></div>
    <div class="card stat"><div class="num"><?php echo \Modules\Core\Support\Money::show($stats['wallet']); ?></div><div class="lbl">کیف پول کل (<?php echo \Modules\Core\Support\Money::unitLabel(); ?>)</div></div>
    <div class="card stat"><div class="num"><?php echo \Modules\Core\Support\Num::fa(number_format($stats['referrals'])); ?></div><div class="lbl">کل معرفی‌ها</div></div>
</div>

<div class="grid grid-4">
    <div class="card stat"><div class="num"><?php echo \Modules\Core\Support\Num::fa(number_format($stats['order_points'])); ?></div><div class="lbl">امتیاز داده‌شده از خرید</div></div>
    <div class="card stat"><div class="num"><?php echo \Modules\Core\Support\Money::show($stats['order_wallet']); ?></div><div class="lbl">اعتبار داده‌شده از خرید (<?php echo \Modules\Core\Support\Money::unitLabel(); ?>)</div></div>
    <div class="card stat"><div class="num"><?php echo \Modules\Core\Support\Num::fa(number_format($stats['rewarded_members'])); ?></div><div class="lbl">اعضای پاداش‌گرفته از خرید</div></div>
    <div class="card stat"><div class="num"><?php echo \Modules\Core\Support\Money::show($stats['referral_sales']); ?></div><div class="lbl">فروش ناشی از معرفی (<?php echo \Modules\Core\Support\Money::unitLabel(); ?>)</div></div>
</div>

<div class="grid grid-4">
    <div class="card stat"><div class="num"><?php echo \Modules\Core\Support\Num::fa(number_format($stats['rollback_points'])); ?></div><div class="lbl">برگشت امتیاز از لغو و مرجوعی</div></div>
    <div class="card stat"><div class="num"><?php echo \Modules\Core\Support\Money::show($stats['rollback_wallet']); ?></div><div class="lbl">برگشت کیف پول از لغو و مرجوعی (<?php echo \Modules\Core\Support\Money::unitLabel(); ?>)</div></div>
    <div class="card stat"><div class="num"><?php echo \Modules\Core\Support\Num::fa(number_format($stats['referred_buyers'])); ?></div><div class="lbl">زیرمجموعه‌های دارای خرید</div></div>
    <div class="card stat"><div class="num"><?php echo \Modules\Core\Support\Num::fa(number_format($stats['orders'])); ?></div><div class="lbl">کل سفارش‌ها</div></div>
</div>

<div class="grid grid-2">
    <div class="card">
        <h3 style="margin-top:0">بیشترین اثر خرید روی باشگاه</h3>
        <div class="table-wrap"><table><thead><tr><th>عضو</th><th>سطح</th><th>امتیاز از خرید</th><th>کیف پول از خرید</th></tr></thead><tbody>
            <?php $__empty_1 = true; $__currentLoopData = $topPurchaseEffects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($m->customer?->full_name ?? '—'); ?></td>
                    <td><?php echo e($m->tier?->name ?? '—'); ?></td>
                    <td><?php echo \Modules\Core\Support\Num::fa(number_format($m->purchase_points ?? 0)); ?></td>
                    <td><?php echo \Modules\Core\Support\Money::show($m->purchase_wallet ?? 0); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="4" class="empty">هنوز اثری از پاداش خرید ثبت نشده است.</td></tr>
            <?php endif; ?>
        </tbody></table></div>
    </div>
    <div class="card">
        <h3 style="margin-top:0">بهترین معرف‌ها</h3>
        <div class="table-wrap"><table><thead><tr><th>عضو</th><th>تعداد معرفی مستقیم</th><th>کد معرفی</th></tr></thead><tbody>
            <?php $__currentLoopData = $topReferrers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr><td><?php echo e($m->customer?->full_name ?? '—'); ?></td><td><?php echo \Modules\Core\Support\Num::fa($m->direct_referrals_count); ?></td><td class="ltr"><?php echo e($m->referral_code); ?></td></tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody></table></div>
    </div>
</div>

<div class="card">
    <h3 style="margin-top:0">اثر سفارش‌ها روی باشگاه مشتریان</h3>
    <div class="table-wrap"><table><thead><tr><th>سفارش</th><th>مشتری</th><th>وضعیت</th><th>امتیاز داده‌شده</th><th>کیف پول داده‌شده</th><th>امتیاز برگشتی</th><th>کیف پول برگشتی</th><th>تاریخ</th></tr></thead><tbody>
        <?php $__empty_1 = true; $__currentLoopData = $recentOrderEffects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><a href="<?php echo e(url('/app/orders/'.$row['order']->id)); ?>">#<?php echo \Modules\Core\Support\Num::fa($row['order']->number ?: $row['order']->id); ?></a></td>
                <td><?php echo e($row['customer']?->full_name ?? '—'); ?></td>
                <td><?php echo e(['pending'=>'در انتظار','processing'=>'در حال آماده‌سازی','on_hold'=>'معلق','completed'=>'تکمیل‌شده','cancelled'=>'لغو شده','refunded'=>'مرجوعی','failed'=>'ناموفق'][$row['order']->status] ?? $row['order']->status); ?></td>
                <td><?php echo \Modules\Core\Support\Num::fa(number_format($row['points_added'])); ?></td>
                <td><?php echo \Modules\Core\Support\Money::show($row['wallet_added']); ?></td>
                <td><?php echo \Modules\Core\Support\Num::fa(number_format($row['points_back'])); ?></td>
                <td><?php echo \Modules\Core\Support\Money::show($row['wallet_back']); ?></td>
                <td><?php echo \Modules\Core\Support\Jalali::datetime($row['order']->placed_at); ?></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="8" class="empty">هنوز اثری از سفارش‌ها در باشگاه ثبت نشده است.</td></tr>
        <?php endif; ?>
    </tbody></table></div>
</div>

<div class="grid grid-2">
    <div class="card">
        <h3 style="margin-top:0">برترین امتیازها</h3>
        <div class="table-wrap"><table><thead><tr><th>عضو</th><th>سطح</th><th>امتیاز کل</th></tr></thead><tbody>
            <?php $__currentLoopData = $topPoints; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr><td><?php echo e($m->customer?->full_name ?? '—'); ?></td><td><?php echo e($m->tier?->name ?? '—'); ?></td><td><?php echo \Modules\Core\Support\Num::fa(number_format($m->points_lifetime)); ?></td></tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody></table></div>
    </div>
    <div class="card">
        <h3 style="margin-top:0">اعضا نزدیک به سطح بعدی</h3>
        <div class="table-wrap"><table><thead><tr><th>عضو</th><th>سطح فعلی</th><th>امتیاز کل</th></tr></thead><tbody>
            <?php $__empty_1 = true; $__currentLoopData = $nearTier; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr><td><?php echo e($m->customer?->full_name ?? '—'); ?></td><td><?php echo e($m->tier?->name ?? '—'); ?></td><td><?php echo \Modules\Core\Support\Num::fa(number_format($m->points_lifetime)); ?></td></tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="3" class="empty">داده‌ای وجود ندارد.</td></tr>
            <?php endif; ?>
        </tbody></table></div>
    </div>
</div>

<div class="card">
    <h3 style="margin-top:0">برگشت‌ها بعد از لغو یا مرجوعی</h3>
    <div class="table-wrap"><table><thead><tr><th>عضو</th><th>نوع</th><th>مقدار</th><th>علت</th><th>تاریخ</th></tr></thead><tbody>
        <?php $__empty_1 = true; $__currentLoopData = $recentRollbacks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($tx->member?->customer?->full_name ?? '—'); ?></td>
                <td><?php echo e(\Modules\Loyalty\Entities\LoyaltyTransaction::KINDS[$tx->kind] ?? $tx->kind); ?></td>
                <td><?php echo \Modules\Core\Support\Num::fa(number_format($tx->amount)); ?></td>
                <td class="muted"><?php echo e($tx->reason); ?></td>
                <td><?php echo \Modules\Core\Support\Jalali::datetime($tx->created_at); ?></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="5" class="empty">برگشتی ثبت نشده است.</td></tr>
        <?php endif; ?>
    </tbody></table></div>
</div>

<div class="card">
    <h3 style="margin-top:0">تراکنش‌های ۳۰ روز اخیر</h3>
    <div class="table-wrap"><table><thead><tr><th>تاریخ</th><th>نوع</th><th>جهت</th><th>جمع مقدار</th><th>تعداد</th></tr></thead><tbody>
        <?php $__empty_1 = true; $__currentLoopData = $dailyTransactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e(\Modules\Core\Support\Jalali::date(\Carbon\Carbon::parse($r->d))); ?></td>
                <td><?php echo e(\Modules\Loyalty\Entities\LoyaltyTransaction::KINDS[$r->kind] ?? $r->kind); ?></td>
                <td><?php echo e($r->direction==='credit'?'واریز':'برداشت'); ?></td>
                <td><?php echo \Modules\Core\Support\Num::fa(number_format($r->total)); ?></td>
                <td><?php echo \Modules\Core\Support\Num::fa($r->cnt); ?></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="5" class="empty">داده‌ای وجود ندارد.</td></tr>
        <?php endif; ?>
    </tbody></table></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/demohwir/public_html/crm/Modules/Loyalty/Providers/../Resources/views/reports.blade.php ENDPATH**/ ?>