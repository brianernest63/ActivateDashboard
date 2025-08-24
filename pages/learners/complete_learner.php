<?php
session_start();
include("../../config/db.php");
include("../../includes/auth.php");

if (!isset($_GET['id'])) {
    header("Location: manage_learners.php?error=invalid_id");
    exit;
}

$learner_id = intval($_GET['id']);

try {
    $stmt = $pdo->prepare("UPDATE learners SET status = 'completed' WHERE id = ?");
    $stmt->execute([$learner_id]);

    header("Location: manage_learners.php?success=completed");
    exit;
} catch (PDOException $e) {
    header("Location: manage_learners.php?error=db_error");
    exit;
}
?>
