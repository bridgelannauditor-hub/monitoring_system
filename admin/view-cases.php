<?php
$page_title = 'Case Details';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

$case_id = $_GET['id'] ?? 0;

// Get case details
$case_query = "
    SELECT c.*, u.first_name, u.last_name, u.email, s.student_number, s.course, s.year_level, s.contact_number,
           v.violation_name, v.points, v.severity
    FROM conduct_cases c
    JOIN students st ON c.student_id = st.student_id
    JOIN users u ON st.user_id = u.user_id
    LEFT JOIN violations v ON c.violation_id = v.violation_id
    WHERE c.case_id = :case_id
";
$stmt = $db->prepare($case_query);
$stmt->execute([':case_id' => $case_id]);
$case = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$case) {
    header("Location: cases.php");
    exit();
}

// Get sanctions
$sanctions_query = "SELECT * FROM sanctions WHERE case_id = :case_id ORDER BY issued_date DESC";
$stmt = $db->prepare($sanctions_query);
$stmt->execute([':case_id' => $case_id]);
$sanctions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get appeals
$appeals_query = "SELECT a.*, u.first_name, u.last_name FROM appeals a 
                  LEFT JOIN users u ON a.reviewed_by = u.user_id 
                  WHERE a.case_id = :case_id ORDER BY created_at DESC";
$stmt = $db->prepare($appeals_query);
$stmt->execute([':case_id' => $case_id]);
$appeals = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get invitations
$invitations_query = "SELECT i.*, u.first_name, u.last_name FROM invitations i
                      JOIN users u ON i.recipient_user_id = u.user_id
                      WHERE i.case_id = :case_id ORDER BY created_at DESC";
$stmt = $db->prepare($invitations_query);
$stmt->execute([':case_id' => $case_id]);
$invitations = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get dispute resolution
$dispute_query = "SELECT * FROM dispute_resolution WHERE case_id = :case_id";
$stmt = $db->prepare($dispute_query);
$stmt->execute([':case_id' => $case_id]);
$dispute = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5>Case Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Case Number:</strong> <?php echo htmlspecialchars($case['case_number']); ?></p>
                        <p><strong>Student:</strong> <?php echo htmlspecialchars($case['first_name'] . ' ' . $case['last_name']); ?></p>
                        <p><strong>Student Number:</strong> <?php echo htmlspecialchars($case['student_number']); ?></p>
                        <p><strong>Course & Year:</strong> <?php echo htmlspecialchars($case['course'] . ' - ' . $case['year_level']); ?>th Year</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Violation:</strong> <?php echo htmlspecialchars($case['violation_name'] ?? 'N/A'); ?></p>
                        <p><strong>Points:</strong> <?php echo $case['points'] ?? 0; ?></p>
                        <p><strong>Severity:</strong> <?php echo htmlspecialchars($case['severity'] ?? 'N/A'); ?></p>
                        <p><strong>Date Reported:</strong> <?php echo date('F d, Y', strtotime($case['date_reported'])); ?></p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <p><strong>Description:</strong></p>
                        <p><?php echo nl2br(htmlspecialchars($case['description'] ?? '')); ?></p>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-12">
                        <span class="badge bg-<?php echo $case['status'] == 'pending' ? 'warning' : ($case['status'] == 'open' ? 'info' : 'success'); ?> p-2">
                            Status: <?php echo ucfirst($case['status']); ?>
                        </span>
                        <?php if($case['is_major']): ?>
                            <span class="badge bg-danger p-2">Major Offense</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sanctions Section -->
        <div class="card mb-4">
            <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Sanctions</h5>
                <button class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#addSanctionModal">
                    <i class="fas fa-plus"></i> Add Sanction
                </button>
            </div>
            <div class="card-body">
                <?php if(empty($sanctions)): ?>
                    <div class="alert alert-info">No sanctions assigned yet.</div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr><th>Sanction Type</th><th>Description</th><th>Duration</th><th>Status</th><th>Issued Date</th><th>Completion</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach($sanctions as $sanction): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($sanction['sanction_type']); ?></td>
                                    <td><?php echo htmlspecialchars($sanction['description']); ?></td>
                                    <td><?php echo $sanction['duration_days'] ? $sanction['duration_days'] . ' days' : 'N/A'; ?>}</td>
                                    <td><span class="badge bg-<?php echo $sanction['status'] == 'pending' ? 'warning' : 'success'; ?>"><?php echo $sanction['status']; ?></span></td>
                                    <td><?php echo date('M d, Y', strtotime($sanction['issued_date'])); ?></td>
                                    <td><?php echo $sanction['completion_date'] ? date('M d, Y', strtotime($sanction['completion_date'])) : 'Not completed'; ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Appeals Section -->
        <div class="card mb-4">
            <div class="card-header bg-warning">
                <h5>Appeals</h5>
            </div>
            <div class="card-body">
                <?php if(empty($appeals)): ?>
                    <div class="alert alert-info">No appeals filed yet.</div>
                <?php else: ?>
                    <?php foreach($appeals as $appeal): ?>
                        <div class="border rounded p-3 mb-3">
                            <p><strong>Reason:</strong> <?php echo nl2br(htmlspecialchars($appeal['reason'])); ?></p>
                            <p><strong>Status:</strong> <span class="badge bg-<?php echo $appeal['status'] == 'pending' ? 'warning' : ($appeal['status'] == 'approved' ? 'success' : 'danger'); ?>"><?php echo ucfirst($appeal['status']); ?></span></p>
                            <?php if($appeal['decision']): ?>
                                <p><strong>Decision:</strong> <?php echo htmlspecialchars($appeal['decision']); ?></p>
                                <p><strong>Reviewed by:</strong> <?php echo htmlspecialchars($appeal['first_name'] . ' ' . $appeal['last_name']); ?></p>
                            <?php endif; ?>
                            <small class="text-muted">Filed: <?php echo date('M d, Y H:i', strtotime($appeal['created_at'])); ?></small>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Quick Actions -->
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h5>Quick Actions</h5>
            </div>
            <div class="card-body">
                <button class="btn btn-primary w-100 mb-2" data-bs-toggle="modal" data-bs-target="#inviteModal">
                    <i class="fas fa-envelope"></i> Send Invitation
                </button>
                <button class="btn btn-info w-100 mb-2 text-white" data-bs-toggle="modal" data-bs-target="#scheduleMeetingModal">
                    <i class="fas fa-calendar-alt"></i> Schedule Meeting
                </button>
                <a href="assign_sanction.php?case_id=<?php echo $case_id; ?>" class="btn btn-warning w-100 mb-2">
                    <i class="fas fa-gavel"></i> Assign Sanction
                </a>
                <?php if($case['is_major']): ?>
                    <button class="btn btn-danger w-100 mb-2" data-bs-toggle="modal" data-bs-target="#disputeModal">
                        <i class="fas fa-balance-scale"></i> Dispute Resolution
                    </button>
                <?php endif; ?>
            </div>
        </div>

        <!-- Invitations -->
        <?php if(!empty($invitations)): ?>
        <div class="card mb-4">
            <div class="card-header">
                <h5>Invitations</h5>
            </div>
            <div class="card-body">
                <?php foreach($invitations as $invitation): ?>
                    <div class="border-bottom pb-2 mb-2">
                        <p><strong>To:</strong> <?php echo htmlspecialchars($invitation['first_name'] . ' ' . $invitation['last_name']); ?></p>
                        <p><strong>Meeting:</strong> <?php echo date('M d, Y', strtotime($invitation['meeting_date'])); ?> at <?php echo htmlspecialchars($invitation['meeting_location']); ?></p>
                        <p><strong>Status:</strong> <span class="badge bg-<?php echo $invitation['status'] == 'sent' ? 'info' : ($invitation['status'] == 'accepted' ? 'success' : 'warning'); ?>"><?php echo ucfirst($invitation['status']); ?></span></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Dispute Resolution -->
        <?php if($dispute): ?>
        <div class="card mb-4">
            <div class="card-header bg-danger text-white">
                <h5>Dispute Resolution</h5>
            </div>
            <div class="card-body">
                <p><strong>Resolution Date:</strong> <?php echo date('M d, Y', strtotime($dispute['resolution_date'])); ?></p>
                <p><strong>Settled:</strong> <?php echo $dispute['was_settled'] ? 'Yes' : 'No'; ?></p>
                <?php if($dispute['settlement_terms']): ?>
                    <p><strong>Settlement Terms:</strong> <?php echo nl2br(htmlspecialchars($dispute['settlement_terms'])); ?></p>
                <?php endif; ?>
                <?php if($dispute['notes']): ?>
                    <p><strong>Notes:</strong> <?php echo nl2br(htmlspecialchars($dispute['notes'])); ?></p>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Add Sanction Modal -->
