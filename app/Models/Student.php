<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'type_student_id',
        'degree_id',
        'section_id',
        'dni',
        'name',
        'last_name',
        'address',
        'email',
        'phone',
    ];

    public function typeStudent()
    {
        return $this->belongsTo(TypeStudent::class);
    }

    public function degree()
    {
        return $this->belongsTo(Degree::class);
    }

    public function section()
    {
        return $this->belongsTo(Section::class);
    }
}
