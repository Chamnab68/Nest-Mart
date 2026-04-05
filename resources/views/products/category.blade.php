@extends('layouts.app')
@section('title', $category->name)
@section('content')
<div class="container py-4">

  {{-- Breadcrumb --}}
  <nav style="font-size:13px" class="mb-3">
    <a href="{{ route('home') }}">Home</a> /
    <a href="{{ route('shop') }}">Shop</a> /
    <span class="text-muted">{{ $category->name }}</span>
  </nav>

  {{-- Category Header --}}
  <div class="d-flex align-items-center gap-3 mb-4">
    <span style="font-size:2.5rem">{{ $category->icon ?? '📦' }}</span>
    <div>
      <h2 class="fw-bold mb-0">{{ $category->name }}</h2>
      <span class="text-muted" style="font-size:13px">{{ $products->total() }} products found</span>
    </div>
  </div>

  {{-- Products Grid --}}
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
      <h5 class="mt-3">No products in this category</h5>
      <a href="{{ route('shop') }}" class="btn btn-success mt-2">Browse All</a>
    </div>
    @endforelse
  </div>

  {{-- Pagination --}}
  @if($products->hasPages())
  <div class="mt-4">{{ $products->links() }}</div>
  @endif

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
@endpushphp 