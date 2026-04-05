<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Nest Mart & Grocery')</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<link href="{{ asset('css/app.css') }}" rel="stylesheet">
@stack('styles')
</head>
<style>
.logo-img{
    width:60px;
    height:60px;
    object-fit:contain;
    margin-right:8px;
    margin-left: 18px;
}</style>
<body>

{{-- Top Bar --}}
<div class="top-bar">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-4">
        <div class="top-links">
          <a href="{{ route('about') }}">About Us</a>
          <a href="{{ route('account') }}">My Account</a>
          <a href="{{ route('wishlist') }}">Wishlist</a>
          <a href="{{ route('orders') }}">Order Tracking</a>
        </div>
      </div>
      <div class="col-md-4 text-center d-none d-md-block">
        <small>100% Secure delivery without contacting the courier</small>
      </div>
      <div class="col-md-4 text-end d-none d-md-block">
        <small>Need help? Call Us: <strong>+1800 900</strong></small>
      </div>
    </div>
  </div>
</div>

{{-- Header --}}
<header class="main-header">
  <div class="container">
    <div class="row align-items-center py-3">
     <div class="col-md-2 col-4">
  <a href="{{ route('home') }}" class="logo-link">
    
    <img src="{{ asset('images/logo1.png') }}" class="logo-img" alt="Nest Logo">

    <div>
      {{-- {{-- <div class="logo-name">Nest</div> --}}
      <div class="logo-sub">Mart & Grocery</div> 
    </div>

  </a>
</div>
      <div class="col-md-6 col-8">
        <form action="{{ route('shop') }}" method="GET">
          <div class="search-wrap">
            <select name="category" class="search-cat d-none d-md-block">
              <option value="">All Categories</option>
              @foreach(\App\Models\Category::take(10)->get() as $hc)
                <option value="{{ $hc->slug }}">{{ $hc->name }}</option>
              @endforeach
            </select>
            <input type="text" name="q" class="search-input" placeholder="Search for Items..." value="{{ request('q') }}">
            <button class="search-btn" type="submit"><i class="fas fa-search"></i></button>
          </div>
        </form>
      </div>
      <div class="col-md-4 d-none d-md-flex justify-content-end">
        <div class="header-icons">
          <a href="{{ route('wishlist') }}" class="hicon">
            <span class="hicon-wrap"><i class="fas fa-heart"></i><span class="hbadge wl-count">{{ count(session('wishlist', [])) }}</span></span>
            <span class="hicon-label">Wishlist</span>
          </a>
          <a href="{{ route('cart') }}" class="hicon">
            <span class="hicon-wrap"><i class="fas fa-shopping-cart"></i><span class="hbadge cart-count">{{ array_sum(array_column(session('cart', []), 'quantity')) }}</span></span>
            <span class="hicon-label">Cart</span>
          </a>
          @auth
          <a href="{{ route('account') }}" class="hicon">
            <span class="hicon-wrap"><i class="fas fa-user"></i></span>
            <span class="hicon-label">{{ Str::limit(Auth::user()->name, 10) }}</span>
          </a>
          @else
          <a href="{{ route('login') }}" class="hicon">
            <span class="hicon-wrap"><i class="fas fa-user"></i></span>
            <span class="hicon-label">Account</span>
          </a>
          @endauth
        </div>
      </div>
    </div>
  </div>
</header>

{{-- Navigation --}}
<nav class="main-nav">
  <div class="container">
    <div class="nav-inner">
      <div class="dropdown browse-wrap">
        <button class="btn-browse dropdown-toggle" data-bs-toggle="dropdown" type="button">
          <i class="fas fa-th me-2"></i>Browse All Categories
        </button>
        <ul class="dropdown-menu browse-dd">
          @foreach(\App\Models\Category::where('is_active', true)->get() as $nc)
          <li><a class="dropdown-item" href="{{ route('category', $nc->slug) }}">{{ $nc->icon ?? '📦' }} {{ $nc->name }}</a></li>
          @endforeach
        </ul>
      </div>

      <ul class="main-menu">
        <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
        <li><a href="{{ route('about') }}">About</a></li>
        <li class="has-dd">
          <a href="{{ route('shop') }}" class="{{ request()->routeIs('shop') ? 'active' : '' }}">Shop ▾</a>
          <ul class="sub-menu">
            <li><a href="{{ route('shop') }}">All Products</a></li>
            @foreach(\App\Models\Category::take(6)->get() as $nc)
            <li><a href="{{ route('category', $nc->slug) }}">{{ $nc->name }}</a></li>
            @endforeach
          </ul>
        </li>
        <li><a href="{{ route('contact') }}">Contact</a></li>
      </ul>

      <div class="support-box ms-auto">
        <i class="fas fa-headset me-2"></i>
        <div>
          <div class="s-num">1900 - 888</div>
          <div class="s-txt">24/7 Support Center</div>
        </div>
      </div>
    </div>
  </div>
</nav>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show mb-0 rounded-0">
  <div class="container">{{ session('success') }}</div>
  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif
@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show mb-0 rounded-0">
  <div class="container">{{ session('error') }}</div>
  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<main>@yield('content')</main>

{{-- Footer --}}
<footer class="site-footer">
  <div class="container">
    <div class="row gy-4">
      <div class="col-md-3">
        <a href="{{ route('home') }}" class="logo-link mb-3 d-inline-flex">
          <span class="logo-icon">🛒</span>
          <div><div class="logo-name">Nest</div><div class="logo-sub" style="color:#aaa">Mart &amp; Grocery</div></div>
        </a>
        <p style="font-size:13px;color:#aaa">Nest Mart offers quality groceries and fresh products delivered to your door.</p>
        <p style="font-size:13px;color:#aaa"><i class="fas fa-map-marker-alt text-success me-2"></i>123 Market St, New York, NY</p>
        <p style="font-size:13px;color:#aaa"><i class="fas fa-phone text-success me-2"></i>+1 800 900 123</p>
        <div class="social-row">
          <a href="#"><i class="fab fa-facebook-f"></i></a>
          <a href="#"><i class="fab fa-twitter"></i></a>
          <a href="#"><i class="fab fa-instagram"></i></a>
        </div>
      </div>
      <div class="col-md-2">
        <h6 class="footer-h">Company</h6>
        <ul class="footer-links">
          <li><a href="{{ route('about') }}">About Us</a></li>
          <li><a href="#">Privacy Policy</a></li>
          <li><a href="{{ route('contact') }}">Contact Us</a></li>
        </ul>
      </div>
      <div class="col-md-2">
        <h6 class="footer-h">Account</h6>
        <ul class="footer-links">
          <li><a href="{{ route('login') }}">Sign In</a></li>
          <li><a href="{{ route('cart') }}">View Cart</a></li>
          <li><a href="{{ route('wishlist') }}">My Wishlist</a></li>
          <li><a href="{{ route('orders') }}">Track Order</a></li>
        </ul>
      </div>
      <div class="col-md-2">
        <h6 class="footer-h">Shop</h6>
        <ul class="footer-links">
          @foreach(\App\Models\Category::take(5)->get() as $fc)
          <li><a href="{{ route('category', $fc->slug) }}">{{ $fc->name }}</a></li>
          @endforeach
        </ul>
      </div>
      <div class="col-md-3">
        <h6 class="footer-h">Newsletter</h6>
        <form action="{{ route('newsletter.subscribe') }}" method="POST">
          @csrf
          <div class="input-group mb-2">
            <input type="email" name="email" class="form-control" placeholder="Your email">
            <button class="btn btn-success" type="submit">Subscribe</button>
          </div>
        </form>
        <div class="payment-icons mt-3">
          <i class="fab fa-cc-visa"></i>
          <i class="fab fa-cc-mastercard"></i>
          <i class="fab fa-cc-paypal"></i>
        </div>
      </div>
    </div>
    <div class="footer-bottom">
      <span>&copy; {{ date('Y') }} <strong>Nest Mart &amp; Grocery</strong>. All rights reserved.</span>
      <span>Powered by <strong>Laravel</strong></span>
    </div>
  </div>
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
