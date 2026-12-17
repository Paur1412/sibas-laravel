@extends('layouts.app')
@section('title', 'Bukti Transaksi')
@section('content')
<div class="card border-0 shadow-sm p-4 mx-auto" style="max-width: 450px;">
    <div class="text-center border-bottom pb-3 mb-3">
        <h4 class="fw-bold text-success mb-0">SIBAS</h4>
        <small>Bukti Setoran Bank Sampah</small>
    </div>
    <table class="table table-borderless table-sm">
        <tr><td>ID Transaksi</td><td class="text-end fw-bold">#{{ $transaksi->id }}</td></tr>
        <tr><td>Tanggal</td><td class="text-end">{{ \Carbon\Carbon::parse($transaksi->tanggal)->format('d/m/Y') }}</td></tr>
        <tr><td>Petugas</td><td class="text-end">{{ $transaksi->user->name }}</td></tr>
        <tr><td>Nama Warga</td><td class="text-end">{{ $transaksi->warga->nama }}</td></tr>
        <tr><td>Jenis Sampah</td><td class="text-end">{{ $transaksi->jenisSampah->nama_sampah }}</td></tr>
        <tr><td>Berat</td><td class="text-end">{{ $transaksi->berat }} kg</td></tr>
        <tr><td>Harga / kg</td><td class="text-end">Rp {{ number_format($transaksi->jenisSampah->harga_per_kg, 0, ',', '.') }}</td></tr>
        <tr class="border-top"><td class="fw-bold fs-5">Total Setoran</td><td class="text-end fw-bold fs-5 text-success">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td></tr>
    </table>
    <div class="d-flex gap-2 mt-3 no-print">
        <button onclick="window.print()" class="btn btn-success w-50"><i class="bi bi-printer me-1"></i> Cetak</button>
        <a href="{{ route('transaksi.create') }}" class="btn btn-secondary w-50">Transaksi Baru</a>
    </div>
</div>
@endsection