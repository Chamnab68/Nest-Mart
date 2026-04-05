<?php $__env->startSection('title', $category->name); ?>
<?php $__env->startSection('content'); ?>
<div class="container py-4">

  
  <nav style="font-size:13px" class="mb-3">
    <a href="<?php echo e(route('home')); ?>">Home</a> /
    <a href="<?php echo e(route('shop')); ?>">Shop</a> /
    <span class="text-muted"><?php echo e($category->name); ?></span>
  </nav>

  
  <div class="d-flex align-items-center gap-3 mb-4">
    <span style="font-size:2.5rem"><?php echo e($category->icon ?? '📦'); ?></span>
    <div>
      <h2 class="fw-bold mb-0"><?php echo e($category->name); ?></h2>
      <span class="text-muted" style="font-size:13px"><?php echo e($products->total()); ?> products found</span>
    </div>
  </div>

  
  <div class="row row-cols-2 row-cols-md-3 row-cols-xl-4 g-3">
    <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="col">
      <div class="pcard">
        <?php if($product->badge): ?>
        <span class="pbadge pbadge-<?php echo e(Str::slug($product->badge)); ?>"><?php echo e($product->badge); ?></span>
        <?php endif; ?>
        <div class="pcard-img">
          <?php if($product->image): ?>
            <img src="<?php echo e(asset('storage/'.$product->image)); ?>"
                 alt="<?php echo e($product->name); ?>"
                 style="width:100%;height:100%;object-fit:cover;">
          <?php else: ?>
            <div class="pcard-placeholder"><?php echo e($product->category?->icon ?? '🛒'); ?></div>
          <?php endif; ?>
          <div class="pcard-actions">
            <button class="pact wishlist-btn" data-id="<?php echo e($product->id); ?>" title="Wishlist">
              <i class="fas fa-heart"></i>
            </button>
            <a href="<?php echo e(route('product.show', $product->slug)); ?>" class="pact" title="View">
              <i class="fas fa-eye"></i>
            </a>
          </div>
        </div>
        <div class="pcard-body">
          <div class="pcard-cat"><?php echo e($product->category?->name ?? 'General'); ?></div>
          <div class="pcard-name">
            <a href="<?php echo e(route('product.show', $product->slug)); ?>"><?php echo e($product->name); ?></a>
          </div>
          <div class="pcard-stars">
            <?php for($i=1;$i<=5;$i++): ?>
              <i class="fas fa-star <?php echo e($i<=$product->rating?'':'off'); ?>"></i>
            <?php endfor; ?>
            <span class="pcard-rc">(<?php echo e($product->reviews_count); ?>)</span>
          </div>
          <div class="pcard-vendor">By <?php echo e($product->brand ?? 'NestFood'); ?></div>
          <div class="pcard-footer">
            <div>
              <span class="pcur">$<?php echo e(number_format($product->price,2)); ?></span>
              <?php if($product->old_price): ?>
              <span class="pold">$<?php echo e(number_format($product->old_price,2)); ?></span>
              <?php endif; ?>
            </div>
            <button class="padd cart-add-btn" data-id="<?php echo e($product->id); ?>">
              <i class="fas fa-cart-plus"></i> Add
            </button>
          </div>
        </div>
      </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="col-12 text-center py-5">
      <div style="font-size:4rem">🔍</div>
      <h5 class="mt-3">No products in this category</h5>
      <a href="<?php echo e(route('shop')); ?>" class="btn btn-success mt-2">Browse All</a>
    </div>
    <?php endif; ?>
  </div>

  
  <?php if($products->hasPages()): ?>
  <div class="mt-4"><?php echo e($products->links()); ?></div>
  <?php endif; ?>

</div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('scripts'); ?>
<script>
$(document).on('click','.cart-add-btn',function(){
  $.post('<?php echo e(route("cart.add")); ?>',{
    _token:'<?php echo e(csrf_token()); ?>',
    product_id:$(this).data('id'),
    quantity:1
  },function(r){
    if(r.success){$('.cart-count').text(r.count);toast('Added to cart!','success');}
  });
});
$(document).on('click','.wishlist-btn',function(){
  var btn=$(this);
  $.post('<?php echo e(route("wishlist.toggle")); ?>',{
    _token:'<?php echo e(csrf_token()); ?>',
    product_id:$(this).data('id')
  },function(r){
    btn.toggleClass('active',r.added);
    $('.wl-count').text(r.count);
    toast(r.added?'Added to wishlist!':'Removed!','success');
  });
});
</script>
@endpushphp 
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\nest-grocery-laravel\nest-grocery\resources\views/products/category.blade.php ENDPATH**/ ?>