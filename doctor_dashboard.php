<?php
session_start();
if (!isset($_SESSION['doctor'])) {
    header("Location: doctor_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Doctor Dashboard</title>
</head>
<body>
    <h1>Welcome Dr. <?php echo $_SESSION['doctor']; ?> 👨‍⚕️</h1>
    <a href="logout.php">Logout</a>
</body>
</html>
