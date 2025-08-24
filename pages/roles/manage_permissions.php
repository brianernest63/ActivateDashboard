<?php
// /pages/roles/manage_permissions.php
require_once("../../config/db.php");
require_once("../../includes/auth.php");
require_once("../../includes/header.php");
require_once("../../includes/sidebar.php");

// Only Admin (role_id = 1)
if ($_SESSION['role_id'] != 1) {
    header("Location: ../dashboard.php");
    exit();
}

// Handle new permission creation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['permission_name'])) {
    $permission_name = trim($_POST['permission_name']);

    if (!empty($permission_name)) {
        $stmt = $pdo->prepare("INSERT INTO permissions (permission_name) VALUES (?)");
        $stmt->execute([$permission_name]);
        $success = "Permission added successfully.";
    } else {
        $error = "Permission name cannot be empty.";
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $pdo->prepare("DELETE FROM permissions WHERE id = ?");
    $stmt->execute([$id]);
    $success = "Permission deleted.";
}

// Fetch permissions
$stmt = $pdo->query("SELECT * FROM permissions ORDER BY id ASC");
$permissions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="content">
    <h2>Manage Permissions</h2>

    <?php if (isset($success)) echo "<p class='success'>$success</p>"; ?>
    <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="POST" style="margin-bottom:20px;">
        <input type="text" name="permission_name" placeholder="Enter permission name" required>
        <button type="submit">Add Permission</button>
    </form>

    <table border="1" cellpadding="8" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Permission Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($permissions as $perm): ?>
                <tr>
                    <td><?= $perm['id'] ?></td>
                    <td><?= htmlspecialchars($perm['permission_name']) ?></td>
                    <td>
                        <a href="manage_permissions.php?delete=<?= $perm['id'] ?>" onclick="return confirm('Delete this permission?')">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once("../../includes/footer.php"); ?>
