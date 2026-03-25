<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laboratorium extends Model
{
    protected $table = 'laboratorium'; // Sesuaikan dengan nama tabel yang ada di database

    protected $fillable = ['asset_id', 'jenis_lab'];

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }
}
