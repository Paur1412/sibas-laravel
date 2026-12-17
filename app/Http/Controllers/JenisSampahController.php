<?php
namespace App\Http\Controllers;
use App\Models\JenisSampah;
use Illuminate\Http\Request;

class JenisSampahController extends Controller
{
    public function index()
    {
        $data = JenisSampah::latest()->get();
        return view('sampah.index', compact('data'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_sampah' => 'required|string|max:255',
            'harga_per_kg' => 'required|numeric|min:1',
        ]);
        JenisSampah::create($request->all());
        return back()->with('success', 'Data jenis sampah berhasil ditambahkan.');
    }

    public function update(Request $request, JenisSampah $jenisSampah)
    {
        $request->validate([
            'nama_sampah' => 'required|string|max:255',
            'harga_per_kg' => 'required|numeric|min:1',
        ]);
        $jenisSampah->update($request->all());
        return back()->with('success', 'Data jenis sampah berhasil diperbarui.');
    }

    public function destroy(JenisSampah $jenisSampah)
    {
        $jenisSampah->delete();
        return back()->with('success', 'Data jenis sampah berhasil dihapus.');
    }
}