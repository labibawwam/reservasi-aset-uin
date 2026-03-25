<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Fakultas extends Model
{
    use HasFactory;

    protected $fillable = ['nama_fakultas'];

    public function ruangan()
    {
        return $this->hasMany(Ruangan::class);
    }
}
