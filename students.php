<?php
require_once "config.php";

$stmt = $pdo->query(
    "SELECT * FROM students ORDER BY created_at DESC"
);

$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

function e($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Directory</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

<nav class="navbar navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            Student<span>Portal.</span>
        </a>

        <a href="register.php" class="btn btn-orange">
            + Add Student
        </a>
    </div>
</nav>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Student Directory</h2>
            <p class="text-muted">
                View all registered students.
            </p>
        </div>

        <span class="badge bg-primary fs-6">
            <?= count($students) ?> Students
        </span>
    </div>

    <div class="table-container">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Course</th>
                        <th>Date Registered</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (count($students) > 0): ?>

                        <?php foreach ($students as $student): ?>

                            <tr>
                                <td><?= (int)$student["id"] ?></td>

                                <td class="fw-semibold">
                                    <?= e($student["full_name"]) ?>
                                </td>

                                <td><?= e($student["email"]) ?></td>

                                <td><?= e($student["phone"]) ?></td>

                                <td>
                                    <span class="badge bg-light text-dark">
                                        <?= e($student["course"]) ?>
                                    </span>
                                </td>

                                <td>
                                    <?= e(date("d M Y", strtotime($student["created_at"]))) ?>
                                </td>

                                <td>
                                    <form
                                        method="POST"
                                        action="delete.php"
                                        onsubmit="return confirm('Delete this student?');"
                                    >
                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= (int)$student["id"] ?>"
                                        >

                                        <button
                                            type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                        >
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7" class="text-center py-5">
                                No students registered yet.
                                <br><br>
                                <a href="register.php" class="btn btn-orange">
                                    Register First Student
                                </a>
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>
    </div>

    <a href="index.php" class="btn btn-outline-secondary mt-4">
        ← Back Home
    </a>

</div>

</body>
</html>
