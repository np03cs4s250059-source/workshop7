<?php
require "db.php";
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $student_id = $_POST["student_id"];
    $password = $_POST["password"];

    $stmt = $pdo->prepare(
        "SELECT password_hash FROM students WHERE student_id = ?"
    );
    $stmt->execute([$student_id]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user["password_hash"])) {
        $_SESSION["logged_in"] = true;
        $_SESSION["student_id"] = $student_id;
        header("Location: dashboard.php");
        exit();
    }

    echo "Invalid credentials";
}
?>

<form method="POST">
    <input type="text" name="student_id" required>
    <input type="password" name="password" required>
    <button type="submit">Login</button>
</form>