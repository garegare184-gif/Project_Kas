@extends('layouts.app')
@section('title','Daftar Warga')
@section('content')
<h3>Daftar Warga</h3>
<a href="{{ route('warga.create') }}" class="btn btn-primary mb-3"><i class="fas fa-plus"></i> Tambah Warga</a>

<table class="table table-bordered table-striped shadow-sm">
    <thead class="table-dark">
        <tr>
            <th>Nama</th>
            <th>Username</th>
            <th>Email</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($wargas as $w)
        <tr>
            <td>{{ $w->name }}</td>
            <td>{{ $w->username }}</td>
            <td>{{ $w->email }}</td>
            <td>{{ $w->alamat }}</td>
            <td>
                <a href="{{ route('warga.show',$w->id) }}" class="btn btn-info btn-sm"><i class="fas fa-eye"></i></a>
                <a href="{{ route('warga.edit',$w->id) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                <form action="{{ route('warga.destroy',$w->id) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus warga ini?')">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
@endsection
