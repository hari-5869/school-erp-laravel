@extends('layouts.app')

@section('content')

<h2>Add Teacher</h2>

<form action="{{ route('teachers.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Teacher Name</label>
        <input type="text" name="teacher_name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Phone</label>
        <input type="text" name="phone" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Qualification</label>
        <input type="text" name="qualification" class="form-control">
    </div>

    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-control">
            <option value="Active">Active</option>
            <option value="Inactive">Inactive</option>
        </select>
    </div>

    <button type="submit" class="btn btn-success">
        Save Teacher
    </button>

</form>

@endsection