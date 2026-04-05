<?php $__env->startSection('title','Order Details - Nest Mart'); ?>
<?php $__env->startSection('content'); ?>
<div class="container py-4">
  <h2 class="fw-bold mb-4">Order Details</h2>
  <div class="card shadow-sm p-4">
    <div class="row mb-4">
      <div class="col-md-6">
        <h6 class="fw-bold">Order Information</h6>
        <p><strong>Order #:</strong> <?php echo e($order->order_number); ?></p>
        <p><strong>Date:</strong> <?php echo e($order->created_at->format('M d, Y H:i')); ?></p>
        <p><strong>Status:</strong> <?php echo $order->status_badge; ?></p>
        <p><strong>Payment:</strong> <?php echo e(ucfirst($order->payment_method)); ?></p>
      </div>
      <div class="col-md-6">
        <h6 class="fw-bold">Shipping Address</h6>
        <p><?php echo e($order->first_name); ?> <?php echo e($order->last_name); ?></p>
        <p><?php echo e($order->email); ?></p>
        <p><?php echo e($order->phone); ?></p>
        <p><?php echo e($order->address); ?>, <?php echo e($order->city); ?></p>
      </div>
    </div>
    <h6 class="fw-bold">Order Items</h6>
    <table class="table">
      <thead class="table-light"><tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th></tr></thead>
      <tbody>
        <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
          <td><?php echo e($item->product?->name ?? 'Product deleted'); ?></td>
          <td>$<?php echo e(number_format($item->price,2)); ?></td>
          <td><?php echo e($item->quantity); ?></td>
          <td>$<?php echo e(number_format($item->subtotal,2)); ?></td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </tbody>
      <tfoot><tr><td colspan="3" class="fw-bold">Total</td><td class="fw-bold text-success">$<?php echo e(number_format($order->total,2)); ?></td></tr></tfoot>
    </table>
    <a href="<?php echo e(route('orders')); ?>" class="btn btn-outline-success"><i class="fas fa-arrow-left me-2"></i>Back to Orders</a>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\nest-grocery-laravel\nest-grocery\resources\views/orders/show.blade.php ENDPATH**/ ?>