
<?php
$conn = mysqli_connect("localhost", "root", "", "carfusiondb");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Count total enquiries
$count_query = "SELECT COUNT(*) AS total FROM contact";
$count_result = mysqli_query($conn, $count_query);
$count_row = mysqli_fetch_assoc($count_result);
$total_enquiries = $count_row['total'];

// Fetch all enquiries
$query = "SELECT * FROM contact ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CarFusion Admin - Enquiries</title>
    <link rel="stylesheet" href="enquiries.css">
</head>

<body>

    <header class="topbar">
        <a href="dashboard.php" class="logo">Car<span>Fusion</span></a>

        <div class="top-actions">
            <span class="admin-user">Admin</span>
            <a href="login.php" class="logout">↪ &nbsp; Logout</a>
        </div>
    </header>

    <div class="sidebar">
        <nav>
            <a href="dashboard.php" class="nav-link">
                <b>⌂</b> Dashboard
            </a>

            <a href="manage-cars.php" class="nav-link">
                <b>▣</b> Manage Cars
            </a>

            <a href="users.php" class="nav-link">
                <b>♟</b> Users
            </a>

            <a href="enquiries.php" class="nav-link active">
                <b>▤</b> Enquiries
            </a>
        </nav>

        <div class="tagline">
            Better Cars<br>Happier Journeys<i></i>
        </div>
    </div>

    <main class="main-content">

        <div class="page-heading">
            <div>
                <h1>Customer <span>Enquiries</span></h1>
            </div>
        </div>

        <div class="stats-grid two-cards">
            <div class="stat-card">
                <div class="stat-icon green">▤</div>
                <p>Total Enquiries</p>
                <h2><?php echo $total_enquiries; ?></h2>
            </div>
        </div>

        <div class="panel">

            <div class="table-heading">
                <h2>Recent Enquiries</h2>
            </div>

            <div class="table-wrap">
                <table>
                    <tr>
                        <th>Customer</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Message</th>
                    </tr>

                    <?php
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                    ?>

                    <tr>
                        <td>
                            <?php echo htmlspecialchars($row['name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['email']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['subject']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['message']); ?>
                        </td>
                    </tr>

                    <?php
                        }
                    } else {
                    ?>

                    <tr>
                        <td colspan="4">No enquiries found.</td>
                    </tr>

                    <?php
                    }
                    ?>
                </table>
            </div>

        </div>

    </main>

</body>
</html>

<?php
mysqli_close($conn);
?>
