@extends('layouts.app')
@section('title','Edit Pembayaran')

@section('content')
<h3>Edit Pembayaran</h3>

<form action="{{ route('payment.update', $payment->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Warga</label>
        <select name="user_id" class="form-control" disabled>
            <option value="{{ $payment->user->id }}" selected>{{ $payment->user->name }}</option>
        </select>
        <small class="text-muted">Warga tidak bisa diganti saat edit</small>
    </div>

    <div class="mb-3">
        <label>Kategori / Periode</label>
        <select name="category_id" class="form-control" disabled>
            <option value="{{ $payment->category->id }}" selected>{{ $payment->category->name }} - Rp {{ number_format($payment->category->amount,0,',','.') }}</option>
        </select>
        <small class="text-muted">Kategori tidak bisa diganti saat edit</small>
    </div>

    <div class="mb-3">
        <label>Bulan / Periode</label>
        <input type="month" name="month" value="{{ $payment->month }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Jumlah Dibayar</label>
        <input type="number" name="amount_paid" value="{{ $payment->amount_paid }}" class="form-control" required>
        <small class="text-muted">Sisa tagihan otomatis dihitung berdasarkan total tagihan</small>
    </div>

    <div class="mb-3">
        <label>Tanggal Bayar</label>
        <input type="date" name="payment_date" value="{{ $payment->payment_date }}" class="form-control">
    </div>

    <div class="mb-3">
        <label>Keterangan</label>
        <textarea name="note" class="form-control">{{ $payment->note }}</textarea>
    </div>

    <button class="btn btn-success">Update</button>
    <a href="{{ route('payment.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
