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

// Fetch manager info to confirm
$stmt = $pdo->prepare("
    SELECT u.id, u.full_name, r.role_name
    FROM users u
    LEFT JOIN roles r ON u.role_id = r.id
    WHERE u.id = ? AND r.role_name = 'Training Manager'
");
$stmt->execute([$id]);
$manager = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$manager) {
    header("Location: manage_training_managers.php");
    exit;
}

// Handle delete confirmation
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST['confirm']) && $_POST['confirm'] === "yes") {
        $deleteStmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $deleteStmt->execute([$id]);
        $_SESSION['success'] = "Training Manager deleted successfully.";
    } else {
        $_SESSION['error'] = "Deletion cancelled.";
    }

    header("Location: manage_training_managers.php");
    exit;
}

include("../../includes/header.php");
include("../../includes/sidebar.php");
?>

<div class="main-content">
    <h2>Delete Training Manager</h2>

    <div class="card">
        <div class="card-body">
            <p>Are you sure you want to <strong>delete</strong> Training Manager <b><?= htmlspecialchars($manager['full_name']) ?></b>?</p>
            <form method="post">
                <button type="submit" name="confirm" value="yes" class="btn btn-danger">Yes, Delete</button>
                <button type="submit" name="confirm" value="no" class="btn btn-secondary">Cancel</button>
            </form>
        </div>
    </div>
</div>

<?php include("../../includes/footer.php"); ?>
