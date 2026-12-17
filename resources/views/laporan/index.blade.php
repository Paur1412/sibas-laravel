@extends('layouts.app')
@section('title', 'Laporan Transaksi')
@section('content')
<div class="card border-0 shadow-sm p-4 mb-4 no-print">
    <h5 class="fw-bold mb-3"><i class="bi bi-bar-chart text-success me-2"></i> Filter Laporan</h5>
    <form action="{{ route('laporan.index') }}" method="GET" class="row g-3">
        <div class="col-md-5">
            <label class="form-label fw-bold">Tanggal Awal</label>
            <input type="date" name="tgl_awal" class="form-control" value="{{ $tglAwal }}">
        </div>
        <div class="col-md-5">
            <label class="form-label fw-bold">Tanggal Akhir</label>
            <input type="date" name="tgl_akhir" class="form-control" value="{{ $tglAkhir }}">
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button type="submit" class="btn btn-success w-100 fw-bold"><i class="bi bi-search"></i> Tampilkan</button>
        </div>
    </form>
</div>

<div class="card border-0 shadow-sm p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Hasil Laporan ({{ \Carbon\Carbon::parse($tglAwal)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($tglAkhir)->format('d/m/Y') }})</h5>
        <button onclick="window.print()" class="btn btn-outline-dark btn-sm no-print"><i class="bi bi-printer me-1"></i> Cetak</button>
    </div>
    <table class="table table-bordered">
        <thead class="table-light">
            <tr><th>No</th><th>Tanggal</th><th>Nama Warga</th><th>Jenis Sampah</th><th>Berat (kg)</th><th class="text-end">Total (Rp)</th></tr>
        </thead>
        <tbody>
            @forelse($transaksi as $t)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ \Carbon\Carbon::parse($t->tanggal)->format('d/m/Y') }}</td>
                <td>{{ $t->warga->nama }}</td>
                <td>{{ $t->jenisSampah->nama_sampah }}</td>
                <td>{{ $t->berat }}</td>
                <td class="text-end">{{ number_format($t->total_harga, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center text-muted">Tidak ada transaksi pada rentang tanggal ini.</td></tr>
            @endforelse
        </tbody>
        <tfoot class="table-success">
            <tr>
                <th colspan="5" class="text-center">Total Keseluruhan</th>
                <th class="text-end">{{ number_format($totalKeseluruhan, 0, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>
</div>
@endsection