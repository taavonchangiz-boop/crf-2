<?php if($paginator->hasPages()): ?>
    <nav role="navigation" aria-label="Pagination Navigation" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
        <div class="muted" style="font-size:.85rem">
            نمایش
            <span><?php echo \Modules\Core\Support\Num::fa($paginator->firstItem()); ?></span>
            تا
            <span><?php echo \Modules\Core\Support\Num::fa($paginator->lastItem()); ?></span>
            از
            <span><?php echo \Modules\Core\Support\Num::fa($paginator->total()); ?></span>
            نتیجه
        </div>
        <div style="display:flex;gap:6px;align-items:center;flex-wrap:wrap">
            <?php if($paginator->onFirstPage()): ?>
                <span class="btn btn-ghost" style="opacity:.45;cursor:not-allowed;padding:6px 12px">قبلی</span>
            <?php else: ?>
                <a class="btn btn-ghost" style="padding:6px 12px" href="<?php echo e($paginator->previousPageUrl()); ?>" rel="prev">قبلی</a>
            <?php endif; ?>

            <?php $__currentLoopData = $elements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if(is_string($element)): ?>
                    <span class="muted" style="padding:6px 8px"><?php echo e($element); ?></span>
                <?php endif; ?>

                <?php if(is_array($element)): ?>
                    <?php $__currentLoopData = $element; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if($page == $paginator->currentPage()): ?>
                            <span class="btn" style="padding:6px 12px"><?php echo \Modules\Core\Support\Num::fa($page); ?></span>
                        <?php else: ?>
                            <a class="btn btn-ghost" style="padding:6px 12px" href="<?php echo e($url); ?>"><?php echo \Modules\Core\Support\Num::fa($page); ?></a>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <?php if($paginator->hasMorePages()): ?>
                <a class="btn btn-ghost" style="padding:6px 12px" href="<?php echo e($paginator->nextPageUrl()); ?>" rel="next">بعدی</a>
            <?php else: ?>
                <span class="btn btn-ghost" style="opacity:.45;cursor:not-allowed;padding:6px 12px">بعدی</span>
            <?php endif; ?>
        </div>
    </nav>
<?php endif; ?>
<?php /**PATH /home/demohwir/public_html/crm/resources/views/vendor/pagination/tailwind.blade.php ENDPATH**/ ?>