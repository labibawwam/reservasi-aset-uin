<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ruangan extends Model
{
    protected $fillable = ['asset_id', 'fakultas'];

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }
}
