@extends('admin.layouts.app')
@section('title','Edit Product')
@section('page-title','Edit Product')
@section('content')
<div class="card" style="max-width:760px">
  <div class="card-body">
    @if($errors->any())
    <div class="alert alert-danger">@foreach($errors->all() as $e)<p class="mb-0">{{ $e }}</p>@endforeach</div>
    @endif
    <form action="{{ route('admin.products.update',$product->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="row g-3">
        <div class="col-12">
          <label class="form-label fw-semibold">Product Name *</label>
          <input type="text" name="name" class="form-control" value="{{ old('name',$product->name) }}" required>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Price *</label>
          <div class="input-group"><span class="input-group-text">$</span>
          <input type="number" name="price" class="form-control" step="0.01" value="{{ old('price',$product->price) }}" required></div>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Old Price</label>
          <div class="input-group"><span class="input-group-text">$</span>
          <input type="number" name="old_price" class="form-control" step="0.01" value="{{ old('old_price',$product->old_price) }}"></div>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Category *</label>
          <select name="category_id" class="form-select" required>
            <option value="">Select category</option>
            @foreach($categories as $c)
            <option value="{{ $c->id }}" {{ $product->category_id==$c->id?'selected':'' }}>{{ $c->icon }} {{ $c->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Brand</label>
          <input type="text" name="brand" class="form-control" value="{{ old('brand',$product->brand) }}">
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold">Stock</label>
          <input type="number" name="stock" class="form-control" value="{{ old('stock',$product->stock) }}" min="0">
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold">Badge</label>
          <select name="badge" class="form-select">
            <option value="">None</option>
            @foreach(['Hot','Sale','New','-20%'] as $b)
            <option value="{{ $b }}" {{ $product->badge==$b?'selected':'' }}>{{ $b }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold">Condition</label>
          <select name="condition" class="form-select">
            @foreach(['new','refurbished','used'] as $c)
            <option value="{{ $c }}" {{ $product->condition==$c?'selected':'' }}>{{ ucfirst($c) }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-12">
          <label class="form-label fw-semibold">Product Image</label>
          <div style="border:2px dashed #dee2e6;border-radius:12px;padding:24px;text-align:center;background:#f8f9fa;">
            <input type="file" name="image" id="imageInput" accept="image/*" class="d-none" onchange="previewImage(this)">
            @if($product->image)
            <div id="currentImage">
              <img src="{{ asset('storage/'.$product->image) }}" style="max-height:180px;border-radius:8px;object-fit:contain">
              <br><small class="text-muted">Current image</small><br>
              <button type="button" class="btn btn-sm btn-outline-secondary mt-2" onclick="document.getElementById('imageInput').click()">
                <i class="fas fa-sync me-1"></i>Change Image
              </button>
            </div>
            <div id="imagePreview" class="d-none mt-2">
              <img id="previewImg" src="" style="max-height:180px;border-radius:8px;object-fit:contain">
              <br>
              <button type="button" class="btn btn-sm btn-outline-danger mt-2" onclick="removeImage()">
                <i class="fas fa-trash me-1"></i>Cancel
              </button>
            </div>
            @else
            <div id="uploadPlaceholder" onclick="document.getElementById('imageInput').click()" style="cursor:pointer">
              <div style="font-size:3rem">🖼️</div>
              <div class="mt-2 fw-semibold">Click to upload image</div>
              <div class="text-muted small">JPG, PNG, WEBP — Max 2MB</div>
            </div>
            <div id="imagePreview" class="d-none">
              <img id="previewImg" src="" style="max-height:180px;border-radius:8px;object-fit:contain">
              <br>
              <button type="button" class="btn btn-sm btn-outline-danger mt-2" onclick="removeImage()">Remove</button>
            </div>
            @endif
          </div>
        </div>
        <div class="col-12">
          <label class="form-label fw-semibold">Short Description</label>
          <input type="text" name="short_description" class="form-control" value="{{ old('short_description',$product->short_description) }}">
        </div>
        <div class="col-12">
          <label class="form-label fw-semibold">Description</label>
          <textarea name="description" class="form-control" rows="4">{{ old('description',$product->description) }}</textarea>
        </div>
        <div class="col-12">
          <div class="form-check form-switch mb-2">
            <input class="form-check-input" type="checkbox" name="is_active" value="1" {{ $product->is_active?'checked':'' }}>
            <label class="form-check-label">Active</label>
          </div>
          <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="is_featured" value="1" {{ $product->is_featured?'checked':'' }}>
            <label class="form-check-label">Featured</label>
          </div>
        </div>
        <div class="col-12 d-flex gap-2">
          <button type="submit" class="btn btn-green px-5"><i class="fas fa-save me-2"></i>Update Product</button>
          <a href="{{ route('admin.products') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection
@push('scripts')
<script>
function previewImage(input) {
  if (input.files && input.files[0]) {
    var reader = new FileReader();
    reader.onload = function(e) {
      document.getElementById('previewImg').src = e.target.result;
      var curr = document.getElementById('currentImage');
      if (curr) curr.classList.add('d-none');
      var ph = document.getElementById('uploadPlaceholder');
      if (ph) ph.classList.add('d-none');
      document.getElementById('imagePreview').classList.remove('d-none');
    };
    reader.readAsDataURL(input.files[0]);
  }
}
function removeImage() {
  document.getElementById('imageInput').value = '';
  var curr = document.getElementById('currentImage');
  if (curr) curr.classList.remove('d-none');
  var ph = document.getElementById('uploadPlaceholder');
  if (ph) ph.classList.remove('d-none');
  document.getElementById('imagePreview').classList.add('d-none');
}
</script>
@endpush