@extends('admin.layouts.app')
@section('title','Products')
@section('page-title','Products')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <form method="GET" class="d-flex gap-2">
    <input type="text" name="search" class="form-control form-control-sm" placeholder="Search products..." value="{{ request('search') }}" style="width:220px">
    <select name="category_id" class="form-select form-select-sm" style="width:160px">
      <option value="">All Categories</option>
      @foreach($categories as $c)<option value="{{ $c->id }}" {{ request('category_id')==$c->id?'selected':'' }}>{{ $c->name }}</option>@endforeach
    </select>
    <button class="btn btn-sm btn-green">Search</button>
    <a href="{{ route('admin.products') }}" class="btn btn-sm btn-outline-secondary">Clear</a>
  </form>
  <a href="{{ route('admin.products.create') }}" class="btn btn-green"><i class="fas fa-plus me-1"></i>Add Product</a>
</div>
<div class="card">
  <div class="card-body p-0">
    <table class="table mb-0">
      <thead><tr><th class="ps-3">Product</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th><th>Views</th><th>Actions</th></tr></thead>
      <tbody>
        @forelse($products as $product)
        <tr>
          <td class="ps-3">
            <div class="fw-semibold" style="font-size:13px">{{ Str::limit($product->name,35) }}</div>
            @if($product->badge)<span class="badge bg-danger" style="font-size:10px">{{ $product->badge }}</span>@endif
          </td>
          <td><span class="badge bg-light text-dark">{{ $product->category?->name ?? '-' }}</span></td>
          <td>
            <span class="text-success fw-bold">${{ number_format($product->price,2) }}</span>
            @if($product->old_price)<br><small class="text-muted text-decoration-line-through">${{ number_format($product->old_price,2) }}</small>@endif
          </td>
          <td><span class="{{ $product->stock > 10 ? 'text-success' : 'text-danger' }} fw-semibold">{{ $product->stock }}</span></td>
          <td>
            @if($product->is_active)<span class="badge bg-success">Active</span>
            @else<span class="badge bg-secondary">Inactive</span>@endif
          </td>
          <td class="text-muted">{{ $product->views }}</td>
          <td>
            <a href="{{ route('admin.products.edit',$product->id) }}" class="btn btn-sm btn-outline-primary py-0 me-1">Edit</a>
            <form action="{{ route('admin.products.delete',$product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this product?')">
              @csrf<button class="btn btn-sm btn-outline-danger py-0">Del</button>
            </form>
          </td>
        </tr>
        @empty
        <tr><td colspan="7" class="text-center text-muted py-4">No products found</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($products->hasPages())
  <div class="card-footer">{{ $products->links() }}</div>
  @endif
</div>
@endsection
