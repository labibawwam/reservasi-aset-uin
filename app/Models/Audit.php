<?php

// app/Models/Audit.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Audit extends Model
{
    use HasFactory;

    protected $fillable = ['action', 'description', 'user_id'];

    // Jika kamu ingin menambahkan relasi atau logika lain, bisa ditambahkan di sini
}
