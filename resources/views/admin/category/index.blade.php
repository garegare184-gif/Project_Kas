@extends('layouts.app')
@section('title','Daftar Kategori')
@section('content')
<h3>Daftar Kategori</h3>
<a href="{{ route('category.create') }}" class="btn btn-primary mb-3">Tambah Kategori</a>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Nama</th>
            <th>Nominal</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($categories as $cat)
        <tr>
            <td>{{ $cat->name }}</td>
            <td>Rp {{ number_format($cat->amount,0,',','.') }}</td>
            <td>
    <a href="{{ route('category.edit', $cat->id) }}" class="btn btn-warning btn-sm">Edit</a>
    <form action="{{ route('category.destroy',$cat->id) }}" method="POST" style="display:inline-block;">
        @csrf
        @method('DELETE')
        <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
    </form>
</td>

        </tr>
        @endforeach
    </tbody>
</table>
@endsection
