@extends('layouts.app')
@section('title','Tambah Kategori')
@section('content')
<div class="container mt-4">
    <h3>Tambah Kategori</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('category.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Nama Kategori</label>
            <input type="text" class="form-control" id="name" name="name" placeholder="Nama Kategori" required>
        </div>

        <div class="mb-3">
            <label for="amount" class="form-label">Nominal</label>
            <input type="number" class="form-control" id="amount" name="amount" placeholder="Nominal" required>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('category.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
