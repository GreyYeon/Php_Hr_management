<?php
session_start();
include 'db.php';
$activePage = 'employees';

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['emp_name'];
    $dob = $_POST['dob'];
    $deptid = $_POST['deptid'];
    $position_id = $_POST['position_id'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];

    $stmt = $con->prepare("INSERT INTO employee_tbl (emp_name, dob, deptid, position_id, phone, email) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssiiss", $name, $dob, $deptid, $position_id, $phone, $email);

    if ($stmt->execute()) {
        header("Location: employees.php");
        exit();
    } else {
        $error = "Error adding employee.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Employee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php include 'leftbar.php'; ?>

<div class="container mt-4">
    <h4 class="mb-3">Add New Employee</h4>

    <div class="p-4 border bg-white rounded">
        <?php if (isset($error)) { ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php } ?>

        <form method="POST" class="row g-3">

            <div class="col-md-6">
                <label for="empName" class="form-label">Full Name</label>
                <input type="text" id="empName" class="form-control" name="emp_name" required>
            </div>

            <div class="col-md-6">
                <label for="empDob" class="form-label">Date of Birth</label>
                <input type="date" id="empDob" class="form-control" name="dob" required>
            </div>

            <div class="col-md-6">
                <label for="deptSelect" class="form-label">Department</label>
                <select id="deptSelect" name="deptid" class="form-select" required>
                    <option value="" selected disabled>Choose department</option>
                    <?php
                    $departments = mysqli_query($con, "SELECT id, deptname FROM department_tbl");
                    while ($row = mysqli_fetch_assoc($departments)) {
                        echo "<option value='{$row['id']}'>{$row['deptname']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="col-md-6">
                <label for="positionSelect" class="form-label">Position</label>
                <select id="positionSelect" name="position_id" class="form-select" required>
                    <option value="" selected disabled>Choose position</option>
                    </select>
            </div>

            <div class="col-md-6">
                <label for="empPhone" class="form-label">Phone</label>
                <input type="text" id="empPhone" class="form-control" name="phone" required>
            </div>

            <div class="col-md-6">
                <label for="empEmail" class="form-label">Email</label>
                <input type="email" id="empEmail" class="form-control" name="email" required>
            </div>

            <div class="col-12 mt-4 pt-3 border-top d-flex justify-content-end">
                <a href="employees.php" class="btn btn-outline-dark me-2">Cancel</a>
                <button type="submit" class="btn btn-dark">Add Employee</button>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('deptSelect').addEventListener('change', function () {
    var deptId = this.value;

    fetch('get_positions.php?deptid=' + deptId)
        .then(response => response.text())
        .then(data => {
            document.getElementById('positionSelect').innerHTML = data;
        });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>