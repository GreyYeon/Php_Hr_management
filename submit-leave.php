<?php
session_start();
include 'db.php';
$activePage = 'leaves';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $employee_id = (int) $_POST['employee_id'];
    $leave_type = mysqli_real_escape_string($con, $_POST['leave_type']);
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $reason = mysqli_real_escape_string($con, $_POST['reason']);
    
    $status = 'pending'; // Default status

    $stmt = $con->prepare("INSERT INTO leave_tbl (leave_type, empid, startdate, enddate, reason, status) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sissis", $leave_type, $employee_id, $start_date, $end_date, $reason, $status);
    
    if ($stmt->execute()) {
        header("Location: leaves.php");
        exit;
    } else {
        $error = "Error submitting leave request.";
    }
}

$employees = mysqli_query($con, "SELECT id, emp_name FROM employee_tbl ORDER BY emp_name");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Submit Leave Request</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php include 'leftbar.php'; ?>

<div class="container mt-4">
    <h4 class="mb-3">Submit Leave Request</h4>

    <div class="p-4 border bg-white rounded">
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" class="row g-3">
            <div class="col-md-6">
                <label for="empSelect" class="form-label">Employee</label>
                <select id="empSelect" name="employee_id" class="form-select" required>
                    <option value="" selected disabled>Select Employee</option>
                    <?php while ($emp = mysqli_fetch_assoc($employees)): ?>
                        <option value="<?php echo $emp['id']; ?>"><?php echo htmlspecialchars($emp['emp_name']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="col-md-6">
                <label for="leaveTypeSelect" class="form-label">Leave Type</label>
                <select id="leaveTypeSelect" name="leave_type" class="form-select" required>
                    <option value="" selected disabled>Select Leave Type</option>
                    <option value="Annual Leave">Annual Leave</option>
                    <option value="Sick Leave">Sick Leave</option>
                    <option value="Personal Leave">Personal Leave</option>
                </select>
            </div>

            <div class="col-md-6">
                <label for="startDate" class="form-label">Start Date</label>
                <input type="date" id="startDate" name="start_date" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label for="endDate" class="form-label">End Date</label>
                <input type="date" id="endDate" name="end_date" class="form-control" required>
            </div>

            <div class="col-12">
                <label for="reasonText" class="form-label">Reason</label>
                <textarea id="reasonText" name="reason" class="form-control" rows="3" required></textarea>
            </div>

            <div class="col-12 mt-4 pt-3 border-top d-flex justify-content-end">
                <a href="leaves.php" class="btn btn-outline-dark me-2">Cancel</a>
                <button type="submit" class="btn btn-dark">Submit</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>