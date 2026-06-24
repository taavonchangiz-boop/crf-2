<?php $__env->startSection('title', $heading ?? 'بخش‌بندی مشتریان'); ?>
<?php $__env->startSection('heading', $heading ?? 'بخش‌بندی مشتریان'); ?>
<?php $__env->startSection('subtitle', $subtitle ?? ''); ?>

<?php $__env->startSection('content'); ?>
<?php echo $content; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/demohwir/public_html/crm/resources/views/app/segments/index.blade.php ENDPATH**/ ?>