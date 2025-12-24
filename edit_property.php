<?php
session_start();
include 'db_connect.php';

// 1. Check if User is Logged In
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];
$message = "";

// 2. Fetch Current Data
$sql = "SELECT * FROM properties WHERE id = '$id'";
$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($result);

// Security Check: Ensure the logged-in user is the owner
if ($data['owner_id'] != $_SESSION['user_id']) {
    die("Access Denied: You do not own this property.");
}

// 3. Handle Form Submission (Update Logic)
if (isset($_POST['update_property'])) {
    $title = $_POST['title'];
    $price = $_POST['price'];
    $address = $_POST['address'];
    $description = $_POST['description'];
    $state = $_POST['state'];
    $type = $_POST['type'];

    // Update Query (Basic Details)
    $update_sql = "UPDATE properties SET 
                   title='$title', price='$price', address='$address', 
                   description='$description', state='$state', type='$type' 
                   WHERE id='$id'";

    if (mysqli_query($conn, $update_sql)) {
        $message = "Property updated successfully!";
        // Refresh data to show changes immediately
        $data['title'] = $title;
        $data['price'] = $price;
        $data['address'] = $address;
        $data['description'] = $description;
        $data['state'] = $state;
        $data['type'] = $type;
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Property - PG Life</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-warning">
                    <h4 class="mb-0">Edit Property</h4>
                </div>
                <div class="card-body">
                    
                    <?php if($message): ?>
                        <div class="alert alert-success"><?php echo $message; ?> <a href="index.php">Go Back</a></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label>Title</label>
                            <input type="text" name="title" class="form-control" value="<?php echo $data['title']; ?>" required>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>State</label>
                                <select name="state" class="form-select">
                                    <option value="Odisha" <?php if($data['state']=='Odisha') echo 'selected'; ?>>Odisha</option>
                                    <option value="Delhi" <?php if($data['state']=='Delhi') echo 'selected'; ?>>Delhi</option>
                                    <option value="Maharashtra" <?php if($data['state']=='Maharashtra') echo 'selected'; ?>>Maharashtra</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Type</label>
                                <select name="type" class="form-select">
                                    <option value="Single Room" <?php if($data['type']=='Single Room') echo 'selected'; ?>>Single Room</option>
                                    <option value="1 BHK" <?php if($data['type']=='1 BHK') echo 'selected'; ?>>1 BHK</option>
                                    <option value="2 BHK" <?php if($data['type']=='2 BHK') echo 'selected'; ?>>2 BHK</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label>Price (₹)</label>
                            <input type="number" name="price" class="form-control" value="<?php echo $data['price']; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label>Address</label>
                            <input type="text" name="address" class="form-control" value="<?php echo $data['address']; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label>Description</label>
                            <textarea name="description" class="form-control" rows="4"><?php echo $data['description']; ?></textarea>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" name="update_property" class="btn btn-warning">Update Property</button>
                            <a href="index.php" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>