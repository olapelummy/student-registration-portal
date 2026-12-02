<?php

$host = getenv("DB_HOST") ?: "localhost";
$dbname = getenv("DB_NAME") ?: "student_portal";
$username = getenv("DB_USER") ?: "root";
$password = getenv("DB_PASS") !== false
    ? getenv("DB_PASS")
    : "";

try {

    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    $pdo->setAttribute(
        PDO::ATTR_DEFAULT_FETCH_MODE,
        PDO::FETCH_ASSOC
    );

} catch (PDOException $e) {

    error_log("Database connection error: " . $e->getMessage());

    http_response_code(500);
    exit("Unable to connect to the database. Please try again later.");

}
?>
