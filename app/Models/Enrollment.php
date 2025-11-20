<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Enrollment extends Model
{
    protected $fillable = [
        'student_id',
        'course_schedule_id',
        'score',
    ];

    // Relasi ke Student
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    // Relasi ke Jadwal (CourseSchedule)
    public function courseSchedule(): BelongsTo
    {
        // Perhatikan nama tabel di migration kamu 'course_schedules'
        return $this->belongsTo(CourseSchedule::class);
    }
}