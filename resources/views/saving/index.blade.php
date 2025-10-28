@extends('layouts.app')
@section('title', 'Transactions')

@section('content')
<h2 class="text-success mb-4">Transactions</h2>

<a href="{{ route('savings.create') }}" class="btn btn-success mb-3">+ Add Transaction</a>

<table class="table table-bordered table-striped shadow-sm">
  <thead class="table-success">
    <tr>
      <th>No</th>
      <th>User</th>
      <th>Type</th>
      <th>Amount</th>
      <th>Date</th>
    </tr>
  </thead>
  <tbody>
    @foreach($savings as $index => $saving)
    <tr>
      <td>{{ $index + 1 }}</td>
      <td>{{ $saving->user->name }}</td>
      <td>{{ ucfirst($saving->type) }}</td>
      <td>${{ number_format($saving->amount) }}</td>
      <td>{{ $saving->created_at->format('d M Y') }}</td>
    </tr>
    @endforeach
  </tbody>
</table>
@endsection
