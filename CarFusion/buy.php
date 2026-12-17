
<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "carfusiondb");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

/* Delete Car */
if (isset($_POST['delete_car'])) {

    $car_id = (int)$_POST['car_id'];

    $stmt = mysqli_prepare(
        $conn,
        "DELETE FROM sell WHERE id = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $car_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

/* Fetch Cars */
$sql = "SELECT id, car_brand, car_model, manufacturing_year,
               expected_price, fuel_type, transmission,
               car_description, car_image
        FROM sell
        ORDER BY manufacturing_year DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Error fetching cars: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Buy Cars - CarFusion</title>
	<link rel="stylesheet" href="buy.css">
</head>

<body>

    <!-- Header -->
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

    <!-- Page Heading -->
    <section class="heading">
        <h1>Find Your <span>Perfect Car</span></h1>
    </section>

    <hr>
    <br><br><br>

    <!-- Cars -->
    <section class="cars">

        <h2>Available Cars</h2>
        <br>

        <div class="car-grid" id="carGrid">

            <?php while ($car = mysqli_fetch_assoc($result)) { ?>

                <div class="car-card"
                     data-brand="<?php echo htmlspecialchars($car['car_brand']); ?>"
                     data-fuel="<?php echo htmlspecialchars($car['fuel_type']); ?>"
                     data-price="<?php echo (float)$car['expected_price']; ?>">

                    <img
                        src="<?php echo htmlspecialchars($car['car_image']); ?>"
                        alt="<?php echo htmlspecialchars(
                            $car['car_brand'] . ' ' . $car['car_model']
                        ); ?>"
                    >

                    <div class="car-info">

                        <h3>
                            <?php
                            echo htmlspecialchars(
                                $car['car_brand'] . ' ' . $car['car_model']
                            );
                            ?>
                        </h3>

                        <h4>
                            ₹<?php
                            echo number_format(
                                (float)$car['expected_price'], 0
                            );
                            ?>
                        </h4>

                        <p>
                            <?php echo htmlspecialchars($car['manufacturing_year']); ?>
                            &nbsp; | &nbsp;
                            <?php echo htmlspecialchars($car['fuel_type']); ?>
                            &nbsp; | &nbsp;
                            <?php echo htmlspecialchars($car['transmission']); ?>
                        </p>

                        <?php if (!empty($car['car_description'])) { ?>
                            <p>
                                <?php echo htmlspecialchars($car['car_description']); ?>
                            </p>
                        <?php } ?>

                        <!-- Delete Car Button -->
                        <div class="car-buttons">

                            <form method="POST"
                                  onsubmit="return confirm(
                                      'Are you sure you want to Buy this car ?'
                                  );">

                                <input type="hidden"
                                       name="car_id"
                                       value="<?php echo (int)$car['id']; ?>">

                                <button type="submit"
                                        name="delete_car"
                                        class="buy-btn">
                                    Buy Car
                                </button>

                            </form>

                        </div>

                    </div>
                </div>

            <?php } ?>

        </div>
    </section>

    <!-- Footer -->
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
                <p>📍 Ahmedabad</p>
            </div>

        </div>

        <div class="footer-bottom">
            <p>© 2026 CarFusion. All rights reserved.</p>
            <p>Buy or sell cars at the best price.</p>
        </div>
    </footer>

</body>
</html>
```
