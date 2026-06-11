<?php 
include 'db.php'; 

// Google login URL (replace with your real one later)
$google_login_url = "#"; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Library Registration</title>

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>

/* RESET */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

/* BACKGROUND */
body {
    height: 100vh;
    background: url('https://images.unsplash.com/photo-1524995997946-a1c2e315a42f') no-repeat center center/cover;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* DARK OVERLAY */
.overlay {
    position: absolute;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.65);
}

/* CONTAINER */
.container {
    position: relative;
    z-index: 2;
}

/* FORM BOX */
.form-box {
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(18px);
    padding: 40px;
    width: 360px;
    border-radius: 20px;
    text-align: center;
    color: white;
    box-shadow: 0 15px 50px rgba(0,0,0,0.5);
    animation: fadeIn 1s ease;
}

/* ANIMATION */
@keyframes fadeIn {
    from {opacity: 0; transform: translateY(40px);}
    to {opacity: 1; transform: translateY(0);}
}

h2 {
    margin-bottom: 10px;
}

.subtitle {
    margin-bottom: 20px;
    font-size: 14px;
    color: #ccc;
}

/* GOOGLE BUTTON */
.google-btn {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 10px;
    background: #fff;
    color: #000;
    padding: 10px;
    border-radius: 8px;
    text-decoration: none;
    transition: 0.3s;
}

.google-btn img {
    width: 20px;
}

.google-btn:hover {
    background: #eee;
}

/* DIVIDER */
.divider {
    margin: 15px 0;
    color: #aaa;
}

/* INPUTS */
form input {
    width: 100%;
    padding: 12px;
    margin: 8px 0;
    border-radius: 8px;
    border: none;
    outline: none;
}

/* BUTTON */
form button {
    width: 100%;
    padding: 12px;
    background: linear-gradient(45deg, #ff7a00, #ffb347);
    border: none;
    border-radius: 8px;
    color: white;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
}

form button:hover {
    transform: scale(1.05);
}

/* LOGIN LINK */
.login-link {
    margin-top: 15px;
    font-size: 14px;
}

.login-link a {
    color: #ffb347;
    text-decoration: none;
}

/* MESSAGES */
.error {
    color: #ff4d4d;
    margin-top: 10px;
}

.success {
    color: #4dff88;
    margin-top: 10px;
}

</style>
</head>

<body>

<div class="overlay"></div>

<div class="container">
<div class="form-box">

<h2>📚 Join Library</h2>
<p class="subtitle">Create your account</p>

<!-- Google Login -->
<a href="<?= $google_login_url ?>" class="google-btn">
<img src="https://img.icons8.com/color/48/google-logo.png">
Continue with Google
</a>

<div class="divider">OR</div>

<form method="POST">
<input type="text" name="name" placeholder="Full Name" required>
<input type="email" name="email" placeholder="Email Address" required>
<input type="password" name="password" placeholder="Password" required>

<button type="submit" name="register">Register</button>
</form>

<div class="login-link">
Already have an account? 
<a href="login.php">Login</a>
</div>

<?php
if(isset($_POST['register'])){
    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($check) > 0){
        echo "<p class='error'>Email already registered!</p>";
    } else {
        $sql = "INSERT INTO users(name,email,password,status) 
                VALUES('$name','$email','$password','pending')";

        if(mysqli_query($conn,$sql)){
            echo "<p class='success'>Registered! Wait for admin approval.</p>";
        } else {
            echo "<p class='error'>Error: ".mysqli_error($conn)."</p>";
        }
    }
}
?>

</div>
</div>

</body>
</html>