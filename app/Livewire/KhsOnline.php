<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Auth;

class KhsOnline extends Component
{
    public $enrollments;

    public function mount()
    {
        $this->enrollments = Enrollment::whereHas('student', function ($query) {
            $query->where('user_id', Auth::id());
        })->with(['courseSchedule.course', 'courseSchedule.semester'])->get();
    }

    public function render()
    {
        return view('livewire.khs-online');
    }
}
