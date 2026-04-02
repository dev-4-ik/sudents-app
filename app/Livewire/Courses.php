<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Course;
use App\Models\Student;

class Courses extends Component
{
    public function render()
    {
        return view('livewire.courses');
    }

    public $name;

    public function addCourse(){
        $this->validate(['name'=>'required']);

        Course::create(['name'=>$this->name]);

        $this->reset('name');
    }

    public function deleteCourse($id){
        Course::findOrFail($id)->delete();
    }

    public function showall(){
        $this->courses = Course::all();
    }

}
