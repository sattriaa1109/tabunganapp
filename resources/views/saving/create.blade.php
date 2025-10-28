@extends('layouts.app')
@section('title', 'Tambah Tabungan')

@section('content')
<h2 class="text-success mb-4">Tambah Data Tabungan</h2>

<form action="{{ route('tabungan.store') }}" method="POST" class="card p-4 shadow-sm">
  @csrf
  <div class="mb-3">
    <label for="nama" class="form-label">Nama Penabung</label>
    <input type="text" class="form-control" id="nama" name="nama" required>
  </div>

  <div class="mb-3">
    <label for="jumlah" class="form-label">Jumlah (Rp)</label>
    <input type="number" class="form-control" id="jumlah" name="jumla@extends('layouts.app')
@section('title', 'Add Transaction')

@section('content')
<h2 class="text-success mb-4">Add Transaction</h2>

<form action="{{ route('savings.store') }}" method="POST" class="card p-4 shadow-sm">
  @csrf
  <div class="mb-3">
    <label for="user_id" class="form-label">User</label>
    <select id="user_id" name="user_id" class="form-select" required>
      @foreach($users as $user)
      <option value="{{ $user->id }}">{{ $user->name }}</option>
      @endforeach
    </select>
  </div>

  <div class="mb-3">
    <label for="amount" class="form-label">Amount ($)</label>
    <input type="number" class="form-control" id="amount" name="amount" required>
  </div>

  <div class="mb-3">
    <label for="type" class="form-label">Type</label>
    <select id="type" name="type" class="form-select">
      <option value="income">Income</option>
      <option value="expense">Expense</option>
    </select>
  </div>

  <button type="submit" class="btn btn-success">Save</button>
</form>
@endsection
h" required>
  </div>

  <div class="mb-3">
    <label for="tipe" class="form-label">Tipe Transaksi</label>
    <select id="tipe" name="tipe" class="form-select">
      <option value="masuk">Masuk</option>
      <option value="keluar">Keluar</option>
    </select>
  </div>

  <button type="submit" class="btn btn-success">Simpan</button>
</form>
@endsection
