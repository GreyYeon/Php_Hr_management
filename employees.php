<?php
session_start();
include 'db.php';
$activePage = 'employees';

// --- Get ALL employee data ---
// We will handle search, sort, and pagination with JavaScript
$dataQuery = "
    SELECT e.id, e.emp_name, e.dob, d.deptname, p.position_name, e.phone, e.email
    FROM employee_tbl e
    LEFT JOIN department_tbl d ON e.deptid = d.id
    LEFT JOIN position_tbl p ON e.position_id = p.id
    ORDER BY e.id ASC -- Default load order
";
$result = mysqli_query($con, $dataQuery);

// --- Get data for filter dropdowns ---
$departments_result = mysqli_query($con, "SELECT DISTINCT deptname FROM department_tbl WHERE deptname IS NOT NULL ORDER BY deptname");
$positions_result = mysqli_query($con, "SELECT DISTINCT position_name FROM position_tbl WHERE position_name IS NOT NULL ORDER BY position_name");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Employees</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <style>
        /* Style for the sortable 'No' column header */
        th[data-sort="no"] {
            cursor: pointer;
        }
        th[data-sort="no"]::after {
            content: ' \2195'; /* Up-down arrow */
            font-size: 0.8em;
            color: #aaa;
        }
        .pagination .page-item .page-link {
            background-color: white !important;
            color: black !important;
            border-color: black !important;
        }
        .pagination .page-item.active .page-link {
            background-color: black !important;
            color: white !important;
        }
        .pagination .page-item.disabled .page-link {
            color: #6c757d !important;
            background-color: #f8f9fa !important;
            border-color: #dee2e6 !important;
            pointer-events: none; /* Make it unclickable */
        }
    </style>
</head>
<body>

<?php include 'leftbar.php'; ?>

<div class="container mt-4">
    <h4 class="mb-3">Employees</h4>

    <!-- Main container for filters, table, and pagination -->
    <div class="p-4 border bg-white rounded">
        
        <!-- JavaScript Filters -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="d-flex gap-2">
                <select id="deptFilter" class="form-select" style="width: 200px;">
                    <option value="">All Departments</option>
                    <?php while ($dept = mysqli_fetch_assoc($departments_result)): ?>
                        <option value="<?php echo htmlspecialchars($dept['deptname']); ?>"><?php echo htmlspecialchars($dept['deptname']); ?></option>
                    <?php endwhile; ?>
                </select>
                <select id="posFilter" class="form-select" style="width: 200px;">
                    <option value="">All Positions</option>
                     <?php while ($pos = mysqli_fetch_assoc($positions_result)): ?>
                        <option value="<?php echo htmlspecialchars($pos['position_name']); ?>"><?php echo htmlspecialchars($pos['position_name']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div style="width: 300px;">
                <input type="text" id="liveSearchInput" class="form-control" placeholder="Search anything in table...">
            </div>
        </div>

        <!-- Results Table -->
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th data-sort="no">No</th>
                        <th>Name</th>
                        <th>DOB</th>
                        <th>Department</th>
                        <th>Position</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th style="width: 140px;">Action</th>
                    </tr>
                </thead>
                <tbody id="employeeTableBody">
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php 
                        $serial_no = 1;
                        while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr 
                                data-dept="<?php echo htmlspecialchars($row['deptname']); ?>"
                                data-pos="<?php echo htmlspecialchars($row['position_name']); ?>">
                                
                                <td><?php echo $serial_no++; ?></td> <!-- Add serial number directly -->
                                <td><?php echo htmlspecialchars($row['emp_name']); ?></td>
                                <td><?php echo $row['dob']; ?></td>
                                <td><?php echo htmlspecialchars($row['deptname']); ?></td>
                                <td><?php echo htmlspecialchars($row['position_name']); ?></td>
                                <td><?php echo $row['phone']; ?></td>
                                <td><?php echo $row['email']; ?></td>
                                <td>
                                    <a href="edit-employee.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                                    <a href="delete-employee.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure to delete this employee?')">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted">No employees found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- JavaScript Pagination -->
        <div class="d-flex justify-content-end mt-3">
            <nav>
                <ul class="pagination" id="paginationControls">
                    <!-- Pagination buttons will be generated by JS -->
                </ul>
            </nav>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // --- 1. Get Elements ---
    const searchInput = document.getElementById('liveSearchInput');
    const deptFilter = document.getElementById('deptFilter');
    const posFilter = document.getElementById('posFilter');
    const tableBody = document.getElementById('employeeTableBody');
    const paginationControls = document.getElementById('paginationControls');
    const sortableHeader = document.querySelector('th[data-sort="no"]');
    
    const allRows = Array.from(tableBody.querySelectorAll('tr'));
    
    // --- 2. State Management ---
    let currentPage = 1;
    const rowsPerPage = 8;
    let sortDirection = 'asc';

    // --- 3. Main Function to Render Table & Pagination ---
    function render() {
        // A. Filter data
        const searchVal = searchInput.value.toLowerCase();
        const deptVal = deptFilter.value;
        const posVal = posFilter.value;

        let filteredRows = allRows.filter(row => {
            const rowText = row.textContent.toLowerCase();
            const rowDept = row.dataset.dept;
            const rowPos = row.dataset.pos;
            const matchesSearch = rowText.includes(searchVal);
            const matchesDept = !deptVal || rowDept === deptVal;
            const matchesPos = !posVal || rowPos === posVal;
            return matchesSearch && matchesDept && matchesPos;
        });

        // B. Sort data (Only by 'No' column)
        filteredRows.sort((a, b) => {
            const a_val = parseInt(a.children[0].textContent, 10);
            const b_val = parseInt(b.children[0].textContent, 10);
            if (a_val < b_val) return sortDirection === 'asc' ? -1 : 1;
            if (a_val > b_val) return sortDirection === 'asc' ? 1 : -1;
            return 0;
        });

        // C. Paginate data
        const totalPages = Math.ceil(filteredRows.length / rowsPerPage);
        currentPage = Math.min(currentPage, totalPages) || 1; 
        const start = (currentPage - 1) * rowsPerPage;
        const end = start + rowsPerPage;
        const paginatedRows = filteredRows.slice(start, end);

        // D. Display data
        tableBody.innerHTML = '';
        if (paginatedRows.length > 0) {
            paginatedRows.forEach(row => {
                tableBody.appendChild(row);
            });
        } else {
            tableBody.innerHTML = '<tr><td colspan="8" class="text-center text-muted">No matching records found.</td></tr>';
        }

        // E. Render pagination controls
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
    deptFilter.addEventListener('change', () => { currentPage = 1; render(); });
    posFilter.addEventListener('change', () => { currentPage = 1; render(); });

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

    // --- 5. Initial Render ---
    render();
});
</script>

</body>
</html>
