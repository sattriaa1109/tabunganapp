@extends('layouts.app')
@section('title','Dashboard')
@section('content')
<div class="row">
  <div class="col-md-4">
    <div class="card p-3">
      <h5>Profile</h5>
      @if($user->profile_photo_path)<img src="/{{ $user->profile_photo_path }}" class="img-fluid rounded mb-2">@endif
      <p>{{ $user->name }}<br>{{ $user->email }}</p>
    </div>
  </div>
  <div class="col-md-8">
    <div class="card p-3 mb-3">
      <h5>Balance: ${{ number_format($saving->balance,2) }}</h5>
      <form method="POST" action="{{ route('topup') }}" class="row g-2">
        @csrf
        <div class="col"><input name="amount" class="form-control" placeholder="Amount"></div>
        <div class="col-auto"><button class="btn btn-primary">Top up</button></div>
      </form>
    </div>
    <div class="card p-3">
      <h6>Recent transactions</h6>
      <ul class="list-group">
        @foreach($transactions as $t)
          <li class="list-group-item">{{ $t->type }} - ${{ number_format($t->amount,2) }} <small class="text-muted">{{ $t->created_at }}</small></li>
        @endforeach
      </ul>
    </div>
  </div>
</div>
@endsection
