<?php
session_start();
include 'db_connect.php';

// 1. Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'owner') {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id']) && isset($_GET['status'])) {
    $booking_id = $_GET['id'];
    $new_status = $_GET['status'];

    // 2. Fetch Booking & Property Details First
    // We need to know the 'property_id' and the 'type' (Single, PG, etc.)
    $query = "SELECT b.property_id, p.type 
              FROM bookings b 
              JOIN properties p ON b.property_id = p.id 
              WHERE b.id = '$booking_id'";
    
    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_assoc($result);
    
    $property_id = $data['property_id'];
    $room_type = $data['type'];

    // 3. Logic for ACCEPTING a booking
    if ($new_status == 'confirmed') {
        
        // A. Confirm the user's booking
        $confirm_sql = "UPDATE bookings SET status = 'confirmed' WHERE id = '$booking_id'";
        mysqli_query($conn, $confirm_sql);

        // B. CHECK: Is this an 'Exclusive' room (Not Shared)?
        if ($room_type != 'PG (Shared)') {
            // If it's a Single Room, 1BHK, or 2BHK -> We must REJECT everyone else
            $auto_reject_sql = "UPDATE bookings 
                                SET status = 'cancelled' 
                                WHERE property_id = '$property_id' 
                                AND id != '$booking_id' 
                                AND status = 'pending'";
            
            mysqli_query($conn, $auto_reject_sql);
        }

    } else {
        // 4. Logic for REJECTING (Just update status normally)
        $reject_sql = "UPDATE bookings SET status = '$new_status' WHERE id = '$booking_id'";
        mysqli_query($conn, $reject_sql);
    }

    // 5. Redirect back to Dashboard
    header("Location: dashboard.php");
    exit();
}
?>