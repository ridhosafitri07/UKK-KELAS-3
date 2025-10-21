<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Item extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'user_id',
        'nama_item', 
        'deskripsi',
        'lokasi',
        'foto'
    ];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Pengaduan (satu item bisa jadi satu pengaduan)
    public function pengaduan()
    {
        return $this->hasOne(Pengaduan::class, 'id_item');
    }
}