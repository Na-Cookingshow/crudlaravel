<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */

public function index()
{
    $students = Student::all();
    return view('student.tablestudent', compact('students'));
}

public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'gender' => 'required',
        'age' => 'required|integer',
        'grade' => 'required',
    ]);

    Student::create([
        'name' => $request->name,
        'gender' => $request->gender,
        'age' => $request->age,
        'grade' => $request->grade,
    ]);

    return redirect()->back();
}

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $student = Student::findOrFail($id);

        return view('student.show', compact('student'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, $id)
{
    $student = Student::findOrFail($id);

    $student->update([
        'name' => $request->name,
        'gender' => $request->gender,
        'age' => $request->age,
        'grade' => $request->grade,
    ]);

    return redirect()->back();
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect()->back();
    }
}
