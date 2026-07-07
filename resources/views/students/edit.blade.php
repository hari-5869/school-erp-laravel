<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

<h2>Edit Student</h2>

<form action="{{ route('students.update', $student->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>GR No</label>
        <input type="text"
               name="gr_no"
               value="{{ $student->gr_no }}"
               class="form-control">
    </div>

    <div class="mb-3">
        <label>Admission No</label>
        <input type="text"
               name="admission_no"
               value="{{ $student->admission_no }}"
               class="form-control">
    </div>

    <div class="mb-3">
        <label>First Name</label>
        <input type="text"
               name="first_name"
               value="{{ $student->first_name }}"
               class="form-control">
    </div>

    <div class="mb-3">
        <label>Current Class</label>
        <input type="text"
               name="current_class"
               value="{{ $student->current_class }}"
               class="form-control">
    </div>

    <button type="submit" class="btn btn-success">
        Update Student
    </button>

</form>

</div>
</body>
</html>