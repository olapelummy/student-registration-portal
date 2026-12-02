<?php
require_once "config.php";

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $fullName = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $course = trim($_POST["course"] ?? "");

    if (
        $fullName === "" ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        $phone === "" ||
        $course === ""
    ) {
        $message = "Please provide all the required information correctly.";
        $messageType = "danger";

    } else {

        try {
            $stmt = $pdo->prepare(
                "INSERT INTO students (full_name, email, course, phone)
                 VALUES (:name, :email, :course, :phone)"
            );

            $stmt->execute([
                ":name" => $fullName,
                ":email" => $email,
                ":course" => $course,
                ":phone" => $phone
            ]);

            $message = "Registration successful! Welcome aboard.";
            $messageType = "success";

        } catch (PDOException $e) {

            if ($e->getCode() === "23000") {
                $message = "This email address is already registered.";
            } else {
                $message = "Registration failed. Please try again.";
            }

            $messageType = "danger";
        }
    }
}

function e($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Registration</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>

<body class="registration-body">

<nav class="navbar navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            Student<span>Portal.</span>
        </a>

        <a href="index.php" class="nav-link">← Back Home</a>
    </div>
</nav>

<div class="container py-5">

    <div class="form-container">

        <div class="text-center mb-4">
            <div class="feature-icon">🎓</div>
            <h2>Student Registration</h2>
            <p class="text-muted">
                Fill in your details to join our community.
            </p>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-<?= e($messageType) ?>">
                <?= e($message) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="register.php">

            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input
                    type="text"
                    name="full_name"
                    class="form-control"
                    placeholder="Enter your full name"
                    maxlength="150"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="example@email.com"
                    maxlength="150"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Phone Number</label>
                <input
                    type="tel"
                    name="phone"
                    class="form-control"
                    placeholder="Enter your phone number"
                    maxlength="30"
                    required
                >
            </div>

            <div class="mb-4">
                <label class="form-label">Select Your Course</label>

                <select name="course" class="form-select" required>
                    <option value="">Choose a course</option>
                    <option value="Cloud Computing">Cloud Computing</option>
                    <option value="DevOps Engineering">DevOps Engineering</option>
                    <option value="Web Development">Web Development</option>
                    <option value="AWS Cloud Engineering">AWS Cloud Engineering</option>
                </select>
            </div>

            <button type="submit" class="btn btn-orange w-100 py-3">
                Complete Registration →
            </button>

        </form>

    </div>
</div>

</body>
</html>
