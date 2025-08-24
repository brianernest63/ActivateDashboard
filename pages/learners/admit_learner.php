<?php
require_once("../../includes/auth.php");
require_once("../../config/db.php");

// Restrict to Admin + Hub Manager
if (!in_array($_SESSION['role_id'], [1, 5])) { 
    header("Location: ../dashboard.php");
    exit();
}

// Validate learner ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: manage_learners.php?error=invalid_id");
    exit();
}

$learner_id = $_GET['id'];

// Update learner status
$stmt = $pdo->prepare("UPDATE learners SET status = 'admitted' WHERE learner_id = :id");
$stmt->execute([':id' => $learner_id]);

// Redirect with success message
header("Location: manage_learners.php?success=admitted");
exit();
