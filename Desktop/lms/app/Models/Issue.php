<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Student;
use App\Models\Book;

class Issue extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'book_id',
        'issued_at',
        'due_date',
        'returned_at',
        'status',

        'fine'
    ];

    /**
     * Each issue belongs to a student
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Each issue belongs to a book
     */
    public function book()
    {
        return $this->belongsTo(BooksItem::class);
    }
}
