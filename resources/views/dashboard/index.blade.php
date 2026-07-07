@extends('layouts.app')

@section('content')

<h2 class="mb-4">Dashboard</h2>

<div class="row">

    <div class="col-md-3 mb-3">
        <div class="card text-bg-primary shadow">
            <div class="card-body">
                <h5>Total Students</h5>
                <h1>{{ $totalStudents }}</h1>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card text-bg-success shadow">
            <div class="card-body">
                <h5>Total Classes</h5>
                <h1>{{ $totalClasses }}</h1>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
    <div class="card text-bg-warning shadow">
        <div class="card-body">
            <h5>Total Teachers</h5>
            <h1>{{ $totalTeachers }}</h1>
        </div>
    </div>
</div>

<div class="col-md-3 mb-3">
    <div class="card text-bg-info shadow">
        <div class="card-body">
            <h5>Total Subjects</h5>
            <h1>{{ $totalSubjects }}</h1>
        </div>
    </div>
</div>

</div>

@endsection