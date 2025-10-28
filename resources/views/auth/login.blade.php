@extends('layouts.app')
@section('title','Login')
@section('content')
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card p-3">
      <h4>Login</h4>
      <form method="POST" action="{{ route('login.post') }}">
        @csrf
        <div class="mb-3"><label>Email</label><input class="form-control" type="email" name="email" required></div>
        <div class="mb-3"><label>Password</label><input class="form-control" type="password" name="password" required></div>
        <button class="btn btn-primary">Login</button>
      </form>
    </div>
  </div>
</div>
@endsection
