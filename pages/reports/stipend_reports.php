<?php
session_start();
require_once("../../config/db.php");
require_once("../../includes/auth.php");
require_once("../../includes/roles.php");

// Roles allowed to view stipend reports
if (!hasRole(['Admin', 'Finance', 'Hub Manager', 'M_E', 'Training Manager'])) {
    header("Location: ../dashboard.php");
    exit;
}

// Filters
$where = "1=1";
$params = [];

if (!empty($_GET['hub_id'])) {
    $where .= " AND l.hub_id = ?";
    $params[] = $_GET['hub_id'];
}
if (!empty($_GET['month'])) {
    $where .= " AND s.stipend_month = ?";
    $params[] = $_GET['month'];
}
if (!empty($_GET['status'])) {
    $where .= " AND s.payment_status = ?";
    $params[] = $_GET['status'];
}

// Fetch hubs for filter dropdown
$hubs = $pdo->query("SELECT id, hub_name FROM hubs ORDER BY hub_name")->fetchAll(PDO::FETCH_ASSOC);

// Fetch stipend records
$stmt = $pdo->prepare("
    SELECT s.stipend_month, s.amount, s.payment_status,
           l.full_name, l.email,
           h.hub_name
    FROM stipends s
    JOIN learners l ON s.learner_id = l.id
    LEFT JOIN hubs h ON l.hub_id = h.id
    WHERE $where
    ORDER BY s.stipend_month DESC, l.full_name ASC
");
$stmt->execute($params);
$records = $stmt->fetchAll(PDO::FETCH_ASSOC);

include("../../includes/header.php");
include("../../includes/sidebar.php");
?>

<div class="main-content">
    <h2>Stipend Reports</h2>

    <form method="get" class="filter-form">
        <label>Hub:</label>
        <select name="hub_id">
            <option value="">-- All --</option>
            <?php foreach ($hubs as $h): ?>
                <option value="<?= $h['id'] ?>" <?= (($_GET['hub_id'] ?? '') == $h['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($h['hub_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Month:</label>
        <input type="month" name="month" value="<?= htmlspecialchars($_GET['month'] ?? '') ?>">

        <label>Status:</label>
        <select name="status">
            <option value="">-- All --</option>
            <option value="Pending" <?= (($_GET['status'] ?? '') == 'Pending') ? 'selected' : '' ?>>Pending</option>
            <option value="Paid" <?= (($_GET['status'] ?? '') == 'Paid') ? 'selected' : '' ?>>Paid</option>
        </select>

        <button type="submit" class="btn btn-secondary">Filter</button>
    </form>

    <?php if ($records): ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Month</th>
                    <th>Learner</th>
                    <th>Email</th>
                    <th>Hub</th>
                    <th>Amount</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($records as $r): ?>
                    <tr>
                        <td><?= htmlspecialchars($r['stipend_month']) ?></td>
                        <td><?= htmlspecialchars($r['full_name']) ?></td>
                        <td><?= htmlspecialchars($r['email']) ?></td>
                        <td><?= htmlspecialchars($r['hub_name']) ?></td>
                        <td>₵<?= number_format($r['amount'], 2) ?></td>
                        <td><?= htmlspecialchars($r['payment_status']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No stipend records found for selected filters.</p>
    <?php endif; ?>
</div>

<?php include("../../includes/footer.php"); ?>
