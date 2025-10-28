@extends('layouts.app')
@section('title','Users')
@section('content')
<h3>Users</h3>
<a class="btn btn-sm btn-primary mb-2" href="{{ route('users.create') }}">Create</a>
<a class="btn btn-sm btn-secondary mb-2" href="{{ route('admin.export') }}">Export Excel</a>
<table class="table">
<thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Photo</th><th>Actions</th></tr></thead>
<tbody>
@foreach($users as $user)
<tr>
<td>{{ $user->id }}</td>
<td>{{ $user->name }}</td>
<td>{{ $user->email }}</td>
<td>@if($user->profile_photo_path)<img src="/{{ $user->profile_photo_path }}" width="50">@endif</td>
<td>
<a href="{{ route('users.edit',$user) }}" class="btn btn-sm btn-outline-success">Edit</a>
@if(is_null($user->deleted_at))
<form method="POST" action="{{ route('users.destroy',$user) }}" style="display:inline">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Soft Delete</button></form>
@else
<form method="POST" action="{{ route('users.restore',$user->id) }}" style="display:inline">@csrf<button class="btn btn-sm btn-warning">Restore</button></form>
<form method="POST" action="{{ route('users.forceDelete',$user->id) }}" style="display:inline">@csrf @method('DELETE')<button class="btn btn-sm btn-dark">Hard Delete</button></form>
@endif
</td>
</tr>
@endforeach
</tbody>
</table>
{{ $users->links() }}
@endsection
