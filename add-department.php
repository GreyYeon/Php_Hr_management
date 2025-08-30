<?php
session_start();
include 'db.php';
$activePage = 'departments';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $deptname = trim($_POST['deptname']);
    if ($deptname != '') {
        $stmt = $con->prepare("INSERT INTO department_tbl (deptname) VALUES (?)");
        $stmt->bind_param("s", $deptname);
        $stmt->execute();
        header("Location: departments.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Department</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<?php include 'leftbar.php'; ?>
<div class="container mt-4">
    <h4 class="mb-3">Add New Department</h4>

    <div class="p-4 border bg-white rounded">
        <form method="POST" class="row g-3">
            <div class="col-md-6">
                <label for="deptName" class="form-label">Department Name</label>
                <input type="text" id="deptName" name="deptname" class="form-control" required>
            </div>
            
            <div class="col-md-6"></div>

            <div class="col-12 mt-4 pt-3 border-top d-flex justify-content-end">
                <a href="departments.php" class="btn btn-outline-dark me-2">Cancel</a>
                <button type="submit" class="btn btn-dark">Save Department</button>
            </div>
        </form>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>