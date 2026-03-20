<?php
session_start();
require_once 'includes/db.php';

// Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: auth/login.php?redirect=profile');
    exit();
}

$user_id  = $_SESSION['user_id'];
$username = $_SESSION['username'];
$email    = $_SESSION['email'];

// Fetch member since from DB
$stmt = $pdo->prepare("SELECT created_at FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();
$member_since = $user ? date('F Y', strtotime($user['created_at'])) : 'Unknown';

// Handle profile update
$update_success = '';
$update_error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_profile') {
    $new_username = trim($_POST['username'] ?? '');
    $new_email    = trim($_POST['email'] ?? '');

    if (empty($new_username) || empty($new_email)) {
        $update_error = 'Username and email cannot be empty.';
    } elseif (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        $update_error = 'Invalid email format.';
    } else {
        try {
            // Check if taken by another user
            $stmt = $pdo->prepare("SELECT id FROM users WHERE (username = ? OR email = ?) AND id != ?");
            $stmt->execute([$new_username, $new_email, $user_id]);
            if ($stmt->fetch()) {
                $update_error = 'That username or email is already used by another account.';
            } else {
                $stmt = $pdo->prepare("UPDATE users SET username = ?, email = ? WHERE id = ?");
                $stmt->execute([$new_username, $new_email, $user_id]);
                // Update session values
                $_SESSION['username'] = $new_username;
                $_SESSION['email']    = $new_email;
                $username = $new_username;
                $email    = $new_email;
                $update_success = 'Profile updated successfully!';
            }
        } catch (PDOException $e) {
            $update_error = 'Database error: ' . $e->getMessage();
        }
    }
}

