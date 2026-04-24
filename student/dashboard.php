<?php
$page_title = 'Student Dashboard';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

// Get student info
$student_query = "SELECT student_id, student_number, course, year_level FROM students WHERE user_id = :user_id";
$stmt = $db->prepare($student_query);
$stmt->execute([':user_id' => $_SESSION['user_id']]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

// Get student's cases
$cases_query = "SELECT c.*, v.violation_name, v.points, v.severity 
                FROM conduct_cases c
                LEFT JOIN violations v ON c.violation_id = v.violation_id
                WHERE c.student_id = :student_id 
                ORDER BY c.created_at DESC LIMIT 5";
$stmt = $db->prepare($cases_query);
$stmt->execute([':student_id' => $student['student_id']]);
$recent_cases = $stmt->fetchAll();

// Get total points
$points_query = "SELECT SUM(v.points) as total_points 
                 FROM conduct_cases c
                 JOIN violations v ON c.violation_id = v.violation_id
                 WHERE c.student_id = :student_id AND c.status != 'resolved'";
$stmt = $db->prepare($points_query);
$stmt->execute([':student_id' => $student['student_id']]);
$total_points = $stmt->fetch(PDO::FETCH_ASSOC)['total_points'] ?? 0;

// Get pending appeals
$appeals_query = "SELECT COUNT(*) as pending FROM appeals a
                  JOIN conduct_cases c ON a.case_id = c.case_id
                  WHERE c.student_id = :student_id AND a.status = 'pending'";
$stmt = $db->prepare($appeals_query);
$stmt->execute([':student_id' => $student['student_id']]);
$pending_appeals = $stmt->fetch(PDO::FETCH_ASSOC)['pending'] ?? 0;
?>

<div class="row">
    <div class="col-md-4 mb-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h5 class="card-title">Total Violation Points</h5>
                <h2><?php echo $total_points; ?></h2>
                <small>Accumulated points from active cases</small>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card bg-warning text-dark">
            <div class="card-body">
                <h5 class="card-title">Active Cases</h5>
                <h2><?php echo count($recent_cases); ?></h2>
                <small>Cases currently being processed</small>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h5 class="card-title">Pending Appeals</h5>
                <h2><?php echo $pending_appeals; ?></h2>
                <small>Appeals awaiting review</small>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Recent Conduct Cases</h5>
            </div>
            <div class="card-body">
                <?php if(empty($recent_cases)): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> No conduct cases found. Keep up the good standing!
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Case #</th>
                                    <th>Violation</th>
                                    <th>Points</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($recent_cases as $case): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($case['case_number']); ?></td>
                                    <td><?php echo htmlspecialchars($case['violation_name'] ?? 'N/A'); ?></td>
                                    <td><?php echo $case['points'] ?? 0; ?></td>
                                    <td>
                                        <span class="badge bg-<?php 
                                            echo $case['status'] == 'pending' ? 'warning' : 
                                                ($case['status'] == 'open' ? 'info' : 
                                                ($case['status'] == 'resolved' ? 'success' : 'secondary')); 
                                        ?>">
                                            <?php echo ucfirst($case['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($case['date_reported'])); ?></td>
                                    <td>
                                        <a href="my_cases.php?view=<?php echo $case['case_id']; ?>" class="btn btn-sm btn-info">
                                            View
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Quick Links</h5>
            </div>
            <div class="card-body">
                <a href="reports.php" class="btn btn-primary w-100 mb-2">
                    <i class="fas fa-flag"></i> Report a Violation
                </a>
                <a href="my_cases.php" class="btn btn-info w-100 mb-2 text-white">
                    <i class="fas fa-folder-open"></i> View All Cases
                </a>
                <a href="appeals.php" class="btn btn-warning w-100 mb-2">
                    <i class="fas fa-gavel"></i> File an Appeal
                </a>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h5>Student Information</h5>
            </div>
            <div class="card-body">
                <p><strong>Student Number:</strong> <?php echo htmlspecialchars($student['student_number']); ?></p>
                <p><strong>Course:</strong> <?php echo htmlspecialchars($student['course']); ?></p>
                <p><strong>Year Level:</strong> <?php echo $student['year_level']; ?>th Year</p>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>