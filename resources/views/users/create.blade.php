@extends('layouts.app')
@section('title','Create User')
@section('content')
<form method="POST" action="{{ route('users.store') }}" enctype="multipart/form-data">
  @csrf
  <div class="mb-3"><label>Name</label><input class="form-control" name="name"></div>
  <div class="mb-3"><label>Email</label><input class="form-control" name="email"></div>
  <div class="mb-3"><label>Password</label><input type="password" class="form-control" name="password"></div>
  <div class="mb-3"><label>Confirm</label><input type="password" class="form-control" name="password_confirmation"></div>
  <div class="mb-3"><label>Photo</label><input type="file" class="form-control" name="profile_photo"></div>
  <button class="btn btn-primary">Create</button>
</form>
@endsection
