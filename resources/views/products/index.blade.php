@extends('layouts.app')
@section('title','Shop')
@section('content')
<div class="container-fluid px-0">
  <div class="row g-0">

    {{-- Sidebar --}}
    <div class="col-lg-3 col-xl-2 d-none d-lg-block">
      <div class="sidebar-wrap">
        <div class="sb-section">
          <h5 class="sb-title">Categories</h5>
          <ul class="sb-cats">
            <li><a href="{{ route('shop') }}" class="sb-cat-link {{ !request('category')?'active':'' }}">
              <span class="sb-cat-icon">🛒</span>
              <span class="sb-cat-name">All Products</span>
            </a></li>
            @foreach($categories as $cat)
            <li><a href="{{ route('shop', ['category'=>$cat->slug]) }}" class="sb-cat-link {{ request('category')==$cat->slug?'active':'' }}">
              <span class="sb-cat-icon">{{ $cat->icon ?? '📦' }}</span>
              <span class="sb-cat-name">{{ $cat->name }}</span>
              <span class="sb-cat-count">{{ $cat->products_count }}</span>
            </a></li>
            @endforeach
          </ul>
        </div>
        <div class="sb-section">
          <h5 class="sb-title">Price Range</h5>
          <form method="GET" action="{{ route('shop') }}" id="filterForm">
            <input type="hidden" name="category" value="{{ request('category') }}">
            <input type="hidden" name="sort" value="{{ request('sort') }}">
            <div class="d-flex gap-2 mb-2">
              <input type="number" name="min_price" class="form-control form-control-sm" placeholder="Min" value="{{ request('min_price') }}">
              <input type="number" name="max_price" class="form-control form-control-sm" placeholder="Max" value="{{ request('max_price') }}">
            </div>
            <button type="submit" class="btn btn-success w-100 btn-sm mb-2">Apply Filters</button>
            <a href="{{ route('shop') }}" class="btn btn-outline-secondary w-100 btn-sm">Clear All</a>
          </form>
        </div>
        <div class="sb-section">
          <h5 class="sb-title">Item Condition</h5>
          @foreach(['new'=>'New','refurbished'=>'Refurbished','used'=>'Used'] as $val=>$label)
          <label class="sb-check">
            <input type="checkbox" onchange="document.getElementById('filterForm').submit()"
                   name="condition[]" value="{{ $val }}"
                   {{ in_array($val, request('condition',[])) ? 'checked' : '' }}>
            {{ $label }}
          </label>
          @endforeach
        </div>
      </div>
    </div>

    {{-- Products --}}
    <div class="col-lg-9 col-xl-10 p-4">

      {{-- Toolbar --}}
      <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <span class="text-muted" style="font-size:14px">
          Showing {{ $products->firstItem() }} to {{ $products->lastItem() }} of {{ $products->total() }} results
        </span>
        <div class="d-flex gap-2">
          <form method="GET">
            <input type="hidden" name="category" value="{{ request('category') }}">
            <input type="hidden" name="min_price" value="{{ request('min_price') }}">
            <input type="hidden" name="max_price" value="{{ request('max_price') }}">
            <select name="sort" class="form-select form-select-sm" onchange="this.form.submit()" style="width:160px">
              <option value="">Default</option>
              <option value="price_low" {{ request('sort')=='price_low'?'selected':'' }}>Price: Low to High</option>
              <option value="price_high" {{ request('sort')=='price_high'?'selected':'' }}>Price: High to Low</option>
              <option value="newest" {{ request('sort')=='newest'?'selected':'' }}>Newest</option>
              <option value="rating" {{ request('sort')=='rating'?'selected':'' }}>Top Rated</option>
            </select>
          </form>
        </div>
      </div>

      {{-- Grid --}}
      <div class="row row-cols-2 row-cols-md-3 row-cols-xl-4 g-3">
        @forelse($products as $product)
        <div class="col">
          <div class="pcard">
            @if($product->badge)
            <span class="pbadge pbadge-{{ Str::slug($product->badge) }}">{{ $product->badge }}</span>
            @endif
            <div class="pcard-img">
              @if($product->image)
                <img src="{{ asset('storage/'.$product->image) }}"
                     alt="{{ $product->name }}"
                     style="width:100%;height:100%;object-fit:cover;">
              @else
                <div class="pcard-placeholder">{{ $product->category?->icon ?? '🛒' }}</div>
              @endif
              <div class="pcard-actions">
                <button class="pact wishlist-btn" data-id="{{ $product->id }}" title="Wishlist">
                  <i class="fas fa-heart"></i>
                </button>
                <a href="{{ route('product.show', $product->slug) }}" class="pact" title="View">
                  <i class="fas fa-eye"></i>
                </a>
              </div>
            </div>
            <div class="pcard-body">
              <div class="pcard-cat">{{ $product->category?->name ?? 'General' }}</div>
              <div class="pcard-name">
                <a href="{{ route('product.show', $product->slug) }}">{{ $product->name }}</a>
              </div>
              <div class="pcard-stars">
                @for($i=1;$i<=5;$i++)
                  <i class="fas fa-star {{ $i<=$product->rating?'':'off' }}"></i>
                @endfor
                <span class="pcard-rc">({{ $product->reviews_count }})</span>
              </div>
              <div class="pcard-vendor">By {{ $product->brand ?? 'NestFood' }}</div>
              <div class="pcard-footer">
                <div>
                  <span class="pcur">${{ number_format($product->price,2) }}</span>
                  @if($product->old_price)
                  <span class="pold">${{ number_format($product->old_price,2) }}</span>
                  @endif
                </div>
                <button class="padd cart-add-btn" data-id="{{ $product->id }}">
                  <i class="fas fa-cart-plus"></i> Add
                </button>
              </div>
            </div>
          </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
          <div style="font-size:4rem">🔍</div>
          <h5 class="mt-3">No products found</h5>
          <a href="{{ route('shop') }}" class="btn btn-success mt-2">Clear Filters</a>
        </div>
        @endforelse
      </div>

      {{-- Pagination --}}
      @if($products->hasPages())
      <div class="mt-4">{{ $products->links() }}</div>
      @endif

    </div>
  </div>
</div>
@endsection
@push('scripts')
<script>
$(document).on('click','.cart-add-btn',function(){
  $.post('{{ route("cart.add") }}',{
    _token:'{{ csrf_token() }}',
    product_id:$(this).data('id'),
    quantity:1
  },function(r){
    if(r.success){$('.cart-count').text(r.count);toast('Added to cart!','success');}
  });
});
$(document).on('click','.wishlist-btn',function(){
  var btn=$(this);
  $.post('{{ route("wishlist.toggle") }}',{
    _token:'{{ csrf_token() }}',
    product_id:$(this).data('id')
  },function(r){
    btn.toggleClass('active',r.added);
    $('.wl-count').text(r.count);
    toast(r.added?'Added to wishlist!':'Removed!','success');
  });
});
</script>
@endpush