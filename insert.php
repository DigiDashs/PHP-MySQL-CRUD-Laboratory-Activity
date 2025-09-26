<?php
include 'db_connect.php';

if(isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    $year = $_POST['year'];

    $stmt = $conn->prepare("INSERT INTO students (name, email, course, year) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $name, $email, $course, $year);
    $stmt->execute();
    $stmt->close();

    header("Location: select.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Add Student</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2>Add Student</h2>
    <form method="POST" class="needs-validation" novalidate>
        <div class="mb-3">
            <input type="text" name="name" placeholder="Name" class="form-control" required>
            <div class="invalid-feedback">Please enter a name.</div>
        </div>
        <div class="mb-3">
            <input type="email" name="email" placeholder="Email" class="form-control" required>
            <div class="invalid-feedback">Please enter a valid email.</div>
        </div>
        <div class="mb-3">
            <select name="course" class="form-select" required>
                <option value="" disabled selected>Select Course</option>
                <option value="BSIT">BSIT</option>
                <option value="BSIS">BSIS</option>
                <option value="ACT">ACT</option>
                <option value="MED">MED</option>
                <option value="ETC">ETC</option>
            </select>
            <div class="invalid-feedback">Please select a course.</div>
        </div>
        <div class="mb-3">
            <select name="year" class="form-select" required>
                <option value="" disabled selected>Select Year</option>
                <option value="1">1st Year</option>
                <option value="2">2nd Year</option>
                <option value="3">3rd Year</option>
                <option value="4">4th Year</option>
            </select>
            <div class="invalid-feedback">Please select a year.</div>
        </div>
        <button type="submit" name="submit" class="btn btn-primary">Add</button>
    </form>
</div>

<script>
(() => {
  'use strict'
  const forms = document.querySelectorAll('.needs-validation')
  Array.from(forms).forEach(form => {
    form.addEventListener('submit', event => {
      if (!form.checkValidity()) {
        event.preventDefault()
        event.stopPropagation()
      }
      form.classList.add('was-validated')
    }, false)
  })
})();
</script>
</body>
</html>