// Fetch user's submitted recipes from DB (recipes linked by user_id)
$stmt = $pdo->prepare("SELECT id, name, difficulty, time FROM recipes WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$my_recipes = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<title>My Profile – What's in My Kitchen?</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
<style>

body{
margin:0;
font-family:Arial;
background-image: url("https://i.pinimg.com/1200x/2d/e6/a3/2de6a374fa68b10533d0785e2dcbcfb4.jpg");
background-attachment:fixed;
background-size:cover;
background-position:center;
}

.main-container{ max-width:1200px; width:100%; margin:auto; }

nav { background: #e6a87a; padding: 10px 0; text-align: center; color: #670D0D; }

.main-content { padding: 40px 20px; min-height: 500px; }

.title {
    background: transparent;
    padding: clamp(15px, 4vw, 30px) clamp(30px, 8vw, 100px);
    border-radius: 30px;
    margin: 0 auto 40px auto;
    max-width: 90%;
    width: fit-content;
    font-size: clamp(2rem, 6vw, 3rem);
    font-weight: bold;
    color: #7a0000;
    text-align: center;
}

.profile-row {
    display: flex;
    gap: 30px;
    align-items: flex-start;
    max-width: 1100px;
    margin: 0 auto;
}

.profile-card {
    background: rgba(255, 255, 255, 0.95);
    padding: 30px;
    border-radius: 30px;
    width: 320px;
    flex-shrink: 0;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    border: 2px solid #e6a87a;
}

.profile-icon {
    width: 120px;
    height: 120px;
    background: #7a0000;
    border-radius: 60px;
    margin: 0 auto 25px;
    text-align: center;
    line-height: 120px;
    color: white;
    font-size: 50px;
    border: 4px solid #e6a87a;
}

.info-item { margin: 20px 0; }

.info-label {
    color: #7a0000;
    font-weight: bold;
    font-size: 14px;
    margin-bottom: 5px;
    display: flex;
    align-items: center;
    gap: 5px;
}

.info-label i { color: #e6a87a; font-size: 1rem; }
.info-value { color: #333; font-size: 16px; margin-top: 5px; }

.form-control {
    width: 100%;
    padding: 10px 15px;
    border: 2px solid #e6a87a;
    border-radius: 15px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: white;
    box-sizing: border-box;
}

.form-control:focus { outline: none; border-color: #7a0000; box-shadow: 0 0 0 3px rgba(122,0,0,0.1); }
.form-control:disabled { background: #f8f9fa; border-color: #ddd; color: #666; }

.edit-btn {
    background: #7a0000;
    color: white;
    border: none;
    padding: 12px 25px;
    border-radius: 30px;
    width: 100%;
    cursor: pointer;
    font-weight: bold;
    margin: 10px 0;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    font-size: 1rem;
}

.edit-btn:hover { background: #5b390b; transform: scale(1.02); }
#saveBtn { background: #28a745; }
#saveBtn:hover { background: #218838; }

.alert-sm {
    padding: 10px 15px;
    border-radius: 12px;
    font-size: 0.9rem;
    font-weight: bold;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.alert-success-sm { background: #e8f5e9; color: #1b5e20; border: 1px solid #c8e6c9; }
.alert-error-sm   { background: #fdecea; color: #b71c1c; border: 1px solid #f5c6c6; }

.recipes-section {
    flex: 1;
    background: rgba(255, 255, 255, 0.95);
    padding: 30px;
    border-radius: 30px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    border: 2px solid #e6a87a;
}

.recipes-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 3px solid #e6a87a;
}

.recipes-header h2 {
    color: #7a0000;
    margin: 0;
    font-size: clamp(1.3rem, 3vw, 1.8rem);
    display: flex;
    align-items: center;
    gap: 10px;
}

.recipe-count {
    background: #e6a87a;
    color: #670D0D;
    padding: 5px 15px;
    border-radius: 30px;
    font-weight: bold;
    font-size: 0.9rem;
}

.recipe-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
    gap: 20px;
    min-height: 200px;
}

.recipe-card {
    background: rgba(230, 168, 122, 0.2);
    padding: 20px 15px;
    border-radius: 20px;
    text-align: center;
    color: #670D0D;
    font-weight: bold;
    border: 2px solid #e6a87a;
    transition: all 0.3s ease;
    cursor: pointer;
    display: flex;
    flex-direction: column;
    gap: 10px;
    text-decoration: none;
}

.recipe-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    background: rgba(230, 168, 122, 0.4);
    color: #670D0D;
}

.recipe-card i { font-size: 2rem; color: #7a0000; }
.recipe-name { font-size: 1rem; line-height: 1.4; }

.recipe-meta {
    font-size: 0.8rem;
    color: #888;
    font-weight: normal;
}

.empty-state {
    grid-column: 1 / -1;
    text-align: center;
    padding: 40px;
    color: #666;
    background: rgba(230, 168, 122, 0.1);
    border-radius: 20px;
    border: 2px dashed #e6a87a;
}

.empty-state i { font-size: 3rem; color: #e6a87a; margin-bottom: 15px; display: block; }

.browse-btn {
    background: #7a0000;
    color: white;
    padding: 10px 25px;
    border-radius: 30px;
    text-decoration: none;
    font-weight: bold;
    display: inline-block;
    transition: all 0.3s ease;
    margin-top: 10px;
}

.browse-btn:hover { background: #5b390b; transform: scale(1.05); color: white; }

footer{ background:black; color:white; text-align:center; padding:15px; margin-top: 30px; }

.nav-pills { justify-content: center; }
.nav-pills .nav-link { color: #8b0000; font-weight: bold; margin: 0 10px; }
.nav-pills .nav-link.active { background-color: rgb(182, 128, 58); color: #670D0D; font-weight: bold; }
.nav-link:hover { color: #ffb54d; text-decoration: underline; }
.nav-logout { color: #7a0000 !important; border: 2px solid #7a0000; border-radius: 20px; padding: 4px 14px !important; }
.nav-logout:hover { background: #7a0000 !important; color: white !important; }

@media screen and (max-width: 1200px) { .main-container { width: 95%; } }
@media screen and (max-width: 768px) {
    .profile-row { flex-direction: column; }
    .profile-card { width: 100%; }
    .nav-pills { flex-direction: column; align-items: center; }
    .nav-pills .nav-link { width: 100%; text-align: center; margin: 3px 0 !important; }
    .recipe-grid { grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); }
}
@media screen and (max-width: 480px) {
    .title { font-size: 2rem; padding: 15px 25px; }
    .profile-card { padding: 20px; }
    .recipes-section { padding: 20px; }
    .recipe-grid { grid-template-columns: 1fr; }
}

</style>
</head>
<body>

<div class="main-container">

<nav>
<ul class="nav nav-pills justify-content-center">
  <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
  <li class="nav-item"><a class="nav-link" href="pantry.php">Pantry</a></li>
  <li class="nav-item"><a class="nav-link" href="recipes.php">Recipes</a></li>
  <li class="nav-item"><a class="nav-link" href="addrecipes.php">Add Recipe</a></li>
  <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
  <li class="nav-item"><a class="nav-link active" aria-current="page" href="profile.php">Profile</a></li>
  <li class="nav-item"><span class="nav-link" style="color:#670D0D;font-weight:bold;">👤 <?= htmlspecialchars($username) ?></span></li>
  <li class="nav-item"><a class="nav-link nav-logout" href="auth/logout.php">Logout</a></li>
</ul>
</nav>

<div class="main-content">

    <div class="title">
        <i class="bi bi-person-circle"></i> My Profile
    </div>

    <div class="profile-row">

        <!-- Left: Profile Card (Database-driven) -->
        <div class="profile-card">
            <div class="profile-icon">
                <i class="bi bi-person-fill"></i>
            </div>

            <?php if ($update_success): ?>
            <div class="alert-sm alert-success-sm">
                <i class="bi bi-check-circle-fill"></i> <?= htmlspecialchars($update_success) ?>
            </div>
            <?php endif; ?>

            <?php if ($update_error): ?>
            <div class="alert-sm alert-error-sm">
                <i class="bi bi-x-circle-fill"></i> <?= htmlspecialchars($update_error) ?>
            </div>
            <?php endif; ?>

            <form method="POST" action="profile.php" id="profileForm">
                <input type="hidden" name="action" value="update_profile">

                <div class="info-item">
                    <div class="info-label"><i class="bi bi-person"></i> Username:</div>
                    <input type="text" id="username" name="username" class="form-control"
                           value="<?= htmlspecialchars($username) ?>" disabled>
                </div>

                <div class="info-item">
                    <div class="info-label"><i class="bi bi-envelope"></i> Email:</div>
                    <input type="email" id="email" name="email" class="form-control"
                           value="<?= htmlspecialchars($email) ?>" disabled>
                </div>

                <div class="info-item">
                    <div class="info-label"><i class="bi bi-calendar"></i> Member Since:</div>
                    <input type="text" class="form-control" disabled value="<?= htmlspecialchars($member_since) ?>">
                </div>

                <button type="button" class="edit-btn" onclick="editProfile()">
                    <i class="bi bi-pencil"></i> Edit Profile
                </button>
                <button type="submit" class="edit-btn" id="saveBtn" style="display:none;">
                    <i class="bi bi-check-circle"></i> Save Changes
                </button>
            </form>
        </div>

        <!-- Right: My Submitted Recipes (from DB) -->
        <div class="recipes-section">
            <div class="recipes-header">
                <h2>
                    <i class="bi bi-journal-bookmark"></i>
                    My Submitted Recipes
                </h2>
                <span class="recipe-count"><?= count($my_recipes) ?> recipe<?= count($my_recipes) !== 1 ? 's' : '' ?></span>
            </div>

            <div class="recipe-grid">
                <?php if (empty($my_recipes)): ?>
                <div class="empty-state">
                    <i class="bi bi-pencil-square"></i>
                    <p>You haven't submitted any recipes yet.</p>
                    <a href="addrecipes.php" class="browse-btn">
                        <i class="bi bi-plus-circle"></i> Add a Recipe
                    </a>
                </div>
                <?php else: ?>
                    <?php foreach ($my_recipes as $r): ?>
                    <a href="recipe-details.php?id=<?= $r['id'] ?>" class="recipe-card">
                        <i class="bi bi-bookmark-check-fill"></i>
                        <span class="recipe-name"><?= htmlspecialchars($r['name']) ?></span>
                        <span class="recipe-meta">
                            <i class="bi bi-clock"></i> <?= htmlspecialchars($r['time']) ?>
                            &nbsp;|&nbsp;
                            <i class="bi bi-bar-chart"></i> <?= htmlspecialchars($r['difficulty']) ?>
                        </span>
                    </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

    </div>

</div>

<footer>
© 2026 What's in My Kitchen? | Privacy | Terms | Contact
</footer>

</div>

<script>
function editProfile() {
    document.getElementById('username').disabled = false;
    document.getElementById('email').disabled = false;
    document.getElementById('saveBtn').style.display = 'flex';
}
</script>

</body>
</html>
