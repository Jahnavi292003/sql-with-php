<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h1> <?php echo htmlspecialchars($_SESSION['username']); ?>! webpage</h1><br><br>
<p><a href="logout.php">Logout</a></p>

</body>
</html>
