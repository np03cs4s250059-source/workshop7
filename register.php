<?php
require "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $student_id = $_POST["student_id"];
    $full_name = $_POST["name"];
    $password = $_POST["password"];

    $hash = password_hash($password, PASSWORD_BCRYPT);

    $stmt = $pdo->prepare(
        "INSERT INTO students (student_id, full_name, password_hash) VALUES (?, ?, ?)"
    );

    if ($stmt->execute([$student_id, $full_name, $hash])) {
        header("Location: login.php");
        exit();
    }
}
?>

<form method="POST">
    <input type="text" name="student_id" required>
    <input type="text" name="name" required>
    <input type="password" name="password" required>
    <button type="submit">Register</button>
</form>