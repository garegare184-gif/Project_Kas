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
            <th>Total Tagihan</th>
            <th>Sudah Dibayar</th>
            <th>Sisa</th>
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
            <td>Rp {{ number_format($p->amount_due,0,',','.') }}</td>
            <td>Rp {{ number_format($p->amount_paid,0,',','.') }}</td>
            <td>Rp {{ number_format($p->remaining(),0,',','.') }}</td>
            <td>
                @if($p->status=='lunas')
                    <span class="badge bg-success">Lunas</span>
                @elseif($p->status=='partial')
                    <span class="badge bg-warning">Belum Lunas</span>
                @else
                    <span class="badge bg-danger">Belum Bayar</span>
                @endif
            </td>
            <td>{{ $p->payment_date ? \Carbon\Carbon::parse($p->payment_date)->format('d-m-Y') : '-' }}</td>
            <td>{{ $p->note ?? '-' }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="9" class="text-center text-muted">Belum ada histori pembayaran.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
