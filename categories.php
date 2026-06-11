<?php
include("db.php");
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
$search = "";
if(isset($_GET['search'])){
    $search = $_GET['search'];
    $query = "SELECT * FROM categories WHERE category_name LIKE '%$search%'";
} else {
    $query = "SELECT * FROM categories";
}

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Categories</title>

<style>
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)),
    url('library-bg.jpg') no-repeat center/cover;
    color: white;
}

/* Navbar */
.navbar {
    display: flex;
    justify-content: space-between;
    padding: 15px 40px;
    background: rgba(0,0,0,0.7);
}

.navbar h2 {
    color: #ff9800;
}

/* Search */
.search-box {
    text-align: center;
    margin: 20px;
}

.search-box input {
    padding: 10px;
    width: 250px;
    border-radius: 20px;
    border: none;
}

.search-box button {
    padding: 10px 15px;
    border: none;
    background: #ff9800;
    color: white;
    border-radius: 20px;
    cursor: pointer;
}

/* Grid */
.container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 25px;
    padding: 40px;
}

/* Card */
.card {
    background: rgba(255,255,255,0.1);
    border-radius: 15px;
    overflow: hidden;
    text-align: center;
    backdrop-filter: blur(12px);
    transition: 0.4s;
}

.card:hover {
    transform: translateY(-10px) scale(1.05);
    box-shadow: 0 0 25px #ff9800;
}

.card img {
    width: 100%;
    height: 180px;
    object-fit: cover;
}

.card h3 {
    padding: 15px;
}

.card a {
    display: inline-block;
    margin-bottom: 15px;
    padding: 8px 15px;
    background: #ff9800;
    color: white;
    text-decoration: none;
    border-radius: 5px;
}

/* Animation */
.card {
    animation: fadeIn 0.6s ease forwards;
}

@keyframes fadeIn {
    from {opacity: 0; transform: translateY(20px);}
    to {opacity: 1; transform: translateY(0);}
}
</style>
</head>

<body>

<div class="navbar">
    <h2>📚 Library</h2>
</div>

<h1 style="text-align:center;">Explore Categories</h1>

<div class="search-box">
    <form method="GET">
        <input type="text" name="search" placeholder="Search category...">
        <button type="submit">Search</button>
    </form>
</div>

<div class="container">
<?php while($row = mysqli_fetch_assoc($result)) { ?>
    <div class="card">
        <img src="images/<?php echo $row['image']; ?>">
        <h3><?php echo $row['category_name']; ?></h3>
        <a href="books.php?category_id=<?php echo $row['id']; ?>">View Books</a>
    </div>
<?php } ?>
</div>

</body>
</html>