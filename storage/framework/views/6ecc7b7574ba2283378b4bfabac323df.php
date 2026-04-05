<?php $__env->startSection('title', 'Nest Mart & Grocery - Amazing Grocery Deals'); ?>
<?php $__env->startSection('content'); ?>

<div class="container-fluid px-0">
  <div class="row g-0">

    
    <div class="col-lg-2 d-none d-lg-block sidebar-col">
      <div class="sidebar-wrap">
        <div class="sb-section">
          <h5 class="sb-title">Category</h5>
          <ul class="sb-cats">
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li>
              <a href="<?php echo e(route('category', $cat->slug)); ?>" class="sb-cat-link">
                <span class="sb-cat-icon"><?php echo e($cat->icon ?? '📦'); ?></span>
                <span class="sb-cat-name"><?php echo e($cat->name); ?></span>
                <span class="sb-cat-count"><?php echo e($cat->products_count); ?></span>
              </a>
            </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </ul>
        </div>
        <div class="sb-section">
          <h5 class="sb-title">Fill by price</h5>
          <input type="range" class="form-range mb-1" min="0" max="1000" value="500">
          <div class="d-flex justify-content-between" style="font-size:12px">
            <span>From <strong>$0</strong></span><span>To: <strong>$1,000</strong></span>
          </div>
        </div>
        <div class="sb-section">
          <h5 class="sb-title">Color</h5>
          <label class="sb-check"><input type="checkbox"> Red (56)</label>
          <label class="sb-check"><input type="checkbox"> Green (78)</label>
          <label class="sb-check"><input type="checkbox"> Blue (54)</label>
          <a href="<?php echo e(route('shop')); ?>" class="btn-filter mt-2 d-inline-block"><i class="fas fa-filter me-1"></i>Filter</a>
        </div>
        <div class="sb-section">
          <h5 class="sb-title">Item Condition</h5>
          <label class="sb-check"><input type="checkbox"> New (1506)</label>
          <label class="sb-check"><input type="checkbox"> Refurbished (27)</label>
          <label class="sb-check"><input type="checkbox"> Used (45)</label>
        </div>
        <div class="sb-section">
          <h5 class="sb-title">New products</h5>
          <?php $__currentLoopData = $newProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $np): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <a href="<?php echo e(route('product.show', $np->slug)); ?>" class="sb-product">
            <div class="sb-prod-img">
              <?php if($np->image): ?>
                <img src="<?php echo e(asset('storage/'.$np->image)); ?>" alt="<?php echo e($np->name); ?>" style="width:100%;height:100%;object-fit:cover;border-radius:6px;">
              <?php else: ?>
                <?php echo e($np->category?->icon ?? '🛒'); ?>

              <?php endif; ?>
            </div>
            <div>
              <div class="sb-prod-name"><?php echo e(Str::limit($np->name, 22)); ?></div>
              <div class="sb-prod-stars">
                <?php for($i=1;$i<=5;$i++): ?><i class="fas fa-star <?php echo e($i<=$np->rating?'':'off'); ?>"></i><?php endfor; ?>
              </div>
              <div class="sb-prod-price">$<?php echo e(number_format($np->price, 2)); ?></div>
            </div>
          </a>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
      </div>
    </div>

    
    <div class="col-lg-10">

      
      <div class="hero-banner">
        <div class="hero-content">
          <h1 class="hero-title">Don't miss amazing<br>grocery deals</h1>
          <p class="hero-sub">Sign up for the daily newsletter</p>
          <form action="<?php echo e(route('newsletter.subscribe')); ?>" method="POST" class="hero-form">
            <?php echo csrf_field(); ?>
            <div class="hero-input-group">
              <span class="h-icon"><i class="fas fa-envelope"></i></span>
              <input type="email" name="email" placeholder="Your email address" required>
              <button type="submit">Subscribe</button>
            </div>
          </form>
        </div>
        <div class="hero-deco">
          <div class="hero-circle-1"></div>
          <div class="hero-circle-2"></div>
          <div class="hero-emojis">🍊 🥬 🥕</div>
        </div>
      </div>

      
      <div class="products-area p-4">
        <div class="products-header">
          <h2 class="prod-area-title">Popular Products</h2>
          <div class="prod-tabs" id="prodTabs">
            <button class="ptab active" data-cat="all">All</button>
            <button class="ptab" data-cat="milks-dairies">Milks &amp; Dairies</button>
            <button class="ptab" data-cat="coffees-teas">Coffees &amp; Teas</button>
            <button class="ptab" data-cat="pet-foods">Pet Foods</button>
            <button class="ptab" data-cat="meats">Meats</button>
            <button class="ptab" data-cat="vegetables">Vegetables</button>
            <button class="ptab" data-cat="fresh-fruit">Fruits</button>
          </div>
        </div>

        <div class="row row-cols-2 row-cols-md-3 row-cols-xl-5 g-3" id="prodGrid">
          <?php $__currentLoopData = $popularProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <div class="col prod-col" data-cat="<?php echo e($product->category?->slug); ?>">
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
                    <span class="pcur">$<?php echo e(number_format($product->price, 2)); ?></span>
                    <?php if($product->old_price): ?>
                    <span class="pold">$<?php echo e(number_format($product->old_price, 2)); ?></span>
                    <?php endif; ?>
                  </div>
                  <button class="padd cart-add-btn" data-id="<?php echo e($product->id); ?>">
                    <i class="fas fa-cart-plus"></i> Add
                  </button>
                </div>
              </div>
            </div>
          </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
      </div>

    </div>
  </div>
</div>

<?php $__env->stopSection(); ?>
<?php $__env->startPush('scripts'); ?>
<script>
$(function(){
  $('#prodTabs').on('click','.ptab',function(){
    var cat=$(this).data('cat');
    $('.ptab').removeClass('active');$(this).addClass('active');
    if(cat==='all') $('.prod-col').show();
    else { $('.prod-col').hide(); $('.prod-col[data-cat="'+cat+'"]').show(); }
  });
  $(document).on('click','.cart-add-btn',function(){
    $.post('<?php echo e(route("cart.add")); ?>',{_token:'<?php echo e(csrf_token()); ?>',product_id:$(this).data('id'),quantity:1},function(r){
      if(r.success){$('.cart-count').text(r.count);toast('Added to cart!','success');}
    });
  });
  $(document).on('click','.wishlist-btn',function(){
    var btn=$(this);
    $.post('<?php echo e(route("wishlist.toggle")); ?>',{_token:'<?php echo e(csrf_token()); ?>',product_id:$(this).data('id')},function(r){
      btn.toggleClass('active',r.added);$('.wl-count').text(r.count);
      toast(r.added?'Added to wishlist!':'Removed!','success');
    });
  });
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\nest-grocery-laravel\nest-grocery\resources\views/home/index.blade.php ENDPATH**/ ?>