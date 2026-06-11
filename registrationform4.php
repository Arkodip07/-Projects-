
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>
<h2>Register</h2>
<form method="POST">
    Full Name: <input type="text" name="fullname" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Phone: <input type="text" name="phone" required><br><br>
    Address: <input type="text" name="address" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button type="submit" name="register">Register</button>
</form>
<p>Already registered? <a href="login.php">Login Here</a></p>
</body>
</html>5
<?php
$conn = mysqli_connect("localhost", "root", "", "blood donation");
// Check connection
if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}

if(isset($_POST['register'])){
    $name = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $pass = $_POST['password'];

    // Hash the password before storing
    $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

    // Check if email already exists
    $check_email = "SELECT * FROM users WHERE email='$email'";
    $res = mysqli_query($conn, $check_email);

    if(mysqli_num_rows($res) > 0){
        echo "<script>alert('Email already registered!'); window.location='register.php';</script>";
    } else {
        $sql = "INSERT INTO users (fullname, email, phone, address, password) 
                VALUES ('$name','$email','$phone','$address','$hashed_pass')";
        if(mysqli_query($conn,$sql)){
            echo "<script>
                    alert('Registered Successfully! Now login.');
                    window.location='login.php';
                  </script>";
        } else {
            echo "<script>alert('Error: Could not register.');</script>";
        }
    }
}
?>