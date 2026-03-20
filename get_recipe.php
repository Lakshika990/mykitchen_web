<?php
require_once 'includes/db.php';

header('Content-Type: application/json');

$id = intval($_GET['id'] ?? 0);

if ($id > 0) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM recipes WHERE id = ?");
        $stmt->execute([$id]);
        $recipe = $stmt->fetch();
        if ($recipe) {
            echo json_encode(['success' => true, 'recipe' => $recipe]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Recipe not found.']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid recipe ID.']);
}
?>
