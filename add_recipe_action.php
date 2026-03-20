<?php
session_start();
require_once 'includes/db.php';

header('Content-Type: application/json');

// Get logged-in user ID (null if not logged in)
$user_id = $_SESSION['user_id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name       = trim($_POST['name'] ?? '');
    $ingredients = trim($_POST['ingredients'] ?? '');
    $steps      = trim($_POST['steps'] ?? '');
    $time       = trim($_POST['time'] ?? '');
    $difficulty = trim($_POST['difficulty'] ?? '');
    $image_url  = trim($_POST['image'] ?? '');

    if (empty($image_url)) {
        $image_url = 'https://images.unsplash.com/photo-1490474418585-ba9bad8fd0ea';
    }

    if ($name && $ingredients && $steps && $time && $difficulty) {
        try {
            $stmt = $pdo->prepare("INSERT INTO recipes (name, ingredients, steps, time, difficulty, image_url, user_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $ingredients, $steps, $time, $difficulty, $image_url, $user_id]);
            echo json_encode(['success' => true, 'message' => 'Recipe saved successfully!']);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'All required fields must be filled.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
