
<?php $__env->startSection('title', $viewData['title']); ?>
<?php $__env->startSection('content'); ?>
    <div class="card">
        <div class="card-header">
            Admin Panel - Home Page
        </div>
        <div class="card-body">
            Welcome to the Admin Panel, use the sidebar to navigate between the different options.
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Dava-project\resources\views/admin/home/index.blade.php ENDPATH**/ ?>