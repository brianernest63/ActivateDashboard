<?php
// /pages/hubs/delete_hub.php
require_once("../../config/db.php");
require_once("../../includes/auth.php");

// Only Admin can delete hubs
if ($_SESSION['role_id'] != 1) {
    header("Location: ../dashboard.php");
    exit();
}

// Validate hub id
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: manage_hubs.php");
    exit();
}

$hub_id = intval($_GET['id']);

// First, check if hub exists
$stmt = $pdo->prepare("SELECT * FROM hubs WHERE hub_id = ?");
$stmt->execute([$hub_id]);
$hub = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$hub) {
    header("Location: manage_hubs.php?error=HubNotFound");
    exit();
}

// Delete hub
$stmt = $pdo->prepare("DELETE FROM hubs WHERE hub_id = ?");
$stmt->execute([$hub_id]);

header("Location: manage_hubs.php?success=HubDeleted");
exit();
