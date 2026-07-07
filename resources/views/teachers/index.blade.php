@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Teacher Management</h2>

    <a href="{{ route('teachers.create') }}" class="btn btn-primary">
        + Add Teacher
    </a>
</div>

<table class="table table-bordered table-striped">

    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Status</th>
        </tr>
    </thead>

    <tbody>

    @forelse($teachers as $teacher)

        <tr>
            <td>{{ $teacher->id }}</td>
            <td>{{ $teacher->teacher_name }}</td>
            <td>{{ $teacher->email }}</td>
            <td>{{ $teacher->phone }}</td>
            <td>{{ $teacher->status }}</td>
        </tr>

    @empty

        <tr>
            <td colspan="5" class="text-center">
                No teachers found.
            </td>
        </tr>

    @endforelse

    </tbody>

</table>

@endsection