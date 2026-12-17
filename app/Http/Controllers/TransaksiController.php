<?php
namespace App\Http\Controllers;
use App\Models\Transaksi;
use App\Models\Warga;
use App\Models\JenisSampah;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TransaksiController extends Controller
{
    public function create()
    {
        $warga = Warga::all();
        $sampah = JenisSampah::all();
        return view('transaksi.create', compact('warga', 'sampah'));
    }

    public function store(Request $request)
    {
        // Validasi aturan studi kasus: berat harus > 0 kg
        $request->validate([
            'warga_id' => 'required|exists:warga,id',
            'jenis_sampah_id' => 'required|exists:jenis_sampah,id',
            'berat' => 'required|numeric|gt:0',
        ], [
            'berat.gt' => 'Berat sampah harus lebih dari 0 kilogram!',
        ]);

        $jenis = JenisSampah::findOrFail($request->jenis_sampah_id);
        $totalHarga = $request->berat * $jenis->harga_per_kg;

        $transaksi = Transaksi::create([
            'user_id' => auth()->id(),
            'warga_id' => $request->warga_id,
            'jenis_sampah_id' => $request->jenis_sampah_id,
            'berat' => $request->berat,
            'total_harga' => $totalHarga,
            'tanggal' => Carbon::today(),
        ]);

        return redirect()->route('transaksi.struk', $transaksi->id);
    }

    public function struk($id)
    {
        $transaksi = Transaksi::with(['user', 'warga', 'jenisSampah'])->findOrFail($id);
        return view('transaksi.struk', compact('transaksi'));
    }

    public function laporan(Request $request)
    {
        $tglAwal = $request->tgl_awal ?? Carbon::now()->startOfMonth()->toDateString();
        $tglAkhir = $request->tgl_akhir ?? Carbon::now()->endOfMonth()->toDateString();

        $transaksi = Transaksi::with(['warga', 'jenisSampah', 'user'])
            ->whereBetween('tanggal', [$tglAwal, $tglAkhir])
            ->orderBy('tanggal', 'asc')
            ->get();

        $totalKeseluruhan = $transaksi->sum('total_harga');

        return view('laporan.index', compact('transaksi', 'tglAwal', 'tglAkhir', 'totalKeseluruhan'));
    }
}