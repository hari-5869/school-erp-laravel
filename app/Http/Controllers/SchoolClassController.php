<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use Illuminate\Http\Request;

class SchoolClassController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $classes = SchoolClass::all();

    return view('classes.index', compact('classes'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
{
    return view('classes.create');
}


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    SchoolClass::create([
        'class_name'    => $request->class_name,
        'section'       => $request->section,
        'academic_year' => $request->academic_year,
        'status'        => $request->status,
    ]);

    return redirect()->route('classes.index')
        ->with('success', 'Class added successfully.');
}



    /**
     * Display the specified resource.
     */
    public function show(SchoolClass $schoolClass)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SchoolClass $schoolClass)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SchoolClass $schoolClass)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SchoolClass $schoolClass)
    {
        //
    }
}
