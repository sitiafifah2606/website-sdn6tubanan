<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Guru extends Model
{
    use HasFactory;

    protected $table = 'guru';

    protected $fillable = [
        'nip',
        'nama',
        'jabatan',
        'mata_pelajaran',
        'pendidikan',
        'foto',
    ];

    // Accessor untuk menampilkan URL foto
    public function getPhotoUrlAttribute()
    {
        if ($this->foto) {
             return asset('storage/guru/' . $this->foto);

        }

        return asset('images/default-avatar.png'); 
        // simpan gambar default di public/images/default-avatar.png
    }
}