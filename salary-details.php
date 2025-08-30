<?php
session_start();
include 'db.php';
$activePage = 'salary';

// --- 1. URL မှ Employee ID, Year, Month ကို သီးခြားစီ ရယူပါ ---
$empid = isset($_GET['empid']) ? (int)$_GET['empid'] : 0;
$filter_year = isset($_GET['year']) ? (int)$_GET['year'] : 0;
$filter_month_num = isset($_GET['month']) ? (int)$_GET['month'] : 0;

if (!$empid || !$filter_year || !$filter_month_num) {
    header("Location: salary-list.php");
    exit();
}

// SQL query အတွက် YYYY-MM format သို့ ပေါင်းပါ
$month_sql = $filter_year . '-' . str_pad($filter_month_num, 2, '0', STR_PAD_LEFT);

// --- 2. ဝန်ထမ်းနှင့် ရာထူး အချက်အလက်များ ရယူပါ ---
$emp_query = "SELECT e.*, p.position_name, p.salary as basic_salary, d.deptname
              FROM employee_tbl e
              LEFT JOIN position_tbl p ON e.position_id = p.id
              LEFT JOIN department_tbl d ON e.deptid = d.id
              WHERE e.id = $empid";
$emp_result = mysqli_query($con, $emp_query);
$employee = mysqli_fetch_assoc($emp_result);

if (!$employee) {
    echo "Employee not found.";
    exit;
}

// --- 3. ရွေးချယ်ထားသောလအတွက် အချိန်ပို မှတ်တမ်းများ ရယူပါ ---
$ot_records_query = "SELECT * FROM overtime WHERE empid = $empid AND DATE_FORMAT(date, '%Y-%m') = '$month_sql'";
$ot_records_result = mysqli_query($con, $ot_records_query);

// --- 4. လစာတွက်ချက်မှုဆိုင်ရာ သတ်မှတ်ချက်များ ---
$OVERTIME_RATE_PER_HOUR = 1000.00;
$DEDUCTION_PERCENTAGE = 0.05;

// [အရေးကြီး] SUM(hours_worked) ကိုသုံးပြီး overtime နာရီစုစုပေါင်းကို တွက်ချက်ပါ
$ot_total_query = "SELECT SUM(hours_worked) as total_hours FROM overtime WHERE empid = $empid AND DATE_FORMAT(date, '%Y-%m') = '$month_sql'";
$ot_total_result = mysqli_query($con, $ot_total_query);
$ot_total_data = mysqli_fetch_assoc($ot_total_result);
$total_overtime_hours = $ot_total_data['total_hours'] ? (float)$ot_total_data['total_hours'] : 0;

$basic_salary = (float)$employee['basic_salary'];
$overtime_pay = $total_overtime_hours * $OVERTIME_RATE_PER_HOUR;
$deductions = $basic_salary * $DEDUCTION_PERCENTAGE;
$total_salary = ($basic_salary + $overtime_pay) - $deductions;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Salary Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .numeric-cell { text-align: right; font-family: monospace; }
        .details-card { border: 1px solid #ddd; }
        .details-header { background-color: #f8f9fa; padding: 1rem; border-bottom: 1px solid #ddd;}
        .details-body { padding: 1rem; }
    </style>
</head>
<body>

<?php include 'leftbar.php'; ?>

<div class="container mt-4">
    <div class="mb-4">
        <h4>Salary Details</h4>
    </div>

    <div class="details-card">
        <div class="details-header">
            <h5 class="mb-0"><?php echo htmlspecialchars($employee['emp_name']); ?> - Salary for <?php echo date("F Y", strtotime($month_sql . "-01")); ?></h5>
        </div>
        <div class="details-body">
            <h6>Employee Information</h6>
            <table class="table table-sm table-bordered w-50 mb-4">
                <tr>
                    <td class="w-25"><strong>Name</strong></td>
                    <td><?php echo htmlspecialchars($employee['emp_name']); ?></td>
                </tr>
                <tr>
                    <td><strong>Department</strong></td>
                    <td><?php echo htmlspecialchars($employee['deptname']); ?></td>
                </tr>
                <tr>
                    <td><strong>Position</strong></td>
                    <td><?php echo htmlspecialchars($employee['position_name']); ?></td>
                </tr>
            </table>

            <h6>Salary Calculation Breakdown</h6>
            <table class="table table-sm table-bordered">
                <tr>
                    <td>Basic Salary</td>
                    <td class="numeric-cell"><?php echo number_format($basic_salary, 2); ?></td>
                </tr>
                <tr>
                    <td>Overtime Pay (<?php echo number_format($total_overtime_hours, 2); ?> hrs @ <?php echo number_format($OVERTIME_RATE_PER_HOUR, 2); ?>/hr)</td>
                    <td class="numeric-cell">+ <?php echo number_format($overtime_pay, 2); ?></td>
                </tr>
                <tr>
                    <td>Deductions (<?php echo ($DEDUCTION_PERCENTAGE * 100); ?>%)</td>
                    <td class="numeric-cell">- <?php echo number_format($deductions, 2); ?></td>
                </tr>
                <tr class="table-light fw-bold">
                    <td>Total Salary</td>
                    <td class="numeric-cell"><?php echo number_format($total_salary, 2); ?></td>
                </tr>
            </table>

            <h6 class="mt-4">Overtime Records for <?php echo date("F Y", strtotime($month_sql . "-01")); ?></h6>
            <table class="table table-sm table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Start Time</th>
                        <th>End Time</th>
                        <th class="text-end">Hours Worked</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($ot_records_result) > 0): ?>
                        <?php while($ot_record = mysqli_fetch_assoc($ot_records_result)): ?>
                            <tr>
                                <td><?php echo $ot_record['date']; ?></td>
                                <td><?php echo date("g:i A", strtotime($ot_record['start_time'])); ?></td>
                                <td><?php echo date("g:i A", strtotime($ot_record['end_time'])); ?></td>
                                <td class="text-end"><?php echo number_format($ot_record['hours_worked'], 2); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted">No overtime records found for this month.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="text-center mt-4">
        <?php
            $back_link_params = http_build_query(['year' => $filter_year, 'month' => $filter_month_num]);
        ?>
        <a href="salary-list.php?<?php echo $back_link_params; ?>" class="btn btn-dark">Back to List</a>
    </div>
</div>

</body>
</html>