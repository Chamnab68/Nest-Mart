<?php $__env->startSection('title','Shopping Cart'); ?>
<?php $__env->startSection('content'); ?>
<div class="container py-5">
  <h2 class="mb-4 fw-bold">Shopping Cart</h2>
  <?php if(empty($cart)): ?>
  <div class="text-center py-5">
    <div style="font-size:5rem">🛒</div>
    <h4 class="mt-3">Your cart is empty</h4>
    <a href="<?php echo e(route('shop')); ?>" class="btn btn-success mt-3">Continue Shopping</a>
  </div>
  <?php else: ?>
  <div class="row g-4">
    <div class="col-lg-8">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>Product</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Subtotal</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php if(!isset($item['name'])): ?> <?php continue; ?> <?php endif; ?>
          <tr>
            <td>
              <div class="d-flex align-items-center gap-3">
                <div style="width:60px;height:60px;flex-shrink:0;">
                  <?php if(!empty($item['image'])): ?>
                    <img src="<?php echo e(asset('storage/'.$item['image'])); ?>"
                         alt="<?php echo e($item['name']); ?>"
                         style="width:60px;height:60px;object-fit:cover;border-radius:8px;border:1px solid #eee;">
                  <?php else: ?>
                    <div style="width:60px;height:60px;background:#f3f4f6;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:1.8rem;">
                      🛒
                    </div>
                  <?php endif; ?>
                </div>
                <span class="fw-semibold"><?php echo e($item['name']); ?></span>
              </div>
            </td>
            <td>$<?php echo e(number_format($item['price'],2)); ?></td>
            <td>
              <input type="number" class="form-control cart-qty"
                     data-id="<?php echo e($id); ?>"
                     value="<?php echo e($item['quantity']); ?>"
                     min="1" style="width:70px">
            </td>
            <td class="text-success fw-bold">
              $<?php echo e(number_format($item['price'] * $item['quantity'],2)); ?>

            </td>
            <td>
              <button class="btn btn-outline-danger btn-sm cart-remove" data-id="<?php echo e($id); ?>">
                <i class="fas fa-trash"></i>
              </button>
            </td>
          </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
      </table>
      <a href="<?php echo e(route('shop')); ?>" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-2"></i>Continue Shopping 
      </a>
    </div>
    <div class="col-lg-4">Pr
      <div class="card border-0 shadow-sm">
        <div class="card-body p-4"> 
          <h5 class="fw-bold mb-4">Order Summary</h5>
          <?php
            $subtotal = array_sum(array_map(function($i){
              return isset($i['price'],$i['quantity']) ? $i['price']*$i['quantity'] : 0;
            }, $cart));
          ?>
          <div class="d-flex justify-content-between mb-2">
            <span>Subtotal</span>
            <span>$<?php echo e(number_format($subtotal,2)); ?></span>
          </div>
          <div class="d-flex justify-content-between mb-3">
            <span>Shipping</span>
            <span class="text-success">Free</span>
          </div>
          <hr>
          <div class="d-flex justify-content-between fw-bold fs-5 mb-4">
            <span>Total</span>
            <span class="text-success">$<?php echo e(number_format($subtotal,2)); ?></span>
          </div>
          <a href="<?php echo e(route('checkout')); ?>" class="btn btn-success w-100 py-3 fw-bold" style="background:#3BB77E;border:none">
            Proceed to Checkout
          </a>
        </div>
      </div>
    </div>
  </div>
  <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('scripts'); ?>
<script>
$(document).on('change','.cart-qty',function(){
  $.post('<?php echo e(route("cart.update")); ?>',{
    _token:'<?php echo e(csrf_token()); ?>',
    product_id:$(this).data('id'),
    quantity:$(this).val()
  },function(r){ if(r.success){$('.cart-count').text(r.count);location.reload();} });
});
$(document).on('click','.cart-remove',function(){
  $.post('<?php echo e(route("cart.remove")); ?>',{
    _token:'<?php echo e(csrf_token()); ?>',
    product_id:$(this).data('id')
  },function(r){ if(r.success){$('.cart-count').text(r.count);location.reload();} });
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\nest-grocery-laravel\nest-grocery\resources\views/cart/index.blade.php ENDPATH**/ ?>