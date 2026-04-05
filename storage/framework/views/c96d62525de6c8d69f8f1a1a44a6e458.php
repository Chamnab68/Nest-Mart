<?php $__env->startSection('title','Shop'); ?>
<?php $__env->startSection('content'); ?>
<div class="container-fluid px-0">
  <div class="row g-0">

    
    <div class="col-lg-3 col-xl-2 d-none d-lg-block">
      <div class="sidebar-wrap">
        <div class="sb-section">
          <h5 class="sb-title">Categories</h5>
          <ul class="sb-cats">
            <li><a href="<?php echo e(route('shop')); ?>" class="sb-cat-link <?php echo e(!request('category')?'active':''); ?>">
              <span class="sb-cat-icon">🛒</span>
              <span class="sb-cat-name">All Products</span>
            </a></li>
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><a href="<?php echo e(route('shop', ['category'=>$cat->slug])); ?>" class="sb-cat-link <?php echo e(request('category')==$cat->slug?'active':''); ?>">
              <span class="sb-cat-icon"><?php echo e($cat->icon ?? '📦'); ?></span>
              <span class="sb-cat-name"><?php echo e($cat->name); ?></span>
              <span class="sb-cat-count"><?php echo e($cat->products_count); ?></span>
            </a></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </ul>
        </div>
        <div class="sb-section">
          <h5 class="sb-title">Price Range</h5>
          <form method="GET" action="<?php echo e(route('shop')); ?>" id="filterForm">
            <input type="hidden" name="category" value="<?php echo e(request('category')); ?>">
            <input type="hidden" name="sort" value="<?php echo e(request('sort')); ?>">
            <div class="d-flex gap-2 mb-2">
              <input type="number" name="min_price" class="form-control form-control-sm" placeholder="Min" value="<?php echo e(request('min_price')); ?>">
              <input type="number" name="max_price" class="form-control form-control-sm" placeholder="Max" value="<?php echo e(request('max_price')); ?>">
            </div>
            <button type="submit" class="btn btn-success w-100 btn-sm mb-2">Apply Filters</button>
            <a href="<?php echo e(route('shop')); ?>" class="btn btn-outline-secondary w-100 btn-sm">Clear All</a>
          </form>
        </div>
        <div class="sb-section">
          <h5 class="sb-title">Item Condition</h5>
          <?php $__currentLoopData = ['new'=>'New','refurbished'=>'Refurbished','used'=>'Used']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val=>$label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <label class="sb-check">
            <input type="checkbox" onchange="document.getElementById('filterForm').submit()"
                   name="condition[]" value="<?php echo e($val); ?>"
                   <?php echo e(in_array($val, request('condition',[])) ? 'checked' : ''); ?>>
            <?php echo e($label); ?>

          </label>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
      </div>
    </div>

    
    <div class="col-lg-9 col-xl-10 p-4">

      
      <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <span class="text-muted" style="font-size:14px">
          Showing <?php echo e($products->firstItem()); ?> to <?php echo e($products->lastItem()); ?> of <?php echo e($products->total()); ?> results
        </span>
        <div class="d-flex gap-2">
          <form method="GET">
            <input type="hidden" name="category" value="<?php echo e(request('category')); ?>">
            <input type="hidden" name="min_price" value="<?php echo e(request('min_price')); ?>">
            <input type="hidden" name="max_price" value="<?php echo e(request('max_price')); ?>">
            <select name="sort" class="form-select form-select-sm" onchange="this.form.submit()" style="width:160px">
              <option value="">Default</option>
              <option value="price_low" <?php echo e(request('sort')=='price_low'?'selected':''); ?>>Price: Low to High</option>
              <option value="price_high" <?php echo e(request('sort')=='price_high'?'selected':''); ?>>Price: High to Low</option>
              <option value="newest" <?php echo e(request('sort')=='newest'?'selected':''); ?>>Newest</option>
              <option value="rating" <?php echo e(request('sort')=='rating'?'selected':''); ?>>Top Rated</option>
            </select>
          </form>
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
          <h5 class="mt-3">No products found</h5>
          <a href="<?php echo e(route('shop')); ?>" class="btn btn-success mt-2">Clear Filters</a>
        </div>
        <?php endif; ?>
      </div>

      
      <?php if($products->hasPages()): ?>
      <div class="mt-4"><?php echo e($products->links()); ?></div>
      <?php endif; ?>

    </div>
  </div>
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
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\nest-grocery-laravel\nest-grocery\resources\views/products/index.blade.php ENDPATH**/ ?>