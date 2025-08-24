<?php
session_start();
require_once("../../config/db.php");
require_once("../../includes/auth.php");
require_once("../../includes/roles.php");

// Who can view? Admin, Training Manager, Hub Manager
if (!hasRole(['Admin', 'Training Manager', 'Hub Manager'])) {
    header("Location: ../dashboard.php");
    exit;
}

// Optional filter by learner
$learner_id = $_GET['learner_id'] ?? '';

$query = "
    SELECT p.id, p.title, p.description, p.file_path, p.created_at, l.full_name
    FROM portfolios p
    JOIN learners l ON p.learner_id = l.id
    WHERE 1=1
";
$params = [];

if ($learner_id) {
    $query .= " AND p.learner_id = ? ";
    $params[] = $learner_id;
}

$query .= " ORDER BY p.created_at DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$portfolios = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch learners for filter
$learnersStmt = $pdo->query("SELECT id, full_name FROM learners ORDER BY full_name");
$learners = $learnersStmt->fetchAll(PDO::FETCH_ASSOC);

include("../../includes/header.php");
include("../../includes/sidebar.php");
?>

<div class="main-content">
    <h2>View Learner Portfolios</h2>

    <form method="get" class="filter-form">
        <label>Learner:</label>
        <select name="learner_id" onchange="this.form.submit()">
            <option value="">-- All --</option>
            <?php foreach ($learners as $l): ?>
                <option value="<?= $l['id'] ?>" <?= $learner_id == $l['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($l['full_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>

    <?php if ($portfolios): ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Learner</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>File</th>
                    <th>Uploaded</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($portfolios as $p): ?>
                    <tr>
                        <td><?= htmlspecialchars($p['full_name']) ?></td>
                        <td><?= htmlspecialchars($p['title']) ?></td>
                        <td><?= htmlspecialchars($p['description']) ?></td>
                        <td>
                            <?php if ($p['file_path']): ?>
                                <a href="../../<?= $p['file_path'] ?>" target="_blank">View File</a>
                            <?php else: ?>
                                No file
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($p['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No portfolios found.</p>
    <?php endif; ?>
</div>

<?php include("../../includes/footer.php"); ?>
