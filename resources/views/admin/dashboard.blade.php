@extends('admin.layouts.app')
@section('title','Dashboard')
@section('page-title','Dashboard Overview')
@section('content')

<div class="row g-3 mb-4">
  <div class="col-md-3 col-6">
    <div class="stat-card">
      <div class="stat-icon" style="background:#D1FAE5"><span>📦</span></div>
      <div><div class="stat-val">{{ $stats['products'] }}</div><div class="stat-lbl">Total  Products</div></div>
    </div>
  </div>
  <div class="col-md-3 col-6">
    <div class="stat-card">
      <div class="stat-icon" style="background:#DBEAFE"><span>🛍️</span></div>
      <div><div class="stat-val">{{ $stats['orders'] }}</div><div class="stat-lbl">Total Orders</div></div>
    </div>
  </div>
  <div class="col-md-3 col-6">
    <div class="stat-card">
      <div class="stat-icon" style="background:#FEF3C7"><span>👥</span></div>
      <div><div class="stat-val">{{ $stats['users'] }}</div><div class="stat-lbl">Total Users</div></div>
    </div>
  </div>
  <div class="col-md-3 col-6">
    <div class="stat-card">
      <div class="stat-icon" style="background:#EDE9FE"><span>💰</span></div>
      <div><div class="stat-val">${{ number_format($stats['revenue'],0) }}</div><div class="stat-lbl">Total Revenue</div></div>
    </div>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-3 col-6">
    <div class="stat-card">
      <div class="stat-icon" style="background:#FEE2E2"><span>⏳</span></div>
      <div><div class="stat-val text-warning">{{ $stats['pending_orders'] }}</div><div class="stat-lbl">Pending Orders</div></div>
    </div>
  </div>
  <div class="col-md-3 col-6">
    <div class="stat-card">
      <div class="stat-icon" style="background:#D1FAE5"><span>🏷️</span></div>
      <div><div class="stat-val">{{ $stats['categories'] }}</div><div class="stat-lbl">Categories</div></div>
    </div>
  </div>
</div>

<div class="row g-3">
  <div class="col-md-8">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span>Recent Orders</span>
        <a href="{{ route('admin.orders') }}" class="btn btn-sm btn-green">View All</a>
      </div>
      <div class="card-body p-0">
        <table class="table mb-0">
          <thead><tr><th class="ps-3">Order #</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th><th></th></tr></thead>
          <tbody>
            @forelse($recent_orders as $order)
            <tr>
              <td class="ps-3 fw-semibold">{{ $order->order_number }}</td>
              <td>{{ $order->first_name }} {{ $order->last_name }}</td>
              <td>${{ number_format($order->total,2) }}</td>
              <td><span class="badge badge-{{ $order->status }} px-2 py-1 rounded-pill">{{ ucfirst($order->status) }}</span></td>
              <td>{{ $order->created_at->format('M d') }}</td>
              <td><a href="{{ route('admin.orders.show',$order->id) }}" class="btn btn-sm btn-outline-secondary py-0">View</a></td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center text-muted py-4">No orders yet</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span>Top Products</span>
        <a href="{{ route('admin.products') }}" class="btn btn-sm btn-green">View All</a>
      </div>
      <div class="card-body p-0">
        <ul class="list-group list-group-flush">
          @forelse($top_products as $p)
          <li class="list-group-item d-flex justify-content-between align-items-center py-2">
            <div>
              <div class="fw-semibold" style="font-size:13px">{{ Str::limit($p->name,28) }}</div>
              <div class="text-muted" style="font-size:11px">{{ $p->views }} views</div>
            </div>
            <span class="text-success fw-bold">${{ number_format($p->price,2) }}</span>
          </li>
          @empty
          <li class="list-group-item text-muted text-center py-4">No products</li>
          @endforelse
        </ul>
      </div>
    </div>
  </div>
</div>
@endsection
