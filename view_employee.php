<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: employees.php");
    exit();
}

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM employees WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("Employee not found");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>View Employee</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-info text-white">

<h3>Employee Details</h3>

</div>

<div class="card-body text-center">

<?php
if(!empty($row['image']) && file_exists("uploads/".$row['image'])){
?>

<img src="uploads/<?php echo $row['image']; ?>"
width="150"
height="150"
style="border-radius:50%;object-fit:cover;border:3px solid #0dcaf0;">

<?php
}else{
?>

<img src="https://via.placeholder.com/150"
width="150"
height="150"
style="border-radius:50%;">

<?php
}
?>

<hr>

<table class="table table-bordered">

<tr>
<th width="30%">Employee ID</th>
<td><?php echo $row['id']; ?></td>
</tr>

<tr>
<th>Name</th>
<td><?php echo $row['name']; ?></td>
</tr>

<tr>
<th>Email</th>
<td><?php echo $row['email']; ?></td>
</tr>

<tr>
<th>Phone</th>
<td><?php echo $row['phone']; ?></td>
</tr>

<tr>
<th>Department</th>
<td><?php echo $row['department']; ?></td>
</tr>

<tr>
<th>Designation</th>
<td><?php echo $row['designation']; ?></td>
</tr>

<tr>
<th>Salary</th>
<td>₹ <?php echo intval($row['salary']); ?></td>
</tr>

</table>

<a href="edit_employee.php?id=<?php echo $row['id']; ?>" class="btn btn-warning">
Edit Employee
</a>

<a href="employees.php" class="btn btn-primary">
Back
</a>

</div>

</div>

</div>

</body>
</html>