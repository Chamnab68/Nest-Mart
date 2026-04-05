@extends('layouts.app')
@section('title','Register - Nest Mart')
@section('content')
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-5 col-lg-4">
      <div class="card shadow-sm p-4">
        <div class="text-center mb-4">
          <h2 class="fw-bold">Create Account</h2>
          <p class="text-muted">Join Nest Mart today</p>
        </div>
        @if($errors->any())
        <div class="alert alert-danger">@foreach($errors->all() as $e)<p class="mb-0">{{ $e }}</p>@endforeach</div>
        @endif
        <form action="{{ route('register') }}" method="POST">@csrf
          <div class="mb-3"><label class="form-label fw-semibold">Full Name</label><input type="text" name="name" class="form-control" value="{{ old('name') }}" required></div>
          <div class="mb-3"><label class="form-label fw-semibold">Email Address</label><input type="email" name="email" class="form-control" value="{{ old('email') }}" required></div>
          <div class="mb-3"><label class="form-label fw-semibold">Password</label><input type="password" name="password" class="form-control" required></div>
          <div class="mb-3"><label class="form-label fw-semibold">Confirm Password</label><input type="password" name="password_confirmation" class="form-control" required></div>
          <button class="btn btn-success w-100">Create Account</button>
        </form>
        <p class="text-center mt-3 mb-0">Already have an account? <a href="{{ route('login') }}" class="text-success fw-semibold">Sign In</a></p>
      </div>
    </div>
  </div>
</div>
@endsection
