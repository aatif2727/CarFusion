
<?php
$conn = mysqli_connect("localhost", "root", "", "carfusiondb");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Count total users
$count_query = "SELECT COUNT(*) AS total FROM user";
$count_result = mysqli_query($conn, $count_query);
$count_row = mysqli_fetch_assoc($count_result);
$total_users = $count_row['total'];

// Fetch all users
$query = "SELECT id, uname FROM user ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CarFusion Admin - Users</title>
    <link rel="stylesheet" href="users.css">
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

            <a href="users.php" class="nav-link active">
                <b>♟</b> Users
            </a>

            <a href="enquiries.php" class="nav-link">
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
                <h1>Registered <span>Users</span></h1>
            </div>
        </div>

        <div class="stats-grid two-cards">
            <div class="stat-card">
                <div class="stat-icon blue">♟</div>
                <p>Total Users</p>
                <h2><?php echo $total_users; ?></h2>
            </div>
        </div>

        <div class="panel">

            <div class="table-heading">
                <h2>Users List</h2>
            </div>

            <div class="table-wrap">
                <table>
                    <tr>
                        <th>User ID</th>
                        <th>Username</th>
                    </tr>

                    <?php
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                    ?>

                    <tr>
                        <td><?php echo $row['id']; ?></td>

                        <td>
                            <?php echo htmlspecialchars($row['uname']); ?>
                        </td>
                    </tr>

                    <?php
                        }
                    } else {
                    ?>

                    <tr>
                        <td colspan="2">No registered users found.</td>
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
