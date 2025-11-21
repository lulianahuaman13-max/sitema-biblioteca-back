<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'matter_id',
        'author_id',
        'editorial_id',
        'name',
        'quantity',
        'year_publication',
        'page_number',
        'description',
        'image',
    ];

    public function matter()
    {
        return $this->belongsTo(Matter::class);
    }

    public function author()
    {
        return $this->belongsTo(Author::class);
    }

    public function editorial()
    {
        return $this->belongsTo(Editorial::class);
    }
}
