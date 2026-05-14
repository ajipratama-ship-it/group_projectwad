<?php
session_start();
session_destroy(); // Clear all session data
header("Location: login.php"); // Send back to login
exit();
?>