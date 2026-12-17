<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksi';
    protected $fillable = ['user_id', 'warga_id', 'jenis_sampah_id', 'berat', 'total_harga', 'tanggal'];

    public function user() { return $this->belongsTo(User::class); }
    public function warga() { return $this->belongsTo(Warga::class); }
    public function jenisSampah() { return $this->belongsTo(JenisSampah::class, 'jenis_sampah_id'); }
}