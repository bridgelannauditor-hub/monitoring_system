<?php
session_start();

// Redirect to dashboard if already logged in
if (isset($_SESSION['user_id'])) {
    $redirect_path = '';
    switch ($_SESSION['user_role']) {
        case 'admin':
            $redirect_path = 'admin/dashboard.php';
            break;
        case 'staff':
            $redirect_path = 'staff/dashboard.php';
            break;
        case 'student':
            $redirect_path = 'student/dashboard.php';
            break;
        default:
            $redirect_path = 'login.php';
    }
    header("Location: " . $redirect_path);
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Discipline Management System | Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 100px 0;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="rgba(255,255,255,0.1)" fill-opacity="1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,154.7C960,171,1056,181,1152,165.3C1248,149,1344,107,1392,85.3L1440,64L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') no-repeat bottom;
            background-size: cover;
            opacity: 0.3;
        }
        
        .feature-card {
            transition: transform 0.3s, box-shadow 0.3s;
            border: none;
            border-radius: 15px;
            overflow: hidden;
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .feature-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        .stat-counter {
            font-size: 2.5rem;
            font-weight: bold;
            color: #667eea;
        }
        
        .btn-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 30px;
            border-radius: 25px;
            border: none;
            transition: transform 0.3s;
        }
        
        .btn-custom:hover {
            transform: scale(1.05);
            color: white;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .footer {
            background-color: #2c3e50;
            color: white;
            padding: 40px 0 20px;
        }
        
        .footer a {
            color: #bbb;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .footer a:hover {
            color: white;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .fade-in-up {
            animation: fadeInUp 0.8s ease-out;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-gavel me-2"></i>
                <strong>Discipline Management System</strong>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#how-it-works">How It Works</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#statistics">Statistics</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-primary ms-3" href="login.php">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-primary ms-2" href="register.php">
                            <i class="fas fa-user-plus me-2"></i>Register
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-section">
        <div class="container text-center">
            <div class="row justify-content-center">
                <div class="col-lg-8 fade-in-up">
                    <i class="fas fa-gavel fa-4x mb-4"></i>
                    <h1 class="display-4 fw-bold mb-4">Student Discipline Management System</h1>
                    <p class="lead mb-4">
                        A comprehensive platform for managing student conduct, violations, and disciplinary actions 
                        with transparency and efficiency.
                    </p>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="login.php" class="btn btn-light btn-lg px-4">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </a>
                        <a href="register.php" class="btn btn-outline-light btn-lg px-4">
                            <i class="fas fa-user-plus me-2"></i>Register
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold">System Features</h2>
                <p class="lead text-muted">Everything you need to manage student discipline effectively</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card feature-card h-100 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon text-primary">
                                <i class="fas fa-clipboard-list"></i>
                            </div>
                            <h5 class="card-title fw-bold">Violation Reporting</h5>
                            <p class="card-text text-muted">
                                Easy reporting of violations by staff and students with detailed descriptions 
                                and evidence attachment.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card h-100 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon text-success">
                                <i class="fas fa-gavel"></i>
                            </div>
                            <h5 class="card-title fw-bold">Case Management</h5>
                            <p class="card-text text-muted">
                                Track conduct cases from reporting to resolution with complete history 
                                and audit trails.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card h-100 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon text-info">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                            <h5 class="card-title fw-bold">Meeting Scheduling</h5>
                            <p class="card-text text-muted">
                                Schedule meetings, send invitations, and track attendance for disciplinary 
                                hearings.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card h-100 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon text-warning">
                                <i class="fas fa-balance-scale"></i>
                            </div>
                            <h5 class="card-title fw-bold">Sanction System</h5>
                            <p class="card-text text-muted">
                                Assign appropriate sanctions based on violation severity and track 
                                compliance.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card h-100 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon text-danger">
                                <i class="fas fa-comment-dots"></i>
                            </div>
                            <h5 class="card-title fw-bold">Appeals Process</h5>
                            <p class="card-text text-muted">
                                Students can file appeals, which go through a structured review and 
                                approval process.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card h-100 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon text-secondary">
                                <i class="fas fa-bell"></i>
                            </div>
                            <h5 class="card-title fw-bold">Real-time Notifications</h5>
                            <p class="card-text text-muted">
                                Automatic notifications keep everyone informed about case updates, 
                                meetings, and deadlines.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section id="how-it-works" class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold">How It Works</h2>
                <p class="lead text-muted">Simple, transparent, and efficient process flow</p>
            </div>
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="text-center">
                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <i class="fas fa-flag fa-2x"></i>
                        </div>
                        <h5>1. Report Violation</h5>
                        <p class="text-muted">Staff or students report violations with details and evidence</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="text-center">
                        <div class="bg-info text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                        <h5>2. Schedule Meeting</h5>
                        <p class="text-muted">Admin schedules hearing with student and relevant parties</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="text-center">
                        <div class="bg-warning text-dark rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <i class="fas fa-gavel fa-2x"></i>
                        </div>
                        <h5>3. Assign Sanction</h5>
                        <p class="text-muted">Appropriate sanctions assigned based on violation</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="text-center">
                        <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <i class="fas fa-check-circle fa-2x"></i>
                        </div>
                        <h5>4. Track Compliance</h5>
                        <p class="text-muted">Monitor sanction completion and case resolution</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section id="statistics" class="py-5 bg-primary text-white">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold">System Impact</h2>
                <p class="lead">Making a difference in student discipline management</p>
            </div>
            <div class="row text-center">
                <div class="col-md-3 mb-4">
                    <div class="stat-counter" data-target="1500">0</div>
                    <p class="mb-0">Violations Reported</p>
                    <small>Last 12 months</small>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="stat-counter" data-target="95">0</div>
                    <p class="mb-0">Resolution Rate</p>
                    <small>Percentage</small>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="stat-counter" data-target="500">0</div>
                    <p class="mb-0">Active Students</p>
                    <small>Currently enrolled</small>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="stat-counter" data-target="48">0</div>
                    <p class="mb-0">Hours Average</p>
                    <small>Resolution time</small>
                </div>
            </div>
        </div>
    </section>

    <!-- User Roles Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold">Who Can Use This System?</h2>
                <p class="lead text-muted">Tailored experiences for different user roles</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow">
                        <div class="card-body text-center p-4">
                            <i class="fas fa-user-shield fa-3x text-primary mb-3"></i>
                            <h4>Administrators</h4>
                            <ul class="list-unstyled text-start mt-3">
                                <li><i class="fas fa-check-circle text-success me-2"></i> Manage users and roles</li>
                                <li><i class="fas fa-check-circle text-success me-2"></i> Review conduct cases</li>
                                <li><i class="fas fa-check-circle text-success me-2"></i> Assign sanctions</li>
                                <li><i class="fas fa-check-circle text-success me-2"></i> Generate reports</li>
                                <li><i class="fas fa-check-circle text-success me-2"></i> Handle appeals</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow">
                        <div class="card-body text-center p-4">
                            <i class="fas fa-chalkboard-user fa-3x text-info mb-3"></i>
                            <h4>Staff / Faculty</h4>
                            <ul class="list-unstyled text-start mt-3">
                                <li><i class="fas fa-check-circle text-success me-2"></i> Submit violation slips</li>
                                <li><i class="fas fa-check-circle text-success me-2"></i> View case status</li>
                                <li><i class="fas fa-check-circle text-success me-2"></i> Attend meetings</li>
                                <li><i class="fas fa-check-circle text-success me-2"></i> Provide testimonies</li>
                                <li><i class="fas fa-check-circle text-success me-2"></i> Track referrals</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow">
                        <div class="card-body text-center p-4">
                            <i class="fas fa-graduation-cap fa-3x text-warning mb-3"></i>
                            <h4>Students</h4>
                            <ul class="list-unstyled text-start mt-3">
                                <li><i class="fas fa-check-circle text-success me-2"></i> Report violations</li>
                                <li><i class="fas fa-check-circle text-success me-2"></i> View personal cases</li>
                                <li><i class="fas fa-check-circle text-success me-2"></i> File appeals</li>
                                <li><i class="fas fa-check-circle text-success me-2"></i> Track sanctions</li>
                                <li><i class="fas fa-check-circle text-success me-2"></i> Receive notifications</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-5 text-center" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h2 class="display-5 fw-bold text-white mb-4">Ready to Get Started?</h2>
                    <p class="lead text-white-50 mb-4">
                        Join our growing community of educational institutions using our platform 
                        to manage student discipline effectively.
                    </p>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="login.php" class="btn btn-light btn-lg px-5">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </a>
                        <a href="register.php" class="btn btn-outline-light btn-lg px-5">
                            <i class="fas fa-user-plus me-2"></i>Register
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5><i class="fas fa-gavel me-2"></i>DMS</h5>
                    <p class="text-muted">
                        A comprehensive solution for managing student conduct, promoting accountability, 
                        and maintaining a positive learning environment.
                    </p>
                </div>
                <div class="col-md-2 mb-4">
                    <h6>Quick Links</h6>
                    <ul class="list-unstyled">
                        <li><a href="#home">Home</a></li>
                        <li><a href="#features">Features</a></li>
                        <li><a href="#how-it-works">How It Works</a></li>
                        <li><a href="#statistics">Statistics</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h6>Contact</h6>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-envelope me-2"></i> support@dms.com</li>
                        <li><i class="fas fa-phone me-2"></i> (123) 456-7890</li>
                        <li><i class="fas fa-map-marker-alt me-2"></i> University Campus</li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h6>Follow Us</h6>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-white-50"><i class="fab fa-facebook fa-2x"></i></a>
                        <a href="#" class="text-white-50"><i class="fab fa-twitter fa-2x"></i></a>
                        <a href="#" class="text-white-50"><i class="fab fa-linkedin fa-2x"></i></a>
                    </div>
                </div>
            </div>
            <hr class="bg-secondary">
            <div class="text-center">
                <small>&copy; 2024 Student Discipline Management System. All rights reserved.</small>
            </div>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Counter animation for statistics
        function animateCounter(element, target) {
            let current = 0;
            const increment = target / 50;
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    element.textContent = target;
                    clearInterval(timer);
                } else {
                    element.textContent = Math.floor(current);
                }
            }, 30);
        }

        // Trigger counter animation when statistics section is in view
        const observerOptions = {
            threshold: 0.5
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const counters = document.querySelectorAll('.stat-counter');
                    counters.forEach(counter => {
                        const target = parseInt(counter.getAttribute('data-target'));
                        animateCounter(counter, target);
                    });
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        const statsSection = document.querySelector('#statistics');
        if (statsSection) {
            observer.observe(statsSection);
        }

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Add fade-in effect on scroll
        const fadeElements = document.querySelectorAll('.feature-card, .card');
        const fadeObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('fade-in-up');
                    fadeObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        fadeElements.forEach(element => {
            fadeObserver.observe(element);
        });
    </script>
</body>
</html>