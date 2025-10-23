@extends('layouts.app')
@section('title','Tambah Pembayaran')

@section('content')
<h3>Tambah Pembayaran</h3>

<form action="{{ route('payment.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Warga</label>
        <select name="user_id" class="form-control" required>
            @foreach($wargas as $w)
                <option value="{{ $w->id }}">{{ $w->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Kategori / Periode</label>
        <select name="category_id" class="form-control" required>
            @foreach($categories as $c)
                <option value="{{ $c->id }}">{{ $c->name }} - Rp {{ number_format($c->amount,0,',','.') }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Bulan / Periode</label>
        <input type="month" name="month" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Jumlah Dibayar</label>
        <input type="number" name="amount_paid" class="form-control" required placeholder="Masukkan jumlah bayar">
    </div>

    <div class="mb-3">
        <label>Tanggal Bayar</label>
        <input type="date" name="payment_date" class="form-control">
    </div>

    <div class="mb-3">
        <label>Keterangan</label>
        <textarea name="note" class="form-control"></textarea>
    </div>

    <button class="btn btn-success">Simpan</button>
    <a href="{{ route('payment.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
