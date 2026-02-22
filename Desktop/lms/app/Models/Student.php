<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Issue;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'roll_no',
        'email',
        'password',
        'faculty',
    ];

    /**
     * A student can have many issued books
     */
    public function issues()
    {
        return $this->hasMany(Issue::class);
    }
}
