<?php $__env->startSection('title', __('welcome.title') . ' - Login'); ?>

<?php $__env->startSection('content'); ?>
<div class="text-center">
    <div class="mb-4">
        <i class="fas fa-users-cog fa-4x text-primary mb-3"></i>
        <h2 class="mb-2"><?php echo e(__('welcome.title')); ?></h2>
        <p class="text-muted"><?php echo e(__('welcome.subtitle')); ?></p>
    </div>

    <?php if(session('error')): ?>
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle me-2"></i><?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>

    <?php if(session('status')): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle me-2"></i><?php echo e(session('status')); ?>

        </div>
    <?php endif; ?>

    <div class="mb-4">
        <h5 class="mb-3"><?php echo e(__('welcome.microsoft_login.title')); ?></h5>
        <a href="<?php echo e(route('auth.microsoft')); ?>" class="btn btn-outline-primary w-100 mb-2">
            <i class="fab fa-microsoft me-2"></i><?php echo e(__('welcome.microsoft_login.button_text')); ?>

        </a>
        <small class="text-muted"><?php echo e(__('welcome.microsoft_login.description')); ?></small>
    </div>

    <hr class="my-4">

    <div class="mt-4">
        <h5 class="mb-3"><?php echo e(__('welcome.admin_login.title')); ?></h5>
        <form method="POST" action="<?php echo e(route('login')); ?>" class="row g-3">
            <?php echo csrf_field(); ?>
            <div class="col-12">
                <label class="form-label"><?php echo e(__('welcome.admin_login.username_label')); ?></label>
                <input type="text" name="username" class="form-control" placeholder="<?php echo e(__('welcome.admin_login.username_placeholder')); ?>" required>
            </div>
            <div class="col-12">
                <label class="form-label"><?php echo e(__('welcome.admin_login.password_label')); ?></label>
                <input type="password" name="password" class="form-control" placeholder="<?php echo e(__('welcome.admin_login.password_placeholder')); ?>" required>
            </div>
            <div class="col-12 d-grid">
                <button class="btn btn-primary" type="submit">
                    <i class="fas fa-sign-in-alt me-2"></i><?php echo e(__('welcome.admin_login.button_text')); ?>

                </button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\RIJO\EOT\resources\views/welcome.blade.php ENDPATH**/ ?>