<?php
session_start();
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $database = new Database();
    $db = $database->getConnection();
    
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    
    // Student fields
    $student_id_number = $_POST['student_id_number'] ?? null;
    $course = $_POST['course'] ?? null;
    $year_level = $_POST['year_level'] ?? null;
    
    // Staff fields
    $office_id = $_POST['office_id'] ?? null;
    
    $db->beginTransaction();
    
    try {
        // Insert into users table (matching your actual table structure)
        $user_query = "INSERT INTO users (first_name, last_name, email, password_hash, role, is_active, created_at) 
                       VALUES (:first_name, :last_name, :email, :password, :role, false, NOW()) RETURNING user_id";
        $user_stmt = $db->prepare($user_query);
        $user_stmt->execute([
            ':first_name' => $first_name,
            ':last_name' => $last_name,
            ':email' => $email,
            ':password' => $password,
            ':role' => $role
        ]);
        $user_id = $user_stmt->fetchColumn();
        
        // Insert into respective table based on role
        if ($role == 'student') {
            // Insert into students table (assuming it exists with user_id reference)
            $student_query = "INSERT INTO students (user_id, student_id_number, course, year_level) 
                              VALUES (:user_id, :student_id_number, :course, :year_level)";
            $student_stmt = $db->prepare($student_query);
            $student_stmt->execute([
                ':user_id' => $user_id,
                ':student_id_number' => $student_id_number,
                ':course' => $course,
                ':year_level' => $year_level
            ]);
        } elseif ($role == 'staff') {
            // Insert into staff table (assuming it exists with user_id and office_id reference)
            $staff_query = "INSERT INTO staff (user_id, office_id) 
                            VALUES (:user_id, :office_id)";
            $staff_stmt = $db->prepare($staff_query);
            $staff_stmt->execute([
                ':user_id' => $user_id,
                ':office_id' => $office_id
            ]);
        }
        
        $db->commit();
        $success = "Registration successful! Please wait for admin approval.";
    } catch (Exception $e) {
        $db->rollBack();
        $error = "Registration failed: " . $e->getMessage();
    }
}

// Fetch offices for dropdown
$offices = [];
try {
    $database = new Database();
    $db = $database->getConnection();
    $office_query = "SELECT office_id, office_name FROM office ORDER BY office_name";
    $office_stmt = $db->prepare($office_query);
    $office_stmt->execute();
    $offices = $office_stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $offices = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Student Discipline Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .form-section {
            transition: all 0.3s ease;
        }
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header text-white">
                        <h4 class="mb-0"><i class="fas fa-user-plus me-2"></i>Register New Account</h4>
                    </div>
                    <div class="card-body">
                        <?php if(isset($success)): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        <?php if(isset($error)): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label"><i class="fas fa-user me-2"></i>First Name</label>
                                    <input type="text" name="first_name" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label"><i class="fas fa-user me-2"></i>Last Name</label>
                                    <input type="text" name="last_name" class="form-control" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label"><i class="fas fa-envelope me-2"></i>Email</label>
                                <input type="email" name="email" class="form-control" required>
                                <small class="text-muted">We'll never share your email with anyone else.</small>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label"><i class="fas fa-lock me-2"></i>Password</label>
                                <input type="password" name="password" class="form-control" required>
                                <small class="text-muted">Password must be at least 6 characters long.</small>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label"><i class="fas fa-user-tag me-2"></i>Role</label>
                                <select name="role" class="form-control" id="role" required>
                                    <option value="">Select Role</option>
                                    <option value="student">Student</option>
                                    <option value="staff">Staff</option>
                                </select>
                            </div>
                            
                            <!-- Student Fields -->
                            <div id="student-fields" class="form-section" style="display:none;">
                                <div class="card mb-3">
                                    <div class="card-header bg-info text-white">
                                        <i class="fas fa-graduation-cap me-2"></i>Student Information
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label class="form-label"><i class="fas fa-id-card me-2"></i>Student ID Number</label>
                                            <input type="number" name="student_id_number" class="form-control" placeholder="e.g., 20210001">
                                            <small class="text-muted">Numeric value only (max 10 digits)</small>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label"><i class="fas fa-book me-2"></i>Course</label>
                                            <select name="course" class="form-control">
                                                <option value="">Select Course</option>
                                                <option value="BSIT">Bachelor of Science in Information Technology</option>
                                                <option value="BSCS">Bachelor of Science in Computer Science</option>
                                                <option value="BSIS">Bachelor of Science in Information Systems</option>
                                                <option value="BSECE">Bachelor of Science in Electronics Engineering</option>
                                                <option value="BSA">Bachelor of Science in Accountancy</option>
                                                <option value="BSBA">Bachelor of Science in Business Administration</option>
                                                <option value="BSPsych">Bachelor of Science in Psychology</option>
                                                <option value="BEEd">Bachelor of Elementary Education</option>
                                                <option value="BSEd">Bachelor of Secondary Education</option>
                                            </select>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label"><i class="fas fa-layer-group me-2"></i>Year Level</label>
                                            <select name="year_level" class="form-control">
                                                <option value="">Select Year Level</option>
                                                <option value="1st Year">1st Year</option>
                                                <option value="2nd Year">2nd Year</option>
                                                <option value="3rd Year">3rd Year</option>
                                                <option value="4th Year">4th Year</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Staff Fields -->
                            <div id="staff-fields" class="form-section" style="display:none;">
                                <div class="card mb-3">
                                    <div class="card-header bg-success text-white">
                                        <i class="fas fa-building me-2"></i>Staff Information
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label class="form-label"><i class="fas fa-building me-2"></i>Office Assignment</label>
                                            <select name="office_id" class="form-control">
                                                <option value="">Select Office</option>
                                                <?php foreach ($offices as $office): ?>
                                                    <option value="<?php echo $office['office_id']; ?>">
                                                        <?php echo htmlspecialchars($office['office_name']); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <small class="text-muted">Select the office where you are assigned</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-grid gap-2 d-md-flex justify-content-md-between">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-check-circle me-2"></i>Register
                                </button>
                                <a href="login.php" class="btn btn-outline-secondary btn-lg">
                                    <i class="fas fa-sign-in-alt me-2"></i>Already have an account? Login
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('role').addEventListener('change', function() {
            const studentFields = document.getElementById('student-fields');
            const staffFields = document.getElementById('staff-fields');
            
            // Hide both sections first
            studentFields.style.display = 'none';
            staffFields.style.display = 'none';
            
            // Show the appropriate section based on selected role
            if (this.value === 'student') {
                studentFields.style.display = 'block';
                // Make student fields required
                document.querySelectorAll('#student-fields input, #student-fields select').forEach(field => {
                    field.required = true;
                });
                // Remove required from staff fields
                document.querySelectorAll('#staff-fields input, #staff-fields select').forEach(field => {
                    field.required = false;
                });
            } else if (this.value === 'staff') {
                staffFields.style.display = 'block';
                // Make staff fields required
                document.querySelectorAll('#staff-fields input, #staff-fields select').forEach(field => {
                    field.required = true;
                });
                // Remove required from student fields
                document.querySelectorAll('#student-fields input, #student-fields select').forEach(field => {
                    field.required = false;
                });
            }
        });
    </script>
</body>
</html>