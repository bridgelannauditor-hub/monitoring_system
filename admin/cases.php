<?php
$page_title = 'Conduct Cases Management';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

// Handle case status update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $case_id = $_POST['case_id'];
    $status = $_POST['status'];
    
    $update_query = "UPDATE conduct_cases SET status = :status WHERE case_id = :case_id";
    $stmt = $db->prepare($update_query);
    $stmt->execute([':status' => $status, ':case_id' => $case_id]);
    
    // Log action
    $log_query = "INSERT INTO audit_log (table_name, record_id, action, changed_by, changed_at) 
                  VALUES ('conduct_cases', :case_id, 'UPDATE_STATUS', :user, NOW())";
    $log_stmt = $db->prepare($log_query);
    $log_stmt->execute([':case_id' => $case_id, ':user' => $_SESSION['user_id']]);
    
    echo '<div class="alert alert-success">Case status updated successfully</div>';
}

// Get all cases with filters
$where = "1=1";
$params = [];
$search = $_GET['search'] ?? '';
$status_filter = $_GET['status'] ?? '';

if ($search) {
    $where .= " AND (c.case_number ILIKE :search OR u.first_name ILIKE :search OR u.last_name ILIKE :search)";
    $params[':search'] = "%$search%";
}
if ($status_filter) {
    $where .= " AND c.status = :status";
    $params[':status'] = $status_filter;
}

$cases_query = "
    SELECT c.*, u.first_name, u.last_name, s.student_number, v.violation_name,
           COUNT(san.sanction_id) as sanctions_count
    FROM conduct_cases c
    JOIN students st ON c.student_id = st.student_id
    JOIN users u ON st.user_id = u.user_id
    LEFT JOIN violations v ON c.violation_id = v.violation_id
    LEFT JOIN sanctions san ON c.case_id = san.case_id
    WHERE $where
    GROUP BY c.case_id, u.first_name, u.last_name, s.student_number, v.violation_name
    ORDER BY c.created_at DESC
";
$stmt = $db->prepare($cases_query);
$stmt->execute($params);
$cases = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="card">
    <div class="card-header">
        <div class="row">
            <div class="col-md-6">
                <h5>Conduct Cases</h5>
            </div>
            <div class="col-md-6">
                <form method="GET" class="row g-3">
                    <div class="col-md-5">
                        <input type="text" name="search" class="form-control" placeholder="Search..." value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                    <div class="col-md-5">
                        <select name="status" class="form-control">
                            <option value="">All Status</option>
                            <option value="pending" <?php echo $status_filter == 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="open" <?php echo $status_filter == 'open' ? 'selected' : ''; ?>>Open</option>
                            <option value="resolved" <?php echo $status_filter == 'resolved' ? 'selected' : ''; ?>>Resolved</option>
                            <option value="closed" <?php echo $status_filter == 'closed' ? 'selected' : ''; ?>>Closed</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Filter</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Case #</th>
                        <th>Student</th>
                        <th>Student #</th>
                        <th>Violation</th>
                        <th>Date Reported</th>
                        <th>Status</th>
                        <th>Major</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($cases as $case): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($case['case_number']); ?></td>
                        <td><?php echo htmlspecialchars($case['first_name'] . ' ' . $case['last_name']); ?></td>
                        <td><?php echo htmlspecialchars($case['student_number']); ?></td>
                        <td><?php echo htmlspecialchars($case['violation_name'] ?? 'N/A'); ?></td>
                        <td><?php echo date('M d, Y', strtotime($case['date_reported'])); ?></td>
                        <td>
                            <span class="badge bg-<?php 
                                echo $case['status'] == 'pending' ? 'warning' : 
                                    ($case['status'] == 'open' ? 'info' : 
                                    ($case['status'] == 'resolved' ? 'success' : 'secondary')); 
                            ?>">
                                <?php echo ucfirst($case['status']); ?>
                            </span>
                        </td>
                        <td>
                            <?php if($case['is_major']): ?>
                                <span class="badge bg-danger">Major</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Minor</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="view_case.php?id=<?php echo $case['case_id']; ?>" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i> View
                            </a>
                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#updateStatusModal<?php echo $case['case_id']; ?>">
                                <i class="fas fa-edit"></i> Update
                            </button>
                        </td>
                    </tr>
                    
                    <!-- Update Status Modal -->
                    <div class="modal fade" id="updateStatusModal<?php echo $case['case_id']; ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form method="POST">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Update Case Status</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="hidden" name="case_id" value="<?php echo $case['case_id']; ?>">
                                        <div class="mb-3">
                                            <label>New Status</label>
                                            <select name="status" class="form-control" required>
                                                <option value="pending" <?php echo $case['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                <option value="open" <?php echo $case['status'] == 'open' ? 'selected' : ''; ?>>Open</option>
                                                <option value="resolved" <?php echo $case['status'] == 'resolved' ? 'selected' : ''; ?>>Resolved</option>
                                                <option value="closed" <?php echo $case['status'] == 'closed' ? 'selected' : ''; ?>>Closed</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" name="update_status" class="btn btn-primary">Update</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>