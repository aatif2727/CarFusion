
<?php
$conn = mysqli_connect("localhost", "root", "", "carfusiondb");

if (isset($_POST["Register"])) {
    $uname = $_POST["username"];
    $pass = $_POST["password"];

    $query = "INSERT INTO user (uname, pass) VALUES ('$uname', '$pass')";

    if (mysqli_query($conn, $query)) {
        header("Location: login.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CarFusion | Register</title>

    <link rel="stylesheet" href="login.css">

    <style>
        /* Registration-specific styling */
        .login-box {
            max-width: 420px;
            width: 100%;
        }

        .login-box h2 {
            margin-bottom: 10px;
        }

        .register-description {
            color: #777;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .register-message {
            background: #ffe6e6;
            color: #c62828;
            border-left: 4px solid #e53935;
            padding: 12px;
            margin-bottom: 20px;
            font-size: 14px;
            border-radius: 4px;
        }

        .register-link {
            text-align: center;
            margin-top: 22px;
            font-size: 14px;
            color: #666;
        }

        .register-link a {
            color: #e53935;
            text-decoration: none;
            font-weight: bold;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        .login-box input {
            box-sizing: border-box;
            width: 100%;
        }
    </style>
</head>

<body>

    <div class="login-container">

        <!-- Left Section -->
        <div class="login-left">

            <a href="dashboard.php" class="logo">
                Car<span>Fusion</span>
            </a>

            <div class="welcome-text">
                <p class="small-title">REGISTRATION PANEL</p>

                <h1>Join Us</h1>

                <p class="description">
                    Create your CarFusion account
                </p>

                <div class="red-line"></div>
            </div>

            <p class="bottom-text">
                Better Cars<br>
                Happier Journeys
            </p>

        </div>

        <!-- Right Section -->
        <div class="login-right">

            <div class="login-box">

                <div class="login-icon">♟</div>

                <h2>Create Account</h2>


                
                <form action="" method="post">

                    <label for="username">Username</label>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Choose a username"
                        value="<?php
                            echo isset($_POST["username"])
                                ? htmlspecialchars($_POST["username"])
                                : "";
                        ?>"
                        required
                    >

                    <label for="password">Password</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Create a password"
                        required
                    >


                    <br><br>

                    <button
                        type="submit"
                        class="login-button"
                        name="Register"
                    >
                        Create Account <span>➜</span>
                    </button>

                </form>

                <div class="register-link">
                    Already have an account?
                    <a href="login.php">Login here</a>
                </div>

            </div>

        </div>

    </div>

</body>
</html>