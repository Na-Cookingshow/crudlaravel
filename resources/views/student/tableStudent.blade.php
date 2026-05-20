<!DOCTYPE html>
<html>
<head>
    <title>Student CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-4">

<h2>Student System</h2>

<!-- ADD BUTTON -->
<button type="button" class="btn btn-primary"
        data-bs-toggle="modal"
        data-bs-target="#addModal">
    Add Student
</button>

<hr>

<!-- ERROR DISPLAY -->
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- ADD MODAL -->
<div class="modal fade" id="addModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Add Student</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">

        <form method="POST" action="/store">
            @csrf

            <input type="text" name="name" class="form-control mb-2" placeholder="Name">
            <input type="text" name="gender" class="form-control mb-2" placeholder="Gender">
            <input type="number" name="age" class="form-control mb-2" placeholder="Age">
            <input type="text" name="grade" class="form-control mb-2" placeholder="Grade">

            <button type="submit" class="btn btn-success w-100">Save</button>
        </form>

      </div>

    </div>
  </div>
</div>

<hr>

<!-- TABLE -->
<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Gender</th>
        <th>Age</th>
        <th>Grade</th>
        <th>Action</th>
    </tr>

    @foreach($students as $student)
    <tr>
        <td>{{ $student->id }}</td>
        <td>{{ $student->name }}</td>
        <td>{{ $student->gender }}</td>
        <td>{{ $student->age }}</td>
        <td>{{ $student->grade }}</td>

        <td>
            <!-- VIEW -->
            <a href="/student/{{ $student->id }}" class="btn btn-info btn-sm">
                View
            </a>

            <!-- DELETE -->
            <form action="/student/{{ $student->id }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm"
                        onclick="return confirm('Are you sure?')">
                    Delete
                </button>
            </form>

            <!-- EDIT BUTTON -->
            <button class="btn btn-warning btn-sm"
                    data-bs-toggle="modal"
                    data-bs-target="#editModal{{ $student->id }}">
                Edit
            </button>
        </td>
    </tr>

    <!-- EDIT MODAL (INSIDE LOOP - IMPORTANT FIX) -->
    <div class="modal fade" id="editModal{{ $student->id }}" tabindex="-1">
      <div class="modal-dialog">
        <div class="modal-content">

          <div class="modal-header">
            <h5 class="modal-title">Edit Student</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>

          <div class="modal-body">

            <form method="POST" action="/student/{{ $student->id }}">
                @csrf
                @method('PUT')

                <input type="text" name="name" value="{{ $student->name }}" class="form-control mb-2">

                <input type="text" name="gender" value="{{ $student->gender }}" class="form-control mb-2">

                <input type="number" name="age" value="{{ $student->age }}" class="form-control mb-2">

                <input type="text" name="grade" value="{{ $student->grade }}" class="form-control mb-2">

                <button type="submit" class="btn btn-success w-100">
                    Update
                </button>
            </form>

          </div>

        </div>
      </div>
    </div>

    @endforeach
</table>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- AUTO OPEN ADD MODAL IF ERROR -->
@if ($errors->any())
<script>
    document.addEventListener("DOMContentLoaded", function () {
        var modal = new bootstrap.Modal(document.getElementById('addModal'));
        modal.show();
    });
</script>
@endif

</body>
</html>