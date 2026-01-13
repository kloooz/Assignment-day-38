<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MovieCategory extends Model
{
    use HasFactory;

    // Tambahkan baris ini untuk menentukan nama tabel secara eksplisit
    protected $table = 'movie_category';

    // Kolom yang bisa diisi (mass assignable)
    protected $fillable = [
        'name',
        'description'
    ];

    // Relasi: MovieCategory has many Movies
    public function movies()
    {
        return $this->hasMany(Movie::class, 'category_id');
    }
}