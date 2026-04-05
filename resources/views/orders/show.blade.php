@extends('layouts.app')
@section('title','Order Details - Nest Mart')
@section('content')
<div class="container py-4">
  <h2 class="fw-bold mb-4">Order Details</h2>
  <div class="card shadow-sm p-4">
    <div class="row mb-4">
      <div class="col-md-6">
        <h6 class="fw-bold">Order Information</h6>
        <p><strong>Order #:</strong> {{ $order->order_number }}</p>
        <p><strong>Date:</strong> {{ $order->created_at->format('M d, Y H:i') }}</p>
        <p><strong>Status:</strong> {!! $order->status_badge !!}</p>
        <p><strong>Payment:</strong> {{ ucfirst($order->payment_method) }}</p>
      </div>
      <div class="col-md-6">
        <h6 class="fw-bold">Shipping Address</h6>
        <p>{{ $order->first_name }} {{ $order->last_name }}</p>
        <p>{{ $order->email }}</p>
        <p>{{ $order->phone }}</p>
        <p>{{ $order->address }}, {{ $order->city }}</p>
      </div>
    </div>
    <h6 class="fw-bold">Order Items</h6>
    <table class="table">
      <thead class="table-light"><tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th></tr></thead>
      <tbody>
        @foreach($order->items as $item)
        <tr>
          <td>{{ $item->product?->name ?? 'Product deleted' }}</td>
          <td>${{ number_format($item->price,2) }}</td>
          <td>{{ $item->quantity }}</td>
          <td>${{ number_format($item->subtotal,2) }}</td>
        </tr>
        @endforeach
      </tbody>
      <tfoot><tr><td colspan="3" class="fw-bold">Total</td><td class="fw-bold text-success">${{ number_format($order->total,2) }}</td></tr></tfoot>
    </table>
    <a href="{{ route('orders') }}" class="btn btn-outline-success"><i class="fas fa-arrow-left me-2"></i>Back to Orders</a>
  </div>
</div>
@endsection
