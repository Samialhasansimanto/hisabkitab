<?php
session_start(); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hisab Kitab - Smart Finance Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    
    <style>
        body { font-family: 'Poppins', sans-serif; scroll-behavior: smooth; overflow-x: hidden; }
        .navbar { background: rgba(255, 255, 255, 0.95); box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        
        /* Hero Section with Banner Background */
        .hero { 
            background: linear-gradient(135deg, rgba(5, 113, 255, 0.85) 0%, rgba(236, 98, 12, 0.8) 100%), 
                        url('assets/images/banner.jpg'); 
            background-size: cover;
            background-position: center;
            background-attachment: fixed; 
            padding: 150px 0;
            color: white;
            clip-path: ellipse(150% 100% at 50% 0%);
        }

        .hero h1 { font-weight: 700; font-size: 3.5rem; }
        .hero-img { border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.3); transition: 0.5s; }
        .hero-img:hover { transform: scale(1.02); }

        /* Stats Section */
        .stats { margin-top: -50px; }
        .stat-card { border: none; border-radius: 15px; transition: 0.3s; }
        .stat-card:hover { transform: translateY(-10px); }

        /* Features */
        .feature-icon { font-size: 2.5rem; color: #4e73df; margin-bottom: 20px; }
        
        /* Team Section */
        .team-member { text-align: center; margin-bottom: 30px; }
        .team-member img { width: 150px; height: 150px; border-radius: 50%; object-fit: cover; border: 5px solid #fff; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }

        .btn-smart { background: #fff; color: #4e73df; font-weight: 600; padding: 12px 35px; border-radius: 30px; transition: 0.3s; border: none; }
        .btn-smart:hover { background: #f8f9fa; transform: scale(1.05); color: #224abe; box-shadow: 0 10px 20px rgba(0,0,0,0.2); }
        
        .form-control {
            border: 1px solid #ced4da !important;
            background-color: #ffffff !important;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #4e73df !important;
            box-shadow: 0 0 10px rgba(78, 115, 223, 0.2) !important;
            background-color: #fff !important;
            outline: none;
        }

        .register-popup {
            position: fixed; bottom: 30px; right: 30px;
            background: #fff; box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            border-radius: 15px; padding: 20px; z-index: 9999;
            display: none; animation: slideInUp 1s ease-out;
            border-left: 5px solid #4e73df; max-width: 260px;
        }
        .popup-pulse { animation: pulseEffect 2s infinite; }
        @keyframes slideInUp { from { transform: translateY(100px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        @keyframes pulseEffect { 0% { transform: scale(1); } 50% { transform: scale(1.03); } 100% { transform: scale(1); } }

        footer { background: #1a1e21; color: white; padding: 60px 0 30px; }
    </style>
</head>
<body>

    <?php if (!isset($_SESSION['user_id'])): ?>
    <div id="registerPopup" class="register-popup popup-pulse">
        <div class="text-center position-relative">
            <button type="button" class="close" style="position:absolute; top:-15px; right:-5px;" onclick="closePopup()">&times;</button>
            <div class="mb-2"><i class="fas fa-rocket fa-2x text-primary"></i></div>
            <p class="small font-weight-bold mb-3">Manage your expenses smarter with Hisab Kitab!</p>
            <a href="auth/register.php" class="btn btn-primary btn-sm btn-block rounded-pill">Click to Register Now</a>
        </div>
    </div>
    <?php endif; ?>

    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand font-weight-bold text-primary" href="#"><i class="fas fa-wallet mr-2"></i>Hisab Kitab</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
                    <li class="nav-item"><a class="nav-link" href="#team">Our Team</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                    
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item ml-lg-3"><a class="btn btn-primary btn-sm px-4 rounded-pill shadow-sm" href="dashboard.php"><i class="fas fa-th-large mr-1"></i> Dashboard</a></li>
                    <?php else: ?>
                        <li class="nav-item ml-lg-3"><a class="btn btn-outline-primary btn-sm px-4 rounded-pill" href="auth/login.php">Login</a></li>
                        <li class="nav-item ml-lg-2 mt-2 mt-lg-0"><a class="btn btn-primary btn-sm px-4 rounded-pill shadow-sm" href="auth/register.php">Sign Up</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <header class="hero">
        <div class="container">
            <div class="row align-items-center text-center text-lg-left">
                <div class="col-lg-6">
                    <h1 class="mb-4">Take Control of Your Money</h1>
                    <p class="lead mb-5 text-white">Track every Taka, set budgets, and achieve your financial goals with the smartest finance manager www.hisabkitab.com</p>
                    <div class="d-flex justify-content-center justify-content-lg-start">
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="dashboard.php" class="btn btn-smart shadow-lg mr-3">Go to Dashboard <i class="fas fa-arrow-right ml-2"></i></a>
                        <?php else: ?>
                            <a href="auth/register.php" class="btn btn-smart shadow-lg mr-3">Get Started Free</a>
                        <?php endif; ?>
                        <a href="#features" class="btn btn-link text-white text-decoration-none"><i class="fas fa-play-circle mr-2"></i>Learn More</a>
                    </div>
                </div>
                <div class="col-lg-6 mt-5 mt-lg-0">
                    <div class="hero-img-wrapper">
                        <img src="assets/images/sub.jpg" alt="Hisab Kitab Dashboard" class="img-fluid hero-img border border-light">
                    </div>
                </div>
            </div>
        </div>
    </header>

    <section class="stats container">
        <div class="row text-center">
            <div class="col-md-4 mb-3">
                <div class="card stat-card shadow py-4">
                    <h2 class="font-weight-bold text-primary">5,000+</h2>
                    <p class="text-muted mb-0 font-weight-bold small">Active Users</p>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card stat-card shadow py-4 border-bottom border-primary">
                    <h2 class="font-weight-bold text-success">৳1M+</h2>
                    <p class="text-muted mb-0 font-weight-bold small">Transactions Tracked</p>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card stat-card shadow py-4">
                    <h2 class="font-weight-bold text-warning">4.9/5</h2>
                    <p class="text-muted mb-0 font-weight-bold small">User Rating</p>
                </div>
            </div>
        </div>
    </section>

    <section id="features" class="py-5 mt-5">
        <div class="container text-center">
            <h2 class="font-weight-bold mb-2">Why Choose Hisab Kitab?</h2>
            <p class="text-muted mb-5">Powerful tools to help you manage your financial life.</p>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <i class="fas fa-chart-pie feature-icon"></i>
                    <h5 class="font-weight-bold">Smart Analytics</h5>
                    <p class="text-muted small px-lg-4">Understand your spending habits with beautiful charts and deep insights.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <i class="fas fa-shield-alt feature-icon"></i>
                    <h5 class="font-weight-bold">Secure & Private</h5>
                    <p class="text-muted small px-lg-4">Your data is encrypted and only accessible to you. Your privacy is our priority.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <i class="fas fa-bolt feature-icon"></i>
                    <h5 class="font-weight-bold">Fast Tracking</h5>
                    <p class="text-muted small px-lg-4">Add transactions in seconds. No more messy notebooks or forgotten expenses.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="team" class="bg-light py-5 border-top border-bottom">
        <div class="container text-center">
            <h2 class="font-weight-bold mb-2">Meet Vision Coders</h2>
            <p class="mb-5 text-muted">The creative minds behind Hisab Kitab.</p>
            
            <div class="row justify-content-center mb-5">
                <div class="col-md-4 team-member">
                    <div class="p-4 bg-white shadow-sm rounded-lg border-top border-primary" style="border-top-width: 5px !important;">
                        <img src="assets/images/team/simanto.jpg" alt="Sami Al Hasan Simanto" class="mb-3">
                        <h5 class="font-weight-bold mb-1">Sami Al Hasan Simanto</h5>
                        <p class="text-primary font-weight-bold small mb-2">Lead Developer & Visionary</p>
                        <p class="text-muted small">Managing the core architecture and development of the system.</p>
                        <div class="social-links">
                            <a href="#" class="text-muted mr-2"><i class="fab fa-linkedin"></i></a>
                            <a href="#" class="text-muted"><i class="fab fa-github"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-md-4 team-member mb-4">
                    <img src="assets/images/team/mahi.jpg" alt="Shruti Hassan Mahi">
                    <h6 class="mt-3 font-weight-bold mb-1">Shruti Hassan Mahi</h6>
                    <p class="text-primary small mb-2">UI/UX Designer</p>
                </div>
                <div class="col-md-4 team-member mb-4">
                    <img src="assets/images/team/mezba.jpg" alt="Tasnim Mezba Uddin">
                    <h6 class="mt-3 font-weight-bold mb-1">Tasnim Mezba Uddin</h6>
                    <p class="text-primary small mb-2">Backend Developer</p>
                </div>
                <div class="col-md-4 team-member mb-4">
                    <img src="assets/images/team/foysal.jpg" alt="MD Jakariya Foysal">
                    <h6 class="mt-3 font-weight-bold mb-1">MD Jakariya Foysal</h6>
                    <p class="text-primary small mb-2">QA Engineer</p>
                </div>
            </div>
        </div>
    </section>

    <section id="contact" class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h2 class="font-weight-bold mb-4">Get In Touch</h2>
                    <form action="actions/contact_process.php" method="POST" class="mt-4">
                        <input type="text" name="name" class="form-control mb-3" placeholder="Your Name" required>
                        <input type="email" name="email" class="form-control mb-3" placeholder="Email Address" required>
                        <textarea name="message" class="form-control mb-3" rows="4" placeholder="Your Message" required></textarea>
                        <button type="submit" class="btn btn-primary px-5 shadow rounded-pill">Send Message</button>
                    </form>
                </div>
                <div class="col-md-6 text-center mt-5 mt-md-0">
                    <div class="p-5 bg-white shadow rounded-lg border">
                        <h4 class="font-weight-bold mb-3">Rate Our System</h4>
                        <div class="py-3 text-warning">
                            <i class="fas fa-star fa-2x"></i><i class="fas fa-star fa-2x"></i><i class="fas fa-star fa-2x"></i><i class="fas fa-star fa-2x"></i><i class="fas fa-star-half-alt fa-2x"></i>
                        </div>
                        <button class="btn btn-outline-dark btn-sm px-4 rounded-pill mt-2">Submit a Review</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container text-center">
            <h4 class="font-weight-bold text-white mb-3">Hisab Kitab</h4>
            <p class="text-muted small mb-0">&copy; 2026 Vision Coders. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            <?php if (!isset($_SESSION['user_id'])): ?>
            setTimeout(function() { $('#registerPopup').fadeIn(); }, 3000);
            <?php endif; ?>
        });
        function closePopup() { $('#registerPopup').fadeOut(); }
    </script>
</body>
</html>