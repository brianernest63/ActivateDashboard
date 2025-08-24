<?php
// /pages/learners/update_status.php
require_once("../../config/db.php");
require_once("../../includes/auth.php");

// Hub Manager only
if ($_SESSION['role_id'] != 2) {
    header("Location: ../dashboard.php");
    exit();
}

if (!isset($_GET['id']) || !isset($_GET['action'])) {
    header("Location: manage_learners.php");
    exit();
}

$learner_id = intval($_GET['id']);
$action = $_GET['action'];

$allowed = ['admit' => 'admitted', 'complete' => 'completed', 'dropout' => 'dropout', 'wel' => 'wel'];
if (!array_key_exists($action, $allowed)) {
    header("Location: manage_learners.php?error=InvalidAction");
    exit();
}

// Update learner status
$stmt = $pdo->prepare("UPDATE learners SET status = ? WHERE learner_id = ?");
$stmt->execute([$allowed[$action], $learner_id]);

header("Location: manage_learners.php?success=StatusUpdated");
exit();
