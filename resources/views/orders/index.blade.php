@extends('layouts.app')
@section('title','My Orders - Nest Mart')
@section('content')
<div class="container py-4">
  <h2 class="fw-bold mb-4">My Orders</h2>
  @if($orders->isEmpty())
  <div class="text-center py-5"><div style="font-size:4rem">📦</div><p>No orders yet.</p><a href="{{ route('shop') }}" class="btn btn-success">Start Shopping</a></div>
  @else
  <div class="table-responsive">
    <table class="table table-hover shadow-sm">
      <thead class="table-success"><tr><th>Order #</th><th>Date</th><th>Status</th><th>Total</th><th>Payment</th><th></th></tr></thead>
      <tbody>
        @foreach($orders as $order)
        <tr>
          <td class="fw-semibold">{{ $order->order_number }}</td>
          <td>{{ $order->created_at->format('M d, Y') }}</td>
          <td>{!! $order->status_badge !!}</td>
          <td>${{ number_format($order->total,2) }}</td>
          <td>{{ ucfirst($order->payment_method) }}</td>
          <td><a href="{{ route('order.show',$order->id) }}" class="btn btn-sm btn-outline-success">View</a></td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  {{ $orders->links() }}
  @endif
</div>
@endsection
