<?php
session_start();
include 'db_connect.php';

// 1. Check if user is logged in (Security)
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// 2. Check if an ID is provided
if (isset($_GET['id'])) {
    $property_id = $_GET['id'];

    // 3. Delete the property from the database
    $sql = "DELETE FROM properties WHERE id = '$property_id'";

    if (mysqli_query($conn, $sql)) {
        // Success: Redirect back to home
        header("Location: index.php?msg=deleted");
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
} else {
    header("Location: index.php");
}
?>