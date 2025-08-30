<?php
session_start();
include 'db.php';
$activePage = 'positions';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $position_name = trim($_POST['position_name']);
    $salary = (float) $_POST['salary'];
    $deptid = (int) $_POST['deptid'];
    
    if ($position_name != '' && $salary > 0 && $deptid > 0) {
        $stmt = $con->prepare("INSERT INTO position_tbl (position_name, salary, deptid) VALUES (?, ?, ?)");
        $stmt->bind_param("sdi", $position_name, $salary, $deptid);
        $stmt->execute();
        header("Location: positions.php");
        exit;
    }
}

// Get departments for the dropdown
$departments = mysqli_query($con, "SELECT id, deptname FROM department_tbl ORDER BY deptname");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Position</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<?php include 'leftbar.php'; ?>
<div class="container mt-4">
    <h4 class="mb-3">Add New Position</h4>
    
    <div class="p-4 border bg-white rounded">
        <form method="POST" class="row g-3">
            <div class="col-md-6">
                <label for="posName" class="form-label">Position Name</label>
                <input type="text" id="posName" name="position_name" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label for="posSalary" class="form-label">Salary</label>
                <input type="number" id="posSalary" step="0.01" name="salary" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label for="deptSelect" class="form-label">Department</label>
                <select id="deptSelect" name="deptid" class="form-select" required>
                    <option value="" selected disabled>Select Department</option>
                    <?php while ($dept = mysqli_fetch_assoc($departments)): ?>
                        <option value="<?php echo $dept['id']; ?>"><?php echo htmlspecialchars($dept['deptname']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="col-12 mt-4 pt-3 border-top d-flex justify-content-end">
                <a href="positions.php" class="btn btn-outline-dark me-2">Cancel</a>
                <button type="submit" class="btn btn-dark">Save Position</button>
            </div>
        </form>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>