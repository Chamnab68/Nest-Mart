@extends('admin.layouts.app')
@section('title','Users')
@section('page-title','Users')
@section('content')
<div class="card">
  <div class="card-header">All Users ({{ $users->total() }})</div>
  <div class="card-body p-0">
    <table class="table mb-0">
      <thead><tr><th class="ps-3">Name</th><th>Email</th><th>Role</th><th>Orders</th><th>Joined</th></tr></thead>
      <tbody>
        @forelse($users as $user)
        <tr>
          <td class="ps-3 fw-semibold">{{ $user->name }}</td>
          <td>{{ $user->email }}</td>
          <td>
            @if($user->is_admin)<span class="badge bg-danger">Admin</span>
            @else<span class="badge bg-light text-dark">Customer</span>@endif
          </td>
          <td><span class="badge bg-light text-dark">{{ $user->orders_count }}</span></td>
          <td style="font-size:12px">{{ $user->created_at->format('M d, Y') }}</td>
        </tr>
        @empty
        <tr><td colspan="5" class="text-center text-muted py-4">No users</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($users->hasPages())
  <div class="card-footer">{{ $users->links() }}</div>
  @endif
</div>
@endsection
