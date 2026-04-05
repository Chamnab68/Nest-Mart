<?php $__env->startSection('title','Products'); ?>
<?php $__env->startSection('page-title','Products'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <form method="GET" class="d-flex gap-2">
    <input type="text" name="search" class="form-control form-control-sm" placeholder="Search products..." value="<?php echo e(request('search')); ?>" style="width:220px">
    <select name="category_id" class="form-select form-select-sm" style="width:160px">
      <option value="">All Categories</option>
      <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($c->id); ?>" <?php echo e(request('category_id')==$c->id?'selected':''); ?>><?php echo e($c->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <button class="btn btn-sm btn-green">Search</button>
    <a href="<?php echo e(route('admin.products')); ?>" class="btn btn-sm btn-outline-secondary">Clear</a>
  </form>
  <a href="<?php echo e(route('admin.products.create')); ?>" class="btn btn-green"><i class="fas fa-plus me-1"></i>Add Product</a>
</div>
<div class="card">
  <div class="card-body p-0">
    <table class="table mb-0">
      <thead><tr><th class="ps-3">Product</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th><th>Views</th><th>Actions</th></tr></thead>
      <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td class="ps-3">
            <div class="fw-semibold" style="font-size:13px"><?php echo e(Str::limit($product->name,35)); ?></div>
            <?php if($product->badge): ?><span class="badge bg-danger" style="font-size:10px"><?php echo e($product->badge); ?></span><?php endif; ?>
          </td>
          <td><span class="badge bg-light text-dark"><?php echo e($product->category?->name ?? '-'); ?></span></td>
          <td>
            <span class="text-success fw-bold">$<?php echo e(number_format($product->price,2)); ?></span>
            <?php if($product->old_price): ?><br><small class="text-muted text-decoration-line-through">$<?php echo e(number_format($product->old_price,2)); ?></small><?php endif; ?>
          </td>
          <td><span class="<?php echo e($product->stock > 10 ? 'text-success' : 'text-danger'); ?> fw-semibold"><?php echo e($product->stock); ?></span></td>
          <td>
            <?php if($product->is_active): ?><span class="badge bg-success">Active</span>
            <?php else: ?><span class="badge bg-secondary">Inactive</span><?php endif; ?>
          </td>
          <td class="text-muted"><?php echo e($product->views); ?></td>
          <td>
            <a href="<?php echo e(route('admin.products.edit',$product->id)); ?>" class="btn btn-sm btn-outline-primary py-0 me-1">Edit</a>
            <form action="<?php echo e(route('admin.products.delete',$product->id)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Delete this product?')">
              <?php echo csrf_field(); ?><button class="btn btn-sm btn-outline-danger py-0">Del</button>
            </form>
          </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="7" class="text-center text-muted py-4">No products found</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
  <?php if($products->hasPages()): ?>
  <div class="card-footer"><?php echo e($products->links()); ?></div>
  <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\nest-grocery-laravel\nest-grocery\resources\views/admin/products/index.blade.php ENDPATH**/ ?>