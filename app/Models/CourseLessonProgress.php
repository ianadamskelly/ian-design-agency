<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseLessonProgress extends Model
{
    protected $table = 'course_lesson_progress';

    protected $fillable = [
        'course_lesson_id',
        'customer_id',
        'is_completed',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'is_completed' => 'boolean',
            'completed_at' => 'datetime',
        ];
    }

    public function lesson()
    {
        return $this->belongsTo(CourseLesson::class, 'course_lesson_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
