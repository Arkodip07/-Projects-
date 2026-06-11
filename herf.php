<?php
session_start();
if (!isset($_POST['sigin'])){
    unset($_SESSION['show_welcome']);
}

/*LOGIN CHECK*/
if (isset($_POST['signin'])) {

    if (
        isset($_SESSION['registered']) &&
        $_POST['uname'] === $_SESSION['username'] &&
        $_POST['pass'] === $_SESSION['password']
    ) {
        $_SESSION['show_welcome'] = true;
    } else {
        echo "<script>alert('User ID not found. Please signup first');</script>";
    }
}

/*SHOW WELCOME ONLY AFTER LOGIN */
if (isset($_SESSION['show_welcome']) && $_SESSION['show_welcome'] === true) {
    echo "<h2>Welcome " . $_SESSION['username'] . "</h2>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sign In</title>
</head>
<body>

<h2>Sign In</h2>

<form method="post">
    Username:
    <input type="text" name="uname" required><br><br>

    Password:
    <input type="password" name="pass" required><br><br>

    <input type="submit" name="signin" value="Sign In">
</form>

<br>
<a href="form.php">Signup</a>

</body>
</html>