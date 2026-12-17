@extends('layouts.app')
@section('title', 'Data Warga')
@section('content')
<div class="card border-0 shadow-sm p-4">
    <div class="d-flex justify-content-between mb-3">
        <h5 class="fw-bold">Data Warga</h5>
        @if(auth()->user()->role === 'admin')
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambah">+ Tambah Warga</button>
        @endif
    </div>
    <table class="table table-bordered table-hover">
        <thead class="table-light">
            <tr><th>No</th><th>Nama</th><th>Alamat</th><th>No HP</th>@if(auth()->user()->role === 'admin')<th>Aksi</th>@endif</tr>
        </thead>
        <tbody>
            @foreach($data as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->alamat }}</td>
                <td>{{ $item->no_hp }}</td>
                @if(auth()->user()->role === 'admin')
                <td>
                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $item->id }}">Edit</button>
                    <form action="{{ route('warga.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
                @endif
            </tr>
            <!-- Modal Edit -->
            <div class="modal fade" id="modalEdit{{ $item->id }}"><div class="modal-dialog"><form class="modal-content" action="{{ route('warga.update', $item->id) }}" method="POST">
                @csrf @method('PUT')
                <div class="modal-header"><h5 class="modal-title">Edit Warga</h5></div>
                <div class="modal-body">
                    <div class="mb-3"><label>Nama</label><input type="text" name="nama" class="form-control" value="{{ $item->nama }}" required></div>
                    <div class="mb-3"><label>Alamat</label><input type="text" name="alamat" class="form-control" value="{{ $item->alamat }}" required></div>
                    <div class="mb-3"><label>No HP</label><input type="text" name="no_hp" class="form-control" value="{{ $item->no_hp }}" required></div>
                </div>
                <div class="modal-footer"><button class="btn btn-success">Simpan Perubahan</button></div>
            </form></div></div>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah"><div class="modal-dialog"><form class="modal-content" action="{{ route('warga.store') }}" method="POST">
    @csrf
    <div class="modal-header"><h5 class="modal-title">Tambah Warga</h5></div>
    <div class="modal-body">
        <div class="mb-3"><label>Nama</label><input type="text" name="nama" class="form-control" required></div>
        <div class="mb-3"><label>Alamat</label><input type="text" name="alamat" class="form-control" required></div>
        <div class="mb-3"><label>No HP</label><input type="text" name="no_hp" class="form-control" required></div>
    </div>
    <div class="modal-footer"><button class="btn btn-success">Simpan</button></div>
</form></div></div>
@endsection