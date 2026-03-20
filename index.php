<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<title>What's in My Kitchen?</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
<style>

body{
margin:0;
font-family:Arial;
background-image: url("https://i.pinimg.com/1200x/00/9b/17/009b17ecce180e2d5113aa95f0cc6836.jpg");
background-attachment:fixed;
background-size:cover;
background-position:center;
}

.main-container{
max-width:1200px;
width:100%;
margin:auto;
}

nav{
background:#e6a87a;
padding:10px 0;
text-align:center;
color:#670D0D;
}

.hero {
    position: relative;
    min-height: 500px;
    height: auto;
    text-align: center;
    padding:40px 20px;
}

.hero-box {
    padding: clamp(20px, 5vw, 40px) clamp(20px, 5vw, 80px);
    border-radius: 30px;
    margin: auto;
    max-width: 90%;
    width: fit-content;
    background: transparent;
}

.hero-box h1 {
    color: #7a0000;
    font-size: clamp(2rem, 8vw, 4rem);
    margin-bottom: 10px;
    font-weight: bold;
}

.hero-box p {
    color: #333;
    font-size: clamp(1rem, 3vw, 1.2rem);
}

/* Welcome badge for logged-in users */
.welcome-badge {
    background: rgba(255,255,255,0.9);
    color: #7a0000;
    font-weight: bold;
    padding: 10px 25px;
    border-radius: 30px;
    display: inline-block;
    margin-bottom: 20px;
    font-size: 1rem;
    border: 2px solid #e6a87a;
}

button {
    padding: clamp(8px, 2vw, 12px) clamp(15px, 4vw, 25px);
    background: #7a0000;
    color: white;
    border: none;
    margin-top: 20px;
    cursor: pointer;
    font-size: clamp(0.9rem, 2.5vw, 1rem);
    border-radius: 5px;
}

.features {
    margin: 30px auto;
    display: flex;
    flex-direction: column;
    align-items: center;
}

.feature {
    background: #e6a87a;
    padding: clamp(8px, 2vw, 12px) clamp(15px, 4vw, 30px);
    margin: 5px;
    display: inline-block;
    border-radius: 6px;
    font-weight: bold;
    width: fit-content;
    font-size: clamp(0.8rem, 2.5vw, 1rem);
}

.how {
    position: relative;
    bottom: 0;
    width: 100%;
    background: rgba(230, 168, 122, 0.9);
    text-align: center;
    padding: clamp(15px, 3vw, 20px);
    margin-top: 40px;
    font-size: clamp(0.9rem, 2.5vw, 1.1rem);
    border-radius: 8px;
}

.how strong {
    font-size: clamp(1.1rem, 3vw, 1.3rem);
    display: block;
    margin-bottom: 10px;
}

.nav-pills { justify-content: center; }
.nav-pills .nav-link { color: #8b0000; font-weight: bold; margin: 0 10px; }
.nav-pills .nav-link.active { background-color: rgb(182, 128, 58); color: #670D0D; font-weight: bold; }
.nav-link:hover { color: #ffb54d; text-decoration: underline; }

.nav-logout {
    color: #7a0000 !important;
    font-weight: bold;
    margin: 0 10px;
    border: 2px solid #7a0000;
    border-radius: 20px;
    padding: 4px 14px !important;
    transition: all 0.3s;
}
.nav-logout:hover { background: #7a0000 !important; color: white !important; }

button:hover { background: #5b390b; }

footer{
background:black;
color:white;
text-align:center;
padding:15px;
margin-top: 20px;
}

@media screen and (max-width: 768px) {
    .nav-pills { flex-direction: column; align-items: center; }
    .nav-pills .nav-link { width: 100%; text-align: center; margin: 3px 0 !important; }
}

@media screen and (max-width: 480px) {
    .hero-box { padding: 15px; }
    footer span { display: block; margin: 5px 0; }
    footer a { display: block; margin: 5px 0; }
}

</style>
</head>

<body>

<div class="main-container">
<nav>
<ul class="nav nav-pills justify-content-center">
  <li class="nav-item"><a class="nav-link active" aria-current="page" href="index.php">Home</a></li>
  <li class="nav-item"><a class="nav-link" href="pantry.php">Pantry</a></li>
  <li class="nav-item"><a class="nav-link" href="recipes.php">Recipes</a></li>
  <li class="nav-item"><a class="nav-link" href="addrecipes.php">Add Recipe</a></li>
  <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
  <li class="nav-item"><a class="nav-link" href="profile.php">Profile</a></li>
  <?php if (isset($_SESSION['user_id'])): ?>
  <li class="nav-item"><span class="nav-link" style="color:#670D0D; font-weight:bold;">👤 <?= htmlspecialchars($_SESSION['username']) ?></span></li>
  <li class="nav-item"><a class="nav-link nav-logout" href="auth/logout.php">Logout</a></li>
  <?php else: ?>
  <li class="nav-item"><a class="nav-link" href="auth/register.php">Register</a></li>
  <li class="nav-item"><a class="nav-link" href="auth/login.php">Login</a></li>
  <?php endif; ?>
</ul>
</nav>

<div class="hero">

<div class="hero-box">

<?php if (isset($_SESSION['user_id'])): ?>
<div class="welcome-badge">
    <i class="bi bi-hand-wave"></i> Welcome back, <?= htmlspecialchars($_SESSION['username']) ?>!
</div><br>
<?php endif; ?>

<h1>What's in My Kitchen?</h1>
<p>Discover recipes from ingredients you already have</p>

<a href="pantry.php">
<button>Check My Pantry</button>
</a>
</div>

<div class="features">
<div class="feature"><i class="bi bi-check-circle-fill"></i> SMART MATCH</div>
<div class="feature"><i class="bi bi-check-circle-fill"></i> SAVE MONEY</div>
<div class="feature"><i class="bi bi-check-circle-fill"></i> LESS WASTE</div>
</div>

<div class="how">
<strong>How It Works</strong><br>
1. Add Pantry Items  <i class="bi bi-cart4"></i> &nbsp;&nbsp; 2. Match Recipes  <i class="bi bi-list-check"></i> &nbsp;&nbsp; 3. Cook &amp; Enjoy  <i class="bi bi-egg-fried"></i>
</div>

</div>

<footer>
© 2026 What's in My Kitchen? | Privacy | Terms | Contact
</footer>

</div>
</body>
</html>
