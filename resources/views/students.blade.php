<!DOCTYPE html>
<html>
<head>

    <title>Student Management System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

    <h1 class="mb-4">Student Management System</h1>

    <a href="/studentform" class="btn btn-primary mb-3">Add Student</a>

    <table class="table table-bordered">

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Course</th>
            <th>Edit</th>
            <th>Delete</th>
        </tr>

        @foreach($students as $student)

        <tr>

            <td>{{ $student->id }}</td>
            <td>{{ $student->name }}</td>
            <td>{{ $student->email }}</td>
            <td>{{ $student->course }}</td>

  <td>
    <a href="/editstudent/{{ $student->id }}" class="btn btn-warning btn-sm">
        Edit
    </a>
</td>

<td>
    <a href="/deletestudent/{{ $student->id }}" class="btn btn-danger btn-sm">
        Delete
    </a>
</td>

        </tr>

        @endforeach

    </table>

</div>

</body>
</html>