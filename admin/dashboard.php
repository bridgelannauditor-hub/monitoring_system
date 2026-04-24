<?php
// Define page title
$page_title = 'Admin Dashboard';

// Set role-based path
$role = 'admin';
$base_path = dirname(__DIR__);

// Include header and sidebar with correct paths
require_once $base_path . '/includes/header.php';
require_once $base_path . '/includes/sidebar.php';

// Get statistics - Updated to match your actual table structure
$stats_query = "
    SELECT 
        (SELECT COUNT(*) FROM users WHERE role = 'student' AND is_active = true) as total_students,
        (SELECT COUNT(*) FROM users WHERE role = 'staff' AND is_active = true) as total_staff,
        (SELECT COUNT(*) FROM users WHERE is_active = false) as pending_approvals
";
$stats = $db->query($stats_query)->fetch(PDO::FETCH_ASSOC);

// Recent registrations
$recent_query = "
    SELECT user_id, first_name, last_name, email, role, is_active, created_at
    FROM users 
    ORDER BY created_at DESC 
    LIMIT 5
";
$recent_users = $db->query($recent_query)->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <h1 class="h3 mb-4">Admin Dashboard</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3 mb-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Total Students</h6>
                            <h2 class="mb-0"><?php echo $stats['total_students']; ?></h2>
                        </div>
                        <i class="fas fa-users fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Total Staff</h6>
                            <h2 class="mb-0"><?php echo $stats['total_staff']; ?></h2>
                        </div>
                        <i class="fas fa-user-tie fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card bg-warning text-dark">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Pending Approvals</h6>
                            <h2 class="mb-0"><?php echo $stats['pending_approvals']; ?></h2>
                        </div>
                        <i class="fas fa-clock fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Active Users</h6>
                            <h2 class="mb-0"><?php echo $stats['total_students'] + $stats['total_staff']; ?></h2>
                        </div>
                        <i class="fas fa-user-check fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8 mb-3">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Recent Registrations</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Registered Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($recent_users as $user): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo $user['role'] == 'admin' ? 'danger' : ($user['role'] == 'staff' ? 'info' : 'primary'); ?>">
                                            <?php echo ucfirst($user['role']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?php echo $user['is_active'] ? 'success' : 'warning'; ?>">
                                            <?php echo $user['is_active'] ? 'Active' : 'Pending'; ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <a href="manage_users.php" class="btn btn-primary w-100 mb-2">
                        <i class="fas fa-users me-2"></i>Manage Users
                    </a>
                    <a href="pending_approvals.php" class="btn btn-warning w-100 mb-2">
                        <i class="fas fa-user-check me-2"></i>Pending Approvals
                    </a>
                    <a href="../register.php" class="btn btn-success w-100 mb-2">
                        <i class="fas fa-user-plus me-2"></i>Add New User
                    </a>
                    <a href="reports.php" class="btn btn-info w-100 text-white">
                        <i class="fas fa-chart-bar me-2"></i>Generate Reports
                    </a>
                </div>
            </div>
            
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0">System Info</h5>
                </div>
                <div class="card-body">
                    <div class="small">
                        <strong>PHP Version:</strong> <?php echo phpversion(); ?><br>
                        <strong>Database:</strong> PostgreSQL<br>
                        <strong>Server Time:</strong> <?php echo date('Y-m-d H:i:s'); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once $base_path . '/includes/footer.php'; ?>