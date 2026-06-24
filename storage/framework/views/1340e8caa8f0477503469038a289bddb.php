
<div class="card mb-6" style="display:flex; gap:16px; align-items:center; flex-wrap:wrap; background: linear-gradient(90deg, #0f172a 0%, #1e2937 100%); border:1px solid #334155;">
    <div style="flex:1;">
        <div style="display:flex; gap:12px; align-items:center;">
            <div style="width:52px;height:52px;border-radius:50%;background:#334155;display:flex;align-items:center;justify-content:center;font-size:22px;color:#e2e8f0;">
                👤
            </div>
            <div>
                <h2 style="margin:0; font-size:22px;"><?php echo e($customer->full_name); ?></h2>
                <div class="muted" style="margin-top:2px; font-size:13px;">
                    <?php echo e($customer->phone); ?> • <?php echo e($customer->email ?? '—'); ?>

                    <?php if($customer->is_active ?? false): ?>
                        <span class="badge b-ok" style="margin-right:6px;">فعال</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
        <?php if(isset($rfm['segment'])): ?>
            <span class="badge" style="background:<?php echo e($rfm['color'] ?? '#64748b'); ?>22; color:<?php echo e($rfm['color'] ?? '#64748b'); ?>; font-weight:600; padding:5px 12px;">
                <?php echo e($rfm['segment']); ?>

            </span>
        <?php endif; ?>

        <a href="<?php echo e(url('/app/customers/'.$customer->id.'/edit')); ?>" class="btn btn-ghost">ویرایش</a>
        <a href="<?php echo e(url('/app/messages/create?customer_id='.$customer->id)); ?>" class="btn">ارسال پیام</a>
    </div>
</div>
<?php /**PATH /home/demohwir/public_html/crm/resources/views/partials/360/header.blade.php ENDPATH**/ ?>