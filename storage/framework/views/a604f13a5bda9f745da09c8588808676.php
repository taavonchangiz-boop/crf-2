<?php $__env->startSection('title','گزارش‌ها'); ?>
<?php $__env->startSection('heading','گزارش‌ساز'); ?>
<?php $__env->startSection('subtitle','تحلیل داده‌ها'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $descriptions = [
        'sales_by_status' => 'در این گزارش می‌بینید هر وضعیت سفارش چه سهمی از فروش و تعداد سفارش‌ها را دارد.',
        'sales_by_source' => 'در این گزارش مشخص می‌شود فروش‌ها از چه منبعی وارد سامانه شده‌اند.',
        'top_customers' => 'این گزارش، مشتری‌هایی را نشان می‌دهد که بیشترین ارزش خرید را داشته‌اند.',
        'customers_by_src' => 'در این گزارش می‌بینید مشتری‌ها از چه راهی وارد سامانه شده‌اند.',
        'monthly_sales' => 'این گزارش روند فروش ماهانه را نشان می‌دهد.',
        'payments_by_gateway' => 'این گزارش نشان می‌دهد هر درگاه چه تعداد پرداخت و چه مبلغی داشته است.',
        'tax_invoices_status' => 'این گزارش وضعیت فاکتورهای رسمی و جمع مبلغ و مالیات آن‌ها را نشان می‌دهد.',
        'loyalty_from_sales' => 'این گزارش اثر خریدها روی امتیاز، کیف پول و برگشت‌ها را نشان می‌دهد.',
        'referral_sales' => 'این گزارش نشان می‌دهد معرفی دوستان چه مقدار فروش ایجاد کرده است.',
        'orders_loyalty_effect' => 'این گزارش سفارش‌هایی را نشان می‌دهد که بیشترین اثر را روی باشگاه مشتریان داشته‌اند.',
    ];

    $moneyKeys = ['مبلغ','ارزش','مبلغ کل','میانگین سفارش','جمع مبلغ','جمع مالیات','جمع قابل پرداخت','فروش ناشی از معرفی','کیف پول داده‌شده','کیف پول برگشتی','مقدار'];
?>
<div class="card">
    <form method="get" class="row">
        <div style="flex:1;min-width:220px"><label>نوع گزارش</label>
            <select name="type" onchange="this.form.submit()">
                <?php $__currentLoopData = $reports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k=>$v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if($type===$k): echo 'selected'; endif; ?>><?php echo e($v); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div><label>از تاریخ</label><input name="from" class="jdate" value="<?php echo e($from); ?>" placeholder="۱۴۰۵/۰۱/۰۱"></div>
        <div><label>تا تاریخ</label><input name="to" class="jdate" value="<?php echo e($to); ?>" placeholder="۱۴۰۵/۱۲/۲۹"></div>
        <button class="btn">اعمال فیلتر</button>
        <a class="btn btn-ghost" href="<?php echo e(url('/app/reports/export?type='.$type.'&from='.urlencode($from).'&to='.urlencode($to))); ?>">⬇ دریافت فایل خروجی</a>
    </form>
</div>

<div class="card">
    <h3 style="margin-top:0"><?php echo e($reports[$type] ?? ''); ?></h3>
    <p class="muted"><?php echo e($descriptions[$type] ?? 'این گزارش برای بررسی بهتر وضعیت کسب‌وکار ساخته شده است.'); ?></p>
    <div class="table-wrap">
    <table>
        <?php if(!empty($rows)): ?>
            <thead><tr><?php $__currentLoopData = array_keys($rows[0]); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><th><?php echo e($h); ?></th><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr></thead>
            <tbody>
            <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <?php $__currentLoopData = $r; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k=>$v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <td>
                            <?php if(in_array($k, $moneyKeys, true) && is_numeric($v)): ?>
                                <?php echo \Modules\Core\Support\Money::show($v); ?>
                            <?php elseif(is_numeric($v)): ?>
                                <?php echo \Modules\Core\Support\Num::fa($v); ?>
                            <?php else: ?>
                                <?php echo e(\Modules\Core\Support\Num::fa($v)); ?>

                            <?php endif; ?>
                        </td>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        <?php else: ?>
            <tbody><tr><td class="empty">داده‌ای برای نمایش نیست.</td></tr></tbody>
        <?php endif; ?>
    </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/demohwir/public_html/crm/resources/views/app/reports.blade.php ENDPATH**/ ?>