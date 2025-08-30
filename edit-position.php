<?php
session_start();
include 'db.php';
$activePage = 'positions';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id === 0) {
    header("Location: positions.php");
    exit;
}

// Handle Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $position_name = trim($_POST['position_name']);
    $salary = (float) $_POST['salary'];
    $deptid = (int) $_POST['deptid'];
    
    if ($position_name != '' && $salary > 0 && $deptid > 0) {
        $stmt = $con->prepare("UPDATE position_tbl SET position_name = ?, salary = ?, deptid = ? WHERE id = ?");
        $stmt->bind_param("sdii", $position_name, $salary, $deptid, $id);
        $stmt->execute();
        header("Location: positions.php");
        exit;
    }
}

// Get current position data
$result = mysqli_query($con, "SELECT * FROM position_tbl WHERE id = $id");
$position = mysqli_fetch_assoc($result);

// Get departments for the dropdown
$departments = mysqli_query($con, "SELECT id, deptname FROM department_tbl ORDER BY deptname");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Position</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'leftbar.php'; ?>
<div class="container mt-4">
    <h4 class="mb-3">Edit Position</h4>
    <form method="POST" class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Position Name</label>
            <input type="text" name="position_name" class="form-control" value="<?php echo htmlspecialchars($position['position_name']); ?>" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Salary</label>
            <input type="number" step="0.01" name="salary" class="form-control" value="<?php echo $position['salary']; ?>" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Department</label>
            <select name="deptid" class="form-select" required>
                <option value="" disabled>Select Department</option>
                <?php while ($dept = mysqli_fetch_assoc($departments)): ?>
                    <option value="<?php echo $dept['id']; ?>" <?php if ($dept['id'] == $position['deptid']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($dept['deptname']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-dark">Update Position</button>
            <a href="positions.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>