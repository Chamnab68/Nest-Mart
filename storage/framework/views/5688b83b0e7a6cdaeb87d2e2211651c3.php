<?php $__env->startSection('title','Order Detail'); ?>
<?php $__env->startSection('page-title','Order Detail'); ?>
<?php $__env->startSection('content'); ?>
<div class="row g-3">
  <div class="col-md-8">
    <div class="card mb-3">
      <div class="card-header d-flex justify-content-between">
        <span><?php echo e($order->order_number); ?></span>
        <span class="badge badge-<?php echo e($order->status); ?> px-2 py-1 rounded-pill"><?php echo e(ucfirst($order->status)); ?></span>
      </div>
      <div class="card-body p-0">
        <table class="table mb-0">
          <thead><tr><th class="ps-3">Product</th><th>Price</th><th>Qty</th><th>Subtotal</th></tr></thead>
          <tbody>
            <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
              <td class="ps-3"><?php echo e($item->product?->name ?? 'Deleted product'); ?></td>
              <td>$<?php echo e(number_format($item->price,2)); ?></td>
              <td><?php echo e($item->quantity); ?></td>
              <td class="fw-semibold">$<?php echo e(number_format($item->subtotal,2)); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </tbody>
          <tfoot>
            <tr><td colspan="3" class="text-end fw-bold ps-3">Total:</td><td class="text-success fw-bold fs-5">$<?php echo e(number_format($order->total,2)); ?></td></tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card mb-3">
      <div class="card-header">Customer Info</div>
      <div class="card-body">
        <p class="mb-1"><strong><?php echo e($order->first_name); ?> <?php echo e($order->last_name); ?></strong></p>
        <p class="mb-1 text-muted"><?php echo e($order->email); ?></p>
        <p class="mb-1 text-muted"><?php echo e($order->phone); ?></p>
        <p class="mb-0 text-muted"><?php echo e($order->address); ?>, <?php echo e($order->city); ?></p>
      </div>
    </div>
    <div class="card">
      <div class="card-header">Update Status</div>
      <div class="card-body">
        <form action="<?php echo e(route('admin.orders.status',$order->id)); ?>" method="POST">
          <?php echo csrf_field(); ?>
          <select name="status" class="form-select mb-2">
            <?php $__currentLoopData = ['pending','processing','shipped','delivered','cancelled']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($s); ?>" <?php echo e($order->status==$s?'selected':''); ?>><?php echo e(ucfirst($s)); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
          <button class="btn btn-green w-100">Update Status</button>
        </form>
      </div>
    </div>
  </div>
</div>
<a href="<?php echo e(route('admin.orders')); ?>" class="btn btn-outline-secondary mt-2"><i class="fas fa-arrow-left me-1"></i>Back to Orders</a>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\nest-grocery-laravel\nest-grocery\resources\views/admin/orders/show.blade.php ENDPATH**/ ?>