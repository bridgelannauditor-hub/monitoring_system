<?php
$page_title = 'Admin Dashboard';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

// Get statistics
$stats_query = "
    SELECT 
        (SELECT COUNT(*) FROM users WHERE role = 'student' AND is_active = true) as total_students,
        (SELECT COUNT(*) FROM conduct_cases WHERE status = 'pending') as pending_cases,
        (SELECT COUNT(*) FROM conduct_cases WHERE status = 'open') as active_cases,
        (SELECT COUNT(*) FROM appeals WHERE status = 'pending') as pending_appeals,
        (SELECT COUNT(*) FROM conduct_cases WHERE is_major = true) as major_cases
";
$stats = $db->query($stats_query)->fetch(PDO::FETCH_ASSOC);

// Recent cases
$cases_query = "
    SELECT c.*, u.first_name, u.last_name, s.student_number, v.violation_name
    FROM conduct_cases c
    JOIN students st ON c.student_id = st.student_id
    JOIN users u ON st.user_id = u.user_id
    LEFT JOIN violations v ON c.violation_id = v.violation_id
    ORDER BY c.created_at DESC LIMIT 5
";
$recent_cases = $db->query($cases_query)->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="row">
    <div class="col-md-3 mb-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h5 class="card-title">Total Students</h5>
                <h2><?php echo $stats['total_students']; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-warning text-dark">
            <div class="card-body">
                <h5 class="card-title">Pending Cases</h5>
                <h2><?php echo $stats['pending_cases']; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h5 class="card-title">Active Cases</h5>
                <h2><?php echo $stats['active_cases']; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <h5 class="card-title">Pending Appeals</h5>
                <h2><?php echo $stats['pending_appeals']; ?></h2>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8 mb-3">
        <div class="card">
            <div class="card-header">
                <h5>Recent Conduct Cases</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr><th>Case #</th><th>Student</th><th>Violation</th><th>Status</th><th>Date</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach($recent_cases as $case): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($case['case_number']); ?></td>
                                <td><?php echo htmlspecialchars($case['first_name'] . ' ' . $case['last_name']); ?></td>
                                <td><?php echo htmlspecialchars($case['violation_name'] ?? 'N/A'); ?></td>
                                <td><span class="badge bg-<?php echo $case['status'] == 'pending' ? 'warning' : ($case['status'] == 'open' ? 'info' : 'success'); ?>"><?php echo $case['status']; ?></span></td>
                                <td><?php echo date('M d, Y', strtotime($case['date_reported'])); ?></td>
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
                <h5>Quick Actions</h5>
            </div>
            <div class="card-body">
                <a href="manage_violations.php" class="btn btn-primary w-100 mb-2">Manage Violations</a>
                <a href="cases.php" class="btn btn-info w-100 mb-2 text-white">View All Cases</a>
                <a href="appeals.php" class="btn btn-warning w-100 mb-2">Review Appeals</a>
            </div>
        </div>
        <div class="card mt-3">
            <div class="card-header">
                <h5>Case Status Distribution</h5>
            </div>
            <div class="card-body">
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
// Chart for case status
$.get('../api/case_stats.php', function(data) {
    const ctx = document.getElementById('statusChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'Open', 'Resolved', 'Closed'],
            datasets: [{
                data: [data.pending, data.open, data.resolved, data.closed],
                backgroundColor: ['#ffc107', '#0dcaf0', '#198754', '#6c757d']
            }]
        }
    });
});
</script>

<?php require_once '../includes/footer.php'; ?>