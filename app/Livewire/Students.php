<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Student;
use App\Models\Course;

class Students extends Component
{
    public $name, $email, $course_id, $courses, $students;

    public function mount()
    {
        $this->courses = Course::all();
        $this->loadStudents();
    }

    protected function loadStudents()
    {
        $this->students = Student::with('course')->get();
    }

    public function render()
    {
        return view('livewire.students');
    }

    public function addStudent(){
        $this->validate([
            'name'=>'required',
            'email'=>'required|email|unique:students,email',
            'course_id'=>'required|exists:courses,id'
        ]);

        Student::create([
            'name'=>$this->name,
            'email'=>$this->email,
            'course_id'=>$this->course_id
        ]);

        $this->reset(['name','email','course_id']);
    }

    public function deleteStudent($id){
        Student::findOrFail($id)->delete();
        $this->loadStudents();
    }
}
