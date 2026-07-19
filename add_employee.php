<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$message = "";

if (isset($_POST['save'])) {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    $designation = mysqli_real_escape_string($conn, $_POST['designation']);
    $salary = mysqli_real_escape_string($conn, $_POST['salary']);

    // Check Duplicate Email
    $checkEmail = mysqli_query($conn,
    "SELECT id FROM employees WHERE email='$email'");

    if(mysqli_num_rows($checkEmail) > 0){

        $message = "<div class='alert alert-danger'>
        Email already exists!
        </div>";

    }else{

        // Upload Image
        $image = "";

        if(isset($_FILES['image']) && $_FILES['image']['error']==0){

            $image = time()."_".basename($_FILES['image']['name']);

            move_uploaded_file(
                $_FILES['image']['tmp_name'],
                "uploads/".$image
            );
        }

        $sql = "INSERT INTO employees
        (name,email,phone,department,designation,salary,image)
        VALUES
        ('$name','$email','$phone','$department','$designation','$salary','$image')";

        if(mysqli_query($conn,$sql)){

            $message = "<div class='alert alert-success'>
            Employee Added Successfully
            </div>";

        }else{

            $message = "<div class='alert alert-danger'>
            Failed : ".mysqli_error($conn)."
            </div>";

        }

    }

}
?>

<!DOCTYPE html>
<html>

<head>

<title>Add Employee</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-success text-white">

<h3>Add Employee</h3>

</div>

<div class="card-body">

<?php
if($message!=""){
    echo $message;
}
?>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">

<label>Name</label>

<input
type="text"
name="name"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Phone</label>

<input
type="text"
name="phone"
class="form-control">

</div>

<div class="mb-3">

<label>Department</label>

<input
type="text"
name="department"
class="form-control">

</div>

<div class="mb-3">

<label>Designation</label>

<input
type="text"
name="designation"
class="form-control">

</div>

<div class="mb-3">

<label>Salary</label>

<input
type="number"
name="salary"
class="form-control">

</div>

<div class="mb-3">

<label>Employee Photo</label>

<input
type="file"
name="image"
class="form-control"
accept="image/*">

</div>

<button
type="submit"
name="save"
class="btn btn-success">

Save Employee

</button>

<a
href="employees.php"
class="btn btn-primary">

View Employees

</a>

<a
href="dashboard.php"
class="btn btn-secondary">

Dashboard

</a>

</form>

</div>

</div>

</div>

</body>

</html>