<div class="modal fade" id="addSanctionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="process_sanction.php">
                <div class="modal-header">
                    <h5 class="modal-title">Add Sanction</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="case_id" value="<?php echo $case_id; ?>">
                    <div class="mb-3">
                        <label>Sanction Type</label>
                        <select name="sanction_type" class="form-control" required>
                            <option value="Warning">Warning</option>
                            <option value="Suspension">Suspension</option>
                            <option value="Expulsion">Expulsion</option>
                            <option value="Community Service">Community Service</option>
                            <option value="Counselling">Counselling</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Description</label>
                        <textarea name="description" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Duration (Days)</label>
                        <input type="number" name="duration_days" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Issued Date</label>
                        <input type="date" name="issued_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Sanction</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Invitation Modal -->
<div class="modal fade" id="inviteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="process_invitation.php">
                <div class="modal-header">
                    <h5 class="modal-title">Send Invitation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="case_id" value="<?php echo $case_id; ?>">
                    <div class="mb-3">
                        <label>Recipient</label>
                        <select name="recipient_user_id" class="form-control" required>
                            <option value="">Select Recipient</option>
                            <?php
                            $users_query = "SELECT user_id, first_name, last_name, role FROM users WHERE is_active = true";
                            $users = $db->query($users_query)->fetchAll();
                            foreach($users as $user):
                            ?>
                                <option value="<?php echo $user['user_id']; ?>"><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name'] . ' (' . $user['role'] . ')'); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Recipient Role</label>
                        <select name="recipient_role" class="form-control" required>
                            <option value="student">Student</option>
                            <option value="parent">Parent</option>
                            <option value="guardian">Guardian</option>
                            <option value="faculty">Faculty</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Meeting Date</label>
                        <input type="date" name="meeting_date" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Meeting Location</label>
                        <input type="text" name="meeting_location" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Send Invitation</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>