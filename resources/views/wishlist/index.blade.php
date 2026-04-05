@extends('layouts.app')
@section('title','My Wishlist')
@section('content')
<div class="container py-5">
  <h2 class="mb-4 fw-bold">My Wishlist</h2>
  @if(empty($wishlist))
  <div class="text-center py-5">
    <div style="font-size:5rem">💔</div>
    <h4 class="mt-3">Your wishlist is empty</h4>
    <a href="{{ route('shop') }}" class="btn btn-success mt-3">Browse Products</a>
  </div>
  @else
  <div class="row row-cols-2 row-cols-md-3 row-cols-xl-5 g-3">
    @foreach($wishlist as $product)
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
            <button class="pact wishlist-btn active" data-id="{{ $product->id }}" title="Remove">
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
    @endforeach
  </div>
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
  var productId=$(this).data('id');
  $.post('{{ route("wishlist.toggle") }}',{
    _token:'{{ csrf_token() }}',
    product_id:productId
  },function(r){
    $('.wl-count').text(r.count);
    toast('Removed from wishlist!','success');
    btn.closest('.col').fadeOut(300,function(){ $(this).remove(); });
  });
});
</script>
@endpush