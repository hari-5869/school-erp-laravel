<!DOCTYPE html>
<html>
<head>
    <title>Student List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <h2>Student List</h2>

    <a href="{{ route('students.create') }}" class="btn btn-primary mb-3">
        Add Student
    </a>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>GR No</th>
                <th>Admission No</th>
                <th>Name</th>
                <th>Class</th>
                <th>Mobile</th>
                <th>Email</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
        @foreach($students as $student)
            <tr>
                <td>{{ $student->id }}</td>
                <td>{{ $student->gr_no }}</td>
                <td>{{ $student->admission_no }}</td>
                <td>{{ $student->first_name }} {{ $student->last_name }}</td>
                <td>{{ $student->current_class }}</td>
                <td>{{ $student->mobile }}</td>
                <td>{{ $student->email }}</td>
                <td>
    <a href="{{ route('students.edit', $student->id) }}"
       class="btn btn-warning btn-sm">
       Edit
    </a>

    <form action="{{ route('students.destroy', $student->id) }}"
          method="POST"
          style="display:inline;">
        @csrf
        @method('DELETE')

        <button type="submit"
                class="btn btn-danger btn-sm"
                onclick="return confirm('Delete this student?')">
            Delete
        </button>
    </form>
</td>
            </tr>
        @endforeach
        </tbody>
    </table>

</div>

</body>
</html>