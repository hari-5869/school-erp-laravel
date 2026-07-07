<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::latest()->get();
        return view('teachers.index', compact('teachers'));
    }

    public function create()
    {
        return view('teachers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'teacher_name' => 'required',
            'email' => 'required|email|unique:teachers,email',
            'phone' => 'required',
            'qualification' => 'nullable',
            'status' => 'required'
        ]);

        Teacher::create([
            'teacher_name' => $request->teacher_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'qualification' => $request->qualification,
            'status' => $request->status
        ]);

        return redirect()->route('teachers.index')
            ->with('success', 'Teacher added successfully!');
    }
}