<?php
// /pages/roles/assign_permissions.php
require_once("../../config/db.php");
require_once("../../includes/auth.php");
require_once("../../includes/header.php");
require_once("../../includes/sidebar.php");

// Only Admin
if ($_SESSION['role_id'] != 1) {
    header("Location: ../dashboard.php");
    exit();
}

// Get all roles
$stmt = $pdo->query("SELECT * FROM roles ORDER BY id ASC");
$roles = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get all permissions
$stmt = $pdo->query("SELECT * FROM permissions ORDER BY id ASC");
$permissions = $stmt->fetchAll(PDO::FETCH_ASSOC);

$selected_role_id = isset($_GET['role_id']) ? intval($_GET['role_id']) : 0;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['role_id'])) {
    $role_id = intval($_POST['role_id']);
    $selected_perms = isset($_POST['permissions']) ? $_POST['permissions'] : [];

    // Remove old permissions
    $stmt = $pdo->prepare("DELETE FROM role_permissions WHERE role_id = ?");
    $stmt->execute([$role_id]);

    // Insert new permissions
    if (!empty($selected_perms)) {
        $stmt = $pdo->prepare("INSERT INTO role_permissions (role_id, permission_id) VALUES (?, ?)");
        foreach ($selected_perms as $perm_id) {
            $stmt->execute([$role_id, $perm_id]);
        }
    }

    $success = "Permissions updated successfully.";
    $selected_role_id = $role_id; // Keep same role selected after save
}

// Fetch current permissions for selected role
$current_perms = [];
if ($selected_role_id) {
    $stmt = $pdo->prepare("SELECT permission_id FROM role_permissions WHERE role_id = ?");
    $stmt->execute([$selected_role_id]);
    $current_perms = $stmt->fetchAll(PDO::FETCH_COLUMN);
}
?>

<div class="content">
    <h2>Assign Permissions to Roles</h2>

    <?php if (isset($success)) echo "<p class='success'>$success</p>"; ?>

    <form method="GET" style="margin-bottom:20px;">
        <label>Select Role:</label>
        <select name="role_id" onchange="this.form.submit()">
            <option value="">-- Choose Role --</option>
            <?php foreach ($roles as $role): ?>
                <option value="<?= $role['id'] ?>" <?= $role['id'] == $selected_role_id ? 'selected' : '' ?>>
                    <?= htmlspecialchars($role['role_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>

    <?php if ($selected_role_id): ?>
        <form method="POST">
            <input type="hidden" name="role_id" value="<?= $selected_role_id ?>">

            <table border="1" cellpadding="8" cellspacing="0" width="100%">
                <thead>
                    <tr>
                        <th>Permission</th>
                        <th>Assign</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($permissions as $perm): ?>
                        <tr>
                            <td><?= htmlspecialchars($perm['permission_name']) ?></td>
                            <td>
                                <input type="checkbox" name="permissions[]" value="<?= $perm['id'] ?>"
                                    <?= in_array($perm['id'], $current_perms) ? 'checked' : '' ?>>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <button type="submit" style="margin-top:15px;">Save Permissions</button>
        </form>
    <?php endif; ?>
</div>

<?php require_once("../../includes/footer.php"); ?>
