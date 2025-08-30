<?php
session_start();
include 'db.php';
$activePage = 'salary';

// --- 1. Year နှင့် Month Filter သတ်မှတ်ရန် ---
$current_year = date('Y');
$current_month = date('m');

$filter_year = isset($_GET['year']) ? $_GET['year'] : $current_year;
$filter_month_num = isset($_GET['month']) ? $_GET['month'] : $current_month;

$filter_month_sql = $filter_year . '-' . str_pad($filter_month_num, 2, '0', STR_PAD_LEFT);

// --- 2. ရွေးချယ်ထားသော လ/နှစ် တွင် အချိန်ပိုမှတ်တမ်းရှိမရှိ စစ်ဆေးရန် ---
$activity_check_query = "SELECT COUNT(*) as record_count FROM overtime WHERE DATE_FORMAT(date, '%Y-%m') = '$filter_month_sql'";
$activity_result = mysqli_query($con, $activity_check_query);
$activity_data = mysqli_fetch_assoc($activity_result);
$has_activity = $activity_data['record_count'] > 0;

$salary_data = []; // Array ကို အလွတ်ဖြင့် စတင်ပါ

// --- အချိန်ပိုမှတ်တမ်း အနည်းဆုံးတစ်ခုရှိမှသာ လစာတွက်ချက်မှုကို ဆက်လုပ်ပါ ---
if ($has_activity) {
    // --- 3. ဝန်ထမ်းအားလုံး၏ အချက်အလက်များကို ရယူပါ ---
    $query = "SELECT 
                e.id as empid, 
                e.emp_name, 
                p.position_name, 
                p.salary as basic_salary, 
                d.deptname 
              FROM employee_tbl e
              LEFT JOIN position_tbl p ON e.position_id = p.id
              LEFT JOIN department_tbl d ON e.deptid = d.id
              ORDER BY e.emp_name ASC";
    $employees_result = mysqli_query($con, $query);

    $OVERTIME_RATE_PER_HOUR = 1000.00;
    $DEDUCTION_PERCENTAGE = 0.05;

    // --- 4. ဝန်ထမ်းတစ်ဦးချင်းစီအတွက် လစာတွက်ချက်ပါ ---
    while ($employee = mysqli_fetch_assoc($employees_result)) {
        $empid = $employee['empid'];
        
        // [အရေးကြီး] SUM(hours_worked) ကို အသုံးပြုပြီး overtime နာရီ စုစုပေါင်းကို တွက်ချက်ပါ
        $ot_query_string = "SELECT SUM(hours_worked) as total_hours 
                            FROM overtime 
                            WHERE empid = $empid AND DATE_FORMAT(date, '%Y-%m') = '$filter_month_sql'";
        $ot_result = mysqli_query($con, $ot_query_string);
        $ot_data = mysqli_fetch_assoc($ot_result);
        $overtime_hours = $ot_data['total_hours'] ? (float)$ot_data['total_hours'] : 0;

        $basic_salary = (float)$employee['basic_salary'];
        $overtime_pay = $overtime_hours * $OVERTIME_RATE_PER_HOUR;
        $deductions = $basic_salary * $DEDUCTION_PERCENTAGE;
        $total_salary = ($basic_salary + $overtime_pay) - $deductions;

        $salary_data[] = [
            'empid' => $employee['empid'],
            'emp_name' => $employee['emp_name'],
            'deptname' => $employee['deptname'],
            'basic_salary' => $basic_salary,
            'overtime_hours' => $overtime_hours,
            'overtime_pay' => $overtime_pay,
            'deductions' => $deductions,
            'total_salary' => $total_salary
        ];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Salary List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .numeric-cell { text-align: right; font-family: monospace; }
        .pagination .page-item .page-link { background-color: white !important; color: black !important; border-color: black !important; }
        .pagination .page-item.active .page-link { background-color: black !important; color: white !important; }
        .pagination .page-item.disabled .page-link { pointer-events: none; }
        th[data-sort="no"] { cursor: pointer; }
        th[data-sort="no"]::after { content: ' \2195'; font-size: 0.8em; color: #aaa; }
    </style>
</head>
<body>

<?php include 'leftbar.php'; ?>

<div class="container mt-4">
    <h4 class="mb-3">Salary List</h4>
    
    <div class="p-4 border bg-white rounded">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <form method="GET" class="d-flex align-items-center gap-2">
                <select name="year" class="form-select" style="width: 120px;" onchange="this.form.submit()">
                    <?php for ($y = $current_year + 1; $y >= 2020; $y--): ?>
                        <option value="<?php echo $y; ?>" <?php if ($y == $filter_year) echo 'selected'; ?>><?php echo $y; ?></option>
                    <?php endfor; ?>
                </select>
                <select name="month" class="form-select" style="width: 150px;" onchange="this.form.submit()">
                    <?php for ($m = 1; $m <= 12; $m++): ?>
                        <option value="<?php echo $m; ?>" <?php if ($m == $filter_month_num) echo 'selected'; ?>>
                            <?php echo date('F', mktime(0, 0, 0, $m, 10)); ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </form>
            
            <div style="width: 300px;">
                <input type="text" id="liveSearchInput" class="form-control" placeholder="Search in table...">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th data-sort="no">No</th>
                        <th>Employee</th>
                        <th>Department</th>
                        <th class="text-end">Basic Salary</th>
                        <th class="text-end">Overtime Pay</th>
                        <th class="text-end">Deductions</th>
                        <th class="text-end">Total Salary</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="salaryTableBody">
                    <?php if (count($salary_data) > 0): ?>
                        <?php 
                        $serial_no = 1;
                        foreach ($salary_data as $row): ?>
                            <tr>
                                <td><?php echo $serial_no++; ?></td>
                                <td><?php echo htmlspecialchars($row['emp_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['deptname']); ?></td>
                                <td class="numeric-cell"><?php echo number_format($row['basic_salary'], 2); ?></td>
                                <td class="numeric-cell">
                                    <?php echo number_format($row['overtime_pay'], 2); ?>
                                    <small class="text-muted d-block">(<?php echo number_format($row['overtime_hours'], 2); ?> hrs)</small>
                                </td>
                                <td class="numeric-cell"><?php echo number_format($row['deductions'], 2); ?></td>
                                <td class="numeric-cell fw-bold"><?php echo number_format($row['total_salary'], 2); ?></td>
                                <td>
                                    <?php
                                        $view_link_params = http_build_query([
                                            'empid' => $row['empid'],
                                            'year' => $filter_year,
                                            'month' => $filter_month_num
                                        ]);
                                    ?>
                                    <a href="salary-details.php?<?php echo $view_link_params; ?>" class="btn btn-sm btn-outline-dark">View</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted">No salary data found for the selected month.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-end mt-3">
            <nav>
                <ul class="pagination" id="paginationControls"></ul>
            </nav>
        </div>
    </div>
</div>

<script>
    // JavaScript code does not need to be changed.
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('liveSearchInput');
        const tableBody = document.getElementById('salaryTableBody');
        const paginationControls = document.getElementById('paginationControls');
        const sortableHeader = document.querySelector('th[data-sort="no"]');
        const allRows = Array.from(tableBody.querySelectorAll('tr'));
        
        let currentPage = 1;
        const rowsPerPage = 8;
        let sortDirection = 'asc';

        function render() {
            const searchVal = searchInput.value.toLowerCase();
            let filteredRows = allRows.filter(row => row.textContent.toLowerCase().includes(searchVal));

            filteredRows.sort((a, b) => {
                const a_val = parseInt(a.children[0].textContent, 10);
                const b_val = parseInt(b.children[0].textContent, 10);
                return sortDirection === 'asc' ? a_val - b_val : b_val - a_val;
            });

            const totalPages = Math.ceil(filteredRows.length / rowsPerPage);
            currentPage = Math.min(currentPage, totalPages) || 1; 
            const start = (currentPage - 1) * rowsPerPage;
            const paginatedRows = filteredRows.slice(start, start + rowsPerPage);

            tableBody.innerHTML = '';
            if (paginatedRows.length > 0) {
                paginatedRows.forEach(row => tableBody.appendChild(row));
            } else {
                tableBody.innerHTML = `<tr><td colspan="8" class="text-center text-muted">${allRows.length === 0 ? 'No salary data found for the selected month.' : 'No matching records found.'}</td></tr>`;
            }

            renderPagination(totalPages);
        }
        
        function renderPagination(totalPages) {
            paginationControls.innerHTML = '';
            if (totalPages <= 1) return;

            const prevLi = document.createElement('li');
            prevLi.className = `page-item ${currentPage === 1 ? 'disabled' : ''}`;
            prevLi.innerHTML = `<a class="page-link" href="#" data-page="${currentPage - 1}">Previous</a>`;
            paginationControls.appendChild(prevLi);

            for (let i = 1; i <= totalPages; i++) {
                const pageLi = document.createElement('li');
                pageLi.className = `page-item ${i === currentPage ? 'active' : ''}`;
                pageLi.innerHTML = `<a class="page-link" href="#" data-page="${i}">${i}</a>`;
                paginationControls.appendChild(pageLi);
            }

            const nextLi = document.createElement('li');
            nextLi.className = `page-item ${currentPage === totalPages ? 'disabled' : ''}`;
            nextLi.innerHTML = `<a class="page-link" href="#" data-page="${currentPage + 1}">Next</a>`;
            paginationControls.appendChild(nextLi);
        }

        searchInput.addEventListener('input', () => { currentPage = 1; render(); });

        if (sortableHeader) {
            sortableHeader.addEventListener('click', () => {
                sortDirection = (sortDirection === 'asc') ? 'desc' : 'asc';
                render();
            });
        }

        paginationControls.addEventListener('click', (e) => {
            e.preventDefault();
            const target = e.target;
            if (target.tagName === 'A' && !target.parentElement.classList.contains('disabled')) {
                const page = parseInt(target.dataset.page, 10);
                if (page) {
                    currentPage = page;
                    render();
                }
            }
        });

        render();
    });
</script>

</body>
</html>