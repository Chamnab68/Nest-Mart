@extends('admin.layouts.app')
@section('title','Categories')
@section('page-title','Categories')
@section('content')
<div class="row g-3">
  <div class="col-md-4">
    <div class="card">
      <div class="card-header">Add New Category</div>
      <div class="card-body">
        <form action="{{ route('admin.categories.store') }}" method="POST">
          @csrf
          <div class="mb-3"><label class="form-label fw-semibold">Name *</label><input type="text" name="name" class="form-control" required></div>
          <div class="mb-3"><label class="form-label fw-semibold">Icon (emoji)</label><input type="text" name="icon" class="form-control" placeholder="e.g. 🥛"></div>
          <button class="btn btn-green w-100">Add Category</button>
        </form>
      </div>
    </div>
  </div>
  <div class="col-md-8">
    <div class="card">
      <div class="card-header">All Categories ({{ $categories->total() }})</div>
      <div class="card-body p-0">
        <table class="table mb-0">
          <thead><tr><th class="ps-3">Icon</th><th>Name</th><th>Slug</th><th>Products</th><th>Status</th><th>Actions</th></tr></thead>
          <tbody>
            @forelse($categories as $cat)
            <tr>
              <td class="ps-3" style="font-size:1.4rem">{{ $cat->icon ?? '📦' }}</td>
              <td class="fw-semibold">{{ $cat->name }}</td>
              <td><code style="font-size:11px">{{ $cat->slug }}</code></td>
              <td><span class="badge bg-light text-dark">{{ $cat->products_count }}</span></td>
              <td><span class="badge bg-{{ $cat->is_active ? 'success' : 'secondary' }}">{{ $cat->is_active ? 'Active' : 'Inactive' }}</span></td>
              <td>
                <form action="{{ route('admin.categories.delete',$cat->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete category?')">
                  @csrf<button class="btn btn-sm btn-outline-danger py-0">Delete</button>
                </form>
              </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center text-muted py-4">No categories</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      @if($categories->hasPages())
      <div class="card-footer">{{ $categories->links() }}</div>
      @endif
    </div>
  </div>
</div>
@endsection
