<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CourseUnit extends Model
{
    use SoftDeletes;
    protected $guarded = [];
    // protected $fillable = [
    //     'teacher_course_id'
    // ];
    protected $casts = [
        'open' => 'boolean',
    ];

    public function teacherCourse()
    {
        return $this->belongsTo(DocenteCursos::class);
    }

    public function topics()
    {
        return $this->hasMany(Topic::class)->with('tasks','quizzes');
    }

    public function temas()
    {
        return $this->hasMany(Topic::class);
    }
}
