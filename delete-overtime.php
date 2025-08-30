<?php
session_start();
include 'db.php';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    mysqli_query($con, "DELETE FROM overtime WHERE id = $id");
}

header("Location: overtime.php");
exit;
?>