<?php $__env->startSection('title','Add Product'); ?>
<?php $__env->startSection('page-title','Add New Product'); ?>
<?php $__env->startSection('content'); ?>
<div class="card" style="max-width:760px">
  <div class="card-body">
    <?php if($errors->any()): ?>
    <div class="alert alert-danger"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><p class="mb-0"><?php echo e($e); ?></p><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
    <?php endif; ?>
    <form action="<?php echo e(route('admin.products.store')); ?>" method="POST" enctype="multipart/form-data">
      <?php echo csrf_field(); ?>
      <div class="row g-3">
        <div class="col-12">
          <label class="form-label fw-semibold">Product Name *</label>
          <input type="text" name="name" class="form-control" value="<?php echo e(old('name')); ?>" required>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Price *</label>
          <div class="input-group"><span class="input-group-text">$</span>
          <input type="number" name="price" class="form-control" step="0.01" value="<?php echo e(old('price')); ?>" required></div>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Old Price</label>
          <div class="input-group"><span class="input-group-text">$</span>
          <input type="number" name="old_price" class="form-control" step="0.01" value="<?php echo e(old('old_price')); ?>"></div>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Category *</label>
          <select name="category_id" class="form-select" required>
            <option value="">Select category</option>
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($c->id); ?>" <?php echo e(old('category_id')==$c->id?'selected':''); ?>><?php echo e($c->icon); ?> <?php echo e($c->name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Brand</label>
          <input type="text" name="brand" class="form-control" value="<?php echo e(old('brand')); ?>">
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold">Stock</label>
          <input type="number" name="stock" class="form-control" value="<?php echo e(old('stock',0)); ?>" min="0">
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold">Badge</label>
          <select name="badge" class="form-select">
            <option value="">None</option>
            <option value="Hot">🔥 Hot</option>
            <option value="Sale">💰 Sale</option>
            <option value="New">✨ New</option>
            <option value="-20%">-20%</option>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold">Condition</label>
          <select name="condition" class="form-select">
            <option value="new">New</option>
            <option value="refurbished">Refurbished</option>
            <option value="used">Used</option>
          </select>
        </div>
        <div class="col-12">
          <label class="form-label fw-semibold">Product Image</label>
          <div style="border:2px dashed #dee2e6;border-radius:12px;padding:24px;text-align:center;background:#f8f9fa;">
            <input type="file" name="image" id="imageInput" accept="image/*" class="d-none" onchange="previewImage(this)">
            <div id="uploadPlaceholder" onclick="document.getElementById('imageInput').click()" style="cursor:pointer">
              <div style="font-size:3rem">🖼️</div>
              <div class="mt-2 fw-semibold">Click to upload image</div>
              <div class="text-muted small">JPG, PNG, WEBP — Max 2MB</div>
            </div>
            <div id="imagePreview" class="d-none">
              <img id="previewImg" src="" style="max-height:200px;border-radius:8px;object-fit:contain">
              <br>
              <button type="button" class="btn btn-sm btn-outline-danger mt-2" onclick="removeImage()">
                <i class="fas fa-trash me-1"></i>Remove
              </button>
            </div>
          </div>
        </div>
        <div class="col-12">
          <label class="form-label fw-semibold">Short Description</label>
          <input type="text" name="short_description" class="form-control" value="<?php echo e(old('short_description')); ?>">
        </div>
        <div class="col-12">
          <label class="form-label fw-semibold">Description</label>
          <textarea name="description" class="form-control" rows="4"><?php echo e(old('description')); ?></textarea>
        </div>
        <div class="col-12">
          <div class="form-check form-switch mb-2">
            <input class="form-check-input" type="checkbox" name="is_active" value="1" checked>
            <label class="form-check-label">Active</label>
          </div>
          <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="is_featured" value="1">
            <label class="form-check-label">Featured</label>
          </div>
        </div>
        <div class="col-12 d-flex gap-2">
          <button type="submit" class="btn btn-green px-5"><i class="fas fa-plus me-2"></i>Create Product</button>
          <a href="<?php echo e(route('admin.products')); ?>" class="btn btn-outline-secondary">Cancel</a>
        </div>
      </div>
    </form>
  </div>
</div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('scripts'); ?>
<script>
function previewImage(input) {
  if (input.files && input.files[0]) {
    var reader = new FileReader();
    reader.onload = function(e) {
      document.getElementById('previewImg').src = e.target.result;
      document.getElementById('uploadPlaceholder').classList.add('d-none');
      document.getElementById('imagePreview').classList.remove('d-none');
    };
    reader.readAsDataURL(input.files[0]);
  }
}
function removeImage() {
  document.getElementById('imageInput').value = '';
  document.getElementById('uploadPlaceholder').classList.remove('d-none');
  document.getElementById('imagePreview').classList.add('d-none');
}
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\nest-grocery-laravel\nest-grocery\resources\views/admin/products/create.blade.php ENDPATH**/ ?>