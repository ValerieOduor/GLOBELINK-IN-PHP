<?php
include('connection.php');
session_start();

// Handle form submissions
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['login'])) {
        // Login processing
        $login_email = $_POST['login_email'];
        $login_password = $_POST['login_password'];

        // Clean the input data
        $login_email = mysqli_real_escape_string($connection, $login_email);
        $login_password = mysqli_real_escape_string($connection, $login_password);

        // Query the database to get user details by email
        $sql = "SELECT * FROM userlog WHERE email = '$login_email'";
        $result = mysqli_query($connection, $sql);

        if ($result) {
            $row = mysqli_fetch_assoc($result);

            // Check if user exists and password matches
            if ($row && $row["password"] === $login_password) {
                $_SESSION['email'] = $login_email;
                $_SESSION['usertype'] = $row["usertype"];
                
                if ($row["usertype"] == "user") {
                    header("Location: logistics_home.php");
                } else if ($row["usertype"] == "admin") {
                    header("Location: admin.php");
                }
                exit();
            } else {
                echo "Email and password do not match";
            }
        } else {
            echo "Error executing query: " . mysqli_error($connection);
        }
    } else if (isset($_POST['signup'])) {
        // Sign-up processing
        $signup_name = $_POST['signup_name'];
        $signup_email = $_POST['signup_email'];
        $signup_password = $_POST['signup_password'];

        // Clean the input data
        $signup_name = mysqli_real_escape_string($connection, $signup_name);
        $signup_email = mysqli_real_escape_string($connection, $signup_email);
        $signup_password = mysqli_real_escape_string($connection, $signup_password);

        // Check if the email already exists
        $sql = "SELECT * FROM userlog WHERE email = '$signup_email'";
        $result = mysqli_query($connection, $sql);

        if (mysqli_num_rows($result) > 0) {
            echo "Email is already registered";
        } else {
            // Insert the new user into the database
            $sql = "INSERT INTO userlog (name, email, password, usertype) VALUES ('$signup_name', '$signup_email', '$signup_password', 'user')";
            if (mysqli_query($connection, $sql)) {
                echo "Sign up successful! Please log in.";
            } else {
                echo "Error: " . mysqli_error($connection);
            }
        }
    }
    
    mysqli_close($connection);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login / Sign Up</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="login_signup_style.css">
</head>
<body id="body">
    <div id="container" class="container">
        <!-- Login Form -->
        <div class="form-container sign-in-container">
            <form id="signInForm" method="POST" action="login_sign.php">
                <h1>Log in</h1>
                <input type="email" id="signInEmail" name="login_email" placeholder="Email" required />
                <input type="password" id="signInPassword" name="login_password" placeholder="Password" required />
                <button type="submit" id="signInButton" name="login">Sign In</button>
            </form>
        </div>

        <!-- Sign Up Form -->
        <div class="form-container sign-up-container">
            <form id="signUpForm" method="POST" action="login_sign.php">
                <h1>Create Account</h1>
                <input type="text" id="signUpName" name="signup_name" placeholder="Name" required />
                <input type="email" id="signUpEmail" name="signup_email" placeholder="Email" required />
                <input type="password" id="signUpPassword" name="signup_password" placeholder="Password" required />
                <button type="submit" id="signUpButton" name="signup">Sign Up</button>
            </form>
        </div>

        <!-- Overlay -->
        <div class="overlay-container">
            <div class="overlay">
                <div class="overlay-panel overlay-left">
                    <h1>Welcome Back!</h1>
                    <p>To keep connected with us please login with your personal info</p>
                    <button id="signIn" class="ghost">Click to Log in</button>
                </div>
                <div class="overlay-panel overlay-right">
                    <h1>Hello, Friend!</h1>
                    <p>Enter your personal details and start journey with us</p>
                    <button id="signUp" class="ghost">Click to sign up</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('signUp').addEventListener('click', () => {
            document.getElementById('container').classList.add('right-panel-active');
        });

        document.getElementById('signIn').addEventListener('click', () => {
            document.getElementById('container').classList.remove('right-panel-active');
        });
    </script>
</body>
</html>
