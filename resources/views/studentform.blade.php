<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
</head>
<body>

    <h1>Add Student</h1>

    <form method="POST" action="/students">

        @csrf

        <label>Name:</label>
        <input type="text" name="name"><br><br>

        <label>Email:</label>
        <input type="text" name="email"><br><br>

        <label>Course:</label>
        <input type="text" name="course"><br><br>

        

        <button type="submit">Save Student</button>

    </form>

</body>
</html>