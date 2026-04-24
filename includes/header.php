<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

require_once 'config/database.php';
$database = new Database();
$db = $database->getConnection();

// Get user info
$user_query = "SELECT u.*, 
               s.student_number, s.course, s.year_level,
               st.staff_number, st.position
               FROM users u
               LEFT JOIN students s ON u.user_id = s.user_id
               LEFT JOIN staffs st ON u.user_id = st.user_id
               WHERE u.user_id = :user_id";
$stmt = $db->prepare($user_query);
$stmt->execute([':user_id' => $_SESSION['user_id']]);
$current_user = $stmt->fetch(PDO::FETCH_ASSOC);

// Get unread notifications count
$notif_query = "SELECT COUNT(*) as count FROM notifications WHERE user_id = :user_id AND is_read = false";
$notif_stmt = $db->prepare($notif_query);
$notif_stmt->execute([':user_id' => $_SESSION['user_id']]);
$unread_count = $notif_stmt->fetch(PDO::FETCH_ASSOC)['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Discipline Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <nav class="navbar navbar-dark bg-primary sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-gavel me-2"></i>
                Discipline Management System
            </a>
            <div class="d-flex">
                <button class="btn btn-light me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#notificationsCanvas">
                    <i class="fas fa-bell"></i>
                    <?php if($unread_count > 0): ?>
                        <span class="badge bg-danger"><?php echo $unread_count; ?></span>
                    <?php endif; ?>
                </button>
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($current_user['first_name']); ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#"><i class="fas fa-user"></i> Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
    
    <!-- Notifications Offcanvas -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="notificationsCanvas">
        <div class="offcanvas-header bg-primary text-white">
            <h5 class="offcanvas-title"><i class="fas fa-bell me-2"></i>Notifications</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body" id="notificationsList">
            <div class="text-center text-muted">Loading notifications...</div>
        </div>
    </div>