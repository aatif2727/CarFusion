<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "carfusiondb");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

$message = "";

// Add new car
if (isset($_POST['add_car'])) {

    $brand = trim($_POST['car_brand']);
    $model = trim($_POST['car_model']);
    $year = (int) $_POST['manufacturing_year'];
    $price = (float) $_POST['expected_price'];
    $fuel = trim($_POST['fuel_type']);
    $transmission = trim($_POST['transmission']);
    $description = trim($_POST['car_description']);

    if (
        $brand == "" || $model == "" || $year <= 0 ||
        $price <= 0 || $fuel == "" || $transmission == ""
    ) {
        $message = "Please fill in all required fields correctly.";
    } else {

        $image_name = "";

        // Upload car image if provided
        if (
            isset($_FILES['car_image']) &&
            $_FILES['car_image']['error'] != UPLOAD_ERR_NO_FILE
        ) {

            if ($_FILES['car_image']['error'] != UPLOAD_ERR_OK) {
                $message = "Image upload failed.";
            } else {

                $allowed_types = array("jpg", "jpeg", "png", "webp");
                $original_name = $_FILES['car_image']['name'];
                $extension = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));

                if (!in_array($extension, $allowed_types)) {
                    $message = "Only JPG, JPEG, PNG and WEBP images are allowed.";
                } else {

                    // Check that the uploaded file is actually an image
                    $image_info = getimagesize($_FILES['car_image']['tmp_name']);

                    if ($image_info === false) {
                        $message = "Please upload a valid image.";
                    } else {

                        $upload_folder = "uploads/";

                        if (!is_dir($upload_folder)) {
                            mkdir($upload_folder, 0775, true);
                        }

                        $image_name = uniqid("car_", true) . "." . $extension;
                        $image_path = $upload_folder . $image_name;

                        if (!move_uploaded_file($_FILES['car_image']['tmp_name'], $image_path)) {
                            $message = "Unable to save the uploaded image.";
                        }
                    }
                }
            }
        }

        if ($message == "") {

            $sql = "INSERT INTO sell
                    (car_brand, car_model, manufacturing_year, expected_price,
                     fuel_type, car_description, car_image, transmission)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = mysqli_prepare($conn, $sql);

            if ($stmt) {

                mysqli_stmt_bind_param(
                    $stmt,
                    "ssidssss",
                    $brand,
                    $model,
                    $year,
                    $price,
                    $fuel,
                    $description,
                    $image_name,
                    $transmission
                );

                if (mysqli_stmt_execute($stmt)) {
                    mysqli_stmt_close($stmt);
                    header("Location: manage-cars.php?added=1");
                    exit();
                } else {
                    $message = "Unable to add car. Please try again.";
                }

                mysqli_stmt_close($stmt);

            } else {
                $message = "Unable to prepare the database query.";
            }
        }
    }
}

// Delete selected car
if (isset($_POST['delete_car'])) {

    $car_id = (int) $_POST['car_id'];

    // Get the image filename before deleting the car
    $image_query = mysqli_prepare(
        $conn,
        "SELECT car_image FROM sell WHERE id = ?"
    );

    mysqli_stmt_bind_param($image_query, "i", $car_id);
    mysqli_stmt_execute($image_query);

    $image_result = mysqli_stmt_get_result($image_query);
    $image_data = mysqli_fetch_assoc($image_result);

    mysqli_stmt_close($image_query);

    // Delete the database record
    $delete_query = mysqli_prepare(
        $conn,
        "DELETE FROM sell WHERE id = ?"
    );

    mysqli_stmt_bind_param($delete_query, "i", $car_id);

    if (mysqli_stmt_execute($delete_query)) {

        // Remove the uploaded image, if one exists
        if (
            $image_data &&
            !empty($image_data['car_image']) &&
            is_file("uploads/" . basename($image_data['car_image']))
        ) {
            unlink("uploads/" . basename($image_data['car_image']));
        }

        mysqli_stmt_close($delete_query);

        header("Location: manage-cars.php?deleted=1");
        exit();

    } else {
        $message = "Unable to delete the car.";
    }

    mysqli_stmt_close($delete_query);
}

// Success messages
if (isset($_GET['added'])) {
    $message = "Car added successfully!";
}

if (isset($_GET['deleted'])) {
    $message = "Car deleted successfully!";
}

// Fetch all cars
$cars_query = "SELECT id, car_brand, car_model, manufacturing_year,
                      expected_price, fuel_type, transmission, car_image
               FROM sell
               ORDER BY id DESC";

