<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

// Get employee details
$result = mysqli_query($conn, "SELECT * FROM employees WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

if ($row) {

    // Delete photo from uploads folder
    if (!empty($row['image']) && file_exists("uploads/" . $row['image'])) {
        unlink("uploads/" . $row['image']);
    }

    // Delete employee
    mysqli_query($conn, "DELETE FROM employees WHERE id='$id'");
}

header("Location: employees.php");
exit();
?>