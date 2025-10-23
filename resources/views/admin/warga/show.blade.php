@extends('layouts.app')
@section('title','Detail Warga')
@section('content')
<h3>Detail Warga</h3>
<div class="card shadow-sm">
    <div class="card-body">
        <p><strong>Nama:</strong> {{ $warga->name }}</p>
        <p><strong>Username:</strong> {{ $warga->username }}</p>
        <p><strong>Email:</strong> {{ $warga->email }}</p>
        <p><strong>Alamat:</strong> {{ $warga->alamat }}</p>
        <a href="{{ route('data.warga') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
</div>
@endsection
