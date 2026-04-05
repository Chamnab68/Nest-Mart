<?php $__env->startSection('title',$product->name.' - Nest Mart'); ?>
<?php $__env->startSection('content'); ?>
<div class="container py-4">
  <nav aria-label="breadcrumb"><ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?php echo e(route('home')); ?>">Home</a></li>
    <li class="breadcrumb-item"><a href="<?php echo e(route('shop')); ?>">Shop</a></li>
    <?php if($product->category): ?><li class="breadcrumb-item"><a href="<?php echo e(route('category',$product->category->slug)); ?>"><?php echo e($product->category->name); ?></a></li><?php endif; ?>
    <li class="breadcrumb-item active"><?php echo e(Str::limit($product->name,30)); ?></li>
  </ol></nav>
  <div class="row g-4">
    <div class="col-md-5">
      <div class="pd-img-box">
        <?php if($product->image): ?>
          <img src="<?php echo e(asset('storage/'.$product->image)); ?>"
               alt="<?php echo e($product->name); ?>"
               style="width:100%;height:380px;object-fit:contain;border-radius:12px;background:#f8f9fa;padding:20px;">
        <?php else: ?>
          <div class="pd-img-placeholder"><?php echo e($product->category?->icon ?? '🛒'); ?></div>
        <?php endif; ?>
      </div>
    </div>
    <div class="col-md-7">
      <span class="pd-cat"><?php echo e($product->category?->name); ?></span>
      <h1 class="pd-title"><?php echo e($product->name); ?></h1>
      <div class="d-flex align-items-center gap-3 mb-3">
        <div class="pcard-stars">
          <?php for($i=1;$i<=5;$i++): ?><i class="fas fa-star <?php echo e($i<=$product->rating?'':'off'); ?>"></i><?php endfor; ?>
          <span class="pcard-rc">(<?php echo e($product->reviews_count); ?>)</span>
        </div>
        <span class="<?php echo e($product->stock>0?'text-success':'text-danger'); ?>">
          <?php echo e($product->stock>0?'In Stock ('.$product->stock.')':'Out of Stock'); ?>

        </span>
      </div>
      <div class="pd-price mb-3">
        <span class="pd-cur">$<?php echo e(number_format($product->price,2)); ?></span>
        <?php if($product->old_price): ?>
        <span class="pold ms-2">$<?php echo e(number_format($product->old_price,2)); ?></span>
        <span class="badge bg-danger ms-2">-<?php echo e($product->discount_percent); ?>%</span>
        <?php endif; ?>
      </div>
      <p class="text-muted"><?php echo e($product->short_description ?? $product->description); ?></p>
      <div class="d-flex align-items-center gap-3 mb-3">
        <div class="qty-box">
          <button class="qty-btn" id="qMinus">−</button>
          <input type="number" id="qty" value="1" min="1" max="<?php echo e($product->stock); ?>">
          <button class="qty-btn" id="qPlus">+</button>
        </div>
        <button class="btn btn-success px-4 cart-add-btn" data-id="<?php echo e($product->id); ?>"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
      </div>
      <div class="d-flex gap-2">
        <button class="btn btn-outline-secondary wishlist-btn" data-id="<?php echo e($product->id); ?>"><i class="fas fa-heart me-1"></i>Wishlist</button>
      </div>
      <div class="pd-meta mt-4">
        <p><strong>SKU:</strong> <?php echo e($product->sku ?? 'N/A'); ?></p>
        <p><strong>Brand:</strong> <?php echo e($product->brand ?? 'NestFood'); ?></p>
        <p><strong>Category:</strong> <?php echo e($product->category?->name); ?></p>
      </div>
    </div>
  </div>
  <?php if($relatedProducts->isNotEmpty()): ?>
  <div class="mt-5">
    <h3>Related Products</h3>
    <div class="row row-cols-2 row-cols-md-4 g-3">
      <?php $__currentLoopData = $relatedProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <div class="col"><div class="pcard">
        <div class="pcard-img">
          <?php if($r->image): ?>
            <img src="<?php echo e(asset('storage/'.$r->image)); ?>" alt="<?php echo e($r->name); ?>" style="width:100%;height:100%;object-fit:cover;">
          <?php else: ?>
            <div class="pcard-placeholder"><?php echo e($r->category?->icon ?? '🛒'); ?></div>
          <?php endif; ?>
        </div>
        <div class="pcard-body">
          <div class="pcard-name"><a href="<?php echo e(route('product.show',$r->slug)); ?>"><?php echo e($r->name); ?></a></div>
          <span class="pcur">$<?php echo e(number_format($r->price,2)); ?></span>
        </div>
      </div></div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
  </div>
  <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('scripts'); ?>
<script>
$('#qMinus').click(function(){var v=parseInt($('#qty').val());if(v>1)$('#qty').val(v-1);});
$('#qPlus').click(function(){var v=parseInt($('#qty').val()),m=parseInt($('#qty').attr('max'));if(v<m)$('#qty').val(v+1);});
$(document).on('click','.cart-add-btn',function(){
  $.post('<?php echo e(route("cart.add")); ?>',{_token:'<?php echo e(csrf_token()); ?>',product_id:$(this).data('id'),quantity:parseInt($('#qty').val()||1)},function(r){
    if(r.success){$('.cart-count').text(r.count);toast('Added to cart!','success');}
  });
});
$(document).on('click','.wishlist-btn',function(){
  var btn=$(this);
  $.post('<?php echo e(route("wishlist.toggle")); ?>',{_token:'<?php echo e(csrf_token()); ?>',product_id:$(this).data('id')},function(r){
    btn.toggleClass('active',r.added);$('.wl-count').text(r.count);toast(r.added?'Added to wishlist!':'Removed!','success');
  });
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\nest-grocery-laravel\nest-grocery\resources\views/products/show.blade.php ENDPATH**/ ?>