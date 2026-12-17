@extends('layouts.app')
@section('title', 'Transaksi Setoran')
@section('content')
<div class="card border-0 shadow-sm p-4" style="max-width: 700px;">
    <h5 class="fw-bold mb-4"><i class="bi bi-arrow-left-right text-success me-2"></i> Transaksi Setoran Sampah</h5>
    <form action="{{ route('transaksi.store') }}" method="POST">
        @csrf
        <div class="mb-3 row">
            <label class="col-sm-4 col-form-label fw-bold">Nama Warga</label>
            <div class="col-sm-8">
                <select name="warga_id" class="form-select" required>
                    <option value="">Pilih warga...</option>
                    @foreach($warga as $w)
                        <option value="{{ $w->id }}">{{ $w->nama }} - {{ $w->alamat }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="mb-3 row">
            <label class="col-sm-4 col-form-label fw-bold">Jenis Sampah</label>
            <div class="col-sm-8">
                <select name="jenis_sampah_id" id="jenis_sampah" class="form-select" required>
                    <option value="" data-harga="0">Pilih jenis sampah...</option>
                    @foreach($sampah as $s)
                        <option value="{{ $s->id }}" data-harga="{{ $s->harga_per_kg }}">
                            {{ $s->nama_sampah }} (Rp {{ number_format($s->harga_per_kg, 0, ',', '.') }}/kg)
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="mb-4 row">
            <label class="col-sm-4 col-form-label fw-bold">Berat (kg)</label>
            <div class="col-sm-8">
                <input type="number" step="0.01" name="berat" id="berat" class="form-control" placeholder="Masukkan berat sampah" required>
            </div>
        </div>
        <div class="alert alert-success d-flex justify-content-between align-items-center">
            <span class="fs-5 fw-bold">Total Setoran</span>
            <span class="fs-3 fw-bold" id="total_display">Rp0</span>
        </div>
        <button type="submit" class="btn btn-success btn-lg w-100 fw-bold"><i class="bi bi-save me-2"></i> SIMPAN TRANSAKSI</button>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const selectSampah = document.getElementById('jenis_sampah');
    const inputBerat = document.getElementById('berat');
    const totalDisplay = document.getElementById('total_display');

    function hitungTotal() {
        const harga = parseFloat(selectSampah.options[selectSampah.selectedIndex].dataset.harga) || 0;
        const berat = parseFloat(inputBerat.value) || 0;
        const total = harga * berat;
        totalDisplay.textContent = 'Rp' + total.toLocaleString('id-ID');
    }

    selectSampah.addEventListener('change', hitungTotal);
    inputBerat.addEventListener('input', hitungTotal);
</script>
@endpush