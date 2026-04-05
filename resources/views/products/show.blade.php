@extends('layouts.app')
@section('title',$product->name.' - Nest Mart')
@section('content')
<div class="container py-4">
  <nav aria-label="breadcrumb"><ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
    <li class="breadcrumb-item"><a href="{{ route('shop') }}">Shop</a></li>
    @if($product->category)<li class="breadcrumb-item"><a href="{{ route('category',$product->category->slug) }}">{{ $product->category->name }}</a></li>@endif
    <li class="breadcrumb-item active">{{ Str::limit($product->name,30) }}</li>
  </ol></nav>
  <div class="row g-4">
    <div class="col-md-5">
      <div class="pd-img-box">
        @if($product->image)
          <img src="{{ asset('storage/'.$product->image) }}"
               alt="{{ $product->name }}"
               style="width:100%;height:380px;object-fit:contain;border-radius:12px;background:#f8f9fa;padding:20px;">
        @else
          <div class="pd-img-placeholder">{{ $product->category?->icon ?? '🛒' }}</div>
        @endif
      </div>
    </div>
    <div class="col-md-7">
      <span class="pd-cat">{{ $product->category?->name }}</span>
      <h1 class="pd-title">{{ $product->name }}</h1>
      <div class="d-flex align-items-center gap-3 mb-3">
        <div class="pcard-stars">
          @for($i=1;$i<=5;$i++)<i class="fas fa-star {{ $i<=$product->rating?'':'off' }}"></i>@endfor
          <span class="pcard-rc">({{ $product->reviews_count }})</span>
        </div>
        <span class="{{ $product->stock>0?'text-success':'text-danger' }}">
          {{ $product->stock>0?'In Stock ('.$product->stock.')':'Out of Stock' }}
        </span>
      </div>
      <div class="pd-price mb-3">
        <span class="pd-cur">${{ number_format($product->price,2) }}</span>
        @if($product->old_price)
        <span class="pold ms-2">${{ number_format($product->old_price,2) }}</span>
        <span class="badge bg-danger ms-2">-{{ $product->discount_percent }}%</span>
        @endif
      </div>
      <p class="text-muted">{{ $product->short_description ?? $product->description }}</p>
      <div class="d-flex align-items-center gap-3 mb-3">
        <div class="qty-box">
          <button class="qty-btn" id="qMinus">−</button>
          <input type="number" id="qty" value="1" min="1" max="{{ $product->stock }}">
          <button class="qty-btn" id="qPlus">+</button>
        </div>
        <button class="btn btn-success px-4 cart-add-btn" data-id="{{ $product->id }}"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
      </div>
      <div class="d-flex gap-2">
        <button class="btn btn-outline-secondary wishlist-btn" data-id="{{ $product->id }}"><i class="fas fa-heart me-1"></i>Wishlist</button>
      </div>
      <div class="pd-meta mt-4">
        <p><strong>SKU:</strong> {{ $product->sku ?? 'N/A' }}</p>
        <p><strong>Brand:</strong> {{ $product->brand ?? 'NestFood' }}</p>
        <p><strong>Category:</strong> {{ $product->category?->name }}</p>
      </div>
    </div>
  </div>
  @if($relatedProducts->isNotEmpty())
  <div class="mt-5">
    <h3>Related Products</h3>
    <div class="row row-cols-2 row-cols-md-4 g-3">
      @foreach($relatedProducts as $r)
      <div class="col"><div class="pcard">
        <div class="pcard-img">
          @if($r->image)
            <img src="{{ asset('storage/'.$r->image) }}" alt="{{ $r->name }}" style="width:100%;height:100%;object-fit:cover;">
          @else
            <div class="pcard-placeholder">{{ $r->category?->icon ?? '🛒' }}</div>
          @endif
        </div>
        <div class="pcard-body">
          <div class="pcard-name"><a href="{{ route('product.show',$r->slug) }}">{{ $r->name }}</a></div>
          <span class="pcur">${{ number_format($r->price,2) }}</span>
        </div>
      </div></div>
      @endforeach
    </div>
  </div>
  @endif
</div>
@endsection
@push('scripts')
<script>
$('#qMinus').click(function(){var v=parseInt($('#qty').val());if(v>1)$('#qty').val(v-1);});
$('#qPlus').click(function(){var v=parseInt($('#qty').val()),m=parseInt($('#qty').attr('max'));if(v<m)$('#qty').val(v+1);});
$(document).on('click','.cart-add-btn',function(){
  $.post('{{ route("cart.add") }}',{_token:'{{ csrf_token() }}',product_id:$(this).data('id'),quantity:parseInt($('#qty').val()||1)},function(r){
    if(r.success){$('.cart-count').text(r.count);toast('Added to cart!','success');}
  });
});
$(document).on('click','.wishlist-btn',function(){
  var btn=$(this);
  $.post('{{ route("wishlist.toggle") }}',{_token:'{{ csrf_token() }}',product_id:$(this).data('id')},function(r){
    btn.toggleClass('active',r.added);$('.wl-count').text(r.count);toast(r.added?'Added to wishlist!':'Removed!','success');
  });
});
</script>
@endpush