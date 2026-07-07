<!DOCTYPE html>
<html>
<head>
    <title>Class Master</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">
        <h2>Class Master</h2>

        <a href="{{ route('classes.create') }}"
           class="btn btn-primary">
            Add Class
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered table-striped">
        <thead>
        <tr>
            <th>ID</th>
            <th>Class</th>
            <th>Section</th>
            <th>Academic Year</th>
            <th>Status</th>
        </tr>
        </thead>

        <tbody>

        @forelse($classes as $class)

            <tr>
                <td>{{ $class->id }}</td>
                <td>{{ $class->class_name }}</td>
                <td>{{ $class->section }}</td>
                <td>{{ $class->academic_year }}</td>
                <td>
                    @if($class->status == 'Active')
                        <span class="badge bg-success">
                            Active
                        </span>
                    @else
                        <span class="badge bg-danger">
                            Inactive
                        </span>
                    @endif
                </td>
            </tr>

        @empty

            <tr>
                <td colspan="5" class="text-center">
                    No classes found.
                </td>
            </tr>

        @endforelse

        </tbody>

    </table>

</div>

</body>
</html>