<?php
session_start();
include 'db_connect.php';

// --- SEARCH FILTER LOGIC ---
$whereClause = "1=1"; 

if(isset($_GET['filter'])) {
    if(!empty($_GET['state']) && $_GET['state'] != 'All') {
        $state = $_GET['state'];
        $whereClause .= " AND state = '$state'";
    }
    if(!empty($_GET['type']) && $_GET['type'] != 'All') {
        $type = $_GET['type'];
        $whereClause .= " AND type = '$type'";
    }
    if(!empty($_GET['min_price'])) {
        $min = $_GET['min_price'];
        $whereClause .= " AND price >= $min";
    }
    if(!empty($_GET['max_price'])) {
        $max = $_GET['max_price'];
        $whereClause .= " AND price <= $max";
    }
}

// --- SUBQUERY TO COUNT BOOKINGS ---
$sql = "SELECT p.*,
               (SELECT COUNT(*) FROM bookings b WHERE b.property_id = p.id AND b.status = 'confirmed') as booked_count
        FROM properties p
        WHERE $whereClause
        ORDER BY p.id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PG Life - Find Your Second Home</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        /* --- 1. GLOBAL FONTS & TRANSITIONS --- */
        body {
            font-family: 'Poppins', sans-serif;
            transition: background-color 0.3s, color 0.3s;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* --- 2. NEW BACKGROUND PATTERN (DOTS) --- */
        body {
            background-color: #f8f9fa; 
            background-image: radial-gradient(#dee2e6 1px, transparent 1px);
            background-size: 20px 20px; 
            background-attachment: fixed; 
        }

        /* --- 3. CARD HOVER EFFECTS --- */
        .card {
            border: none;
            border-radius: 12px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            overflow: hidden;
            background: white; 
        }
        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
        }

        /* --- 4. STICKY FILTER BOX --- */
        .filter-card {
            position: sticky;
            top: 100px;
            border-radius: 12px;
            border: none;
            background: white;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }

        /* --- 5. DARK MODE OVERRIDES --- */
        [data-bs-theme="dark"] body { 
            background-color: #121212; 
            background-image: radial-gradient(#333 1px, transparent 1px); 
        }
        [data-bs-theme="dark"] .navbar { 
            background-color: #000 !important; 
            border-bottom: 1px solid #333;
        }
        [data-bs-theme="dark"] .card, 
        [data-bs-theme="dark"] .filter-card { 
            background-color: #1e1e1e; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.3); 
        }
        [data-bs-theme="dark"] footer {
            background-color: #121212 !important;
            border-top: 1px solid #333;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-dark bg-dark sticky-top mb-4 shadow-sm py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="logo.jpg" alt="Logo" width="50" height="50" class="me-3 rounded-circle border border-2 border-white">
                <div>
                    <span class="fw-bold fs-4 d-block" style="line-height: 1;">PG LIFE</span>
                    <small style="font-size: 10px; opacity: 0.7; letter-spacing: 1px;">FIND YOUR COMFORT</small>
                </div>
            </a>

            <div class="d-flex align-items-center gap-2">
                <a href="add_property.php" class="btn btn-warning btn-sm fw-bold text-dark">+ Add Room</a>

                <?php if(isset($_SESSION['user_id'])): ?>
                    
                    <?php if(isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'owner'): ?>
                        <a href="dashboard.php" class="btn btn-info btn-sm text-white">Owner Dashboard</a>
                    <?php else: ?>
                        <a href="profile.php" class="btn btn-secondary btn-sm">My Profile</a>
                    <?php endif; ?>

                    <div class="text-white mx-2 d-none d-lg-block text-end">
                        <small class="d-block text-white-50" style="font-size: 10px;">Welcome back,</small>
                        <span class="fw-semibold"><?php echo explode(' ', $_SESSION['user_name'])[0]; ?></span>
                    </div>

                    <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>

                <?php else: ?>
                    <a href="login.php" class="btn btn-outline-light btn-sm">Login</a>
                    <a href="register.php" class="btn btn-primary btn-sm">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        <div class="row">
            
            <div class="col-md-3 mb-4">
                <div class="card filter-card p-3">
                    <h5 class="mb-3 fw-bold">🔍 Filter Rooms</h5>
                    <form action="index.php" method="GET">
                        <div class="mb-3">
                            <label class="form-label small text-muted fw-bold">LOCATION</label>
                            <select name="state" class="form-select">
                                <option value="All">All Locations</option>
                                <option>Odisha</option>
                                <option>Delhi</option>
                                <option>Maharashtra</option>
                                <option>Karnataka</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted fw-bold">ROOM TYPE</label>
                            <select name="type" class="form-select">
                                <option value="All">Any Type</option>
                                <option>Single Room</option>
                                <option>1 BHK</option>
                                <option>2 BHK</option>
                                <option>PG (Shared)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted fw-bold">PRICE (₹)</label>
                            <div class="d-flex gap-2">
                                <input type="number" name="min_price" class="form-control" placeholder="Min">
                                <input type="number" name="max_price" class="form-control" placeholder="Max">
                            </div>
                        </div>
                        <button type="submit" name="filter" class="btn btn-primary w-100 fw-bold">Apply Filters</button>
                        <a href="index.php" class="btn btn-link w-100 btn-sm text-decoration-none mt-1">Clear All</a>
                    </form>
                </div>
            </div>

            <div class="col-md-9">
                <div class="row g-4">
                    <?php if(mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                            <div class="col-md-6 col-lg-4">
                                <div class="card h-100 shadow-sm">
                                    
                                    <div style="height: 200px; overflow: hidden;">
                                        <img src="uploads/<?php echo $row['image_path']; ?>" class="w-100 h-100" style="object-fit: cover;" alt="Room Image">
                                    </div>

                                    <div class="card-body d-flex flex-column">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <h5 class="card-title fw-bold text-truncate mb-0" style="max-width: 60%;" title="<?php echo $row['title']; ?>">
                                                <?php echo $row['title']; ?>
                                            </h5>
                                            <span class="text-primary fw-bold">₹<?php echo $row['price']; ?></span>
                                        </div>

                                        <div class="mb-2">
                                            <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25">
                                                📍 <?php echo $row['state']; ?>
                                            </span>
                                            <span class="badge rounded-pill bg-success bg-opacity-10 text-success border border-success border-opacity-25">
                                                🏠 <?php echo $row['type']; ?>
                                            </span>
                                        </div>

                                        <?php
                                            $beds_taken = $row['booked_count'];
                                            $total_beds = $row['total_beds'];
                                            $beds_available = $total_beds - $beds_taken;
                                        ?>
                                        <div class="mb-3">
                                            <?php if($beds_available <= 0): ?>
                                                <span class="badge rounded-pill bg-danger text-white w-100 py-2 fw-normal">
                                                    ❌ House Full / No Vacancy
                                                </span>
                                            
                                            <?php elseif($row['type'] == 'PG (Shared)'): ?>
                                                <span class="badge rounded-pill bg-success text-white w-100 py-2 fw-normal">
                                                    ✅ <?php echo $beds_available; ?> Beds Left
                                                </span>
                                            
                                            <?php else: ?>
                                                <span class="badge rounded-pill bg-success text-white w-100 py-2 fw-normal">
                                                    ✅ Room Vacant
                                                </span>
                                            <?php endif; ?>
                                        </div>

                                        <div class="mt-auto d-flex gap-2">
                                            <a href="property_details.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-primary btn-sm flex-grow-1">View Details</a>
                                            
                                            <?php if(isset($_SESSION['user_id']) && $_SESSION['user_id'] == $row['owner_id']): ?>
                                                <a href="edit_property.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">✏️</a>
                                                <a href="delete_property.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?');">🗑️</a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    
                    <?php else: ?>
                        <div class="col-12 text-center py-5">
                            <div class="opacity-50 display-1">🏠</div>
                            <h3 class="mt-3 text-muted">No Rooms Found</h3>
                            <p class="text-muted">Try adjusting your filters.</p>
                            <a href="index.php" class="btn btn-primary mt-2">Show All Rooms</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <footer class="mt-auto py-4 text-center border-top">
        <div class="container">
            <p class="mb-1 fw-bold text-uppercase tracking-wider">PG Life</p>
            <p class="small text-muted mb-0">&copy; 2025 Designed by Pragyan Saswat Panda</p>
        </div>
    </footer>

    <button id="themeToggle" class="btn btn-dark position-fixed bottom-0 end-0 m-4 rounded-circle shadow-lg d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; z-index: 1000; font-size: 1.2rem;">
        🌙
    </button>

    <script>
        const toggleButton = document.getElementById('themeToggle');
        const htmlElement = document.documentElement;

        if (localStorage.getItem('theme') === 'dark') {
            htmlElement.setAttribute('data-bs-theme', 'dark');
            toggleButton.innerHTML = '☀️';
            toggleButton.classList.replace('btn-dark', 'btn-light');
        }

        toggleButton.addEventListener('click', () => {
            if (htmlElement.getAttribute('data-bs-theme') === 'dark') {
                htmlElement.setAttribute('data-bs-theme', 'light');
                localStorage.setItem('theme', 'light');
                toggleButton.innerHTML = '🌙';
                toggleButton.classList.replace('btn-light', 'btn-dark');
            } else {
                htmlElement.setAttribute('data-bs-theme', 'dark');
                localStorage.setItem('theme', 'dark');
                toggleButton.innerHTML = '☀️';
                toggleButton.classList.replace('btn-dark', 'btn-light');
            }
        });
    </script>

</body>
</html>