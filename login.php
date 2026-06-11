
<?php
session_start();
include("db.php");

$error = "";

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['name'] = $row['name'];
            $_SESSION['role'] = $row['role'];

            // After successful login, redirect to the main home page
            header("Location: home.php");
            exit();
        } else {
            $error = "Invalid email or password";
        }
    } else {
        $error = "Invalid email or password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<style>
    /* Reset */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Poppins", sans-serif;
}

/* Background */
body.login-page {
    height: 100vh;
    background: linear-gradient(rgba(30, 41, 59, 0.85), rgba(30, 41, 59, 0.85)),
                url("https://images.unsplash.com/photo-1524995997946-a1c2e315a42f");
    background-size: cover;
    background-position: center;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Login Box */
.login-box {
    background: rgba(255, 255, 255, 0.95);
    padding: 40px;
    width: 350px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
    text-align: center;
    backdrop-filter: blur(8px);
}

/* Logo */
.logo {
    font-size: 26px;
    font-weight: bold;
    color: #1e3a8a;
    margin-bottom: 10px;
    letter-spacing: 1px;
}

/* Heading */
.login-box h2 {
    margin-bottom: 10px;
    color: #111827;
}

/* Description */
.login-box p {
    font-size: 14px;
    color: #6b7280;
    margin-bottom: 20px;
}

/* Labels */
label {
    display: block;
    text-align: left;
    margin: 10px 0 5px;
    font-weight: 500;
    color: #374151;
}

/* Inputs */
input[type="email"],
input[type="password"] {
    width: 100%;
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #d1d5db;
    outline: none;
    transition: 0.3s;
}

/* Input Focus */
input:focus {
    border-color: #1e3a8a;
    box-shadow: 0 0 5px rgba(30, 58, 138, 0.3);
}

/* Button */
input[type="submit"] {
    background: #1e3a8a;
    color: white;
    padding: 10px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    transition: 0.3s;
}

/* Button Hover */
input[type="submit"]:hover {
    background: #2563eb;
    transform: translateY(-2px);
}

/* Error Message */
.error-msg {
    background: #fee2e2;
    color: #b91c1c;
    padding: 8px;
    border-radius: 6px;
    margin-bottom: 15px;
    font-size: 13px;
}

/* Checkbox */
input[type="checkbox"] {
    accent-color: #1e3a8a;
}

/* Footer text */
.login-box p:last-child {
    margin-top: 15px;
}

/* Responsive */
@media (max-width: 400px) {
    .login-box {
        width: 90%;
        padding: 25px;
    }
}
</style>
<body class="login-page">

<div class="login-box">
    <div class="logo">LibraryHub</div>
    <h2>Sign In</h2>
    <p>Access the library portal using your registered email and password.</p>

    <?php if ($error != "") { ?>
        <div class="error-msg"><?php echo $error; ?></div>
    <?php } ?>

    <form method="post" action="">
        <label>Email Address</label>
        <input type="email" name="email" placeholder="Enter your email" required>

        <label>Password</label>
        <input type="password" name="password" id="password" placeholder="Enter your password" required>

        <div style="margin: -4px 0 14px; font-size: 13px; color: #6b7280;">
            <input type="checkbox" id="showPassword" onclick="togglePassword()" style="width: auto; margin-right: 6px;">
            <label for="showPassword" style="display: inline; font-weight: normal;">Show Password</label>
        </div>

        <input type="submit" name="login" value="Login" style="width: 100%; margin-top: 8px;">

        <p style="margin-top: 18px; font-size: 13px; color: #6b7280; text-align: center;">
            Admin and student users can sign in from this page.
        </p>
        <div class="login-link">
Do not have an account?
<a href="register.php">Register</a>
</div>
    </form>
</div>

<script>
function togglePassword() {
    var passwordField = document.getElementById("password");
    if (passwordField.type === "password") {
        passwordField.type = "text";
    } else {
        passwordField.type = "password";
    }
}
</script>

</body>
</html>  