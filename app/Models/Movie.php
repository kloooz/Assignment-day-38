<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    use HasFactory;

    // Kolom yang bisa diisi (mass assignable)
    protected $fillable = [
        'title',
        'description',
        'rating',
        'release_year',
        'category_id',
        'thumbnail'
    ];

    // Relasi: Movie belongs to one MovieCategory
    public function category()
    {
        return $this->belongsTo(MovieCategory::class, 'category_id');
    }

     // Atribut tambahan: rating_class ()
    protected $appends = ['rating_class'];

    public function getRatingClassAttribute()
    {
        if ($this->rating >= 8.5) {
            return 'Top Rated';
        } elseif ($this->rating >= 7.0) {
            return 'Popular';
        } else {
            return 'Regular';
        }
    }
}