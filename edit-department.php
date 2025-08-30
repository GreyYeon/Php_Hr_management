<?php
session_start();
include 'db.php';
$activePage = 'departments';

$id = (int) $_GET['id'];
$result = mysqli_query($con, "SELECT * FROM department_tbl WHERE id = $id");
$dept = mysqli_fetch_assoc($result);

if (!$dept) {
    header("Location: departments.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $deptname = trim($_POST['deptname']);
    if ($deptname != '') {
        $stmt = $con->prepare("UPDATE department_tbl SET deptname = ? WHERE id = ?");
        $stmt->bind_param("si", $deptname, $id);
        $stmt->execute();
        header("Location: departments.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Department</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
<?php include 'leftbar.php'; ?>
<div class="container-fluid">
    <div class="p-4">
        <h4 class="mb-3">Edit Department</h4>
        <form method="POST" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Department Name</label>
                <input type="text" name="deptname" class="form-control" value="<?= htmlspecialchars($dept['deptname']) ?>" required>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-dark">Update</button>
                <a href="departments.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>