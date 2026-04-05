<?php $__env->startSection('title','Categories'); ?>
<?php $__env->startSection('page-title','Categories'); ?>
<?php $__env->startSection('content'); ?>
<div class="row g-3">
  <div class="col-md-4">
    <div class="card">
      <div class="card-header">Add New Category</div>
      <div class="card-body">
        <form action="<?php echo e(route('admin.categories.store')); ?>" method="POST">
          <?php echo csrf_field(); ?>
          <div class="mb-3"><label class="form-label fw-semibold">Name *</label><input type="text" name="name" class="form-control" required></div>
          <div class="mb-3"><label class="form-label fw-semibold">Icon (emoji)</label><input type="text" name="icon" class="form-control" placeholder="e.g. 🥛"></div>
          <button class="btn btn-green w-100">Add Category</button>
        </form>
      </div>
    </div>
  </div>
  <div class="col-md-8">
    <div class="card">
      <div class="card-header">All Categories (<?php echo e($categories->total()); ?>)</div>
      <div class="card-body p-0">
        <table class="table mb-0">
          <thead><tr><th class="ps-3">Icon</th><th>Name</th><th>Slug</th><th>Products</th><th>Status</th><th>Actions</th></tr></thead>
          <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
              <td class="ps-3" style="font-size:1.4rem"><?php echo e($cat->icon ?? '📦'); ?></td>
              <td class="fw-semibold"><?php echo e($cat->name); ?></td>
              <td><code style="font-size:11px"><?php echo e($cat->slug); ?></code></td>
              <td><span class="badge bg-light text-dark"><?php echo e($cat->products_count); ?></span></td>
              <td><span class="badge bg-<?php echo e($cat->is_active ? 'success' : 'secondary'); ?>"><?php echo e($cat->is_active ? 'Active' : 'Inactive'); ?></span></td>
              <td>
                <form action="<?php echo e(route('admin.categories.delete',$cat->id)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Delete category?')">
                  <?php echo csrf_field(); ?><button class="btn btn-sm btn-outline-danger py-0">Delete</button>
                </form>
              </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="6" class="text-center text-muted py-4">No categories</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
      <?php if($categories->hasPages()): ?>
      <div class="card-footer"><?php echo e($categories->links()); ?></div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\nest-grocery-laravel\nest-grocery\resources\views/admin/categories/index.blade.php ENDPATH**/ ?>