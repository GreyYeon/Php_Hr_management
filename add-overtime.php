<?php
session_start();
include 'db.php';
$activePage = 'overtime';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $employee_id = (int)$_POST['employee_id'];
    $date = $_POST['date'];
    $start_time_str = $_POST['start_time'];
    $end_time_str = $_POST['end_time'];

    // အလုပ်လုပ်သည့် နာရီကို တွက်ချက်ပါ
    $start = new DateTime($start_time_str);
    $end = new DateTime($end_time_str);
    if ($end < $start) {
        // ညကျော်ဆင်းသည့်အခါ နောက်တစ်နေ့အဖြစ် သတ်မှတ်ပါ
        $end->modify('+1 day');
    }
    $diff = $end->diff($start);
    $minutes = ($diff->h * 60) + $diff->i;
    $hours_worked = $minutes / 60.0;

    $stmt = $con->prepare("INSERT INTO overtime (empid, `date`, start_time, end_time, hours_worked) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("isssd", $employee_id, $date, $start_time_str, $end_time_str, $hours_worked);
    
    if ($stmt->execute()) {
        header("Location: overtime.php");
        exit;
    } else {
        $error = "Error adding overtime record.";
    }
}

$employees = mysqli_query($con, "SELECT id, emp_name FROM employee_tbl ORDER BY emp_name");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Overtime</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php include 'leftbar.php'; ?>

<div class="container mt-4">
    <h4 class="mb-3">Add Overtime Record</h4>

    <div class="p-4 border bg-white rounded">
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" class="row g-3">
            
            <div class="col-md-6">
                <label for="employeeSelect" class="form-label">Employee</label>
                <select id="employeeSelect" name="employee_id" class="form-select" required>
                    <option value="" selected disabled>Select an employee</option>
                    <?php while ($emp = mysqli_fetch_assoc($employees)): ?>
                        <option value="<?php echo $emp['id']; ?>"><?php echo htmlspecialchars($emp['emp_name']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="col-md-6">
                <label for="overtimeDate" class="form-label">Date</label>
                <input type="date" id="overtimeDate" name="date" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label for="startTime" class="form-label">Start Time</label>
                <input type="time" id="startTime" name="start_time" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label for="endTime" class="form-label">End Time</label>
                <input type="time" id="endTime" name="end_time" class="form-control" required>
            </div>

            <div class="col-12 mt-4 pt-3 border-top d-flex justify-content-end">
                <a href="overtime.php" class="btn btn-outline-dark me-2">Cancel</a>
                <button type="submit" class="btn btn-dark">Submit Record</button>
            </div>
            
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>