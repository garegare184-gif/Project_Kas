@extends('layouts.app')
@section('title', 'Histori Pembayaran')

@section('content')
<h3>Histori Pembayaran</h3>

<table class="table table-striped table-bordered">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Warga</th>
            <th>Kategori</th>
            <th>Total Tagihan</th>
            <th>Sudah Dibayar</th>
            <th>Sisa</th>
            <th>Status</th>
            <th>Tanggal Bayar</th>
        </tr>
    </thead>
    <tbody>
        @php $no = 1; @endphp
        @forelse($payments as $p)
        <tr>
            <td>{{ $no++ }}</td>
            <td>{{ $p->user->name ?? '-' }}</td>
            <td>{{ $p->category->name ?? '-' }}</td>
            <td>{{ number_format($p->amount_due,0,',','.') }}</td>
            <td>{{ number_format($p->amount_paid ?? 0,0,',','.') }}</td>
            <td>{{ number_format(($p->amount_due - ($p->amount_paid ?? 0)),0,',','.') }}</td>
            <td>
                @if(($p->amount_paid ?? 0) >= $p->amount_due)
                    <span class="badge bg-success">Lunas</span>
                @else
                    <span class="badge bg-danger">Belum Lunas</span>
                @endif
            </td>
            <td>{{ $p->payment_date ? \Carbon\Carbon::parse($p->payment_date)->format('d-m-Y') : '-' }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="8" class="text-center text-muted">Belum ada histori pembayaran.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
