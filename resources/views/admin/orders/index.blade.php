@extends('admin.layouts.app')
@section('title','Orders')
@section('page-title','Orders')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <form method="GET" class="d-flex gap-2">
    <select name="status" class="form-select form-select-sm" style="width:160px" onchange="this.form.submit()">
      <option value="">All Statuses</option>
      @foreach(['pending','processing','shipped','delivered','cancelled'] as $s)
      <option value="{{ $s }}" {{ request('status')==$s?'selected':'' }}>{{ ucfirst($s) }}</option>
      @endforeach
    </select>
    <a href="{{ route('admin.orders') }}" class="btn btn-sm btn-outline-secondary">Clear</a>
  </form>
  <span class="text-muted small">{{ $orders->total() }} orders</span>
</div>
<div class="card">
  <div class="card-body p-0">
    <table class="table mb-0">
      <thead><tr><th class="ps-3">Order #</th><th>Customer</th><th>Total</th><th>Payment</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
      <tbody>
        @forelse($orders as $order)
        <tr>
          <td class="ps-3 fw-semibold">{{ $order->order_number }}</td>
          <td>
            <div>{{ $order->first_name }} {{ $order->last_name }}</div>
            <div class="text-muted" style="font-size:11px">{{ $order->email }}</div>
          </td>
          <td class="text-success fw-bold">${{ number_format($order->total,2) }}</td>
          <td>{{ ucfirst($order->payment_method) }}</td>
          <td><span class="badge badge-{{ $order->status }} px-2 py-1 rounded-pill">{{ ucfirst($order->status) }}</span></td>
          <td style="font-size:12px">{{ $order->created_at->format('M d, Y') }}</td>
          <td><a href="{{ route('admin.orders.show',$order->id) }}" class="btn btn-sm btn-outline-primary py-0">View</a></td>
        </tr>
        @empty
        <tr><td colspan="7" class="text-center text-muted py-4">No orders found</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($orders->hasPages())
  <div class="card-footer">{{ $orders->links() }}</div>
  @endif
</div>
@endsection
