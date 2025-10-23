@extends('layouts.app')
@section('title','Tambah Warga')
@section('content')
<h3>Tambah Warga</h3>
<form action="{{ route('warga.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Username</label>
        <input type="text" name="username" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Alamat</label>
        <textarea name="alamat" class="form-control" rows="2" required></textarea>
    </div>
    <div class="mb-3">
        <label>Password (opsional)</label>
        <input type="password" name="password" class="form-control" placeholder="Kosongkan untuk default: warga123">
    </div>
    <button class="btn btn-success"><i class="fas fa-save"></i> Simpan</button>
</form>
@endsection
