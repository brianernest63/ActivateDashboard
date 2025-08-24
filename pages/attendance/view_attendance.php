<?php
session_start();
require_once("../../config/db.php");
require_once("../../includes/auth.php");
require_once("../../includes/roles.php");

// Only Admin, Training Manager, Hub Manager can view attendance
if (!hasRole(['Admin', 'Training Manager', 'Hub Manager'])) {
    header("Location: ../dashboard.php");
    exit;
}

// Filters
$where = "1=1";
$params = [];

if (!empty($_GET['learner_id'])) {
    $where .= " AND a.learner_id = ?";
    $params[] = $_GET['learner_id'];
}
if (!empty($_GET['date'])) {
    $where .= " AND a.date = ?";
    $params[] = $_GET['date'];
}

// Fetch learners for filter dropdown
$learners = $pdo->query("SELECT id, full_name FROM learners ORDER BY full_name ASC")->fetchAll(PDO::FETCH_ASSOC);

// Fetch attendance records
$stmt = $pdo->prepare("
    SELECT a.*, l.full_name 
    FROM attendance a
    JOIN learners l ON a.learner_id = l.id
    WHERE $where
    ORDER BY a.date DESC
");
$stmt->execute($params);
$records = $stmt->fetchAll(PDO::FETCH_ASSOC);

include("../../includes/header.php");
include("../../includes/sidebar.php");
?>

<div class="main-content">
    <h2>View Attendance</h2>

    <form method="get" class="filter-form">
        <label>Learner:</label>
        <select name="learner_id">
            <option value="">-- All --</option>
            <?php foreach ($learners as $l): ?>
                <option value="<?= $l['id'] ?>" <?= (isset($_GET['learner_id']) && $_GET['learner_id'] == $l['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($l['full_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Date:</label>
        <input type="date" name="date" value="<?= $_GET['date'] ?? '' ?>">

        <button type="submit" class="btn btn-secondary">Filter</button>
    </form>

    <?php if ($records): ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Learner</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($records as $r): ?>
                    <tr>
                        <td><?= htmlspecialchars($r['full_name']) ?></td>
                        <td><?= htmlspecialchars($r['date']) ?></td>
                        <td><?= htmlspecialchars($r['status']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No attendance records found.</p>
    <?php endif; ?>
</div>

<?php include("../../includes/footer.php"); ?>
