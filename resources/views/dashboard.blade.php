@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="mb-4">
    <h3 class="fw-bold">Selamat Datang, {{ auth()->user()->name }}!</h3>
    <p class="text-muted">Kelola data bank sampah dengan mudah.</p>
</div>
<div class="row g-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center p-4">
            <i class="bi bi-recycle text-success fs-1"></i>
            <div class="text-muted mt-2">Jenis Sampah</div>
            <h2 class="fw-bold">{{ $totalSampah }}</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center p-4">
            <i class="bi bi-people text-primary fs-1"></i>
            <div class="text-muted mt-2">Data Warga</div>
            <h2 class="fw-bold">{{ $totalWarga }}</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center p-4">
            <i class="bi bi-arrow-left-right text-warning fs-1"></i>
            <div class="text-muted mt-2">Transaksi</div>
            <h2 class="fw-bold">{{ $totalTransaksi }}</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center p-4">
            <i class="bi bi-bar-chart text-info fs-1"></i>
            <div class="text-muted mt-2">Laporan</div>
            <h4 class="fw-bold mt-2">Tersedia</h4>
        </div>
    </div>
</div>
@endsection