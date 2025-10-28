@extends('layouts.app')
@section('title','Admin')
@section('content')
<h3>Admin - Users</h3>
<a class="btn btn-sm btn-secondary" href="{{ route('admin.export') }}">Export Excel</a>
<table class="table mt-2"><thead><tr><th>ID</th><th>Name</th><th>Email</th></tr></thead><tbody>@foreach($users as $u)<tr><td>{{ $u->id }}</td><td>{{ $u->name }}</td><td>{{ $u->email }}</td></tr>@endforeach</tbody></table>
@endsection
