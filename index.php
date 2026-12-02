<?php
require_once "config.php";

$stmt = $pdo->query("SELECT COUNT(*) FROM students");
$totalStudents = $stmt->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Portal</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            Student<span>Portal.</span>
        </a>

        <div class="ms-auto">
            <a href="students.php" class="nav-link d-inline-block me-3">
                Students
            </a>

            <a href="register.php" class="btn btn-orange">
                Register Now
            </a>
        </div>
    </div>
</nav>

<section class="hero">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-7">
                <span class="hero-tag">WELCOME TO OUR STUDENT COMMUNITY</span>

                <h1>
                    Your Learning Journey
                    <span>Starts Here.</span>
                </h1>

                <p>
                    Join our growing community of learners.
                    Register today and become part of something great.
                </p>

                <a href="register.php" class="btn btn-orange btn-lg mt-3">
                    Register as a Student →
                </a>

                <a href="students.php" class="btn btn-outline-light btn-lg mt-3 ms-2">
                    View Students
                </a>
            </div>

            <div class="col-lg-5 mt-5 mt-lg-0">
                <div class="stats-card">
                    <div class="stats-icon">🎓</div>

                    <h2><?= number_format($totalStudents) ?></h2>

                    <p>Registered Students</p>

                    <small>Growing together, learning together.</small>
                </div>
            </div>

        </div>
    </div>
</section>

<section class="features py-5">
    <div class="container text-center">

        <h2 class="section-title">Simple. Easy. Accessible.</h2>

        <p class="text-muted">
            Everything you need to join our student community.
        </p>

        <div class="row g-4 mt-3">

            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">📝</div>
                    <h5>Easy Registration</h5>
                    <p>Complete your registration in just a few minutes.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">👥</div>
                    <h5>Student Community</h5>
                    <p>Become part of our growing learning community.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">💻</div>
                    <h5>Easy Access</h5>
                    <p>View the student directory and registration records.</p>
                </div>
            </div>

        </div>
    </div>
</section>

<footer>
    <div class="container text-center">
        <p>© <?= date("Y") ?> StudentPortal. All rights reserved.</p>
    </div>
</footer>

</body>
</html>
