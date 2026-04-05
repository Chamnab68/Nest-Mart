@extends('layouts.app')
@section('title','Contact Us - Nest Mart')
@section('content')
<div class="container py-5">
  <h2 class="fw-bold mb-4">Contact Us</h2>
  <div class="row g-4">
    <div class="col-md-6">
      <div class="card p-4 shadow-sm">
        <h5>Send us a message</h5>
        <form>@csrf
          <div class="mb-3"><label class="form-label">Name</label><input type="text" class="form-control"></div>
          <div class="mb-3"><label class="form-label">Email</label><input type="email" class="form-control"></div>
          <div class="mb-3"><label class="form-label">Message</label><textarea class="form-control" rows="5"></textarea></div>
          <button class="btn btn-success">Send Message</button>
        </form>
      </div>
    </div>
    <div class="col-md-6">
      <div class="p-4">
        <h5 class="mb-4">Get In Touch</h5>
        <p><i class="fas fa-map-marker-alt text-success me-3"></i>123 Market Street, New York, NY 10001</p>
        <p><i class="fas fa-phone text-success me-3"></i>+1 800 900 123</p>
        <p><i class="fas fa-envelope text-success me-3"></i>hello@nestgrocery.com</p>
        <p><i class="fas fa-clock text-success me-3"></i>Mon-Sat: 8:00 AM – 8:00 PM</p>
      </div>
    </div>
  </div>
</div>
@endsection
