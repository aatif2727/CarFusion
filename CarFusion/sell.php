<?php
$conn = mysqli_connect("localhost", "root", "", "carfusiondb");

if (!$conn)
{
    die("Database connection failed: " . mysqli_connect_error());
}

$msg = "";

if (isset($_POST["submit_car"]))
{
    $brand = trim($_POST["car_brand"] ?? "");
    $model = trim($_POST["car_model"] ?? "");
    $year = $_POST["manufacturing_year"] ?? "";
    $price = $_POST["expected_price"] ?? "";
    $fuel = $_POST["fuel_type"] ?? "";
    $transmission = $_POST["transmission"] ?? "";
    $description = trim($_POST["car_description"] ?? "");

    if (
        $brand == "" || $model == "" || $year == "" ||
        $price == "" || $fuel == "" || $transmission == "" ||
        $description == ""
    )
    {
        $msg = "Please fill in all car details.";
    }
    elseif (
        !isset($_FILES["car_image"]) ||
        $_FILES["car_image"]["error"] != UPLOAD_ERR_OK
    )
    {
        $msg = "Please select an image to upload.";
    }
    elseif ($_FILES["car_image"]["size"] > 5 * 1024 * 1024)
    {
        $msg = "Image size must be less than 5 MB.";
    }
    else
    {
        $temp = $_FILES["car_image"]["tmp_name"];
        $imageInfo = getimagesize($temp);
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($temp);

        $types = array(
            "image/jpeg" => "jpg",
            "image/png" => "png",
            "image/webp" => "webp"
        );

        if ($imageInfo === false || !isset($types[$mime]))
        {
            $msg = "Only JPG, PNG and WebP images are allowed.";
        }
        else
        {
            $uploadDir = __DIR__ . "/uploads/cars/";

            if (!is_dir($uploadDir))
            {
                mkdir($uploadDir, 0755, true);
            }

            $filename = uniqid("car_", true) . "." . $types[$mime];
            $folder = $uploadDir . $filename;
            $imagePath = "uploads/cars/" . $filename;

            if (move_uploaded_file($temp, $folder))
            {
                $q = "INSERT INTO sell
                (car_brand, car_model, manufacturing_year,
                expected_price, fuel_type, transmission,
                car_description, car_image)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

                $stmt = mysqli_prepare($conn, $q);

                if ($stmt)
                {
                    mysqli_stmt_bind_param(
                        $stmt,
                        "ssidssss",
                        $brand,
                        $model,
                        $year,
                        $price,
                        $fuel,
                        $transmission,
                        $description,
                        $imagePath
                    );

                    if (mysqli_stmt_execute($stmt))
                    {
                        $msg = "Car details submitted successfully!";
                    }
                    else
                    {
                        unlink($folder);
                        $msg = "Error saving car details: " .
                               mysqli_stmt_error($stmt);
                    }

                    mysqli_stmt_close($stmt);
                }
                else
                {
                    unlink($folder);
                    $msg = "Database query error: " . mysqli_error($conn);
                }
            }
            else
            {
                $msg = "Image upload failed. Check folder permissions.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sell Cars - CarFusion</title>
	<link rel="stylesheet" href="sell.css">
</head>

<body>

<header>
    <div class="logo">Car<span>Fusion</span></div>

    <nav>
        <a href="index.html">Home</a>
        <a href="buy.php">Buy Cars</a>
        <a href="sell.php">Sell Cars</a>
        <a href="emi.html">EMI Calculator</a>
        <a href="contact.html">Contact Us</a>
    </nav>
</header>

<hr>

<section class="sell-heading">
    <h1>Sell Your <span>Car</span></h1>
</section>

<section class="sell-box">

    <h2>Enter Car Details</h2>

    <?php if ($msg != "") { ?>
        <div class="message">
            <?php echo htmlspecialchars($msg); ?>
        </div>
    <?php } ?>

    <form method="POST" action="sell.php"
          enctype="multipart/form-data">

        <div class="row">
            <div class="input-box">
                <label>Car Brand</label>
                <input type="text" name="car_brand"
                       placeholder="Enter brand" required>
            </div>

            <div class="input-box">
                <label>Car Model</label>
                <input type="text" name="car_model"
                       placeholder="Enter model" required>
            </div>
        </div>

        <div class="row">
            <div class="input-box">
                <label>Manufacturing Year</label>
                <input type="number" name="manufacturing_year"
                       min="1886" max="2100"
                       placeholder="Example: 2023" required>
            </div>

            <div class="input-box">
                <label>Expected Price</label>
                <input type="number" name="expected_price"
                       min="1" step="0.01"
                       placeholder="Enter price" required>
            </div>
        </div>

        <div class="row">
            <div class="input-box">
                <label>Fuel Type</label>
                <select name="fuel_type" required>
                    <option value="">Select fuel type</option>
                    <option value="Petrol">Petrol</option>
                    <option value="Diesel">Diesel</option>
                    <option value="Electric">Electric</option>
                    <option value="CNG">CNG</option>
                </select>
            </div>

            <div class="input-box">
                <label>Transmission</label>
                <select name="transmission" required>
                    <option value="">Select transmission</option>
                    <option value="Manual">Manual</option>
                    <option value="Automatic">Automatic</option>
                </select>
            </div>
        </div>

        <div class="input-box full">
            <label>Car Description</label>
            <textarea name="car_description"
                      placeholder="Enter details about your car"
                      required></textarea>
        </div>

        <div class="input-box full">
            <label>Upload Car Image</label>
            <input type="file" name="car_image"
                   accept="image/jpeg,image/png,image/webp"
                   required>
        </div>

        <button type="submit" class="submit" name="submit_car">
            Submit Car
        </button>

    </form>
</section>

<footer>
    <div class="footer-content">

        <div class="footer-about">
            <div class="footer-logo">Car<span>Fusion</span></div>
            <p>Buy or sell cars at the best price.</p>
            <p>Drive Smart. Buy Better. Sell Easier.</p>
        </div>

        <div class="footer-links">
            <h3>Quick Links</h3>
            <a href="index.html">Home</a>
            <a href="buy.php">Buy Cars</a>
            <a href="sell.php">Sell Cars</a>
            <a href="emi.html">EMI Calculator</a>
            <a href="contact.html">Contact Us</a>
        </div>

        <div class="footer-contact">
            <h3>Contact Us</h3>
            <p>📞 +91 98989 89898</p>
            <p>✉ carfusion@gmail.com</p>
            <p>📍 Ahmedabad, India</p>
        </div>

    </div>

    <div class="footer-bottom">
        <p>&copy; 2026 CarFusion. All rights reserved.</p>
        <p>Privacy Policy &nbsp; | &nbsp; Terms & Conditions</p>
    </div>
</footer>

</body>
</html>