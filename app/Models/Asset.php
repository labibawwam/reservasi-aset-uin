<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
     protected $table = 'assets';
    protected $fillable = ['kode', 'nama', 'jenis', 'deskripsi', 'gambar'];

    public function fasilitas()
    {
        return $this->hasOne(Fasilitas::class);
    }

    public function ruangan()
    {
        return $this->hasOne(Ruangan::class);
    }

    public function laboratorium()
    {
        return $this->hasOne(Laboratorium::class,  'asset_id');
    }

    public function peminjamans()
{
    return $this->hasMany(Peminjaman::class);
}

}
