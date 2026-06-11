<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Panel</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>Pending Users</h2>

<table>
<tr><th>Name</th><th>Email</th><th>Action</th></tr>

<?php
$res=mysqli_query($conn,"SELECT * FROM users WHERE status='pending'");
while($row=mysqli_fetch_assoc($res)){
    echo "<tr>
    <td>{$row['name']}</td>
    <td>{$row['email']}</td>
    <td><a href='approve.php?id={$row['id']}'>Approve</a></td>
    </tr>";
}
?>
</table>
</div>
</body>
</html>