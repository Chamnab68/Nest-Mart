@extends('layouts.app')
@section('title','Sign In - Nest Mart')
@section('content')
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-5 col-lg-4">
      <div class="card shadow-sm p-4">
        <div class="text-center mb-4">
          <h2 class="fw-bold">Sign In</h2>
          <p class="text-muted">Welcome back to Nest Mart</p>
        </div>
        @if($errors->any())
        <div class="alert alert-danger">@foreach($errors->all() as $e)<p class="mb-0">{{ $e }}</p>@endforeach</div>
        @endif
        <form action="{{ route('login') }}" method="POST">@csrf
          <div class="mb-3"><label class="form-label fw-semibold">Email Address</label><input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus></div>
          <div class="mb-3"><label class="form-label fw-semibold">Password</label><input type="password" name="password" class="form-control" required></div>
          <div class="d-flex justify-content-between mb-3">
            <label class="d-flex align-items-center gap-2"><input type="checkbox" name="remember"> Remember me</label>
            <a href="#" class="text-success">Forgot Password?</a>
          </div>
          <button class="btn btn-success w-100">Sign In</button>
        </form>
        <p class="text-center mt-3 mb-0">Don't have an account? <a href="{{ route('register') }}" class="text-success fw-semibold">Register</a></p>
      </div>
    </div>
  </div>
</div>
@endsection
