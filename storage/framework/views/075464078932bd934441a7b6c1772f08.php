<?php $__env->startSection('title','یادآوری‌ها'); ?>
<?php $__env->startSection('heading','یادآوری‌های سررسیدشده'); ?>
<?php $__env->startSection('subtitle','پیگیری‌های امروز و گذشته'); ?>

<?php $__env->startSection('content'); ?>
<div class="grid grid-2">
    <div class="card">
        <h3 style="margin-top:0">➕ ثبت یادآوری جدید</h3>
        <p class="muted">برای مشتری یا سرنخ، یک پیگیری زمان‌دار ثبت کنید.</p>
        <form method="post" action="<?php echo e(url('/app/activities')); ?>">
            <?php echo csrf_field(); ?>
            <div class="grid grid-2">
                <div>
                    <label>نوع مخاطب</label>
                    <select name="subject_type" id="subjectType" onchange="toggleSubjectList()">
                        <option value="customer">مشتری</option>
                        <option value="lead">مخاطب بالقوه</option>
                    </select>
                </div>
                <div>
                    <label>مخاطب</label>
                    <select name="subject_id" id="customerList">
                        <?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($c->id); ?>"><?php echo e($c->full_name); ?> <?php if($c->phone): ?> - <?php echo e($c->phone); ?> <?php endif; ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <select name="subject_id" id="leadList" disabled style="display:none">
                        <?php $__currentLoopData = $leads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($l->id); ?>"><?php echo e($l->name ?: 'سرنخ #'.$l->id); ?> <?php if($l->phone): ?> - <?php echo e($l->phone); ?> <?php endif; ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div>
                    <label>نوع فعالیت</label>
                    <select name="type">
                        <?php $__currentLoopData = \Modules\Core\Entities\Activity::TYPES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k=>$v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if($k==='task'): echo 'selected'; endif; ?>><?php echo e($v); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div>
                    <label>تاریخ سررسید</label>
                    <input name="due" class="jdate" placeholder="۱۴۰۵/۰۳/۲۶" required>
                </div>
            </div>
            <label>توضیح یادآوری</label>
            <textarea name="body" rows="3" required placeholder="مثلاً تماس برای پیگیری سفارش"></textarea>
            <button class="btn" style="margin-top:12px">ثبت یادآوری</button>
        </form>
    </div>
    <div class="card">
        <h3 style="margin-top:0">⏰ یادآوری‌های سررسیدشده</h3>
        <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;padding:12px 0;border-bottom:1px solid var(--line)">
                <div>
                    <span class="badge b-warn"><?php echo e(\Modules\Core\Entities\Activity::TYPES[$a->type] ?? $a->type); ?></span>
                    <span style="margin-right:8px"><?php echo e($a->body); ?></span>
                    <div class="muted" style="font-size:.78rem;margin-top:4px">
                        <?php if($a->subject_type==='lead'): ?>سرنخ #<?php echo \Modules\Core\Support\Num::fa($a->subject_id); ?><?php else: ?> مشتری #<?php echo \Modules\Core\Support\Num::fa($a->subject_id); ?><?php endif; ?>
                        · سررسید: <?php echo \Modules\Core\Support\Jalali::datetime($a->due_at); ?>
                    </div>
                </div>
                <form method="post" action="<?php echo e(url('/app/activities/'.$a->id.'/toggle')); ?>"><?php echo csrf_field(); ?>
                    <button class="btn btn-ghost" style="padding:6px 12px;white-space:nowrap">انجام شد ✓</button>
                </form>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="empty">یادآوری سررسیدشده‌ای ندارید. 🎉</div>
        <?php endif; ?>
    </div>
</div>
<script>
function toggleSubjectList(){const t=document.getElementById('subjectType').value,c=document.getElementById('customerList'),l=document.getElementById('leadList'); if(t==='customer'){c.disabled=false;c.style.display='block';l.disabled=true;l.style.display='none'}else{c.disabled=true;c.style.display='none';l.disabled=false;l.style.display='block'}}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/demohwir/public_html/crm/resources/views/app/reminders.blade.php ENDPATH**/ ?>