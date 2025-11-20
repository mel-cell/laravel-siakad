<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\CourseSchedule;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\Semester;
use Illuminate\Support\Facades\Auth;

class KrsOnline extends Component
{
    public $courseSchedules;
    public $selectedCourses = [];
    public $currentSemester;

    public function mount()
    {
        $this->currentSemester = Semester::where('is_active', true)->first();

        if ($this->currentSemester) {
            $this->courseSchedules = CourseSchedule::where('semester_id', $this->currentSemester->id)
                ->with('course')
                ->get();

            // Load existing enrollments for the student
            $student = Student::where('user_id', Auth::id())->first();
            if ($student) {
                $existingEnrollments = Enrollment::where('student_id', $student->id)
                    ->whereHas('courseSchedule', function ($query) {
                        $query->where('semester_id', $this->currentSemester->id);
                    })
                    ->pluck('course_schedule_id')
                    ->toArray();
                $this->selectedCourses = $existingEnrollments;
            }
        }
    }

    public function toggleCourse($courseId)
    {
        if (in_array($courseId, $this->selectedCourses)) {
            $this->selectedCourses = array_diff($this->selectedCourses, [$courseId]);
        } else {
            $this->selectedCourses[] = $courseId;
        }
    }

    public function saveKrs()
    {
        $student = Student::where('user_id', Auth::id())->first();

        if (!$student) {
            session()->flash('error', 'Data siswa tidak ditemukan.');
            return;
        }

        // Delete existing enrollments for this semester
        Enrollment::where('student_id', $student->id)
            ->whereHas('courseSchedule', function ($query) {
                $query->where('semester_id', $this->currentSemester->id);
            })
            ->delete();

        // Create new enrollments
        foreach ($this->selectedCourses as $courseScheduleId) {
            Enrollment::create([
                'student_id' => $student->id,
                'course_schedule_id' => $courseScheduleId,
                'grade' => null, // Will be filled later
            ]);
        }

        session()->flash('success', 'KRS berhasil disimpan!');
    }

    public function render()
    {
        return view('livewire.krs-online');
    }
}
