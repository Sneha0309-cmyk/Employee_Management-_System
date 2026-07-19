<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Get Employee ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header("Location: employees.php");
    exit();
}

// Fetch Employee
$result = mysqli_query($conn, "SELECT * FROM employees WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("Employee not found.");
}

$message = "";

if (isset($_POST['update'])) {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    $designation = mysqli_real_escape_string($conn, $_POST['designation']);
    $salary = mysqli_real_escape_string($conn, $_POST['salary']);

    // Email Duplicate Validation
    $checkEmail = mysqli_query(
        $conn,
        "SELECT id FROM employees
         WHERE email='$email'
         AND id!='$id'"
    );

    if (mysqli_num_rows($checkEmail) > 0) {

        $message = "Email already exists!";

    } else {

        // Keep Existing Image
        $image = $row['image'];

        // Upload New Image
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {

            $newImage = time() . "_" . basename($_FILES['image']['name']);

            move_uploaded_file(
                $_FILES['image']['tmp_name'],
                "uploads/" . $newImage
            );

            // Delete Old Image
            if (!empty($row['image']) &&
                file_exists("uploads/" . $row['image'])) {

                unlink("uploads/" . $row['image']);
            }

            $image = $newImage;
        }

        // Update Employee
        $sql = "UPDATE employees SET

        name='$name',
        email='$email',
        phone='$phone',
        department='$department',
        designation='$designation',
        salary='$salary',
        image='$image'

        WHERE id='$id'";

        if (mysqli_query($conn, $sql)) {

            header("Location: employees.php");
            exit();

        } else {

            $message = "Update Failed : " . mysqli_error($conn);

        }

    }

}
?>
<!DOCTYPE html>
<html>

<head>

<title>Edit Employee</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-warning text-dark">

<h3>Edit Employee</h3>

</div>

<div class="card-body">

<?php
if($message!=""){
?>
<div class="alert alert-warning">
<?php echo $message; ?>
</div>
<?php
}
?>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">

<label class="form-label">Name</label>

<input
type="text"
name="name"
class="form-control"
value="<?php echo htmlspecialchars($row['name']); ?>"
required>

</div>

<div class="mb-3">

<label class="form-label">Email</label>

<input
type="email"
name="email"
class="form-control"
value="<?php echo htmlspecialchars($row['email']); ?>"
required>

</div>

<div class="mb-3">

<label class="form-label">Phone</label>

<input
type="text"
name="phone"
class="form-control"
value="<?php echo htmlspecialchars($row['phone']); ?>">

</div>

<div class="mb-3">

<label class="form-label">Department</label>

<input
type="text"
name="department"
class="form-control"
value="<?php echo htmlspecialchars($row['department']); ?>">

</div>

<div class="mb-3">

<label class="form-label">Designation</label>

<input
type="text"
name="designation"
class="form-control"
value="<?php echo htmlspecialchars($row['designation']); ?>">

</div>

<div class="mb-3">

<label class="form-label">Salary</label>

<input
type="number"
name="salary"
class="form-control"
value="<?php echo intval($row['salary']); ?>">

</div>

<div class="mb-3">

<label class="form-label">Current Photo</label>

<br>

<?php
if(!empty($row['image']) && file_exists("uploads/".$row['image'])){
?>

<img
src="uploads/<?php echo $row['image']; ?>"
width="120"
height="120"
style="border-radius:10px;object-fit:cover;border:1px solid #ccc;">

<?php
}else{
?>

<p class="text-danger">No Photo Available</p>

<?php
}
?>

</div>

<div class="mb-3">

<label class="form-label">Change Photo</label>

<input
type="file"
name="image"
class="form-control"
accept="image/*">

</div>

<button
type="submit"
name="update"
class="btn btn-warning">

Update Employee

</button>

<a
href="employees.php"
class="btn btn-secondary">

Cancel

</a>

</form>

</div>

</div>

</div>

</body>

</html>