<?php if(session('success')): ?>
<div class="alert alert-success bg-dark text-light border-success alert-dismissible fade show mb-4" role="alert">
    <strong>Berhasil!</strong> <?php echo e(session('success')); ?>

    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<?php if(session('error')): ?>
<div class="alert alert-danger bg-dark text-danger border-danger alert-dismissible fade show mb-4" role="alert">
    <strong>Gagal!</strong> <?php echo e(session('error')); ?>

    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<?php if($errors->any()): ?>
<div class="alert alert-danger bg-dark text-danger border-danger mb-4">
    <strong class="d-block mb-1">Periksa kembali inputan Anda:</strong>
    <ul class="mb-0 ps-3 small">
        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <li><?php echo e($error); ?></li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
</div>
<?php endif; ?><?php /**PATH C:\xampp\htdocs\circle9\helpdesk-laravel\resources\views/partials/alerts.blade.php ENDPATH**/ ?>