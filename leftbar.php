<!-- leftbar.php -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<?php if (!isset($activePage)) $activePage = ''; ?>

<!-- Topbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">HR Management System</a>
        
        <!-- Add this user info section -->
        <?php if(isset($_SESSION['aid'])): ?>
        <div class="text-white ms-auto me-3">
            <i class="fas fa-user me-1"></i>
            <?php 
                $user_id = $_SESSION['aid'];
                $user_query = mysqli_query($con, "SELECT name, email FROM login_tbl WHERE id = $user_id");
                $user_data = mysqli_fetch_assoc($user_query);
                
                echo htmlspecialchars($user_data['name']);
                echo ' <span class="text-muted mx-2">|</span> ';
                echo htmlspecialchars($user_data['email']);
            ?>
        </div>
        <?php endif; ?>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
    </div>
</nav>

<!-- Sidebar -->
<div class="d-flex fixed-top" style="padding-top: 56px;">
    <nav class="bg-light border-end" id="sidebarMenu" style="width: 250px; height: 100vh;">
        <div class="p-3">
            <ul class="nav flex-column" id="side-menu">

                <!-- Dashboard -->
                <li class="nav-item">
                    <a class="nav-link <?php echo $activePage === 'dashboard' ? 'active bg-white text-dark' : 'text-dark'; ?>" href="dashboard.php">
                        <i class="fa fa-gauge fa-fw me-2"></i> Dashboard
                    </a>
                </li>

                <!-- Employees Menu -->
                <li class="nav-item">
                    <a class="nav-link text-dark" data-bs-toggle="collapse" href="#collapseEmployees" role="button" aria-expanded="false" aria-controls="collapseEmployees">
                        <i class="fa fa-users fa-fw me-2"></i> Employees
                        <i class="fa fa-caret-down float-end"></i>
                    </a>
                    <div class="collapse ps-3 <?php echo $activePage === 'employees' ? 'show' : ''; ?>" id="collapseEmployees">
                        <ul class="nav flex-column">
                            <li><a href="employees.php" class="nav-link text-dark">View Employees</a></li>
                            <li><a href="add-employee.php" class="nav-link text-dark">Add Employee</a></li>
                        </ul>
                    </div>
                </li>

                <!-- Departments Menu -->
                <li class="nav-item">
                    <a class="nav-link text-dark" data-bs-toggle="collapse" href="#collapseDepartments" role="button" aria-expanded="false" aria-controls="collapseDepartments">
                        <i class="fa fa-building fa-fw me-2"></i> Departments
                        <i class="fa fa-caret-down float-end"></i>
                    </a>
                    <div class="collapse ps-3 <?php echo $activePage === 'departments' ? 'show' : ''; ?>" id="collapseDepartments">
                        <ul class="nav flex-column">
                            <li><a href="departments.php" class="nav-link text-dark">View Departments</a></li>
                            <li><a href="add-department.php" class="nav-link text-dark">Add Department</a></li>
                        </ul>
                    </div>
                </li>

                <!-- Position -->
                <li class="nav-item">
                    <a class="nav-link text-dark" data-bs-toggle="collapse" href="#collapsePositions" role="button">
                        <i class="fa fa-briefcase fa-fw me-2"></i> Positions
                        <i class="fa fa-caret-down float-end"></i>
                    </a>
                    <div class="collapse ps-3 <?php echo $activePage === 'positions' ? 'show' : ''; ?>" id="collapsePositions">
                        <ul class="nav flex-column">
                            <li><a href="positions.php" class="nav-link text-dark">View Positions</a></li>
                            <li><a href="add-position.php" class="nav-link text-dark">Add Position</a></li>
                        </ul>
                    </div>
                </li>

                <!-- Leaves Menu -->
                <li class="nav-item">
                    <a class="nav-link text-dark" data-bs-toggle="collapse" href="#collapseLeaves" role="button">
                        <i class="fa fa-calendar-days fa-fw me-2"></i> Leaves
                        <i class="fa fa-caret-down float-end"></i>
                    </a>
                    <div class="collapse ps-3 <?= $activePage === 'leaves' ? 'show' : '' ?>" id="collapseLeaves">
                        <ul class="nav flex-column">
                            <li><a href="leaves.php" class="nav-link text-dark">Manage Leaves</a></li>
                            <li><a href="submit-leave.php" class="nav-link text-dark">Submit Leave</a></li>
                        </ul>
                    </div>
                </li>

                <!-- Overtime Menu -->
                <li class="nav-item">
                    <a class="nav-link text-dark" data-bs-toggle="collapse" href="#collapseOvertime" role="button">
                        <i class="fa fa-clock fa-fw me-2"></i> Overtime
                        <i class="fa fa-caret-down float-end"></i>
                    </a>
                    <div class="collapse ps-3 <?= $activePage === 'overtime' ? 'show' : '' ?>" id="collapseOvertime">
                        <ul class="nav flex-column">
                            <li><a href="overtime.php" class="nav-link text-dark">View Overtime</a></li>
                            <li><a href="add-overtime.php" class="nav-link text-dark">Add Overtime</a></li>
                        </ul>
                    </div>
                </li>

                <!-- Salary Menu -->
                <li class="nav-item">
                    <a class="nav-link <?php echo $activePage === 'salary' ? 'active bg-white text-dark' : 'text-dark'; ?>" href="salary-list.php">
                        <i class="fa fa-money-bill-wave fa-fw me-2"></i> Salary
                    </a>
                </li>

                <!-- Logout -->
                <li class="nav-item">
                    <a class="nav-link text-dark" href="logout.php">
                        <i class="fa fa-sign-out-alt fa-fw me-2"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </nav>