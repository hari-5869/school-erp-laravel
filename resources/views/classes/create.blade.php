<!DOCTYPE html>
<html>
<head>
    <title>Add Class</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <div class="card">
        <div class="card-header">
            <h3>Add Class</h3>
        </div>

        <div class="card-body">

            <form action="{{ route('classes.store') }}" method="POST">
                @csrf

                <div class="row">

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Class Name</label>
                        <input type="text"
                               name="class_name"
                               class="form-control"
                               placeholder="e.g. 1, 2, 10">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Section</label>
                        <input type="text"
                               name="section"
                               class="form-control"
                               placeholder="A">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Academic Year</label>
                        <input type="text"
                               name="academic_year"
                               class="form-control"
                               value="2026-27">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>

                </div>

                <button type="submit" class="btn btn-primary">
                    Save Class
                </button>

                <a href="{{ route('classes.index') }}"
                   class="btn btn-secondary">
                    Back
                </a>

            </form>

        </div>
    </div>

</div>

</body>
</html>