<?php
// /pages/hubs/manage_hubs.php
require_once("../../config/db.php");
require_once("../../includes/auth.php");
require_once("../../includes/header.php");
require_once("../../includes/sidebar.php");

// Only Admin can manage hubs
if ($_SESSION['role_id'] != 1) {
    header("Location: ../dashboard.php");
    exit();
}

$success = "";
$errors = [];

// Delete hub
if (isset($_GET['delete'])) {
    $hub_id = intval($_GET['delete']);
    $stmt = $pdo->prepare("DELETE FROM hubs WHERE hub_id = ?");
    if ($stmt->execute([$hub_id])) {
        $success = "Hub deleted successfully.";
    } else {
        $errors[] = "Failed to delete hub.";
    }
}

// Fetch hubs
$stmt = $pdo->query("SELECT * FROM hubs ORDER BY hub_name ASC");
$hubs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="content">
    <h2>Manage Hubs</h2>

    <?php if (!empty($errors)): ?>
        <div style="color:red;">
            <?php foreach ($errors as $e) echo "<p>$e</p>"; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <p style="color:green;"><?= $success ?></p>
    <?php endif; ?>

    <table border="1" cellpadding="8" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Hub Name</th>
                <th>Region</th>
                <th>District</th>
                <th>Town</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if (count($hubs) > 0): ?>
            <?php foreach ($hubs as $hub): ?>
                <tr>
                    <td><?= htmlspecialchars($hub['hub_id']) ?></td>
                    <td><?= htmlspecialchars($hub['hub_name']) ?></td>
                    <td><?= htmlspecialchars($hub['region']) ?></td>
                    <td><?= htmlspecialchars($hub['district']) ?></td>
                    <td><?= htmlspecialchars($hub['town']) ?></td>
                    <td>
                        <a href="edit_hub.php?id=<?= $hub['hub_id'] ?>">Edit</a> | 
                        <a href="manage_hubs.php?delete=<?= $hub['hub_id'] ?>" 
                           onclick="return confirm('Are you sure you want to delete this hub?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="6">No hubs found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>

    <br>
    <a href="register_hub.php">+ Register New Hub</a>
</div>

<?php require_once("../../includes/footer.php"); ?>
