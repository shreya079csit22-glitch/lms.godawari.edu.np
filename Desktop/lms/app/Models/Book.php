<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    // This allows mass assignment for these columns
   protected $fillable = [
    'title',
    'author',
    'isbn',
    'category_id',
    'publisher',
    'publication_year',
    'total_copies',
    'available_copies',
    'accnofrom',
    'accnoto',

    'edition',
];


     public function getAvailableCopiesAttribute()
    {
        return $this->total_copies; // for now
    }
      public function items()
    {
        return $this->hasMany(BooksItem::class);
    }
}

