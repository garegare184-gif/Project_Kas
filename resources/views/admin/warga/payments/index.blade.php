@extends('layouts.app')
@section('title','Detail Pembayaran')
@section('content')
<h3>Detail Pembayaran Saya</h3>

<table class="table table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Kategori</th>
            <th>Status</th>
            <th>Tanggal Bayar</th>
            <th>Bulan</th>
            <th>Jumlah</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        @forelse($payments as $i => $p)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $p->category->name ?? '-' }}</td>
                <td>
                    @if($p->status === 'paid')
                        <span class="badge bg-success">Sudah Bayar</span>
                    @else
                        <span class="badge bg-warning text-dark">Belum Bayar</span>
                    @endif
                </td>
                <td>{{ $p->payment_date ?? '-' }}</td>
                <td>{{ \Carbon\Carbon::createFromFormat('Y-m', $p->month)->translatedFormat('F Y') }}</td>
                <td>Rp {{ number_format($p->amount,0,',','.') }}</td>
                <td>{{ $p->note }}</td>
            </tr>
        @empty
            <tr><td colspan="7">Belum ada pembayaran.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
