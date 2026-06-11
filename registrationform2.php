<?php
session_start();

/*REGISTRATION*/
if (isset($_POST['register'])) {

    $_SESSION['username'] = $_POST['fname'];   
    $_SESSION['password'] = $_POST['password'];
    $_SESSION['registered'] = true;

    header("Location:registrationform2.php");
    exit();
}
?>

<!DOCTYPE html>
 
<html>
<head>
    <title>Signup</title>
     <script>
        function checkPassword() {
            var p1 = document.getElementById("password").value;
            var p2 = document.getElementById("cpassword").value;

            if (p1 != p2) {
                alert("Password Mismatch");
                return false;
            }
            return true;
        }
    </script>
</head>
<body>

<h2>Student Registration</h2>

<form method="post" onsubmit = "return checkPassword()">

    First Name:
    <input type="text" name="fname" required><br><br>

    Last Name:
    <input type="text" name="lname" required><br><br>

    DOB:
    <input type="date" name="dob" required><br><br>

    Address:
    <textarea name="address" required></textarea><br><br>

    Phone:
    <input type="text" name="phone" required><br><br>

    Gender:
    <input type="radio" name="gender" value="Male" required> Male
    <input type="radio" name="gender" value="Female"> Female<br><br>

    Course:
    <select name="course">
        <option>--SELECT--</option>
        <option>BTech</option>
        <option>BCA</option>
        <option>BBA</option>
        <option>MCA</option>
        <option>MBA</option>
    </select><br><br>

    Department:
    <input type="text" name="department" required><br><br>

   Password:
    <input type="password" id="password" name="password" required><br><br>

    Confirm Password:
    <input type="password" id="cpassword" required><br><br>

    <input type="submit" name="register" value="Register">
</form>

</body>
</html>