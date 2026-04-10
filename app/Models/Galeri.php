<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    use HasFactory;
    
    protected $table = 'galeri';

    protected $fillable = [
        'judul',
        'kategori',
        'foto',
        'deskripsi',
        'tanggal',
    ];

    protected $casts = [
        'tanggal' => 'date'
    ];

    // Accessor untuk URL foto
    public function getPhotoUrlAttribute()
    {
        return $this->foto 
            ? asset('storage/galeri/' . $this->foto) 
            : asset('images/default-galeri.png');
    }
}