@extends('layouts.app')
@section('title','Edit User')
@section('content')
<form method="POST" action="{{ route('users.update',$user) }}" enctype="multipart/form-data">@csrf @method('PUT')
  <div class="mb-3"><label>Name</label><input class="form-control" name="name" value="{{ $user->name }}"></div>
  <div class="mb-3"><label>Email</label><input class="form-control" name="email" value="{{ $user->email }}"></div>
  <div class="mb-3"><label>Photo</label><input type="file" class="form-control" name="profile_photo"></div>
  <button class="btn btn-success">Update</button>
</form>
@endsection
