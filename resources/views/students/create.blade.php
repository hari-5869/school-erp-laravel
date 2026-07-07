<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h2>Add Student</h2>

    <form action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row">

            <div class="col-md-6 mb-3">
                <label>GR No</label>
                <input type="text" name="gr_no" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>Admission No</label>
                <input type="text" name="admission_no" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>First Name</label>
                <input type="text" name="first_name" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>Last Name</label>
                <input type="text" name="last_name" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>Date of Birth</label>
                <input type="date" name="dob" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>Gender</label>
                <select name="gender" class="form-control">
                    <option value="">Select</option>
                    <option>Male</option>
                    <option>Female</option>
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label>Father Name</label>
                <input type="text" name="father_name" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>Mother Name</label>
                <input type="text" name="mother_name" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>Mobile</label>
                <input type="text" name="mobile" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>Photo</label>
                <input type="file" name="photo" class="form-control">
            </div>

            <div class="col-md-12 mb-3">
                <label>Address</label>
                <textarea name="address" class="form-control"></textarea>
            </div>

        </div>
<div class="col-md-6 mb-3">
    <label>Email</label>
    <input type="email" name="email" class="form-control">
</div>

<div class="col-md-6 mb-3">
    <label>Admission Class</label>
    <input type="text" name="admission_class" class="form-control">
</div>

<div class="col-md-6 mb-3">
    <label>Current Class</label>
    <input type="text" name="current_class" class="form-control">
</div>
        <button class="btn btn-primary">Save Student</button>

    </form>
</div>

</body>
</html>