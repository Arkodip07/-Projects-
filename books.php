<?php session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
include("db.php");

if(isset($_GET['category_id'])){
    $cat_id = $_GET['category_id'];
    $query = "SELECT * FROM books WHERE category_id = $cat_id";
} else {
    $query = "SELECT * FROM books";
}

$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html>
<head>
<title>Library Books</title>
<link rel="stylesheet" href="style.css">
<style>
.book-container{
    display:grid;
    grid-template-columns: repeat(auto-fit,minmax(200px,1fr));
    gap:20px;
    padding:40px;
}
.book-card{
    background:white;
    border-radius:12px;
    box-shadow:0 8px 25px rgba(0,0,0,0.3);
    overflow:hidden;
    text-align:center;
    transition:0.3s;
}
.book-card:hover{
    transform:translateY(-10px);
}
.book-card img{
    width:100%;
    height:250px;
    object-fit:cover;
}
.book-card h3{
    margin:10px 0;
}
.book-card p{
    color:#555;
    padding:0 10px 10px;
}
</style>
</head>
<body>

<h2 style="text-align:center; color:white; margin-top:20px;">📚 Library Books</h2>

<div class="book-container">

<div class="book-card">
<img src="https://pictures.abebooks.com/inventory/31750580414_5d43e35d-4458-4238-86c2-2dcba48830ba.jpg">
<h3>Harry Potter</h3>
<p>J.K. Rowling</p>
</div>

<div class="book-card">
<img src="https://m.media-amazon.com/images/I/81FPzmB5fgL._AC_UF1000,1000_QL80_.jpg">
<h3>The Alchemist</h3>
<p>Paulo Coelho</p>
</div>

<div class="book-card">
<img src="https://covers.openlibrary.org/b/id/8228691-L.jpg">
<h3>Rich Dad Poor Dad</h3>
<p>Robert Kiyosaki</p>
</div>

<div class="book-card">
<img src="https://covers.openlibrary.org/b/id/8235084-L.jpg">
<h3>Atomic Habits</h3>
<p>James Clear</p>
</div>

<div class="book-card">
<img src="https://covers.openlibrary.org/b/id/8225631-L.jpg">
<h3>Think and Grow Rich</h3>
<p>Napoleon Hill</p>
</div>
<div class="book-card">
<img src="https://covers.openlibrary.org/b/id/8231856-L.jpg">
<h3>Ikigai</h3>
<p>Héctor García</p>
</div>

</div>

<div style="text-align:center; margin-bottom:30px;">
<a href="dashboard.php">⬅ Back to Dashboard</a>
</div>

</body>
</html>