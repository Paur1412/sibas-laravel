<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Warga;
use App\Models\JenisSampah;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin & Petugas
        User::create([
            'name' => 'Admin SIBAS',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Petugas Bank Sampah',
            'username' => 'petugas',
            'password' => Hash::make('petugas123'),
            'role' => 'petugas',
        ]);

        // 2. 10 Data Contoh Jenis Sampah
        $sampah = [
            ['nama_sampah' => 'Plastik PET Bening', 'harga_per_kg' => 3000],
            ['nama_sampah' => 'Botol Plastik Warna', 'harga_per_kg' => 2500],
            ['nama_sampah' => 'Kardus Bekas', 'harga_per_kg' => 2000],
            ['nama_sampah' => 'Kertas HVS / Buku', 'harga_per_kg' => 2200],
            ['nama_sampah' => 'Koran Bekas', 'harga_per_kg' => 1800],
            ['nama_sampah' => 'Kaleng Aluminium', 'harga_per_kg' => 10000],
            ['nama_sampah' => 'Besi Tua', 'harga_per_kg' => 4500],
            ['nama_sampah' => 'Botol Kaca / Beling', 'harga_per_kg' => 1000],
            ['nama_sampah' => 'Tembaga', 'harga_per_kg' => 60000],
            ['nama_sampah' => 'Minyak Jelantah', 'harga_per_kg' => 5000],
        ];
        foreach ($sampah as $s) {
            JenisSampah::create($s);
        }

        // 3. 10 Data Contoh Warga
        $warga = [
            ['nama' => 'Budi Santoso', 'alamat' => 'RT 01 RW 01', 'no_hp' => '081234567801'],
            ['nama' => 'Siti Aminah', 'alamat' => 'RT 02 RW 01', 'no_hp' => '081234567802'],
            ['nama' => 'Andi Wijaya', 'alamat' => 'RT 03 RW 01', 'no_hp' => '081234567803'],
            ['nama' => 'Dewi Lestari', 'alamat' => 'RT 01 RW 02', 'no_hp' => '081234567804'],
            ['nama' => 'Rudi Hartono', 'alamat' => 'RT 02 RW 02', 'no_hp' => '081234567805'],
            ['nama' => 'Rina Marlina', 'alamat' => 'RT 03 RW 02', 'no_hp' => '081234567806'],
            ['nama' => 'Agus Setiawan', 'alamat' => 'RT 01 RW 03', 'no_hp' => '081234567807'],
            ['nama' => 'Nurul Hidayah', 'alamat' => 'RT 02 RW 03', 'no_hp' => '081234567808'],
            ['nama' => 'Eko Prasetyo', 'alamat' => 'RT 03 RW 03', 'no_hp' => '081234567809'],
            ['nama' => 'Sri Wahyuni', 'alamat' => 'RT 04 RW 03', 'no_hp' => '081234567810'],
        ];
        foreach ($warga as $w) {
            Warga::create($w);
        }
    }
}