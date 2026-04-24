<?php
session_start();
require_once 'config/database.php';

// Check if user is already logged in
if (isset($_SESSION['user_id'])) {
    // Redirect based on role
    if ($_SESSION['user_role'] == 'admin') {
        header("Location: admin/dashboard.php");
    } elseif ($_SESSION['user_role'] == 'staff') {
        header("Location: staff/dashboard.php");
    } elseif ($_SESSION['user_role'] == 'student') {
        header("Location: student/dashboard.php");
    }
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $database = new Database();
    $db = $database->getConnection();
    
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    // Query to get user details including student/staff specific fields
    $query = "SELECT user_id, email, password_hash, role, is_active, 
                     first_name, last_name, student_id_number, course, year_level
              FROM users 
              WHERE email = :email";
    $stmt = $db->prepare($query);
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user && password_verify($password, $user['password_hash'])) {
        // Check if account is active
        if (!$user['is_active']) {
            $error = "Your account is pending approval. Please wait for admin activation.";
        } else {
            // Set session variables
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
            
            // Store additional info based on role
            if ($user['role'] == 'student') {
                $_SESSION['student_id_number'] = $user['student_id_number'];
                $_SESSION['course'] = $user['course'];
                $_SESSION['year_level'] = $user['year_level'];
            } elseif ($user['role'] == 'staff') {
                // Get staff office assignment if needed
                $office_query = "SELECT o.office_name, o.office_id 
                                FROM staff_office_assignments soa 
                                JOIN office o ON soa.office_id = o.office_id 
                                WHERE soa.user_id = :user_id";
                $office_stmt = $db->prepare($office_query);
                $office_stmt->execute([':user_id' => $user['user_id']]);
                $office = $office_stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($office) {
                    $_SESSION['office_id'] = $office['office_id'];
                    $_SESSION['office_name'] = $office['office_name'];
                }
            }
            
            // Log login attempt to audit_log (make sure audit_log table exists)
            try {
                $log_query = "INSERT INTO audit_log (table_name, record_id, action, changed_by, changed_at) 
                              VALUES (:table, :id, :action, :user, NOW())";
                $log_stmt = $db->prepare($log_query);
                $log_stmt->execute([
                    ':table' => 'users',
                    ':id' => $user['user_id'],
                    ':action' => 'LOGIN',
                    ':user' => $user['user_id']
                ]);
            } catch (Exception $e) {
                // Audit log table might not exist, continue anyway
            }
            
            // Update last login timestamp if column exists
            try {
                $update_query = "UPDATE users SET last_login = NOW() WHERE user_id = :user_id";
                $update_stmt = $db->prepare($update_query);
                $update_stmt->execute([':user_id' => $user['user_id']]);
            } catch (Exception $e) {
                // Last login column might not exist, continue anyway
            }
            
            // Redirect based on role
            if ($user['role'] == 'admin') {
                header("Location: admin/dashboard.php");
            } elseif ($user['role'] == 'staff') {
                header("Location: staff/dashboard.php");
            } elseif ($user['role'] == 'student') {
                header("Location: student/dashboard.php");
            } else {
                header("Location: dashboard.php");
            }
            exit();
        }
    } else {
        $error = "Invalid email or password. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Student Discipline Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .login-card {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }
        
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 30px;
        }
        
        .input-group-text {
            background-color: #f8f9fa;
            border-right: none;
        }
        
        .form-control {
            border-left: none;
        }
        
        .form-control:focus {
            border-color: #ced4da;
            box-shadow: none;
        }
        
        .input-group:focus-within {
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
            border-radius: 5px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            transition: transform 0.2s;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .btn-outline-primary {
            border-color: #667eea;
            color: #667eea;
        }
        
        .btn-outline-primary:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-color: transparent;
        }
        
        .demo-credentials {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 10px;
            font-size: 0.85rem;
        }
        
        .alert {
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-5">
                <div class="card login-card border-0">
                    <div class="card-header bg-primary text-white text-center">
                        <i class="fas fa-gavel fa-3x mb-3"></i>
                        <h3 class="mb-0">Student Discipline System</h3>
                        <p class="mb-0 mt-2">Login to your account</p>
                    </div>
                    <div class="card-body p-5">
                        <?php if($error): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-triangle me-2"></i><?php echo $error; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <div class="mb-4">
                                <label class="form-label fw-bold">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-envelope text-muted"></i>
                                    </span>
                                    <input type="email" name="email" class="form-control" placeholder="example@domain.com" required autofocus>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label fw-bold">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-lock text-muted"></i>
                                    </span>
                                    <input type="password" name="password" class="form-control" id="password" placeholder="Enter your password" required>
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="rememberMe">
                                <label class="form-check-label" for="rememberMe">Remember me</label>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100 py-2 mb-3">
                                <i class="fas fa-sign-in-alt me-2"></i>Login
                            </button>
                        </form>
                        
                        <div class="text-center mt-4">
                            <p class="mb-2 text-muted">Don't have an account?</p>
                            <a href="register.php" class="btn btn-outline-primary w-100 py-2">
                                <i class="fas fa-user-plus me-2"></i>Create New Account
                            </a>
                        </div>
                        
                        <hr class="my-4">
                        
                        <div class="demo-credentials">
                            <div class="text-center mb-2">
                                <small class="text-muted fw-bold">Demo Credentials</small>
                            </div>
                            <small class="d-block">
                                <i class="fas fa-user-shield me-1 text-primary"></i> 
                                <strong>Admin:</strong> admin@system.com | admin123
                            </small>
                            <small class="d-block mt-1">
                                <i class="fas fa-user-tie me-1 text-success"></i> 
                                <strong>Staff:</strong> staff@system.com | staff123
                            </small>
                            <small class="d-block mt-1">
                                <i class="fas fa-user-graduate me-1 text-info"></i> 
                                <strong>Student:</strong> student@system.com | student123
                            </small>
                        </div>
                        
                        <div class="text-center mt-3">
                            <a href="index.php" class="text-decoration-none">
                                <i class="fas fa-home me-1"></i>Back to Home
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle password visibility
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');
        
        togglePassword.addEventListener('click', function() {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.querySelector('i').classList.toggle('fa-eye');
            this.querySelector('i').classList.toggle('fa-eye-slash');
        });
        
        // Remember me functionality
        const rememberMe = document.getElementById('rememberMe');
        const emailInput = document.querySelector('input[name="email"]');
        
        if (localStorage.getItem('rememberedEmail')) {
            emailInput.value = localStorage.getItem('rememberedEmail');
            rememberMe.checked = true;
        }
        
        rememberMe.addEventListener('change', function() {
            if (this.checked) {
                localStorage.setItem('rememberedEmail', emailInput.value);
            } else {
                localStorage.removeItem('rememberedEmail');
            }
        });
        
        emailInput.addEventListener('change', function() {
            if (rememberMe.checked) {
                localStorage.setItem('rememberedEmail', this.value);
            }
        });
    </script>
</body>
</html>