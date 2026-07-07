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
    $students = Student::latest()->get();

    return view('students.index', compact('students'));
}
public function create()
{
    return view('students.create');
}

    /**
     * Store a newly created resource in storage.
     */
    

public function store(Request $request)
{
    Student::create([
        'gr_no' => $request->gr_no,
        'admission_no' => $request->admission_no,
        'first_name' => $request->first_name,
        'last_name' => $request->last_name,
        'dob' => $request->dob,
        'gender' => $request->gender,
        'father_name' => $request->father_name,
        'mother_name' => $request->mother_name,
        'mobile' => $request->mobile,
        'email' => $request->email,
        'address' => $request->address,
        'admission_class' => $request->admission_class,
        'current_class' => $request->current_class,
    ]);

    return redirect()->route('students.index')
        ->with('success', 'Student added successfully!');
}
    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
{
    return view('students.edit', compact('student'));
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
{
    $student->update([
        'gr_no' => $request->gr_no,
        'admission_no' => $request->admission_no,
        'first_name' => $request->first_name,
        'current_class' => $request->current_class,
    ]);

    return redirect()->route('students.index')
                     ->with('success', 'Student updated successfully!');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
{
    $student->delete();

    return redirect()->route('students.index')
                     ->with('success', 'Student deleted successfully!');
}
}
