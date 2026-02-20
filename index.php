<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

// If logged in, redirect to dashboard
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyMax - HKDSE AI Learning Platform</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { --primary-color: #4a90e2; --secondary-color: #f39c12; }
        .hero-section { background: linear-gradient(135deg, #4a90e2 0%, #9013fe 100%); color: white; padding: 100px 0; }
        .feature-icon { font-size: 3rem; color: var(--primary-color); }
        .navbar-brand { font-weight: bold; font-size: 1.5rem; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="bi bi-rocket-takeoff-fill me-2"></i>StudyMax</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
                    <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                    <li class="nav-item"><a class="btn btn-primary ms-lg-3" href="register.php">Get Started</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="hero-section text-center">
        <div class="container">
            <h1 class="display-3 fw-bold mb-4">Master your HKDSE with AI</h1>
            <p class="lead mb-5">Personalized learning, gamified practice, and AI-powered feedback for every subject.</p>
            <div class="d-grid gap-3 d-sm-flex justify-content-sm-center">
                <a href="register.php" class="btn btn-warning btn-lg px-4 gap-3">Join Now</a>
                <a href="#features" class="btn btn-outline-light btn-lg px-4">Learn More</a>
            </div>
        </div>
    </header>

    <section id="features" class="py-5">
        <div class="container">
            <h2 class="text-center mb-5">Why Choose StudyMax?</h2>
            <div class="row g-4 text-center">
                <div class="col-md-4">
                    <i class="bi bi-robot feature-icon"></i>
                    <h3>AI Tutors</h3>
                    <p>Get instant help with our subject-specific AI chatboxes trained on the DSE syllabus.</p>
                </div>
                <div class="col-md-4">
                    <i class="bi bi-controller feature-icon"></i>
                    <h3>Gamified Learning</h3>
                    <p>Earn XP, level up, and win badges as you complete practice questions and master topics.</p>
                </div>
                <div class="col-md-4">
                    <i class="bi bi-journal-check feature-icon"></i>
                    <h3>Comprehensive</h3>
                    <p>Covers all major DSE subjects including Chinese, English, Math, and both Arts/Science electives.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-light py-5">
        <div class="container text-center">
            <h2 class="mb-4">Ready to start your journey?</h2>
            <p class="mb-4 text-muted">Join thousands of students across Hong Kong today.</p>
            <a href="register.php" class="btn btn-primary btn-lg">Create a Free Account</a>
        </div>
    </section>

    <footer class="py-4 bg-dark text-white text-center">
        <div class="container">
            <p>&copy; 2024 StudyMax HK. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
