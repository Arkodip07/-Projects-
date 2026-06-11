<?php
session_start();
$userName = isset($_SESSION['name']) ? $_SESSION['name'] : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Smart Library - Dashboard</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}

body{
  background:url('https://images.unsplash.com/photo-1524995997946-a1c2e315a42f') no-repeat center center fixed;
  background-size:cover;
  color:#fff;
  overflow-x:hidden;
}

.overlay{
  background:linear-gradient(120deg, rgba(0,0,0,0.9), rgba(0,0,0,0.5));
  min-height:100vh;
}

header{
  display:flex;
  justify-content:space-between;
  align-items:center;
  padding:20px 60px;
  position:sticky;
  top:0;
  backdrop-filter:blur(10px);
}

.logo{
  font-size:30px;
  font-weight:700;
}

nav a{
  margin:0 18px;
  text-decoration:none;
  color:#ddd;
  position:relative;
}

nav a::after{
  content:'';
  position:absolute;
  width:0%;
  height:2px;
  bottom:-5px;
  left:0;
  background:#ffb347;
  transition:0.3s;
}

nav a:hover::after{
  width:100%;
}

.nav-right a{
  margin-left:10px;
  padding:8px 22px;
  border-radius:25px;
  text-decoration:none;
  transition:0.3s;
  color:#fff;
}

/* User area */
.user-info{
  display:flex;
  align-items:center;
  gap:12px;
}
.avatar{
  width:38px;
  height:38px;
  border-radius:50%;
  background:linear-gradient(135deg,#ffd08a,#ff7a18);
  color:#3b2b00;
  display:flex;
  align-items:center;
  justify-content:center;
  font-weight:700;
  box-shadow:0 4px 12px rgba(0,0,0,0.25);
}
.username{
  color:#fff;
  font-weight:600;
}


.logout-button{
  background:#fff;
  color:#1f2937;
  border:1px solid rgba(0,0,0,0.05);
  padding:8px 16px;
  border-radius:8px;
  cursor:pointer;
  font-weight:600;
  box-shadow:0 6px 18px rgba(0,0,0,0.18);
  transition:transform .12s ease, box-shadow .12s ease;
}
.logout-button:hover{ transform:translateY(-2px); box-shadow:0 10px 30px rgba(0,0,0,0.25); }

.login-link-small{ color:#ffd08a; text-decoration:none; font-weight:600; }

.nav-right a:hover{
  transform:scale(1.1);
}


.hero{
  display:flex;
  align-items:center;
  justify-content:space-between;
  padding:80px 60px;
}

.hero-text{
  max-width:600px;
  animation:fadeIn 1.5s ease;
}

.hero h1{
  font-size:65px;
}

.hero p{
  margin-top:15px;
  color:#ccc;
}

.search-box{
  margin-top:25px;
  display:flex;
}

.search-box input{
  padding:15px;
  width:320px;
  border:none;
  border-radius:30px 0 0 30px;
}

.search-box button{
  padding:15px 30px;
  border:none;
  background:linear-gradient(45deg,#ff7a18,#ffb347);
  color:#fff;
  border-radius:0 30px 30px 0;
  cursor:pointer;
}

.hero-img img{
  width:400px;
  border-radius:20px;
  box-shadow:0 20px 60px rgba(0,0,0,0.7);
  animation:float 4s ease-in-out infinite;
}


.section{
  padding:70px 60px;
}

.section h2{
  text-align:center;
  margin-bottom:40px;
  font-size:34px;
}

.categories{
  display:flex;
  justify-content:center;
  flex-wrap:wrap;
  gap:15px;
}

.cat{
  padding:12px 25px;
  border-radius:30px;
  background:linear-gradient(45deg,#ff7a18,#ffb347);
  cursor:pointer;
  transition:0.3s;
}

.cat:hover{
  transform:scale(1.2);
}

.cards{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
  gap:25px;
}

.card{
  background:#fff;
  color:#000;
  border-radius:20px;
  overflow:hidden;
  transition:0.4s;
  position:relative;
}

.card::before{
  content:'';
  position:absolute;
  inset:0;
  background:linear-gradient(45deg,#ff7a18,#ffb347);
  opacity:0;
  transition:0.4s;
}

.card:hover::before{
  opacity:0.2;
}

.card:hover{
  transform:translateY(-15px) scale(1.03);
}

.card img{
  width:100%;
  height:220px;
  object-fit:cover;
}

.card-content{
  padding:20px;
  text-align:center;
}

/* ANIMATIONS */
@keyframes float{
  0%{transform:translateY(0);} 
  50%{transform:translateY(-15px);} 
  100%{transform:translateY(0);} 
}

@keyframes fadeIn{
  from{opacity:0; transform:translateY(30px);} 
  to{opacity:1; transform:translateY(0);} 
}

</style>
</head>

<body>
<div class="overlay">

<header>
  <div class="logo">📚 Smart Library</div>
  <nav>
    <a href="#">Home</a>
    <a href="book.php">Books</a>
    <a href="categorie.php">Categories</a>
    <a href="#">Contact</a>
  </nav>
  <div class="nav-right">
    <?php if ($userName) : ?>
      <div class="user-info">
        <div class="avatar"><?php echo htmlspecialchars(substr($userName,0,1)); ?></div>
        <div class="username">Hello, <?php echo htmlspecialchars($userName); ?></div>
        <form method="post" action="logout.php" style="margin:0;">
          <button type="submit" class="logout-button">Logout</button>
        </form>
      </div>
    <?php else: ?>
      <a href="login.php" class="login-link-small">Login</a>
    <?php endif; ?>
  </div>
</header>

<section class="hero">
  <div class="hero-text">
    <h1>Welcome Back 👋</h1>
    <p>Explore your personalized library dashboard and continue your learning journey.</p>
    <div class="search-box">
      <input type="text" placeholder="Search books, authors...">
      <button>Search</button>
    </div>
  </div>

  <div class="hero-img">
    <img src="https://images.unsplash.com/photo-1512820790803-83ca734da794">
  </div>
</section>

<section class="section">
  <h2>Popular Categories</h2>
  <div class="categories">
    <div class="cat">Programming</div>
    <div class="cat">Science</div>
    <div class="cat">Fiction</div>
    <div class="cat">History</div>
    <div class="cat">Mathematics</div>
  </div>
</section>

<section class="section">
  <h2>Featured Books</h2>
  <div class="cards">
    <div class="card">
      <img src="https://images.unsplash.com/photo-1495446815901-a7297e633e8d">
      <div class="card-content">
        <h3>Clean Code</h3>
        <p>Robert C. Martin</p>
      </div>
    </div>

    <div class="card">
      <img src="https://images.unsplash.com/photo-1528207776546-365bb710ee93">
      <div class="card-content">
        <h3>Data Structures</h3>
        <p>Mark Allen Weiss</p>
      </div>
    </div>

    <div class="card">
      <img src="https://images.unsplash.com/photo-1519681393784-d120267933ba">
      <div class="card-content">
        <h3>Artificial Intelligence</h3>
        <p>Stuart Russell</p>
      </div>
    </div>
  </div>
</section>

</div>
</body>
</html>