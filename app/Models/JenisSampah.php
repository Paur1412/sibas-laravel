<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class JenisSampah extends Model
{
    protected $table = 'jenis_sampah';
    protected $fillable = ['nama_sampah', 'harga_per_kg'];
}