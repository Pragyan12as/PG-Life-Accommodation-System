<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please Login to Book a Room!'); window.location='login.php';</script>";
    exit();
}

if (isset($_POST['book_now'])) {
    $property_id = $_POST['property_id'];
    $user_id = $_SESSION['user_id'];
    
    // Get user details for the booking record
    $user_sql = "SELECT * FROM users WHERE id = '$user_id'";
    $user_result = mysqli_query($conn, $user_sql);
    $user = mysqli_fetch_assoc($user_result);
    $full_name = $user['full_name'];
    $phone = $user['phone'];

    // Insert Booking
    $sql = "INSERT INTO bookings (property_id, user_id, full_name, phone) 
            VALUES ('$property_id', '$user_id', '$full_name', '$phone')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Booking Request Sent Successfully! The owner will contact you.'); window.location='property_details.php?id=$property_id';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>