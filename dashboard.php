<?php
session_start();
include 'db.php';
$activePage = 'dashboard'; 

// --- Fetch Main Stats ---
$emp_count = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) AS total FROM employee_tbl"))['total'];
$dept_count = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) AS total FROM department_tbl"))['total'];
$pending_leaves_count = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) AS total FROM leave_tbl WHERE status = 'pending'"))['total'];

// --- Fetch Recent Leave Requests ---
$recent_leaves = mysqli_query($con, "
    SELECT l.*, e.emp_name 
    FROM leave_tbl l
    JOIN employee_tbl e ON l.empid = e.id 
    ORDER BY l.id DESC 
    LIMIT 5
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .stat-box a {
            text-decoration: none;
            color: inherit;
        }
        .stat-box .stat-item {
            transition: background-color 0.2s ease-in-out, transform 0.2s ease-in-out;
        }
        .stat-box .stat-item:hover {
            transform: translateY(-3px);
            background-color: #f8f9fa; /* light grey on hover */
        }
        /* Status Badge Styles from leaves.php */
        .badge.status-approved { background-color: #d1e7dd; color: #0f5132; border: 1px solid #badbcc; }
        .badge.status-pending { background-color: #fff3cd; color: #664d03; border: 1px solid #ffecb5; }
        .badge.status-rejected { background-color: #f8d7da; color: #842029; border: 1px solid #f5c2c7; }
    </style>
</head>
<body class="bg-light">

<?php include 'leftbar.php'; ?>

<div class="container mt-4">
    <h4 class="mb-3">Dashboard</h4>

    <div class="p-4 border bg-white rounded">
        
        <?php if(isset($_SESSION['aid'])): ?>
            <?php
                $user_id = $_SESSION['aid'];
                $user_query = mysqli_query($con, "SELECT name FROM login_tbl WHERE id = $user_id");
                $user_data = mysqli_fetch_assoc($user_query);
            ?>
            <div class="alert alert-light border mb-4">
                <strong>Welcome, <?php echo htmlspecialchars($user_data['name']); ?>!</strong>
                <p class="mb-0">Today is <?php echo date('F j, Y'); ?></p>
            </div>
        <?php endif; ?>

        <div class="row g-4 mb-4 stat-box">
            <div class="col-md-4">
                <a href="employees.php">
                    <div class="d-flex align-items-center border p-3 rounded h-100 stat-item">
                        <i class="fas fa-users fa-3x text-muted me-3"></i>
                        <div>
                            <h6 class="fw-semibold mb-0 text-secondary">Total Employees</h6>
                            <p class="fs-2 mb-0"><?php echo $emp_count; ?></p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="departments.php">
                    <div class="d-flex align-items-center border p-3 rounded h-100 stat-item">
                        <i class="fas fa-building fa-3x text-muted me-3"></i>
                        <div>
                            <h6 class="fw-semibold mb-0 text-secondary">Total Departments</h6>
                            <p class="fs-2 mb-0"><?php echo $dept_count; ?></p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="leaves.php">
                    <div class="d-flex align-items-center border p-3 rounded h-100 stat-item">
                        <i class="fas fa-calendar-alt fa-3x text-muted me-3"></i>
                        <div>
                            <h6 class="fw-semibold mb-0 text-secondary">Pending Leaves</h6>
                            <p class="fs-2 mb-0"><?php echo $pending_leaves_count; ?></p>
                        </div>
                    </div>
                </a>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header bg-white fw-bold">
                Recent Leave Requests
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="ps-3">Employee</th>
                            <th>Leave Type</th>
                            <th>Start Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($recent_leaves) > 0): ?>
                            <?php while($leave = mysqli_fetch_assoc($recent_leaves)): ?>
                            <tr>
                                <td class="ps-3"><?php echo htmlspecialchars($leave['emp_name']); ?></td>
                                <td><?php echo htmlspecialchars($leave['leave_type']); ?></td>
                                <td><?php echo $leave['startdate']; ?></td>
                                <td>
                                    <span class="badge status-<?php echo $leave['status']; ?> fw-normal">
                                        <?php echo ucfirst($leave['status']); ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted p-4">No recent leave requests found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div> </div>

</body>
</html>