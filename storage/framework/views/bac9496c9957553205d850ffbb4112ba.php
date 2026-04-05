<?php $__env->startSection('title','Users'); ?>
<?php $__env->startSection('page-title','Users'); ?>
<?php $__env->startSection('content'); ?>
<div class="card">
  <div class="card-header">All Users (<?php echo e($users->total()); ?>)</div>
  <div class="card-body p-0">
    <table class="table mb-0">
      <thead><tr><th class="ps-3">Name</th><th>Email</th><th>Role</th><th>Orders</th><th>Joined</th></tr></thead>
      <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td class="ps-3 fw-semibold"><?php echo e($user->name); ?></td>
          <td><?php echo e($user->email); ?></td>
          <td>
            <?php if($user->is_admin): ?><span class="badge bg-danger">Admin</span>
            <?php else: ?><span class="badge bg-light text-dark">Customer</span><?php endif; ?>
          </td>
          <td><span class="badge bg-light text-dark"><?php echo e($user->orders_count); ?></span></td>
          <td style="font-size:12px"><?php echo e($user->created_at->format('M d, Y')); ?></td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="5" class="text-center text-muted py-4">No users</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
  <?php if($users->hasPages()): ?>
  <div class="card-footer"><?php echo e($users->links()); ?></div>
  <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\nest-grocery-laravel\nest-grocery\resources\views/admin/users/index.blade.php ENDPATH**/ ?>