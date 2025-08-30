<?php
// Start the session
session_start();

// If the user is already logged in, redirect to dashboard
if (isset($_SESSION['username'])) {
    header('Location: dashboard.php');
    exit();
}

$error = '';

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // Hardcoded credentials for demonstration
    $valid_username = 'jahnavi';
    $valid_password = 'jaanu';

    if ($username === $valid_username && $password === $valid_password) {
        $_SESSION['username'] = $username;  // Set session variable
        header('Location: dashboard.php');
        exit();
    } else {
        $error = 'Invalid username or password';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
<h1>welcome to webpage</h1>
<?php if (!empty($error)) { ?>
    <p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
<?php } ?>

<form method="post" action="">
    <label for="username">Username:</label>
    <input type="text" id="username" name="username" required><br><br>
    <label for="password">Password:</label>
    <input type="password" id="password" name="password" required><br><br>
    <button type="submit">Login</button>
</form>

</body>
</html>
