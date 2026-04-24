<?php
$page_title = 'Submit Violation Slip';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

// Get staff info
$staff_query = "SELECT staff_id FROM staffs WHERE user_id = :user_id";
$stmt = $db->prepare($staff_query);
$stmt->execute([':user_id' => $_SESSION['user_id']]);
$staff = $stmt->fetch(PDO::FETCH_ASSOC);

// Get students and violations for dropdowns
$students_query = "SELECT s.student_id, u.first_name, u.last_name, s.student_number 
                   FROM students s JOIN users u ON s.user_id = u.user_id 
                   WHERE u.is_active = true ORDER BY u.last_name";
$students = $db->query($students_query)->fetchAll();

$violations_query = "SELECT * FROM violations ORDER BY violation_name";
$violations = $db->query($violations_query)->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id = $_POST['student_id'];
    $violation_id = $_POST['violation_id'];
    $guard_notes = $_POST['guard_notes'];
    $violation_date = $_POST['violation_date'];
    
    $insert_query = "INSERT INTO entry_slips (student_id, guard_id, violation_id, guard_notes, violation_date, status, created_at) 
                     VALUES (:student_id, :guard_id, :violation_id, :notes, :violation_date, 'pending', NOW())";
    $stmt = $db->prepare($insert_query);
    $result = $stmt->execute([
        ':student_id' => $student_id,
        ':guard_id' => $staff['staff_id'],
        ':violation_id' => $violation_id,
        ':notes' => $guard_notes,
        ':violation_date' => $violation_date
    ]);
    
    if ($result) {
        echo '<div class="alert alert-success">Violation slip submitted successfully!</div>';
        
        // Create notification for admin
        $notif_query = "INSERT INTO notifications (user_id, title, message, created_at) 
                        SELECT user_id, 'New Violation Slip', 'A new violation slip has been submitted', NOW()
                        FROM users WHERE role = 'admin'";
        $db->query($notif_query);
    } else {
        echo '<div class="alert alert-danger">Error submitting violation slip.</div>';
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5><i class="fas fa-pen-alt me-2"></i>Submit Violation Slip</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label>Student</label>
                        <select name="student_id" class="form-control" required>
                            <option value="">Select Student</option>
                            <?php foreach($students as $student): ?>
                                <option value="<?php echo $student['student_id']; ?>">
                                    <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name'] . ' (' . $student['student_number'] . ')'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label>Violation</label>
                        <select name="violation_id" class="form-control" required>
                            <option value="">Select Violation</option>
                            <?php foreach($violations as $violation): ?>
                                <option value="<?php echo $violation['violation_id']; ?>">
                                    <?php echo htmlspecialchars($violation['violation_name']); ?> (<?php echo $violation['points']; ?> points)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label>Violation Date</label>
                        <input type="datetime-local" name="violation_date" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label>Notes / Details</label>
                        <textarea name="guard_notes" class="form-control" rows="5" required 
                                  placeholder="Describe the violation in detail..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane me-2"></i>Submit Slip
                    </button>
                    <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h6><i class="fas fa-info-circle me-2"></i>Guidelines for Submitting Violation Slips</h6>
            </div>
            <div class="card-body">
                <ul class="mb-0">
                    <li>Ensure all information is accurate and complete</li>
                    <li>Provide detailed description of the incident</li>
                    <li>Include witness names if applicable</li>
                    <li>Select the correct violation type from the list</li>
                    <li>Submit within 24 hours of the incident</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>