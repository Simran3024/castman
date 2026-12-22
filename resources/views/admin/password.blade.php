@extends('admin.layout')
@section('title', 'Change Password')
@section('page-title', 'Change Password')
@section('content')
<div class="card" style="max-width:480px">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.password.update') }}">
            @csrf
            <div class="mb-3"><label class="form-label">Current password</label><input type="password" name="current_password" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">New password (min 8)</label><input type="password" name="password" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Confirm new password</label><input type="password" name="password_confirmation" class="form-control" required></div>
            <button class="btn btn-primary">Update password</button>
        </form>
    </div>
</div>
@endsection
