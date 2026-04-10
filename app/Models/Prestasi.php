<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prestasi extends Model
{
    use HasFactory;
    
    protected $table = 'prestasi';

    protected $fillable = [
        'title',
        'category',
        'level',
        'winner',
        'achievement_date',
        'photo',
        'description',
    ];

    protected $casts = [
        'achievement_date' => 'date' // FIXED: underscore bukan dash
    ];
    
    public function getPhotoUrlAttribute()
    {
        return $this->photo 
            ? asset('storage/prestasi/' . $this->photo) 
            : asset('images/default-prestasi.png');
    }
}