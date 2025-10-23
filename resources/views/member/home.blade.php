@extends('member.template')
@section('content')
{{-- Konten Utama --}}
<div class="container mt-4">
    <div class="row mb-3">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h4>Selamat datang, {{ Auth::user()->name }}!</h4>
                    <p>Berikut ringkasan pembayaran Anda tahun ini:</p>
                </div>
            </div>
        </div>
    </div>
</div>   
@endsection