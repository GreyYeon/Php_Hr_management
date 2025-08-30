<?php
session_start();
include 'db.php';
$activePage = 'employees';

$id = $_GET['id'];
$query = mysqli_query($con, "SELECT * FROM employee_tbl WHERE id = $id");
$data = mysqli_fetch_assoc($query);

// handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['emp_name'];
    $dob = $_POST['dob'];
    $deptid = $_POST['deptid'];
    $position_id = $_POST['position_id'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];

    $stmt = $con->prepare("UPDATE employee_tbl SET emp_name=?, dob=?, deptid=?, position_id=?, phone=?, email=? WHERE id=?");
    $stmt->bind_param("ssiissi", $name, $dob, $deptid, $position_id, $phone, $email, $id);

    if ($stmt->execute()) {
        header("Location: employees.php"); // ✅ redirect
        exit();
    } else {
        $error = "Update failed.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Employee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<?php include 'leftbar.php'; ?>

<div class="container">
    <div class="p-4">
        <h4 class="mb-4">Edit Employee</h4>

        <?php if (isset($error)) { ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php } ?>

        <form method="POST" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Full Name</label>
                <input type="text" class="form-control" name="emp_name" value="<?php echo $data['emp_name']; ?>" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Date of Birth</label>
                <input type="date" class="form-control" name="dob" value="<?php echo $data['dob']; ?>" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Department</label>
                <select name="deptid" id="deptSelect" class="form-select" required>
                    <?php
                    $depts = mysqli_query($con, "SELECT id, deptname FROM department_tbl");
                    while ($dept = mysqli_fetch_assoc($depts)) {
                        $selected = $dept['id'] == $data['deptid'] ? 'selected' : '';
                        echo "<option value='{$dept['id']}' $selected>{$dept['deptname']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Position</label>
                <select name="position_id" id="positionSelect" class="form-select" required>
                    <?php
                    $positions = mysqli_query($con, "SELECT id, position_name FROM position_tbl WHERE deptid = {$data['deptid']}");
                    while ($pos = mysqli_fetch_assoc($positions)) {
                        $selected = $pos['id'] == $data['position_id'] ? 'selected' : '';
                        echo "<option value='{$pos['id']}' $selected>{$pos['position_name']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Phone</label>
                <input type="text" class="form-control" name="phone" value="<?php echo $data['phone']; ?>" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" name="email" value="<?php echo $data['email']; ?>" required>
            </div>

            <div class="col-12">
                <button type="submit" class="btn btn-dark">Update</button>
                <a href="employees.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>
// ✅ Minimal JS for position filtering
document.getElementById('deptSelect').addEventListener('change', function () {
    var deptId = this.value;

    fetch('get_positions.php?deptid=' + deptId)
        .then(response => response.text())
        .then(data => {
            document.getElementById('positionSelect').innerHTML = data;
        });
});
</script>

</body>
</html>