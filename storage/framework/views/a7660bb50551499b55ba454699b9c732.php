<?php $__env->startSection('title','Checkout'); ?>
<?php $__env->startSection('content'); ?>
<div class="container py-5">
  <h2 class="mb-4 fw-bold">Checkout</h2>
  <form action="<?php echo e(route('order.place')); ?>" method="POST">
    <?php echo csrf_field(); ?>
    <div class="row g-4">
      <div class="col-md-7">
        <div class="card border-0 shadow-sm p-4">
          <h5 class="fw-bold mb-3">Billing Details</h5>
          <?php if($errors->any()): ?>
          <div class="alert alert-danger">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><p class="mb-0"><?php echo e($e); ?></p><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </div>
          <?php endif; ?>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold">First Name *</label>
              <input type="text" name="first_name" class="form-control" value="<?php echo e(old('first_name', Auth::user()->name)); ?>" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Last Name *</label>
              <input type="text" name="last_name" class="form-control" value="<?php echo e(old('last_name')); ?>" required>
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold">Email *</label>
              <input type="email" name="email" class="form-control" value="<?php echo e(old('email', Auth::user()->email)); ?>" required>
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold">Phone *</label>
              <input type="text" name="phone" class="form-control" value="<?php echo e(old('phone', Auth::user()->phone)); ?>" required>
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold">Address *</label>
              <textarea name="address" class="form-control" rows="2" required><?php echo e(old('address', Auth::user()->address)); ?></textarea>
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold">City *</label>
              <input type="text" name="city" class="form-control" value="<?php echo e(old('city')); ?>" required>
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold">Payment Method *</label>
              <div class="border rounded p-3">
                <div class="form-check mb-2">
                  <input type="radio" name="payment_method" value="cod" class="form-check-input" id="cod" checked>
                  <label class="form-check-label" for="cod">💵 Cash on Delivery</label>
                </div>
                <div class="form-check mb-2">
                  <input type="radio" name="payment_method" value="card" class="form-check-input" id="card">
                  <label class="form-check-label" for="card">💳 Credit / Debit Card</label>
                </div>
                <div class="form-check">
                  <input type="radio" name="payment_method" value="paypal" class="form-check-input" id="paypal">
                  <label class="form-check-label" for="paypal">🅿️ PayPal</label>
                </div>
              </div>
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold">Notes (optional)</label>
              <textarea name="notes" class="form-control" rows="2" placeholder="Notes about your order..."></textarea>
            </div>
            <div class="col-12">
              <button type="submit" class="btn btn-success w-100 btn-lg fw-bold" style="background:#3BB77E;border:none">
                <i class="fas fa-check-circle me-2"></i>Place Order
              </button>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-5">
        <div class="card shadow-sm p-4">
          <h5 class="fw-bold mb-3">Order Summary</h5>
          <?php $__currentLoopData = $cartItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <div class="d-flex justify-content-between mb-2 border-bottom pb-2">
            <div>
              <div class="fw-semibold" style="font-size:13px"><?php echo e(Str::limit($item['name'],30)); ?></div>
              <small class="text-muted">× <?php echo e($item['quantity']); ?></small>
            </div>
            <span class="fw-semibold">$<?php echo e(number_format($item['subtotal'],2)); ?></span>
          </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          <div class="d-flex justify-content-between mt-2">
            <span>Shipping</span>
            <span class="text-success fw-semibold">Free</span>
          </div>
          <hr>
          <div class="d-flex justify-content-between fw-bold fs-5">
            <span>Total</span>
            <span class="text-success">$<?php echo e(number_format($total,2)); ?></span>
          </div>
        </div>
      </div>

    </div>
  </form>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\nest-grocery-laravel\nest-grocery\resources\views/orders/checkout.blade.php ENDPATH**/ ?>