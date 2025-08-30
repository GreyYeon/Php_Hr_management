<?php
session_start();
include 'db.php';
$activePage = 'overtime';

// --- Overtime data အားလုံးကို တစ်ကြိမ်တည်းရယူပါ (JavaScript ဖြင့် စီစစ်ရန်) ---
$dataQuery = "SELECT o.*, e.emp_name, d.deptname 
              FROM overtime o
              LEFT JOIN employee_tbl e ON o.empid = e.id
              LEFT JOIN department_tbl d ON e.deptid = d.id
              ORDER BY o.date DESC, o.start_time DESC";
$result = mysqli_query($con, $dataQuery);

// --- Filter dropdown များအတွက် data ရယူပါ ---
$employees_result = mysqli_query($con, "SELECT id, emp_name FROM employee_tbl ORDER BY emp_name");
$departments_result = mysqli_query($con, "SELECT DISTINCT deptname FROM department_tbl WHERE deptname IS NOT NULL ORDER BY deptname");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Overtime Records</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        th[data-sort="no"] { cursor: pointer; }
        th[data-sort="no"]::after { content: ' \2195'; font-size: 0.8em; color: #aaa; }
        .pagination .page-item .page-link { background-color: white !important; color: black !important; border-color: black !important; }
        .pagination .page-item.active .page-link { background-color: black !important; color: white !important; }
        .pagination .page-item.disabled .page-link { pointer-events: none; }
    </style>
</head>
<body>

<?php include 'leftbar.php'; ?>

<div class="container mt-4">
    <h4 class="mb-3">Overtime Records</h4>

    <div class="p-4 border bg-white rounded">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="d-flex gap-2">
                <select id="empFilter" class="form-select" style="width: 200px;">
                    <option value="">All Employees</option>
                    <?php while ($emp = mysqli_fetch_assoc($employees_result)): ?>
                        <option value="<?php echo $emp['id']; ?>"><?php echo htmlspecialchars($emp['emp_name']); ?></option>
                    <?php endwhile; ?>
                </select>
                <select id="deptFilter" class="form-select" style="width: 200px;">
                    <option value="">All Departments</option>
                     <?php while ($dept = mysqli_fetch_assoc($departments_result)): ?>
                        <option value="<?php echo htmlspecialchars($dept['deptname']); ?>"><?php echo htmlspecialchars($dept['deptname']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div style="width: 300px;">
                <input type="text" id="liveSearchInput" class="form-control" placeholder="Search anything in table...">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th data-sort="no">No</th>
                        <th>Employee</th>
                        <th>Department</th>
                        <th>Date</th>
                        <th>Start Time</th>
                        <th>End Time</th>
                        <th class="text-end">Hours Worked</th>
                        <th style="width: 150px;">Actions</th>
                    </tr>
                </thead>
                <tbody id="overtimeTableBody">
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php 
                        $serial_no = 1;
                        while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr data-empid="<?php echo $row['empid']; ?>" data-dept="<?php echo htmlspecialchars($row['deptname']); ?>">
                                <td><?php echo $serial_no++; ?></td>
                                <td><?php echo htmlspecialchars($row['emp_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['deptname']); ?></td>
                                <td><?php echo $row['date']; ?></td>
                                <td><?php echo date("g:i A", strtotime($row['start_time'])); ?></td>
                                <td><?php echo date("g:i A", strtotime($row['end_time'])); ?></td>
                                <td class="text-end"><?php echo number_format($row['hours_worked'], 2); ?></td>
                                <td>
                                    <a href="edit-overtime.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-dark">Edit</a>
                                    <a href="delete-overtime.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="8" class="text-center text-muted">No overtime records found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-end mt-3">
            <nav>
                <ul class="pagination" id="paginationControls">
                    </ul>
            </nav>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // --- 1. Element များကို ရယူပါ ---
    const searchInput = document.getElementById('liveSearchInput');
    const empFilter = document.getElementById('empFilter');
    const deptFilter = document.getElementById('deptFilter');
    const tableBody = document.getElementById('overtimeTableBody');
    const paginationControls = document.getElementById('paginationControls');
    const sortableHeader = document.querySelector('th[data-sort="no"]');
    
    // table မှ row အားလုံးကို array အဖြစ် သိမ်းထားပါ
    const allRows = Array.from(tableBody.querySelectorAll('tr'));
    
    // --- 2. State Management ---
    let currentPage = 1;
    const rowsPerPage = 8; // တစ်မျက်နှာတွင် ၈ ကြောင်းပြရန်
    let sortDirection = 'asc';

    // --- 3. Table နှင့် Pagination ကို ပြသရန် Main Function ---
    function render() {
        // A. Data များကို စစ်ထုတ်ပါ (Filter)
        const searchVal = searchInput.value.toLowerCase();
        const empVal = empFilter.value;
        const deptVal = deptFilter.value;

        let filteredRows = allRows.filter(row => {
            const rowText = row.textContent.toLowerCase();
            const rowEmpId = row.dataset.empid;
            const rowDept = row.dataset.dept;
            
            const matchesSearch = rowText.includes(searchVal);
            const matchesEmp = !empVal || rowEmpId === empVal;
            const matchesDept = !deptVal || rowDept === deptVal;
            
            return matchesSearch && matchesEmp && matchesDept;
        });

        // B. Data များကို စီရန် (Sort)
        filteredRows.sort((a, b) => {
            const a_val = parseInt(a.children[0].textContent, 10);
            const b_val = parseInt(b.children[0].textContent, 10);
            if (sortDirection === 'asc') return a_val - b_val;
            return b_val - a_val;
        });

        // C. စာမျက်နှာများခွဲပါ (Paginate)
        const totalPages = Math.ceil(filteredRows.length / rowsPerPage);
        currentPage = Math.min(currentPage, totalPages) || 1; 
        const start = (currentPage - 1) * rowsPerPage;
        const paginatedRows = filteredRows.slice(start, start + rowsPerPage);

        // D. Data များကို table ထဲတွင် ပြသပါ
        tableBody.innerHTML = '';
        if (paginatedRows.length > 0) {
            paginatedRows.forEach(row => tableBody.appendChild(row));
        } else {
            tableBody.innerHTML = '<tr><td colspan="8" class="text-center text-muted">No matching records found.</td></tr>';
        }

        // E. Pagination ခလုတ်များကို ပြသပါ
        renderPagination(totalPages);
    }
    
    function renderPagination(totalPages) {
        paginationControls.innerHTML = '';
        if (totalPages <= 1) return;

        // Previous button
        const prevLi = document.createElement('li');
        prevLi.className = `page-item ${currentPage === 1 ? 'disabled' : ''}`;
        prevLi.innerHTML = `<a class="page-link" href="#" data-page="${currentPage - 1}">Previous</a>`;
        paginationControls.appendChild(prevLi);

        // Page number buttons
        for (let i = 1; i <= totalPages; i++) {
            const pageLi = document.createElement('li');
            pageLi.className = `page-item ${i === currentPage ? 'active' : ''}`;
            pageLi.innerHTML = `<a class="page-link" href="#" data-page="${i}">${i}</a>`;
            paginationControls.appendChild(pageLi);
        }

        // Next button
        const nextLi = document.createElement('li');
        nextLi.className = `page-item ${currentPage === totalPages ? 'disabled' : ''}`;
        nextLi.innerHTML = `<a class="page-link" href="#" data-page="${currentPage + 1}">Next</a>`;
        paginationControls.appendChild(nextLi);
    }

    // --- 4. Event Listeners ---
    searchInput.addEventListener('input', () => { currentPage = 1; render(); });
    empFilter.addEventListener('change', () => { currentPage = 1; render(); });
    deptFilter.addEventListener('change', () => { currentPage = 1; render(); });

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

    // --- 5. စာမျက်နှာစဖွင့်ဖွင့်ချင်း render() ကို အလုပ်လုပ်စေပါ ---
    render();
});
</script>

</body>
</html>