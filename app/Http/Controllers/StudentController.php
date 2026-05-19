<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{

    public function store(Request $request)
    {
        $student = new Student();

        $student->name = $request->name;
        $student->email = $request->email;
        $student->course = $request->course;

        $student->save();

        return "Student Saved Successfully";
    }
    public function index()
    {
        $students = Student::all();

        return view('students', compact('students'));
    }


    public function edit($id)
    {
        $student = Student::find($id);

        return view('editstudent', compact('student'));
    }


    public function update(Request $request, $id)
    {
        $student = Student::find($id);

        $student->name = $request->name;
        $student->email = $request->email;
        $student->course = $request->course;

        $student->save();

        return redirect('/students');
    }
    public function delete($id)
    {
        $student = Student::find($id);

        $student->delete();

        return redirect('/students');
    }
}