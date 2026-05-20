<!DOCTYPE html>
<html>
<head>
    <title>Student Detail</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-4">

<div class="container">

    <h2>Student Detail</h2>

    <div class="card p-3">

        <p><b>ID:</b> {{ $student->id }}</p>
        <p><b>Name:</b> {{ $student->name }}</p>
        <p><b>Gender:</b> {{ $student->gender }}</p>
        <p><b>Age:</b> {{ $student->age }}</p>
        <p><b>Grade:</b> {{ $student->grade }}</p>

    </div>

    <br>

    <a href="/" class="btn btn-secondary">Back</a>

</div>

</body>
</html>