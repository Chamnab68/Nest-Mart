@extends('layouts.app')

@section('title', 'My Account - Nest Mart')

@section('content')
<div class="container py-4">
    <div class="row g-4">
        {{-- Sidebar ខាងឆ្វេង --}}
        <div class="col-md-3">
            <div class="card p-3 shadow-sm border-0">
                <div class="text-center mb-3">
                    <div style="font-size:4rem">👤</div>
                    <h6 class="fw-bold">{{ $user->name }}</h6>
                    <p class="text-muted small mb-0">{{ $user->email }}</p>
                </div>
                
                <ul class="list-unstyled">
                    {{-- បង្ហាញប៊ូតុង Admin Panel លុះត្រាតែ User ជា Admin (is_admin == 1) --}}
                    @if(Auth::check() && Auth::user()->is_admin == 1)
                        <li class="mb-3">
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-dark w-100 fw-bold text-white shadow-sm" style="background-color: #252525;">
                                <i class="fas fa-user-shield me-2 text-warning"></i> Admin Panel
                            </a>
                        </li>
                        <hr class="my-3">
                    @endif

                    <li class="mb-2">
                        <a href="{{ route('account') }}" class="text-decoration-none text-dark">
                            <i class="fas fa-user me-2 text-success"></i> My Profile
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="{{ route('orders') }}" class="text-decoration-none text-dark">
                            <i class="fas fa-box me-2 text-success"></i> My Orders
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="{{ route('wishlist') }}" class="text-decoration-none text-dark">
                            <i class="fas fa-heart me-2 text-success"></i> Wishlist
                        </a>
                    </li>
                    <li class="mt-2">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-link text-danger p-0 text-decoration-none border-0 shadow-none">
                                <i class="fas fa-sign-out-alt me-2"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>

        {{-- ផ្នែកបង្ហាញព័ត៌មាន (Main Content) --}}
        <div class="col-md-9">
            <div class="card p-4 shadow-sm border-0">
                <h5 class="fw-bold mb-4">Account Overview</h5>
                
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-light rounded border">
                            <h3 class="text-success fw-bold">{{ $orders->count() }}</h3>
                            <p class="mb-0 text-muted">Recent Orders</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-light rounded border">
                            <h3 class="text-success fw-bold">{{ count(session('wishlist', [])) }}</h3>
                            <p class="mb-0 text-muted">Wishlist Items</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-light rounded border">
                            <h3 class="text-success fw-bold">0</h3>
                            <p class="mb-0 text-muted">Reviews Given</p>
                        </div>
                    </div>
                </div>

                @if($orders->isNotEmpty())
                    <h6 class="fw-bold mb-3">Recent Orders</h6>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Order</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Total</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $order)
                                    <tr>
                                        <td class="fw-bold text-dark">{{ $order->order_number }}</td>
                                        <td>{{ $order->created_at->format('M d, Y') }}</td>
                                        <td>{!! $order->status_badge !!}</td>
                                        <td class="fw-bold">${{ number_format($order->total, 2) }}</td>
                                        <td class="text-end">
                                            <a href="{{ route('order.show', $order->id) }}" class="btn btn-sm btn-outline-success">
                                                View
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <p class="text-muted">You haven't placed any orders yet.</p>
                        <a href="{{ route('shop') }}" class="btn btn-sm btn-success px-4">Start Shopping</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection