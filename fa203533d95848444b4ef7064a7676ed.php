

<?php $__env->startSection('content'); ?>
<h2 class="mb-4">Sản phẩm nổi bật</h2>
<div class="row g-3">
    <?php $__empty_1 = true; $__currentLoopData = $category; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cate): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title"><?php echo e($cate->category_name); ?></h5>
                    <p class="card-text"><?php echo e($cate->category_desc); ?></p>
                    <a href="#" class="btn btn-primary">Xem danh mục</a>
                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="col-12"><div class="alert alert-info">Chưa có danh mục sản phẩm.</div></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\shoplaravel\resources\views/pages/home.blade.php ENDPATH**/ ?>