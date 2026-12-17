<?php
namespace App\Http\Controllers;
use App\Models\JenisSampah;
use App\Models\Warga;
use App\Models\Transaksi;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSampah = JenisSampah::count();
        $totalWarga = Warga::count();
        $totalTransaksi = Transaksi::count();
        return view('dashboard', compact('totalSampah', 'totalWarga', 'totalTransaksi'));
    }
}