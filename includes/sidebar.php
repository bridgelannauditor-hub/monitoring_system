<div class="container-fluid">
    <div class="row">
        <nav class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
            <div class="position-sticky pt-3">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">
                            <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                        </a>
                    </li>
                    <?php if($_SESSION['user_role'] == 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="manage_users.php">
                                <i class="fas fa-users me-2"></i> Manage Users
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="manage_violations.php">
                                <i class="fas fa-exclamation-triangle me-2"></i> Violations
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="cases.php">
                                <i class="fas fa-folder-open me-2"></i> Conduct Cases
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="appeals.php">
                                <i class="fas fa-gavel me-2"></i> Appeals
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="major_offenses.php">
                                <i class="fas fa-balance-scale me-2"></i> Major Offenses
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="reports.php">
                                <i class="fas fa-chart-bar me-2"></i> Reports
                            </a>
                        </li>
                    <?php elseif($_SESSION['user_role'] == 'staff'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="submit_slip.php">
                                <i class="fas fa-pen me-2"></i> Submit Violation Slip
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="view_slips.php">
                                <i class="fas fa-list me-2"></i> My Slips
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="my_tasks.php">
                                <i class="fas fa-tasks me-2"></i> My Tasks
                            </a>
                        </li>
                    <?php elseif($_SESSION['user_role'] == 'student'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="reports.php">
                                <i class="fas fa-flag me-2"></i> Report Violation
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="my_cases.php">
                                <i class="fas fa-folder me-2"></i> My Cases
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="appeals.php">
                                <i class="fas fa-comment me-2"></i> My Appeals
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </nav>
        
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2"><?php echo $page_title ?? 'Dashboard'; ?></h1>
            </div>