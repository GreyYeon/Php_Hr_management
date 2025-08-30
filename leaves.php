<?php
session_start();
include 'db.php';
$activePage = 'leaves';

// --- Get ALL leave data ---
// JavaScript will handle filtering, sorting, and pagination.
$query = "
    SELECT l.*, e.emp_name
    FROM leave_tbl l
    LEFT JOIN employee_tbl e ON l.empid = e.id
    ORDER BY l.id DESC
";
$result = mysqli_query($con, $query);

// Get distinct leave types and statuses for filter dropdowns
$leave_types_result = mysqli_query($con, "SELECT DISTINCT leave_type FROM leave_tbl ORDER BY leave_type");
$statuses_result = mysqli_query($con, "SELECT DISTINCT status FROM leave_tbl ORDER BY status");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Leave Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        th[data-sort] {
            cursor: pointer;
        }
        th[data-sort]::after {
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
            pointer-events: none;
        }
        /* Status Badge Styles */
        .badge.status-approved { background-color: #d1e7dd; color: #0f5132; border: 1px solid #badbcc; }
        .badge.status-pending { background-color: #fff3cd; color: #664d03; border: 1px solid #ffecb5; }
        .badge.status-rejected { background-color: #f8d7da; color: #842029; border: 1px solid #f5c2c7; }
    </style>
</head>
<body>

<?php include 'leftbar.php'; ?>

<div class="container mt-4">
    <h4 class="mb-3">Leave Management</h4>

    <!-- Main container for filters, table, and pagination -->
    <div class="p-4 border bg-white rounded">
        
        <!-- Filters and Search Bar -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="d-flex gap-2">
                <select id="typeFilter" class="form-select" style="width: 200px;">
                    <option value="">All Leave Types</option>
                    <?php while ($type = mysqli_fetch_assoc($leave_types_result)): ?>
                        <option value="<?php echo htmlspecialchars($type['leave_type']); ?>"><?php echo htmlspecialchars($type['leave_type']); ?></option>
                    <?php endwhile; ?>
                </select>
                <select id="statusFilter" class="form-select" style="width: 200px;">
                    <option value="">All Statuses</option>
                    <?php while ($status = mysqli_fetch_assoc($statuses_result)): ?>
                        <option value="<?php echo htmlspecialchars($status['status']); ?>"><?php echo ucfirst(htmlspecialchars($status['status'])); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div style="width: 300px;">
                <input type="text" id="liveSearchInput" class="form-control" placeholder="Search anything...">
            </div>
        </div>

        <!-- Leave Records Table -->
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th data-sort="no" style="width: 80px;">No</th>
                        <th data-sort="employee">Employee</th>
                        <th>Leave Type</th>
                        <th>Dates</th>
                        <th>Days</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th style="width: 210px;">Actions</th>
                    </tr>
                </thead>
                <tbody id="leavesTableBody">
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php 
                        $serial_no = 1;
                        while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr data-type="<?php echo htmlspecialchars($row['leave_type']); ?>" data-status="<?php echo htmlspecialchars($row['status']); ?>">
                                <td><?php echo $serial_no++; ?></td>
                                <td><?php echo htmlspecialchars($row['emp_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['leave_type']); ?></td>
                                <td><?php echo $row['startdate'] . ' to ' . $row['enddate']; ?></td>
                                <td>
                                    <?php
                                    $start = new DateTime($row['startdate']);
                                    $end = new DateTime($row['enddate']);
                                    echo ($start->diff($end)->days + 1);
                                    ?>
                                </td>
                                <td><?php echo htmlspecialchars($row['reason']); ?></td>
                                <td>
                                    <span class="badge status-<?php echo $row['status']; ?>">
                                        <?php echo ucfirst($row['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($row['status'] === 'pending'): ?>
                                        <a href="approve-leave.php?id=<?php echo $row['id']; ?>&action=approve" class="btn btn-sm btn-outline-dark">Approve</a>
                                        <a href="approve-leave.php?id=<?php echo $row['id']; ?>&action=reject" class="btn btn-sm btn-outline-dark">Reject</a>
                                    <?php endif; ?>
                                    <a href="delete-leave.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this leave record?')">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="8" class="text-center text-muted">No leave records found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-end mt-3">
            <nav>
                <ul class="pagination" id="paginationControls"></ul>
            </nav>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // --- 1. Get Elements ---
    const searchInput = document.getElementById('liveSearchInput');
    const typeFilter = document.getElementById('typeFilter');
    const statusFilter = document.getElementById('statusFilter');
    const tableBody = document.getElementById('leavesTableBody');
    const paginationControls = document.getElementById('paginationControls');
    const sortableHeaders = document.querySelectorAll('th[data-sort]');
    
    const allRows = Array.from(tableBody.querySelectorAll('tr'));
    
    // --- 2. State Management ---
    let currentPage = 1;
    const rowsPerPage = 8;
    let sortColumn = 'no';
    let sortDirection = 'asc';

    // --- 3. Main Render Function ---
    function render() {
        // A. Filter data
        const searchVal = searchInput.value.toLowerCase();
        const typeVal = typeFilter.value;
        const statusVal = statusFilter.value;

        let filteredRows = allRows.filter(row => {
            const rowText = row.textContent.toLowerCase();
            const rowType = row.dataset.type;
            const rowStatus = row.dataset.status;

            const matchesSearch = rowText.includes(searchVal);
            const matchesType = !typeVal || rowType === typeVal;
            const matchesStatus = !statusVal || rowStatus === statusVal;

            return matchesSearch && matchesType && matchesStatus;
        });

        // B. Sort data
        filteredRows.sort((a, b) => {
            const colMap = { no: 0, employee: 1 };
            const colIndex = colMap[sortColumn];
            
            const a_val = a.children[colIndex].textContent.trim();
            const b_val = b.children[colIndex].textContent.trim();
            
            let comparison = 0;
            if (sortColumn === 'no') {
                comparison = parseInt(a_val, 10) - parseInt(b_val, 10);
            } else {
                comparison = a_val.localeCompare(b_val);
            }
            
            return comparison * (sortDirection === 'asc' ? 1 : -1);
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
            paginatedRows.forEach(row => tableBody.appendChild(row));
        } else {
            tableBody.innerHTML = '<tr><td colspan="8" class="text-center text-muted">No matching records found.</td></tr>';
        }

        // E. Render pagination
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

    // --- 4. Event Listeners ---
    searchInput.addEventListener('input', () => { currentPage = 1; render(); });
    typeFilter.addEventListener('change', () => { currentPage = 1; render(); });
    statusFilter.addEventListener('change', () => { currentPage = 1; render(); });

    sortableHeaders.forEach(header => {
        header.addEventListener('click', () => {
            const column = header.dataset.sort;
            if (sortColumn === column) {
                sortDirection = (sortDirection === 'asc') ? 'desc' : 'asc';
            } else {
                sortColumn = column;
                sortDirection = 'asc';
            }
            render();
        });
    });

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
