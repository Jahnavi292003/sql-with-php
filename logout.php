<?php
// Start session and destroy it to logout
session_start();
session_destroy();
header('Location: login.php');
exit();
?>
