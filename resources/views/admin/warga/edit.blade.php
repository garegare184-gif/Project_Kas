@extends('layouts.app')
@section('title','Edit Warga')
@section('content')
<h3>Edit Warga</h3>
<form action="{{ route('warga.update', $warga->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="name" value="{{ $warga->name }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Username</label>
        <input type="text" name="username" value="{{ $warga->username }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" value="{{ $warga->email }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Alamat</label>
        <textarea name="alamat" class="form-conzzztrol" rows="2" required>{{ $warga->alamat }}</textarea>
    </div>
    <div class="mb-3">
        <label>Password (opsional)</label>
        <input type="password" name="password" class="form-control" placeholder="Isi jika ingin ubah password">
    </div>
    <button class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
</form>
@endsection
