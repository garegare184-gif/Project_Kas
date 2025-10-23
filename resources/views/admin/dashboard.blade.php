@extends('layouts.app')
@section('title','Dashboard Admin')
@section('content')
<h3 class="mb-4"><i class="fas fa-tachometer-alt"></i> Dashboard Admin</h3>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary mb-3 shadow">
            <div class="card-body d-flex align-items-center">
                <div class="me-3">
                    <i class="fas fa-users fa-3x"></i>
                </div>
                <div>
                    <h5 class="card-title">Total Warga</h5>
                    <p class="card-text fs-4 fw-bold">{{ $totalWarga }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-success mb-3 shadow">
            <div class="card-body d-flex align-items-center">
                <div class="me-3">
                    <i class="fas fa-receipt fa-3x"></i>
                </div>
                <div>
                    <h5 class="card-title">Total Transaksi</h5>
                    <p class="card-text fs-4 fw-bold">{{ $totalPayment }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-warning mb-3 shadow">
            <div class="card-body d-flex align-items-center">
                <div class="me-3">
                    <i class="fas fa-check-circle fa-3x"></i>
                </div>
                <div>
                    <h5 class="card-title">Sudah Bayar</h5>
                    <p class="card-text fs-4 fw-bold">{{ $paid }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-danger mb-3 shadow">
            <div class="card-body d-flex align-items-center">
                <div class="me-3">
                    <i class="fas fa-times-circle fa-3x"></i>
                </div>
                <div>
                    <h5 class="card-title">Belum Bayar</h5>
                    <p class="card-text fs-4 fw-bold">{{ $unpaid }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- 
<div class="row align-items-center mb-4">
    <div class="col-md-8">
        <h5><i class="fas fa-chart-bar"></i> Grafik Total Iuran per Kategori</h5>
        <canvas id="categoryChart" height="100"></canvas>
    </div>
    <div class="col-md-4 text-center">
        <img src="https://cdn-icons-png.flaticon.com/512/4149/4149643.png" alt="Dashboard" class="img-fluid rounded shadow">
    </div>
</div> -->

<h5 class="mt-4"><i class="fas fa-history"></i> 5 Pembayaran Terbaru</h5>
<table class="table table-bordered table-striped shadow-sm">
    <thead class="table-dark">
        <tr>
            <th>Warga</th>
            <th>Kategori</th>
            <th>Status</th>
            <th>Tanggal</th>
        </tr>
    </thead>
    <tbody>
        @foreach($latestPayments as $pay)
        <tr>
            <td><i class="fas fa-user"></i> {{ $pay->user->name }}</td>
            <td><i class="fas fa-list"></i> {{ $pay->category->name }}</td>
            <td>
                @if($pay->status == 'sudah')
                    <span class="badge bg-success"><i class="fas fa-check"></i> Sudah</span>
                @else
                    <span class="badge bg-danger"><i class="fas fa-times"></i> Belum</span>
                @endif
            </td>z
            <td><i class="fas fa-calendar-alt"></i> {{ $pay->payment_date ?? '-' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
{{-- Font Awesome --}}
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

<script>
const ctx = document.getElementById('categoryChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($categories) !!},
        datasets: [{
            label: 'Total Iuran (Rp)',
            data: {!! json_encode($totals) !!},
            backgroundColor: ['#0d6efd','#198754','#ffc107','#dc3545','#6610f2']
        }]
    },
    options: { 
        responsive: true,
        scales: {
            y: { beginAtZero: true }
        }
    }
});
</script>
@endsection
