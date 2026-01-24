<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
     // list students
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    // show create form
    public function create()
    {
        return view('students.create');
    }

    // store student
    public function store(Request $request)
    {
        Student::create($request->only(['name', 'email', 'course']));
        return redirect()->route('students.index')->with('success', 'Student created successfully.');
    }

    // show edit form
    public function edit($id)
    {
         $student = Student::findOrFail($id);
       return view('students.edit', compact('student'));
    }

    // update student
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        $student->update($request->only(['name', 'email', 'course']));
        return redirect()->route('students.index') ->with('success','Student updated successfully');
    }

    // delete student
    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete($id);
        return redirect()->route('students.index');
    }
}
