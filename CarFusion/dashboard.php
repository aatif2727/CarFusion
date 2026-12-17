
<?php
$conn = mysqli_connect("localhost", "root", "", "carfusiondb");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

/* Total Cars Listed */
$sqlCars = "SELECT COUNT(*) AS total FROM sell";
$resultCars = mysqli_query($conn, $sqlCars);
$totalCars = mysqli_fetch_assoc($resultCars)['total'];

/* Total Users */
$sqlUsers = "SELECT COUNT(*) AS total FROM user";
$resultUsers = mysqli_query($conn, $sqlUsers);
$totalUsers = mysqli_fetch_assoc($resultUsers)['total'];

/* Total Enquiries */
$sqlEnquiries = "SELECT COUNT(*) AS total FROM contact";
$resultEnquiries = mysqli_query($conn, $sqlEnquiries);
$totalEnquiries = mysqli_fetch_assoc($resultEnquiries)['total'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CarFusion Admin - Dashboard</title>
    <link rel="stylesheet" href="dashboard.css">
</head>

<body>
    <header class="topbar">
        <a href="dashboard.php" class="logo">Car<span>Fusion</span></a>
        <div class="top-actions">
            <span class="admin-user"></span>
            <a href="login.php" class="logout">↪ &nbsp; Logout</a>
        </div>
    </header>

    <div class="sidebar">
        <nav>
            <a href="dashboard.php" class="nav-link active"><b>⌂</b> Dashboard</a>
            <a href="manage-cars.php" class="nav-link"><b>▣</b> Manage Cars</a>
            <a href="users.php" class="nav-link"><b>♟</b> Users</a>
            <a href="enquiries.php" class="nav-link"><b>▤</b> Enquiries</a>
        </nav>

        <div class="tagline">Better Cars<br>Happier Journeys<i></i></div>
    </div>

    <main class="main-content">
        <div class="page-heading">
            <div>
                <h1>Welcome, <span>Admin</span></h1>
                <p>Here's a quick overview of your car platform.</p>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon red">▣</div>
                <p>Total Cars Listed</p>
                <h2><?php echo $totalCars; ?></h2>
            </div>

            <div class="stat-card">
                <div class="stat-icon blue">♟</div>
                <p>Total Users</p>
                <h2><?php echo $totalUsers; ?></h2>
            </div>

            <div class="stat-card">
                <div class="stat-icon green">▤</div>
                <p>Total Enquiries</p>
                <h2><?php echo $totalEnquiries; ?></h2>
            </div>
        </div>

        <div class="panel">
            <div class="section-heading">
                <div class="bolt">ϟ</div>
                <div>
                    <h2>Quick Actions</h2>
                    <p>Manage your platform with ease.</p>
                </div>
            </div>

            <div class="quick-grid">
                <a href="manage-cars.html" class="quick-card quick-red">
                    <div class="quick-icon">▣</div>
                    <h3>Manage Cars</h3>
                    <p>Add, update, or remove car listings.</p>
                    <span class="arrow">➜</span>
                </a>

                <a href="users.html" class="quick-card quick-blue">
                    <div class="quick-icon">♟</div>
                    <h3>View Users</h3>
                    <p>Check registered users and their details.</p>
                    <span class="arrow">➜</span>
                </a>

                <a href="enquiries.html" class="quick-card quick-green">
                    <div class="quick-icon">▤</div>
                    <h3>View Enquiries</h3>
                    <p>Read and manage customer enquiries.</p>
                    <span class="arrow">➜</span>
                </a>

                <a href="manage-cars.html" class="quick-card quick-purple">
                    <div class="quick-icon">⚙</div>
                    <h3>Manage Listings</h3>
                    <p>Review and maintain available cars.</p>
                    <span class="arrow">➜</span>
                </a>
            </div>
        </div>
    </main>
</body>

</html>
```