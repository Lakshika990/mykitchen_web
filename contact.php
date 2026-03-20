<?php
session_start();
require_once 'includes/db.php';

$error   = '';
$success = '';

// Pre-fill name/email if user is logged in
$prefill_name  = $_SESSION['username'] ?? '';
$prefill_email = $_SESSION['email'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // Server-side validation
    if (empty($name) || empty($email) || empty($message)) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($message) < 10) {
        $error = 'Message must be at least 10 characters.';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $message]);
            $success = 'Thank you! Your message has been sent successfully.';
            // Clear prefill on success
            $prefill_name  = '';
            $prefill_email = '';
        } catch (PDOException $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Contact Us – What's in My Kitchen?</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
<style>

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background-image: url("https://i.pinimg.com/736x/e3/87/fd/e387fd40f1ff8c5e986f1b246be9337d.jpg");
    background-attachment: fixed;
    background-size: cover;
    background-position: center;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

nav {
    background: #e6a87a;
    padding: 10px 0;
    text-align: center;
}

.main-container { max-width: 1200px; width: 100%; margin: auto; display: flex; flex-direction: column; flex: 1; }

.nav-pills .nav-link { color: #8b0000; font-weight: bold; margin: 0 10px; }
.nav-pills .nav-link.active { background-color: rgb(182, 128, 58); color: #670D0D; font-weight: bold; }
.nav-link:hover { color: #ffb54d; text-decoration: underline; }
.nav-logout { color: #7a0000 !important; border: 2px solid #7a0000; border-radius: 20px; padding: 4px 14px !important; transition: all 0.3s; }
.nav-logout:hover { background: #7a0000 !important; color: white !important; }

.section {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 50px 20px;
}

.page-title {
    font-size: clamp(2rem, 6vw, 3rem);
    font-weight: bold;
    color: #7a0000;
    margin-bottom: 35px;
    text-align: center;
}

/* Two-column layout */
.contact-wrapper {
    display: grid;
    grid-template-columns: 1fr 1.5fr;
    gap: 30px;
    max-width: 950px;
    width: 100%;
}

/* Info card */
.contact-info {
    background: rgba(255,255,255,0.95);
    border-radius: 35px;
    padding: 35px;
    border: 2px solid #e6a87a;
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.contact-info h3 {
    color: #7a0000;
    font-weight: bold;
    font-size: 1.3rem;
    margin-bottom: 20px;
    padding-bottom: 12px;
    border-bottom: 3px solid #e6a87a;
}

.info-item {
    display: flex;
    align-items: flex-start;
    gap: 15px;
    margin-bottom: 22px;
}

.info-icon {
    background: #e6a87a;
    color: #7a0000;
    width: 42px;
    height: 42px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    flex-shrink: 0;
}

.info-text strong {
    display: block;
    color: #670D0D;
    font-size: 0.95rem;
    margin-bottom: 3px;
}

.info-text span {
    color: #555;
    font-size: 0.9rem;
}

/* Form card */
.form-box {
    background: rgba(255, 255, 255, 0.97);
    padding: 40px;
    border-radius: 35px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    border: 2px solid #e6a87a;
}

.form-box h2 {
    color: #7a0000;
    font-size: 1.6rem;
    font-weight: bold;
    margin-bottom: 25px;
    padding-bottom: 14px;
    border-bottom: 3px solid #e6a87a;
}

label {
    color: #670D0D;
    font-weight: bold;
    display: block;
    margin-bottom: 6px;
    font-size: 0.95rem;
}

input[type="text"], input[type="email"], textarea {
    width: 100%;
    padding: 12px 15px;
    border-radius: 15px;
    border: 2px solid #e6a87a;
    font-size: 1rem;
    margin-bottom: 4px;
    transition: all 0.3s ease;
    background: white;
    box-sizing: border-box;
}

input:focus, textarea:focus {
    outline: none;
    border-color: #7a0000;
    box-shadow: 0 0 0 3px rgba(122, 0, 0, 0.1);
}

textarea { min-height: 130px; resize: vertical; }

.field-error {
    color: #b71c1c;
    font-size: 0.82rem;
    margin-bottom: 12px;
    display: none;
}

.field-error.show { display: block; }

.char-count {
    text-align: right;
    font-size: 0.8rem;
    color: #999;
    margin-bottom: 10px;
}

.btn-send {
    background: #7a0000;
    color: white;
    border: none;
    padding: 14px 30px;
    border-radius: 40px;
    cursor: pointer;
    width: 100%;
    font-size: 1.1rem;
    font-weight: bold;
    transition: all 0.3s ease;
    margin-top: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

.btn-send:hover { background: #5b390b; transform: scale(1.02); }

.alert-msg {
    padding: 14px 18px;
    border-radius: 15px;
    margin-bottom: 22px;
    font-weight: bold;
    font-size: 0.95rem;
    display: flex;
    align-items: center;
    gap: 10px;
}

.alert-error   { background: #fdecea; color: #b71c1c; border: 1px solid #f5c6c6; }
.alert-success { background: #e8f5e9; color: #1b5e20; border: 1px solid #c8e6c9; }

footer { background: black; color: white; text-align: center; padding: 15px; margin-top: 20px; }

@media (max-width: 768px) {
    .contact-wrapper { grid-template-columns: 1fr; }
    .nav-pills { flex-direction: column; align-items: center; }
    .nav-pills .nav-link { width: 100%; text-align: center; margin: 3px 0 !important; }
}

@media (max-width: 480px) {
    .form-box { padding: 25px 20px; }
    .contact-info { padding: 25px 20px; }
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
  <li class="nav-item"><a class="nav-link active" href="contact.php">Contact</a></li>
  <?php if (isset($_SESSION['user_id'])): ?>
  <li class="nav-item"><span class="nav-link" style="color:#670D0D;font-weight:bold;">👤 <?= htmlspecialchars($_SESSION['username']) ?></span></li>
  <li class="nav-item"><a class="nav-link nav-logout" href="auth/logout.php">Logout</a></li>
  <?php else: ?>
  <li class="nav-item"><a class="nav-link" href="auth/register.php">Register</a></li>
  <li class="nav-item"><a class="nav-link" href="auth/login.php">Login</a></li>
  <?php endif; ?>
</ul>
</nav>

<div class="section">

    <div class="page-title">
        <i class="bi bi-envelope-heart-fill"></i> Contact Us
    </div>

    <div class="contact-wrapper">

        <!-- Info panel -->
        <div class="contact-info">
            <h3><i class="bi bi-info-circle-fill"></i> Get in Touch</h3>

            <div class="info-item">
                <div class="info-icon"><i class="bi bi-envelope-fill"></i></div>
                <div class="info-text">
                    <strong>Email</strong>
                    <span>support@kitchenapp.com</span>
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon"><i class="bi bi-clock-fill"></i></div>
                <div class="info-text">
                    <strong>Response Time</strong>
                    <span>Within 24 hours</span>
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon"><i class="bi bi-chat-dots-fill"></i></div>
                <div class="info-text">
                    <strong>Support</strong>
                    <span>Mon – Fri, 9am – 6pm</span>
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon"><i class="bi bi-question-circle-fill"></i></div>
                <div class="info-text">
                    <strong>Questions about</strong>
                    <span>Recipes, pantry matching, account issues — we're happy to help!</span>
                </div>
            </div>
        </div>

        <!-- Contact form -->
        <div class="form-box">

            <h2><i class="bi bi-send-fill"></i> Send a Message</h2>

            <?php if ($error): ?>
            <div class="alert-msg alert-error">
                <i class="bi bi-x-circle-fill"></i> <?= htmlspecialchars($error) ?>
            </div>
            <?php endif; ?>

            <?php if ($success): ?>
            <div class="alert-msg alert-success">
                <i class="bi bi-check-circle-fill"></i> <?= htmlspecialchars($success) ?>
            </div>
            <?php endif; ?>

            <?php if (!$success): ?>
            <form id="contactForm" method="POST" action="contact.php" novalidate>

                <label for="name"><i class="bi bi-person"></i> Your Name</label>
                <input type="text" id="name" name="name"
                       placeholder="e.g. Minuli Lakshika"
                       value="<?= htmlspecialchars($_POST['name'] ?? $prefill_name) ?>"
                       maxlength="150">
                <div class="field-error" id="nameError">Please enter your name.</div>

                <label for="email"><i class="bi bi-envelope"></i> Email Address</label>
                <input type="email" id="email" name="email"
                       placeholder="e.g. minuli@email.com"
                       value="<?= htmlspecialchars($_POST['email'] ?? $prefill_email) ?>">
                <div class="field-error" id="emailError">Please enter a valid email address.</div>

                <label for="message"><i class="bi bi-chat-left-text"></i> Message</label>
                <textarea id="message" name="message"
                          placeholder="Write your question or feedback here..."
                          maxlength="1000"><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
                <div class="char-count"><span id="charCount">0</span> / 1000</div>
                <div class="field-error" id="messageError">Message must be at least 10 characters.</div>

                <button type="submit" class="btn-send" id="sendBtn">
                    <i class="bi bi-send"></i> Send Message
                </button>

            </form>
            <?php endif; ?>

        </div>

    </div>

</div>

<footer>
© 2026 What's in My Kitchen? | Privacy | Terms | Contact
</footer>

</div>

<script>
// Character counter for message
const messageInput = document.getElementById('message');
const charCount    = document.getElementById('charCount');

if (messageInput) {
    // Set initial count if value pre-filled
    charCount.textContent = messageInput.value.length;

    messageInput.addEventListener('input', () => {
        charCount.textContent = messageInput.value.length;
    });
}

// ── JavaScript Client-side Validation ──────────────────────
document.getElementById('contactForm')?.addEventListener('submit', function(e) {
    let valid = true;

    // Clear previous errors
    document.querySelectorAll('.field-error').forEach(el => el.classList.remove('show'));

    const name    = document.getElementById('name').value.trim();
    const email   = document.getElementById('email').value.trim();
    const message = document.getElementById('message').value.trim();

    // Validate name
    if (name.length < 2) {
        document.getElementById('nameError').classList.add('show');
        valid = false;
    }

    // Validate email format
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        document.getElementById('emailError').classList.add('show');
        valid = false;
    }

    // Validate message length
    if (message.length < 10) {
        document.getElementById('messageError').classList.add('show');
        valid = false;
    }

    if (!valid) {
        e.preventDefault();  // Stop form submission if JS validation fails

        // Scroll to first error
        const firstError = document.querySelector('.field-error.show');
        if (firstError) firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
    } else {
        // Show loading state on button
        const btn = document.getElementById('sendBtn');
        btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Sending...';
        btn.disabled = true;
    }
});
</script>

</body>
</html>
