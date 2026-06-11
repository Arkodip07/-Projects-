 
<OCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        body { 
        font-family: Arial; 
        background-color: lightgreen; 
    }

        .container { 
        width: 350px; 
        margin: 100px auto; 
        background: white; 
        padding: 30px; 
        border-radius: 10px; 
        box-shadow: 0px 0px 10px gray; 
    }

        h2 {
        text-align: center; 
        margin-bottom: 20px; 
    }

        label { 
        font-weight: bold; 
    }

        input { 
        width: 100%; 
        padding: 8px; 
        margin-top: 5px; 
        margin-bottom: 15px; 
        border: 1px solid #ccc; 
        border-radius: 5px; 
    }

        button { 
        width: 100%; 
        padding: 10px; 
        background-color: green; 
        color: white; border: none; 
        border-radius: 5px; font-size: 16px; 
    }
        button:hover { 
        background-color: darkgreen; 
    }
        p { 
        text-align: center; 
    }
        a { 
        color: blue; 
    }
    </style>
</head>
<body>
<div class="container">
    <h2>Login</h2>
    <form method="POST">
        <label>Email:</label>
        <input type="email" name="email" required>
        <label>Password:</label>
        <input type="password" name="password" required>
        <button type="submit" name="login">Submit</button>
    </form>
    <p>Not registered? <a href="register.php">Register Here</a></p>
</div>
</body>
</html>
<?php
$conn = mysqli_connect("localhost", "root", "", "blood donation");

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check if email exists
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);
        // Verify hashed password
        if(password_verify($password, $row['password'])){
            echo "<script>
                    alert('Login Successful!');
                    window.location='dashboard.php';
                  </script>";
        } else {
            echo "<script>
                    alert('Incorrect password!');
                    window.location='login.php';
                  </script>";
        }
    } else {
        echo "<script>
                alert('Email not registered!');
                window.location='login.php';
              </script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        body { 
        font-family: Arial; 
        background-color: lightgreen; 
    }

        .container { 
        width: 350px; 
        margin: 100px auto; 
        background: white; 
        padding: 30px; 
        border-radius: 10px; 
        box-shadow: 0px 0px 10px gray; 
    }

        h2 {
        text-align: center; 
        margin-bottom: 20px; 
    }

        label { 
        font-weight: bold; 
    }

        input { 
        width: 100%; 
        padding: 8px; 
        margin-top: 5px; 
        margin-bottom: 15px; 
        border: 1px solid #ccc; 
        border-radius: 5px; 
    }

        button { 
        width: 100%; 
        padding: 10px; 
        background-color: green; 
        color: white; border: none; 
        border-radius: 5px; font-size: 16px; 
    }
        button:hover { 
        background-color: darkgreen; 
    }
        p { 
        text-align: center; 
    }
        a { 
        color: blue; 
    }
    </style>
</head>
<body>
<div class="container">
    <h2>Login</h2>
    <form method="POST">
        <label>Email:</label>
        <input type="email" name="email" required>
        <label>Password:</label>
        <input type="password" name="password" required>
        <button type="submit" name="login">Submit</button>
    </form>
    <p>Not registered? <a href="register.php">Register Here</a></p>
</div>
</body>
</html>!D