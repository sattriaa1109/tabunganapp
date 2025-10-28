@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<h2 class="mb-4 text-success">Dashboard</h2>

<div class="row g-3">
  <div class="col-md-4">
    <div class="card text-center sh@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<h2 class="mb-4 text-success">Dashboard</h2>

<div class="row g-3">
  <div class="col-md-4">
    <div class="card text-center shadow-sm">
      <div class="card-body">
        <h5 class="text-success">Total Income</h5>
        <h3>${{ number_format($totalIncome) }}</h3>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card text-center shadow-sm">
      <div class="card-body">
        <h5 class="text-danger">Total Expenses</h5>
        <h3>${{ number_format($totalExpenses) }}</h3>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card text-center shadow-sm">
      <div class="card-body">
        <h5 class="text-primary">Balance</h5>
        <h3>${{ number_format($balance) }}</h3>
      </div>
    </div>
  </div>
</div>
@endsection
adow-sm">
      <div class="card-body">
        <h5 class="text-success">Total Tabungan</h5>
        <h3>Rp 3.500.000</h3>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card text-center shadow-sm">
      <div class="card-body">
        <h5 class="text-danger">Total Pengeluaran</h5>
        <h3>Rp 1.200.000</h3>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card text-center shadow-sm">
      <div class="card-body">
        <h5 class="text-primary">Sisa Saldo</h5>
        <h3>Rp 2.300.000</h3>
      </div>
    </div>
  </div>
</div>
@endsection
