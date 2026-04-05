<?php $__env->startSection('title', 'My Account - Nest Mart'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <div class="row g-4">
        
        <div class="col-md-3">
            <div class="card p-3 shadow-sm border-0">
                <div class="text-center mb-3">
                    <div style="font-size:4rem">👤</div>
                    <h6 class="fw-bold"><?php echo e($user->name); ?></h6>
                    <p class="text-muted small mb-0"><?php echo e($user->email); ?></p>
                </div>
                
                <ul class="list-unstyled">
                    
                    <?php if(Auth::check() && Auth::user()->is_admin == 1): ?>
                        <li class="mb-3">
                            <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn btn-dark w-100 fw-bold text-white shadow-sm" style="background-color: #252525;">
                                <i class="fas fa-user-shield me-2 text-warning"></i> Admin Panel
                            </a>
                        </li>
                        <hr class="my-3">
                    <?php endif; ?>

                    <li class="mb-2">
                        <a href="<?php echo e(route('account')); ?>" class="text-decoration-none text-dark">
                            <i class="fas fa-user me-2 text-success"></i> My Profile
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="<?php echo e(route('orders')); ?>" class="text-decoration-none text-dark">
                            <i class="fas fa-box me-2 text-success"></i> My Orders
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="<?php echo e(route('wishlist')); ?>" class="text-decoration-none text-dark">
                            <i class="fas fa-heart me-2 text-success"></i> Wishlist
                        </a>
                    </li>
                    <li class="mt-2">
                        <form action="<?php echo e(route('logout')); ?>" method="POST" class="d-inline">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn btn-link text-danger p-0 text-decoration-none border-0 shadow-none">
                                <i class="fas fa-sign-out-alt me-2"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>

        
        <div class="col-md-9">
            <div class="card p-4 shadow-sm border-0">
                <h5 class="fw-bold mb-4">Account Overview</h5>
                
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-light rounded border">
                            <h3 class="text-success fw-bold"><?php echo e($orders->count()); ?></h3>
                            <p class="mb-0 text-muted">Recent Orders</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-light rounded border">
                            <h3 class="text-success fw-bold"><?php echo e(count(session('wishlist', []))); ?></h3>
                            <p class="mb-0 text-muted">Wishlist Items</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-light rounded border">
                            <h3 class="text-success fw-bold">0</h3>
                            <p class="mb-0 text-muted">Reviews Given</p>
                        </div>
                    </div>
                </div>

                <?php if($orders->isNotEmpty()): ?>
                    <h6 class="fw-bold mb-3">Recent Orders</h6>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Order</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Total</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td class="fw-bold text-dark"><?php echo e($order->order_number); ?></td>
                                        <td><?php echo e($order->created_at->format('M d, Y')); ?></td>
                                        <td><?php echo $order->status_badge; ?></td>
                                        <td class="fw-bold">$<?php echo e(number_format($order->total, 2)); ?></td>
                                        <td class="text-end">
                                            <a href="<?php echo e(route('order.show', $order->id)); ?>" class="btn btn-sm btn-outline-success">
                                                View
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4">
                        <p class="text-muted">You haven't placed any orders yet.</p>
                        <a href="<?php echo e(route('shop')); ?>" class="btn btn-sm btn-success px-4">Start Shopping</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\nest-grocery-laravel\nest-grocery\resources\views/auth/account.blade.php ENDPATH**/ ?>