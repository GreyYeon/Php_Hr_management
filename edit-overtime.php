<?php
session_start();
include 'db.php';
$activePage = 'overtime';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id === 0) {
    header("Location: overtime.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = $_POST['date'];
    $start_time_str = $_POST['start_time'];
    $end_time_str = $_POST['end_time'];

    // အလုပ်လုပ်သည့် နာရီကို တွက်ချက်ပါ
    $start = new DateTime($start_time_str);
    $end = new DateTime($end_time_str);
    $diff = $end->diff($start);
    $minutes = ($diff->h * 60) + $diff->i;
    $hours_worked = $minutes / 60.0;
    
    $stmt = $con->prepare("UPDATE overtime SET `date`=?, start_time=?, end_time=?, hours_worked=? WHERE id=?");
    $stmt->bind_param("sssdi", $date, $start_time_str, $end_time_str, $hours_worked, $id);
    
    if ($stmt->execute()) {
        header("Location: overtime.php");
        exit;
    } else {
        $error = "Error updating record.";
    }
}

$query = mysqli_query($con, "SELECT o.*, e.emp_name FROM overtime o LEFT JOIN employee_tbl e ON o.empid = e.id WHERE o.id = $id");
$row = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Overtime</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include 'leftbar.php'; ?>

<div class="container mt-4">
    <h4 class="mb-4">Edit Overtime Record</h4>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" class="row g-3">
        <div class="col-md-12">
            <label class="form-label">Employee</label>
            <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['emp_name']); ?>" readonly>
        </div>
        
        <div class="col-md-4">
            <label class="form-label">Date</label>
            <input type="date" name="date" class="form-control" value="<?php echo $row['date']; ?>" required>
        </div>

        <div class="col-md-4">
            <label class="form-label">Start Time</label>
            <input type="time" name="start_time" class="form-control" value="<?php echo $row['start_time']; ?>" required>
        </div>

        <div class="col-md-4">
            <label class="form-label">End Time</label>
            <input type="time" name="end_time" class="form-control" value="<?php echo $row['end_time']; ?>" required>
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-dark">Update</button>
            <a href="overtime.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

</body>
</html>