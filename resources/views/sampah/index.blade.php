@extends('layouts.app')
@section('title', 'Jenis Sampah')
@section('content')
<div class="card border-0 shadow-sm p-4">
    <div class="d-flex justify-content-between mb-3">
        <h5 class="fw-bold">Data Jenis Sampah</h5>
        @if(auth()->user()->role === 'admin')
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambah">+ Tambah Sampah</button>
        @endif
    </div>
    <table class="table table-bordered table-hover">
        <thead class="table-light">
            <tr><th>No</th><th>Nama Sampah</th><th>Harga per Kg</th>@if(auth()->user()->role === 'admin')<th>Aksi</th>@endif</tr>
        </thead>
        <tbody>
            @foreach($data as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->nama_sampah }}</td>
                <td>Rp {{ number_format($item->harga_per_kg, 0, ',', '.') }}</td>
                @if(auth()->user()->role === 'admin')
                <td>
                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $item->id }}">Edit</button>
                    <form action="{{ route('sampah.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
                @endif
            </tr>
            <!-- Modal Edit -->
            <div class="modal fade" id="modalEdit{{ $item->id }}"><div class="modal-dialog"><form class="modal-content" action="{{ route('sampah.update', $item->id) }}" method="POST">
                @csrf @method('PUT')
                <div class="modal-header"><h5 class="modal-title">Edit Jenis Sampah</h5></div>
                <div class="modal-body">
                    <div class="mb-3"><label>Nama Sampah</label><input type="text" name="nama_sampah" class="form-control" value="{{ $item->nama_sampah }}" required></div>
                    <div class="mb-3"><label>Harga per Kg (Rp)</label><input type="number" name="harga_per_kg" class="form-control" value="{{ $item->harga_per_kg }}" required></div>
                </div>
                <div class="modal-footer"><button class="btn btn-success">Simpan Perubahan</button></div>
            </form></div></div>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah"><div class="modal-dialog"><form class="modal-content" action="{{ route('sampah.store') }}" method="POST">
    @csrf
    <div class="modal-header"><h5 class="modal-title">Tambah Jenis Sampah</h5></div>
    <div class="modal-body">
        <div class="mb-3"><label>Nama Sampah</label><input type="text" name="nama_sampah" class="form-control" required></div>
        <div class="mb-3"><label>Harga per Kg (Rp)</label><input type="number" name="harga_per_kg" class="form-control" required></div>
    </div>
    <div class="modal-footer"><button class="btn btn-success">Simpan</button></div>
</form></div></div>
@endsection