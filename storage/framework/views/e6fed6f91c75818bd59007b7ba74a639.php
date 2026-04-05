<?php $__env->startSection('title','Orders'); ?>
<?php $__env->startSection('page-title','Orders'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <form method="GET" class="d-flex gap-2">
    <select name="status" class="form-select form-select-sm" style="width:160px" onchange="this.form.submit()">
      <option value="">All Statuses</option>
      <?php $__currentLoopData = ['pending','processing','shipped','delivered','cancelled']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <option value="<?php echo e($s); ?>" <?php echo e(request('status')==$s?'selected':''); ?>><?php echo e(ucfirst($s)); ?></option>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <a href="<?php echo e(route('admin.orders')); ?>" class="btn btn-sm btn-outline-secondary">Clear</a>
  </form>
  <span class="text-muted small"><?php echo e($orders->total()); ?> orders</span>
</div>
<div class="card">
  <div class="card-body p-0">
    <table class="table mb-0">
      <thead><tr><th class="ps-3">Order #</th><th>Customer</th><th>Total</th><th>Payment</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
      <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td class="ps-3 fw-semibold"><?php echo e($order->order_number); ?></td>
          <td>
            <div><?php echo e($order->first_name); ?> <?php echo e($order->last_name); ?></div>
            <div class="text-muted" style="font-size:11px"><?php echo e($order->email); ?></div>
          </td>
          <td class="text-success fw-bold">$<?php echo e(number_format($order->total,2)); ?></td>
          <td><?php echo e(ucfirst($order->payment_method)); ?></td>
          <td><span class="badge badge-<?php echo e($order->status); ?> px-2 py-1 rounded-pill"><?php echo e(ucfirst($order->status)); ?></span></td>
          <td style="font-size:12px"><?php echo e($order->created_at->format('M d, Y')); ?></td>
          <td><a href="<?php echo e(route('admin.orders.show',$order->id)); ?>" class="btn btn-sm btn-outline-primary py-0">View</a></td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="7" class="text-center text-muted py-4">No orders found</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
  <?php if($orders->hasPages()): ?>
  <div class="card-footer"><?php echo e($orders->links()); ?></div>
  <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\nest-grocery-laravel\nest-grocery\resources\views/admin/orders/index.blade.php ENDPATH**/ ?>