<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$totalEmp = mysqli_query($conn, "SELECT COUNT(*) AS total FROM employees");
$emp = mysqli_fetch_assoc($totalEmp);

$totalDept = mysqli_query($conn, "SELECT COUNT(DISTINCT department) AS total FROM employees");
$dept = mysqli_fetch_assoc($totalDept);

$totalSalary = mysqli_query($conn, "SELECT SUM(salary) AS total FROM employees");
$salary = mysqli_fetch_assoc($totalSalary);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Employee Management System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<!-- Sidebar -->

<div class="sidebar">

    <h3>EMS Admin</h3>

    <a href="dashboard.php">🏠 Dashboard</a>

    <a href="add_employee.php">➕ Add Employee</a>

    <a href="employees.php">👥 Employees</a>

    <a href="logout.php">🚪 Logout</a>

</div>

<!-- Main Content -->

<div class="content">

<h2 class="mb-4">
Welcome, <?php echo $_SESSION['admin']; ?>
</h2>

<hr>

<div class="row">

<div class="col-md-4 mb-4">

<div class="card bg-primary text-white">

<div class="card-body">

<h5>Total Employees</h5>

<h2><?php echo $emp['total']; ?></h2>

</div>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="card bg-success text-white">

<div class="card-body">

<h5>Total Departments</h5>

<h2><?php echo $dept['total']; ?></h2>

</div>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="card bg-warning text-dark">

<div class="card-body">

<h5>Total Salary</h5>

<h2>₹ <?php echo intval($salary['total']); ?></h2>

</div>

</div>

</div>

</div>

<div class="mt-3">

<a href="add_employee.php" class="btn btn-success me-2">
Add Employee
</a>

<a href="employees.php" class="btn btn-primary me-2">
View Employees
</a>

<a href="logout.php" class="btn btn-danger">
Logout
</a>

</div>

</div>

</body>
</html>