<?php
session_start();
require_once("../../config/db.php");
require_once("../../includes/auth.php");
require_once("../../includes/roles.php");

// Restrict access: Admin + Hub Manager only
if (!hasRole(['Admin', 'Hub Manager'])) {
    header("Location: ../dashboard.php");
    exit;
}

// Validate Training Manager ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: manage_training_managers.php");
    exit;
}

$id = intval($_GET['id']);

// Fetch manager details with hub info
$stmt = $pdo->prepare("
    SELECT u.*, h.hub_name, r.role_name 
    FROM users u
    LEFT JOIN hubs h ON u.hub_id = h.id
    LEFT JOIN roles r ON u.role_id = r.id
    WHERE u.id = ? AND r.role_name = 'Training Manager'
");
$stmt->execute([$id]);
$manager = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$manager) {
    header("Location: manage_training_managers.php");
    exit;
}

include("../../includes/header.php");
include("../../includes/sidebar.php");
?>

<div class="main-content">
    <h2>Training Manager Profile</h2>

    <div class="card">
        <div class="card-body">
            <h3><?= htmlspecialchars($manager['full_name']) ?></h3>
            <p><strong>Role:</strong> <?= htmlspecialchars($manager['role_name']) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($manager['email']) ?></p>
            <p><strong>Age:</strong> <?= htmlspecialchars($manager['age']) ?></p>
            <p><strong>Gender:</strong> <?= htmlspecialchars($manager['gender']) ?></p>
            <p><strong>Ghana Card:</strong> <?= htmlspecialchars($manager['ghana_card_number']) ?></p>
            <p><strong>Assigned Hub:</strong> <?= htmlspecialchars($manager['hub_name'] ?? 'Not Assigned') ?></p>
        </div>
    </div>

    <br>
    <a href="edit_training_manager.php?id=<?= $manager['id'] ?>" class="btn btn-primary">Edit</a>
    <a href="manage_training_managers.php" class="btn btn-secondary">Back</a>
</div>

<?php include("../../includes/footer.php"); ?>
