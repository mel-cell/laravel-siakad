<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourseSchedule extends Model
{
    protected $fillable = [
        'course_id',
        'semester_id',
        'day',
        'time_start',
        'time_end',
        'room',
    ];

    public function course(): BelongsTo{
        return  $this->belongsTo(Course::class);
    }

    public function semester(): BelongsTo{
        return $this->belongsTo(Semester::class);
    }
}