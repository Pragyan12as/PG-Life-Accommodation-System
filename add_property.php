<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'owner') {
    header("Location: login.php");
    exit();
}

if (isset($_POST['add_property'])) {
    $title = $_POST['title'];
    $state = $_POST['state'];
    $price = $_POST['price'];
    $type = $_POST['type'];
    $description = $_POST['description'];
    $total_beds = $_POST['total_beds']; 
    $owner_id = $_SESSION['user_id'];

    // --- UPLOAD LOGIC FOR 3 IMAGES ---
    
    // Image 1 (Mandatory)
    $image1 = $_FILES['image1']['name'];
    move_uploaded_file($_FILES['image1']['tmp_name'], "uploads/" . basename($image1));

    // Image 2 (Optional)
    $image2 = "";
    if(!empty($_FILES['image2']['name'])) {
        $image2 = $_FILES['image2']['name'];
        move_uploaded_file($_FILES['image2']['tmp_name'], "uploads/" . basename($image2));
    }

    // Image 3 (Optional)
    $image3 = "";
    if(!empty($_FILES['image3']['name'])) {
        $image3 = $_FILES['image3']['name'];
        move_uploaded_file($_FILES['image3']['tmp_name'], "uploads/" . basename($image3));
    }

    $sql = "INSERT INTO properties (owner_id, title, state, price, type, description, image_path, image2, image3, total_beds) 
            VALUES ('$owner_id', '$title', '$state', '$price', '$type', '$description', '$image1', '$image2', '$image3', '$total_beds')";
    
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Property Added Successfully!'); window.location='dashboard.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add Property - PG Life</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-warning text-center">
                        <h4>Add New Room (Upload up to 3 Photos)</h4>
                    </div>
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data">
                            
                            <div class="mb-3">
                                <label>Property Title</label>
                                <input type="text" name="title" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>State</label>
                                <select name="state" class="form-select">
                                    <option>Odisha</option>
                                    <option>Delhi</option>
                                    <option>Maharashtra</option>
                                    <option>Karnataka</option>
                                </select>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label>Price (₹)</label>
                                    <input type="number" name="price" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>Type</label>
                                    <select name="type" id="typeSelect" class="form-select" onchange="toggleBeds()">
                                        <option value="Single Room">Single Room</option>
                                        <option value="1 BHK">1 BHK</option>
                                        <option value="2 BHK">2 BHK</option>
                                        <option value="PG (Shared)">PG (Shared)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3" id="bedInputDiv" style="display: none;">
                                <label class="fw-bold text-primary">Total Beds Available?</label>
                                <input type="number" name="total_beds" id="totalBedsInput" class="form-control" value="1" min="1">
                            </div>

                            <div class="mb-3">
                                <label>Description</label>
                                <textarea name="description" class="form-control" rows="3" required></textarea>
                            </div>

                            <hr>
                            
                            <div class="mb-3">
                                <label class="fw-bold">Main Photo (Required)</label>
                                <input type="file" name="image1" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Second Photo (Optional)</label>
                                <input type="file" name="image2" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label>Third Photo (Optional)</label>
                                <input type="file" name="image3" class="form-control">
                            </div>

                            <button type="submit" name="add_property" class="btn btn-warning w-100">Add Property</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleBeds() {
            var type = document.getElementById("typeSelect").value;
            var bedDiv = document.getElementById("bedInputDiv");
            var bedInput = document.getElementById("totalBedsInput");
            if (type === "PG (Shared)") {
                bedDiv.style.display = "block";
            } else {
                bedDiv.style.display = "none";
                bedInput.value = "1"; 
            }
        }
    </script>
</body>
</html>