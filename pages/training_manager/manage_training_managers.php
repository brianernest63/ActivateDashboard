<?php
session_start();
require_once("../../config/db.php");
require_once("../../includes/auth.php");
require_once("../../includes/roles.php");

// Restrict access: only Admin or Hub Manager can manage training managers
if (!hasRole(['Admin', 'Hub Manager'])) {
    header("Location: ../dashboard.php");
    exit;
}

$success = $error = "";

// Handle delete action
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    try {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role_id = ?");
        $stmt->execute([$id, getRoleId('Training Manager', $pdo)]);
        $success = "Training Manager deleted successfully!";
    } catch (Exception $e) {
        $error = "Error deleting training manager: " . $e->getMessage();
    }
}

// Fetch hubs for filter dropdown
$hubs = $pdo->query("SELECT id, hub_name FROM hubs ORDER BY hub_name ASC")->fetchAll(PDO::FETCH_ASSOC);

// Apply hub filter if set
$hubFilter = "";
$params = [":role_id" => getRoleId('Training Manager', $pdo)];

if (!empty($_GET['hub_id'])) {
    $hubFilter = " AND u.hub_id = :hub_id ";
    $params[":hub_id"] = $_GET['hub_id'];
}

// Fetch training managers
$query = "SELECT u.id, u.full_name, u.email, u.age, u.gender, u.ghana_card_number, h.hub_name
          FROM users u
          LEFT JOIN hubs h ON u.hub_id = h.id
          WHERE u.role_id = :role_id $hubFilter
          ORDER BY u.full_name ASC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$managers = $stmt->fetchAll(PDO::FETCH_ASSOC);

include("../../includes/header.php");
include("../../includes/sidebar.php");
?>

<div class="main-content">
    <h2>Manage Training Managers</h2>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <!-- Filter by Hub -->
    <form method="GET" action="manage_training_managers.php" class="mb-3">
        <label for="hub_id">Filter by Hub:</label>
        <select name="hub_id" id="hub_id" onchange="this.form.submit()">
            <option value="">All Hubs</option>
            <?php foreach ($hubs as $hub): ?>
                <option value="<?= $hub['id'] ?>" <?= (isset($_GET['hub_id']) && $_GET['hub_id'] == $hub['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($hub['hub_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>

    <!-- Training Managers Table -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Full Name</th>
                <th>Email</th>
                <th>Age</th>
                <th>Gender</th>
                <th>Ghana Card</th>
                <th>Hub</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($managers): ?>
                <?php foreach ($managers as $m): ?>
                    <tr>
                        <td><?= htmlspecialchars($m['full_name']) ?></td>
                        <td><?= htmlspecialchars($m['email']) ?></td>
                        <td><?= htmlspecialchars($m['age']) ?></td>
                        <td><?= htmlspecialchars($m['gender']) ?></td>
                        <td><?= htmlspecialchars($m['ghana_card_number']) ?></td>
                        <td><?= htmlspecialchars($m['hub_name'] ?? 'Unassigned') ?></td>
                        <td>
                            <a href="edit_training_manager.php?id=<?= $m['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="manage_training_managers.php?delete=<?= $m['id'] ?>" 
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Are you sure you want to delete this Training Manager?');">
                                Delete
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="7">No Training Managers found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include("../../includes/footer.php"); ?>
