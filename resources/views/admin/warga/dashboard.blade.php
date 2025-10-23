@extends('layouts.app')
@section('title','Dashboard Warga')
@section('content')
<h3>Dashboard Warga</h3>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Kategori</th>
            <th>Status</th>
            <th>Tanggal</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        @foreach($payments as $p)
        <tr>
            <td>{{ $p->category->name }}</td>
            <td>{{ $p->status }}</td>
            <td>{{ $p->payment_date ?? '-' }}</td>
            <td>{{ $p->note }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
