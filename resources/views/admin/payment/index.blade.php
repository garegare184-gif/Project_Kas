@extends('layouts.app')
@section('title','Pembayaran')

@section('content')
<h3>Daftar Pembayaran</h3>
<a href="{{ route('payment.create') }}" class="btn btn-primary mb-2">Tambah Pembayaran</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Warga</th>
            <th>Kategori</th>
            <th>Total Tagihan</th>
            <th>Sudah Dibayar</th>
            <th>Sisa</th>
            <th>Status</th>
            <th>Tanggal Bayar</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($payments as $p)
        <tr>
            <td>{{ $p->user->name }}</td>
            <td>{{ $p->category->name }}</td>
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
            <td>{{ $p->payment_date ?? '-' }}</td>
            <td>
                <a href="{{ route('payment.edit',$p->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('payment.destroy',$p->id) }}" method="POST" style="display:inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus pembayaran ini?')">Hapus</button>
                </form>
                <a href="{{ route('warga.payment.history', $p->user->id) }}" class="btn btn-sm btn-info">Histori</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
