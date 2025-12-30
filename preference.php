<?php
session_start();

if (!isset($_SESSION["logged_in"])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $theme = $_POST["theme"];
    setcookie("theme", $theme, time() + 86400 * 30);
    header("Location: dashboard.php");
    exit();
}

$currentTheme = $_COOKIE["theme"] ?? "light";
?>

<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            background-color: <?php echo $currentTheme === "dark" ? "#000" : "#fff"; ?>;
            color: <?php echo $currentTheme === "dark" ? "#fff" : "#000"; ?>;
        }
    </style>
</head>
<body>

<h3>Select Theme</h3>

<form method="POST">
    <select name="theme">
        <option value="light" <?php if ($currentTheme === "light") echo "selected"; ?>>Light Mode</option>
        <option value="dark" <?php if ($currentTheme === "dark") echo "selected"; ?>>Dark Mode</option>
    </select>
    <button type="submit">Save Preference</button>
</form>

<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>