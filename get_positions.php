<?php
include 'db.php';

if (isset($_GET['deptid'])) {
    $deptid = intval($_GET['deptid']);
    $result = mysqli_query($con, "SELECT id, position_name FROM position_tbl WHERE deptid = $deptid");

    echo '<option value="" disabled selected>Choose position</option>';
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<option value='{$row['id']}'>{$row['position_name']}</option>";
    }
}
?>