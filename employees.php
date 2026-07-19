<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$limit = 5;

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if($page < 1){
    $page = 1;
}

$start = ($page - 1) * $limit;

$search = "";

if(isset($_GET['search']) && $_GET['search'] != ""){

    $search = mysqli_real_escape_string($conn,$_GET['search']);

    $result = mysqli_query($conn,"
    SELECT * FROM employees
    WHERE name LIKE '%$search%'
    OR email LIKE '%$search%'
    OR department LIKE '%$search%'
    ORDER BY id ASC");

    $totalQuery = mysqli_query($conn,"
    SELECT COUNT(*) AS total
    FROM employees
    WHERE name LIKE '%$search%'
    OR email LIKE '%$search%'
    OR department LIKE '%$search%'");

}else{

    $result = mysqli_query($conn,"
    SELECT *
    FROM employees
    ORDER BY id ASC
    LIMIT $start,$limit");

    $totalQuery = mysqli_query($conn,"
    SELECT COUNT(*) AS total
    FROM employees");
}

$totalRow = mysqli_fetch_assoc($totalQuery);
$totalPages = ceil($totalRow['total'] / $limit);
?>

<!DOCTYPE html>
<html>

<head>

<title>Employee List</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="d-flex justify-content-between align-items-center mb-3">

<h2>Employee List</h2>

<div>

<a href="dashboard.php" class="btn btn-secondary">
Dashboard
</a>

<a href="add_employee.php" class="btn btn-success">
Add Employee
</a>

</div>

</div>

<form method="GET" class="row mb-4">

<div class="col-md-4">

<input
type="text"
name="search"
class="form-control"
placeholder="Search Employee"
value="<?php echo $search; ?>">

</div>

<div class="col-md-3">

<button class="btn btn-primary">
Search
</button>

<a href="employees.php" class="btn btn-secondary">
Reset
</a>

</div>

</form>

<table class="table table-bordered table-hover table-striped">

<thead class="table-dark">

<tr>

<th>ID</th>

<th>Photo</th>

<th>Name</th>

<th>Email</th>

<th>Phone</th>

<th>Department</th>

<th>Designation</th>

<th>Salary</th>

<th>Action</th>

</tr>

</thead>

<tbody>

<?php
if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td>

<?php
if(!empty($row['image']) && file_exists("uploads/".$row['image'])){
?>

<img
src="uploads/<?php echo $row['image']; ?>"
width="60"
height="60"
style="border-radius:50%;object-fit:cover;">

<?php
}else{
?>

<img
src="https://via.placeholder.com/60?text=No+Photo"
width="60"
height="60"
style="border-radius:50%;">

<?php
}
?>

</td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['email']; ?></td>

<td><?php echo $row['phone']; ?></td>

<td><?php echo $row['department']; ?></td>

<td><?php echo $row['designation']; ?></td>

<td>₹ <?php echo intval($row['salary']); ?></td>

<td>

<a
href="view_employee.php?id=<?php echo $row['id']; ?>"
class="btn btn-info btn-sm">
View
</a>

<a
href="edit_employee.php?id=<?php echo $row['id']; ?>"
class="btn btn-warning btn-sm">
Edit
</a>

<a
href="delete_employee.php?id=<?php echo $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this employee?')">
Delete
</a>

</td>

</tr>

<?php
}
}else{
?>

<tr>

<td colspan="9" class="text-center">
No Employees Found
</td>

</tr>

<?php
}
?>

</tbody>

</table>

<?php
if($search==""){
?>

<nav>

<ul class="pagination">

<li class="page-item <?php if($page<=1) echo 'disabled'; ?>">

<a class="page-link"
href="?page=<?php echo $page-1; ?>">
Previous
</a>

</li>

<?php
for($i=1;$i<=$totalPages;$i++){
?>

<li class="page-item <?php if($page==$i) echo 'active'; ?>">

<a class="page-link"
href="?page=<?php echo $i; ?>">

<?php echo $i; ?>

</a>

</li>

<?php
}
?>

<li class="page-item <?php if($page>=$totalPages) echo 'disabled'; ?>">

<a class="page-link"
href="?page=<?php echo $page+1; ?>">
Next
</a>

</li>

</ul>

</nav>

<?php
}
?>

</div>

</body>
</html>