@extends('admin.layouts.app')
@section('title','Order Detail')
@section('page-title','Order Detail')
@section('content')
<div class="row g-3">
  <div class="col-md-8">
    <div class="card mb-3">
      <div class="card-header d-flex justify-content-between">
        <span>{{ $order->order_number }}</span>
        <span class="badge badge-{{ $order->status }} px-2 py-1 rounded-pill">{{ ucfirst($order->status) }}</span>
      </div>
      <div class="card-body p-0">
        <table class="table mb-0">
          <thead><tr><th class="ps-3">Product</th><th>Price</th><th>Qty</th><th>Subtotal</th></tr></thead>
          <tbody>
            @foreach($order->items as $item)
            <tr>
              <td class="ps-3">{{ $item->product?->name ?? 'Deleted product' }}</td>
              <td>${{ number_format($item->price,2) }}</td>
              <td>{{ $item->quantity }}</td>
              <td class="fw-semibold">${{ number_format($item->subtotal,2) }}</td>
            </tr>
            @endforeach
          </tbody>
          <tfoot>
            <tr><td colspan="3" class="text-end fw-bold ps-3">Total:</td><td class="text-success fw-bold fs-5">${{ number_format($order->total,2) }}</td></tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card mb-3">
      <div class="card-header">Customer Info</div>
      <div class="card-body">
        <p class="mb-1"><strong>{{ $order->first_name }} {{ $order->last_name }}</strong></p>
        <p class="mb-1 text-muted">{{ $order->email }}</p>
        <p class="mb-1 text-muted">{{ $order->phone }}</p>
        <p class="mb-0 text-muted">{{ $order->address }}, {{ $order->city }}</p>
      </div>
    </div>
    <div class="card">
      <div class="card-header">Update Status</div>
      <div class="card-body">
        <form action="{{ route('admin.orders.status',$order->id) }}" method="POST">
          @csrf
          <select name="status" class="form-select mb-2">
            @foreach(['pending','processing','shipped','delivered','cancelled'] as $s)
            <option value="{{ $s }}" {{ $order->status==$s?'selected':'' }}>{{ ucfirst($s) }}</option>
            @endforeach
          </select>
          <button class="btn btn-green w-100">Update Status</button>
        </form>
      </div>
    </div>
  </div>
</div>
<a href="{{ route('admin.orders') }}" class="btn btn-outline-secondary mt-2"><i class="fas fa-arrow-left me-1"></i>Back to Orders</a>
@endsection
