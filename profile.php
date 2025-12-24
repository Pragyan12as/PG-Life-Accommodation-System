<?php
session_start();
include 'db_connect.php';

// 1. Security Check: Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// 2. Fetch User Details
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE id = '$user_id'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile - PG Life</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="logo.jpg" alt="Logo" width="40" height="40" class="me-2 rounded-circle">
                <span class="fw-bold">PG LIFE</span>
            </a>
            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white text-center">
                        <h4>My Profile</h4>
                    </div>
                    <div class="card-body text-center">
                        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" width="100" class="mb-3 rounded-circle border">
                        
                        <h3 class="mb-1"><?php echo $user['full_name']; ?></h3>
                        <p class="text-muted"><?php echo ucfirst($user['role']); ?></p>
                        
                        <hr>

                        <div class="text-start px-4">
                            <div class="mb-3">
                                <label class="fw-bold">Email:</label>
                                <p class="form-control-plaintext"><?php echo $user['email']; ?></p>
                            </div>
                            <div class="mb-3">
                                <label class="fw-bold">Phone:</label>
                                <p class="form-control-plaintext"><?php echo $user['phone']; ?></p>
                            </div>
                        </div>

                        <a href="index.php" class="btn btn-outline-primary w-100 mt-3">Search for Rooms</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>