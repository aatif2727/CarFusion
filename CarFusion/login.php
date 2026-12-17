
<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "carfusiondb");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

if (isset($_POST["Login"])) {

    $uname = trim($_POST["username"]);
    $pass = $_POST["password"];

    // 1. Admin login
    if ($uname === "admin" && $pass === "123") {

        $_SESSION["username"] = "admin";
        $_SESSION["role"] = "admin";

        header("Location: dashboard.php");
        exit();

    } else {

        // 2. Check user in database
        $q = "SELECT * FROM user WHERE uname = '$uname' AND pass = '$pass'";
        $stmt = mysqli_prepare($conn, $q);

        mysqli_stmt_bind_param($stmt, "ss", $uname, $pass);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) > 0) {

            // 3. User exists
            $_SESSION["username"] = $uname;
            $_SESSION["role"] = "user";

            header("Location: index.html");
            exit();

        } else {

            // 4. Check whether username exists
            $q2 = "SELECT uname FROM user WHERE uname = ? AND pass = ?";
            $stmt2 = mysqli_prepare($conn, $q2);

            mysqli_stmt_bind_param($stmt2, "s", $uname);
            mysqli_stmt_execute($stmt2);

            $result2 = mysqli_stmt_get_result($stmt2);

            if (mysqli_num_rows($result2) == 0) {

                // Username does not exist
                header("Location: register.php");
                exit();

            } else {

                // Username exists but password is incorrect
                echo "<script>
                    alert('Invalid password! Please try again.');
                    window.location.href = 'login.php';
                </script>";
                exit();
            }

            mysqli_stmt_close($stmt2);
        }

        mysqli_stmt_close($stmt);
    }
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CarFusion | Login</title>
    <link rel="stylesheet" href="login.css">
</head>

<body>

    <div class="login-container">

        <div class="login-left">

            <a href="dashboard.php" class="logo">
                Car<span>Fusion</span>
            </a>

            <div class="welcome-text">
                <p class="small-title">LOGIN PANEL</p>
                <h1>Welcome</h1>
                <p class="description">Sign in to CarFusion</p>
                <div class="red-line"></div>
            </div>

            <p class="bottom-text">
                Better Cars<br>Happier Journeys
            </p>

        </div>

        <div class="login-right">

            <div class="login-box">

                <div class="login-icon">♟</div>

                <h2>Login</h2>
                <br>

                <form action="" method="post">

                    <label for="username">Username</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Enter your username"
                        required
                    >

                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                    >

                    <br><br>

                    <button
                        type="submit"
                        class="login-button"
                        name="Login"
                    >
                        Login to CarFusion <span>➜</span>
                    </button>

                </form>

            </div>

        </div>

    </div>

</body>
</html>
