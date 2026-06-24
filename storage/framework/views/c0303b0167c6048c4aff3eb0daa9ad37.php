<?php $__env->startSection('title','لاگ همگام‌سازی'); ?>
<?php $__env->startSection('heading','لاگ همگام‌سازی'); ?>
<?php $__env->startSection('subtitle','پیگیری رفت‌وآمد اطلاعات بین سامانه و ووکامرس'); ?>

<?php $__env->startSection('content'); ?>
<div class="grid grid-4">
    <div class="card stat"><div class="num"><?php echo \Modules\Core\Support\Num::fa($summary['total'] ?? 0); ?></div><div class="lbl">کل موردها</div></div>
    <div class="card stat"><div class="num"><?php echo \Modules\Core\Support\Num::fa($summary['success'] ?? 0); ?></div><div class="lbl">موفق</div></div>
    <div class="card stat"><div class="num"><?php echo \Modules\Core\Support\Num::fa($summary['failed'] ?? 0); ?></div><div class="lbl">ناموفق</div></div>
    <div class="card stat"><div class="num"><?php echo \Modules\Core\Support\Num::fa($summary['pending'] ?? 0); ?></div><div class="lbl">در صف</div></div>
</div>

<div class="card">
    <p class="muted" style="margin-top:0">در این بخش، رفت‌وآمد اطلاعات بین ووکامرس و سامانه ثبت می‌شود. اگر موردی ناموفق باشد، می‌توانید آن را دوباره برای انجام در صف بگذارید.</p>

    <form method="get" class="row" style="margin-bottom:12px;">
        <div style="min-width:180px;flex:1;"><label>فروشگاه</label>
            <select name="connection_id">
                <option value="">همه فروشگاه‌ها</option>
                <?php $__currentLoopData = $connections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $connection): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($connection->id); ?>" <?php if(request('connection_id') == $connection->id): echo 'selected'; endif; ?>><?php echo e($connection->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div style="min-width:150px;"><label>نتیجه</label>
            <select name="status">
                <option value="">همه</option>
                <option value="success" <?php if(request('status')==='success'): echo 'selected'; endif; ?>>موفق</option>
                <option value="failed" <?php if(request('status')==='failed'): echo 'selected'; endif; ?>>ناموفق</option>
                <option value="pending" <?php if(request('status')==='pending'): echo 'selected'; endif; ?>>در صف</option>
            </select>
        </div>
        <div style="min-width:150px;"><label>مسیر</label>
            <select name="direction">
                <option value="">همه</option>
                <option value="in" <?php if(request('direction')==='in'): echo 'selected'; endif; ?>>از فروشگاه به سامانه</option>
                <option value="out" <?php if(request('direction')==='out'): echo 'selected'; endif; ?>>از سامانه به فروشگاه</option>
            </select>
        </div>
        <div style="min-width:150px;"><label>نوع داده</label>
            <select name="entity">
                <option value="">همه</option>
                <option value="order" <?php if(request('entity')==='order'): echo 'selected'; endif; ?>>سفارش</option>
                <option value="customer" <?php if(request('entity')==='customer'): echo 'selected'; endif; ?>>مشتری</option>
                <option value="product" <?php if(request('entity')==='product'): echo 'selected'; endif; ?>>کالا</option>
            </select>
        </div>
        <button class="btn">اعمال فیلتر</button>
        <a class="btn btn-ghost" href="<?php echo e(url('/app/sync-logs')); ?>">پاک کردن فیلتر</a>
        <a class="btn btn-ghost" href="<?php echo e(url('/app/sync-logs/export')); ?>">⬇ دریافت خروجی</a>
    </form>

    <div class="table-wrap">
    <table>
        <thead><tr>
            <th>ردیف</th>
            <th>فروشگاه</th>
            <th>نوع داده</th>
            <th>شناسه در فروشگاه</th>
            <th>مسیر</th>
            <th>نتیجه</th>
            <th>زمان</th>
            <th>خلاصه</th>
            <th>علت خطا</th>
            <th>ارسال دوباره</th>
        </tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo \Modules\Core\Support\Num::fa($log->id); ?></td>
                <td><?php echo e($log->connection?->name ?? '—'); ?></td>
                <td><?php echo e($log->entityLabel()); ?></td>
                <td class="ltr"><?php echo \Modules\Core\Support\Num::fa($log->woo_id ?? '—'); ?></td>
                <td class="muted"><?php echo e($log->directionLabel()); ?></td>
                <td>
                    <?php if($log->status==='success'): ?><span class="badge b-ok"><?php echo e($log->statusLabel()); ?></span>
                    <?php elseif($log->status==='failed'): ?><span class="badge b-bad"><?php echo e($log->statusLabel()); ?></span>
                    <?php else: ?><span class="badge b-warn"><?php echo e($log->statusLabel()); ?></span><?php endif; ?>
                </td>
                <td class="muted ltr"><?php echo \Modules\Core\Support\Jalali::datetime($log->created_at); ?></td>
                <td class="muted" style="white-space:normal;min-width:180px;"><?php echo e(\Modules\Core\Support\Num::fa($log->payloadSummary())); ?></td>
                <td class="muted" style="white-space:normal;min-width:220px;"><?php echo e(\Modules\Core\Support\Num::fa($log->shortError())); ?></td>
                <td>
                    <div style="display:flex;gap:6px;flex-wrap:wrap;">
                        <a class="btn btn-ghost" style="padding:5px 12px" href="<?php echo e(url('/app/sync-logs/'.$log->id)); ?>">جزئیات</a>
                        <?php if($log->status==='failed'): ?>
                            <form method="post" action="<?php echo e(url('/app/sync-logs/'.$log->id.'/resend')); ?>" style="display:inline">
                                <?php echo csrf_field(); ?>
                                <button class="btn btn-ghost" style="padding:5px 12px" title="این مورد دوباره در صف قرار می‌گیرد">🔄 ارسال دوباره</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="10" class="empty">موردی برای نمایش وجود ندارد. (اگر فروشگاه متصل دارید، لاگ‌ها به زودی ظاهر می‌شوند)</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>

    
    <?php if($logs instanceof \Illuminate\Pagination\LengthAwarePaginator && $logs->hasPages()): ?>
        <div style="margin-top:14px"><?php echo e($logs->links()); ?></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/demohwir/public_html/crm/resources/views/app/sync_logs.blade.php ENDPATH**/ ?>