<?php
session_start();
include 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    mysqli_query($con, "DELETE FROM employee_tbl WHERE id = $id");
}

header("Location: employees.php");
exit;