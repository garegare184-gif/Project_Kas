@extends('member.template')
@section('content')
{{-- Ringkasan Pembayaran --}}
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>Bulan</th>
                                <th>Kategori</th>
                                <th>Status</th>
                                <th>Tanggal Bayar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                use Carbon\Carbon;

                                $user = Auth::user();
                                // Buat array bulan Januari - Desember
                                $months = [
                                    '01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April',
                                    '05'=>'Mei','06'=>'Juni','07'=>'Juli','08'=>'Agustus',
                                    '09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'
                                ];

                                // Ambil semua pembayaran user
                                $payments = $user->payments->keyBy(function($item){
                                    return Carbon::parse($item->month)->format('m');
                                });
                            @endphp

                            @foreach($months as $num => $name)
                                @php
                                    $p = $payments[$num] ?? null;
                                @endphp
                                <tr>
                                    <td>{{ $name }}</td>
                                    <td>{{ $p ? $p->category->name ?? '-' : '-' }}</td>
                                    <td>
                                        @if($p)
                                            @if($p->status == 'sudah')
                                                <span class="badge bg-success">Sudah Bayar</span>
                                            @else
                                                <span class="badge bg-danger">Belum Bayar</span>
                                            @endif
                                        @else
                                            <span class="badge bg-secondary">Belum Bayar</span>
                                        @endif
                                    </td>
                                    <td>{{ $p && $p->payment_date ? Carbon::parse($p->payment_date)->format('d-m-Y') : '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <a href="{{ route('warga.history') }}" class="btn btn-info mt-2">Lihat Detail Histori</a>
                </div>
            </div>
        </div>
    </div>
@endsection