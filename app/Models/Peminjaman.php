<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    // Nama tabel jika berbeda dengan nama model
    protected $table = 'peminjamans';

    // Tentukan kolom yang dapat diisi secara massal
    protected $fillable = [
        'user_id',
        'asset_id',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status',
        'catatan',
    ];

    // Relasi dengan model User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi dengan model Asset
    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }
}
