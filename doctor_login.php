<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    // Example validation (replace with DB later)
    if ($email === "doctor@hospital.com" && $password === "admin123") {
        echo "<h2 style='text-align:center; color:green;'>Login Successful ✅</h2>";
        echo "<p style='text-align:center;'>Welcome, Dr.!</p>";
        // Optionally redirect to dashboard
        // header('Location: dashboard.php');
        // exit;
    } else {
        echo "<h2 style='text-align:center; color:red;'>Invalid credentials ❌</h2>";
        echo "<p style='text-align:center;'><a href='d1.html'>Try Again</a></p>";
    }
} else {
    echo "<h2 style='color:red; text-align:center;'>Invalid access ❌</h2>";
    echo "<p style='text-align:center;'>Please login from the <a href='d1.html'>login page</a>.</p>";
}
?>
