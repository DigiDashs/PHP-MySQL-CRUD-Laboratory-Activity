<?php
include 'db_connect.php';

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $result = $conn->query("SELECT * FROM students WHERE id=$id");
    if($result->num_rows == 0){
        die("Student not found.");
    }
    $student = $result->fetch_assoc();
}

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    $year = $_POST['year'];

    $stmt = $conn->prepare("UPDATE students SET name=?, email=?, course=?, year=? WHERE id=?");
    $stmt->bind_param("sssii", $name, $email, $course, $year, $id);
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
    <title>Edit Student</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2>Edit Student</h2>
    <form method="POST" class="needs-validation" novalidate>
        <div class="mb-3">
            <input type="text" name="name" placeholder="Name" class="form-control" value="<?= $student['name'] ?>" required>
            <div class="invalid-feedback">Please enter a name.</div>
        </div>
        <div class="mb-3">
            <input type="email" name="email" placeholder="Email" class="form-control" value="<?= $student['email'] ?>" required>
            <div class="invalid-feedback">Please enter a valid email.</div>
        </div>
        <div class="mb-3">
            <select name="course" class="form-select" required>
                <option value="" disabled>Select Course</option>
                <option value="BSIT" <?= $student['course']=='BSIT'?'selected':'' ?>>BSIT</option>
                <option value="BSIS" <?= $student['course']=='BSIS'?'selected':'' ?>>BSIS</option>
                <option value="ACT" <?= $student['course']=='ACT'?'selected':'' ?>>ACT</option>
                <option value="MED" <?= $student['course']=='MED'?'selected':'' ?>>MED</option>
                <option value="ETC" <?= $student['course']=='ETC'?'selected':'' ?>>ETC</option>
            </select>
            <div class="invalid-feedback">Please select a course.</div>
        </div>
        <div class="mb-3">
            <select name="year" class="form-select" required>
                <option value="" disabled>Select Year</option>
                <option value="1" <?= $student['year']==1?'selected':'' ?>>1st Year</option>
                <option value="2" <?= $student['year']==2?'selected':'' ?>>2nd Year</option>
                <option value="3" <?= $student['year']==3?'selected':'' ?>>3rd Year</option>
                <option value="4" <?= $student['year']==4?'selected':'' ?>>4th Year</option>
            </select>
            <div class="invalid-feedback">Please select a year.</div>
        </div>
        <button type="submit" name="submit" class="btn btn-primary">Update</button>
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
