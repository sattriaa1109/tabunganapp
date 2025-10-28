@extends('layouts.app')
@section('title', 'Users')

@section('content')
<h2 class="text-success mb-4">Users</h2>

<table class="table table-bordered table-striped shadow-sm">
  <thead class="table-success">
    <tr>
      <th>No</th>
      <th>Name</th>
      <th>Email</th>
      <th>Role</th>
      <th>Joined</th>
    </tr>
  </thead>
  <tbody>
    @foreach($users as $index => $user)
    <tr>
      <td>{{ $index + 1 }}</td>
      <td>{{ $user->name }}</td>
      <td>{{ $user->email }}</td>
      <td>{{ ucfirst($user->role) }}</td>
      <td>{{ $user->created_at->format('d M Y') }}</td>
    </tr>
    @endforeach
  </tbody>
</table>
@endsection
