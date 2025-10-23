@extends('layouts.app')
@section('title','Histori Pembayaran')
@section('content')

<h3>Histori Pembayaran - {{ $user->name }}</h3>
<a href="{{ route('payment.index') }}" class="btn btn-secondary mb-3">← Kembali</a>

<table class="table table-striped table-bordered">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Bulan</th>
            <th>Kategori</th>
            <th>Status</th>
            <th>Tanggal Bayar</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        @php $no = 1; @endphp
        @forelse($payments as $p)
        <tr>
            <td>{{ $no++ }}</td>
            <td>{{ \Carbon\Carbon::parse($p->month)->translatedFormat('F Y') }}</td>
            <td>{{ $p->category->name ?? '-' }}</td>
            <td>
                @if($p->status == 'sudah')
                    <span class="badge bg-success">Sudah Bayar</span>
                @else
                    <span class="badge bg-danger">Belum Bayar</span>
                @endif
            </td>
            <td>{{ $p->payment_date ? \Carbon\Carbon::parse($p->payment_date)->format('d-m-Y') : '-' }}</td>
            <td>{{ $p->note ?? '-' }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="text-center text-muted">Belum ada histori pembayaran.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
