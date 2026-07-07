<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\SchoolClass;
use App\Models\Teacher;
use App\Models\Subject;

class DashboardController extends Controller
{
    public function index()
    {
        $totalStudents = Student::count();
        $totalClasses  = SchoolClass::count();
        $totalTeachers = Teacher::count();
        $totalSubjects = Subject::count();

        return view('dashboard.index', compact(
            'totalStudents',
            'totalClasses',
            'totalTeachers',
            'totalSubjects'
        ));
    }
}