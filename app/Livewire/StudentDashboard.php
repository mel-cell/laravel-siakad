<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Student;
use App\Models\Enrollment;
use App\Models\CourseSchedule;
use App\Models\Semester;
use Illuminate\Support\Facades\Auth;

class StudentDashboard extends Component
{
    public $student;
    public $enrollments;
    public $currentSemester;
    public $upcomingSchedules;
    public $rataRata;
    public $totalSks;
    public $totalMapel;

    public function mount()
    {
        $this->student = Student::where('user_id', Auth::id())->first();

        if ($this->student) {
            $this->enrollments = Enrollment::where('student_id', $this->student->id)
                ->with(['courseSchedule.course', 'courseSchedule.semester'])
                ->get();

            $this->currentSemester = Semester::where('is_active', true)->first();

            $this->upcomingSchedules = CourseSchedule::where('semester_id', $this->currentSemester?->id)
                ->with(['course', 'semester'])
                ->where('day', '>=', now()->format('l'))
                ->orderBy('day')
                ->orderBy('start_time')
                ->limit(5)
                ->get();

            // Calculate stats
            $this->totalSks = $this->enrollments->sum(function ($enrollment) {
                return $enrollment->courseSchedule->course->sks ?? 0;
            });
            $this->totalMapel = $this->enrollments->count();
            $this->rataRata = $this->enrollments->avg(function ($enrollment) {
                return $enrollment->grade ?? 0; // Assuming grade is stored in enrollment
            }) ?? 0;
        }
    }

    public function render()
    {
        return view('livewire.student-dashboard');
    }
}
