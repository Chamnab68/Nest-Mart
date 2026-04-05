<?php $__env->startSection('title','Dashboard'); ?>
<?php $__env->startSection('page-title','Dashboard Overview'); ?>
<?php $__env->startSection('content'); ?>

<div class="row g-3 mb-4">
  <div class="col-md-3 col-6">
    <div class="stat-card">
      <div class="stat-icon" style="background:#D1FAE5"><span>📦</span></div>
      <div><div class="stat-val"><?php echo e($stats['products']); ?></div><div class="stat-lbl">Total  Products</div></div>
    </div>
  </div>
  <div class="col-md-3 col-6">
    <div class="stat-card">
      <div class="stat-icon" style="background:#DBEAFE"><span>🛍️</span></div>
      <div><div class="stat-val"><?php echo e($stats['orders']); ?></div><div class="stat-lbl">Total Orders</div></div>
    </div>
  </div>
  <div class="col-md-3 col-6">
    <div class="stat-card">
      <div class="stat-icon" style="background:#FEF3C7"><span>👥</span></div>
      <div><div class="stat-val"><?php echo e($stats['users']); ?></div><div class="stat-lbl">Total Users</div></div>
    </div>
  </div>
  <div class="col-md-3 col-6">
    <div class="stat-card">
      <div class="stat-icon" style="background:#EDE9FE"><span>💰</span></div>
      <div><div class="stat-val">$<?php echo e(number_format($stats['revenue'],0)); ?></div><div class="stat-lbl">Total Revenue</div></div>
    </div>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-3 col-6">
    <div class="stat-card">
      <div class="stat-icon" style="background:#FEE2E2"><span>⏳</span></div>
      <div><div class="stat-val text-warning"><?php echo e($stats['pending_orders']); ?></div><div class="stat-lbl">Pending Orders</div></div>
    </div>
  </div>
  <div class="col-md-3 col-6">
    <div class="stat-card">
      <div class="stat-icon" style="background:#D1FAE5"><span>🏷️</span></div>
      <div><div class="stat-val"><?php echo e($stats['categories']); ?></div><div class="stat-lbl">Categories</div></div>
    </div>
  </div>
</div>

<div class="row g-3">
  <div class="col-md-8">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span>Recent Orders</span>
        <a href="<?php echo e(route('admin.orders')); ?>" class="btn btn-sm btn-green">View All</a>
      </div>
      <div class="card-body p-0">
        <table class="table mb-0">
          <thead><tr><th class="ps-3">Order #</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th><th></th></tr></thead>
          <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $recent_orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
              <td class="ps-3 fw-semibold"><?php echo e($order->order_number); ?></td>
              <td><?php echo e($order->first_name); ?> <?php echo e($order->last_name); ?></td>
              <td>$<?php echo e(number_format($order->total,2)); ?></td>
              <td><span class="badge badge-<?php echo e($order->status); ?> px-2 py-1 rounded-pill"><?php echo e(ucfirst($order->status)); ?></span></td>
              <td><?php echo e($order->created_at->format('M d')); ?></td>
              <td><a href="<?php echo e(route('admin.orders.show',$order->id)); ?>" class="btn btn-sm btn-outline-secondary py-0">View</a></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="6" class="text-center text-muted py-4">No orders yet</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span>Top Products</span>
        <a href="<?php echo e(route('admin.products')); ?>" class="btn btn-sm btn-green">View All</a>
      </div>
      <div class="card-body p-0">
        <ul class="list-group list-group-flush">
          <?php $__empty_1 = true; $__currentLoopData = $top_products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <li class="list-group-item d-flex justify-content-between align-items-center py-2">
            <div>
              <div class="fw-semibold" style="font-size:13px"><?php echo e(Str::limit($p->name,28)); ?></div>
              <div class="text-muted" style="font-size:11px"><?php echo e($p->views); ?> views</div>
            </div>
            <span class="text-success fw-bold">$<?php echo e(number_format($p->price,2)); ?></span>
          </li>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <li class="list-group-item text-muted text-center py-4">No products</li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\nest-grocery-laravel\nest-grocery\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>