$cars_result = mysqli_query($conn, $cars_query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CarFusion Admin - Manage Cars</title>

    <link rel="stylesheet" href="manage-cars.css">
</head>

<body>

    <header class="topbar">

        <a href="dashboard.php" class="logo">
            Car<span>Fusion</span>
        </a>

        <div class="top-actions">
            <span class="admin-user"></span>
            <a href="login.php" class="logout">↪ &nbsp; Logout</a>
        </div>

    </header>

    <div class="sidebar">

        <nav>
            <a href="dashboard.php" class="nav-link"><b>⌂</b> Dashboard</a>
            <a href="manage-cars.php" class="nav-link active"><b>▣</b> Manage Cars</a>
            <a href="users.php" class="nav-link"><b>♟</b> Users</a>
            <a href="enquiries.php" class="nav-link"><b>▤</b> Enquiries</a>
        </nav>

        <div class="tagline">
            Better Cars<br>
            Happier Journeys
            <i></i>
        </div>

    </div>

    <main class="main-content">

        <div class="page-heading">
            <div>
                <h1>Manage <span>Cars</span></h1>
                <p>View, add and remove car listings.</p>
            </div>

            <a href="#add-car" class="main-button">+&nbsp; Add New Car</a>
        </div>

        <?php if ($message != "") { ?>
            <div class="message">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php } ?>

        <div class="panel">

            <div class="table-heading">
                <h2>Car Listings</h2>
            </div>

            <div class="table-wrap">

                <table>
                    <tr>
                        <th>Car Name</th>
                        <th>Brand</th>
                        <th>Year</th>
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>

                    <?php
                    if ($cars_result && mysqli_num_rows($cars_result) > 0) {

                        while ($car = mysqli_fetch_assoc($cars_result)) {
                    ?>

                            <tr>
                                <td>
                                    <?php echo htmlspecialchars($car['car_model']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($car['car_brand']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($car['manufacturing_year']); ?>
                                </td>

                                <td>
                                    ₹ <?php echo number_format((float) $car['expected_price'], 0, '.', ','); ?>
                                </td>

                                <td>
                                    <form method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this car?');">

                                        <input type="hidden"
                                               name="car_id"
                                               value="<?php echo (int) $car['id']; ?>">

                                        <button type="submit"
                                                name="delete_car"
                                                class="delete">
                                            Delete
                                        </button>

                                    </form>
                                </td>
                            </tr>

                    <?php
                        }

                    } else {
                    ?>

                        <tr>
                            <td colspan="5">No cars found in the database.</td>
                        </tr>

                    <?php } ?>

                </table>

            </div>

        </div>

        <div class="panel form-panel" id="add-car">

            <h2>Add New Car</h2>

            <form class="form-grid"
                  method="POST"
                  action="manage-cars.php"
                  enctype="multipart/form-data">

                <label>
                    Car Brand *
                    <input type="text"
                           name="car_brand"
                           placeholder="e.g. Toyota"
                           required>
                </label>

                <label>
                    Car Model *
                    <input type="text"
                           name="car_model"
                           placeholder="e.g. Fortuner"
                           required>
                </label>

                <label>
                    Manufacturing Year *
                    <input type="number"
                           name="manufacturing_year"
                           min="1900"
                           max="<?php echo date('Y') + 1; ?>"
                           placeholder="<?php echo date('Y'); ?>"
                           required>
                </label>

                <label>
                    Expected Price (₹) *
                    <input type="number"
                           name="expected_price"
                           min="1"
                           step="0.01"
                           placeholder="Enter price"
                           required>
                </label>

                <label>
                    Fuel Type *
                    <select name="fuel_type" required>
                        <option value="">Select fuel type</option>
                        <option value="Petrol">Petrol</option>
                        <option value="Diesel">Diesel</option>
                        <option value="CNG">CNG</option>
                        <option value="Electric">Electric</option>
                        <option value="Hybrid">Hybrid</option>
                    </select>
                </label>

                <label>
                    Transmission *
                    <select name="transmission" required>
                        <option value="">Select transmission</option>
                        <option value="Manual">Manual</option>
                        <option value="Automatic">Automatic</option>
                    </select>
                </label>

                <label class="full-width">
                    Car Description
                    <textarea name="car_description"
                              rows="4"
                              placeholder="Enter car details"></textarea>
                </label>

                <label class="full-width">
                    Car Image
                    <input type="file"
                           name="car_image"
                           accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                    <small>Optional. JPG, JPEG, PNG or WEBP.</small>
                </label>

                <button type="submit" name="add_car" class="main-button">
                    Save Car
                </button>

            </form>

        </div>

    </main>

</body>

</html>

<?php
mysqli_close($conn);
?>