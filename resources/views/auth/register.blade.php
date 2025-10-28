@extends('layouts.app')
@section('title','Register')
@section('content')
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card p-3">
      <h4>Register</h4>
      <form method="POST" action="{{ route('register.post') }}" enctype="multipart/form-data">
        @csrf
        <div class="mb-3"><label>Name</label><input class="form-control" type="text" name="name" required></div>
        <div class="mb-3"><label>Email</label><input class="form-control" type="email" name="email" required></div>
        <div class="mb-3"><label>Password</label><input class="form-control" type="password" name="password" required></div>
        <div class="mb-3"><label>Confirm</label><input class="form-control" type="password" name="password_confirmation" required></div>
        <div class="mb-3"><label>Photo</label><input class="form-control" type="file" name="profile_photo" accept="image/*"></div>
        <button class="btn btn-success">Register</button>
      </form>
    </div>
  </div>
</div>
@endsection
