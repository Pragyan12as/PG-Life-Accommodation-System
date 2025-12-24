<?php
include 'db_connect.php';
$message = "";

if (isset($_POST['register'])) {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];
    $role = $_POST['role']; // <--- Get the selected role (student or owner)

    // Check if email already exists
    $check = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $check);

    if (mysqli_num_rows($result) > 0) {
        $message = "Email already registered!";
    } else {
        // Insert with the selected ROLE
        $sql = "INSERT INTO users (full_name, email, phone, password, role) 
                VALUES ('$full_name', '$email', '$phone', '$password', '$role')";
        
        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Registration Successful! Login now.'); window.location='login.php';</script>";
        } else {
            $message = "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Register - PG Life</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white text-center">
                        <h4>Create Account</h4>
                    </div>
                    <div class="card-body">
                        <?php if($message) echo "<div class='alert alert-danger'>$message</div>"; ?>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label>Full Name</label>
                                <input type="text" name="full_name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Phone Number</label>
                                <input type="text" name="phone" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="fw-bold">I am a:</label>
                                <select name="role" class="form-select">
                                    <option value="student">Student (I want to find a room)</option>
                                    <option value="owner">House Owner (I want to list rooms)</option>
                                </select>
                            </div>
                            <button type="submit" name="register" class="btn btn-primary w-100">Register</button>
                        </form>
                        <div class="text-center mt-3">
                            <a href="login.php">Already have an account? Login</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>