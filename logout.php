<?php
session_start();
session_destroy(); // Kill the session
header("Location: index.php"); // Go back to home
?>