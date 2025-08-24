<?php
session_start();
require_once("../../config/db.php");
require_once("../../includes/auth.php");
require_once("../../includes/roles.php");

// Only Admin & Managers can view reports
if (!hasRole(['Admin', 'Training Manager', 'Hub Manager', 'M_E', 'Finance'])) {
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
if (!empty($_GET['course_id'])) {
    $where .= " AND l.course_id = ?";
    $params[] = $_GET['course_id'];
}
if (!empty($_GET['status'])) {
    $where .= " AND l.status = ?";
    $params[] = $_GET['status'];
}

// Fetch hubs and courses for filters
$hubs = $pdo->query("SELECT id, hub_name FROM hubs ORDER BY hub_name")->fetchAll(PDO::FETCH_ASSOC);
$courses = $pdo->query("SELECT id, course_name FROM courses ORDER BY course_name")->fetchAll(PDO::FETCH_ASSOC);

// Fetch learners
$stmt = $pdo->prepare("
    SELECT l.*, h.hub_name, c.course_name
    FROM learners l
    LEFT JOIN hubs h ON l.hub_id = h.id
    LEFT JOIN courses c ON l.course_id = c.id
    WHERE $where
    ORDER BY l.full_name ASC
");
$stmt->execute($params);
$learners = $stmt->fetchAll(PDO::FETCH_ASSOC);

include("../../includes/header.php");
include("../../includes/sidebar.php");
?>

<div class="main-content">
    <h2>Learner Reports</h2>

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

        <label>Course:</label>
        <select name="course_id">
            <option value="">-- All --</option>
            <?php foreach ($courses as $c): ?>
                <option value="<?= $c['id'] ?>" <?= (($_GET['course_id'] ?? '') == $c['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['course_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Status:</label>
        <select name="status">
            <option value="">-- All --</option>
            <option value="New" <?= ($_GET['status'] ?? '') == "New" ? "selected" : "" ?>>New</option>
            <option value="Admitted" <?= ($_GET['status'] ?? '') == "Admitted" ? "selected" : "" ?>>Admitted</option>
            <option value="Completed" <?= ($_GET['status'] ?? '') == "Completed" ? "selected" : "" ?>>Completed</option>
            <option value="Dropout" <?= ($_GET['status'] ?? '') == "Dropout" ? "selected" : "" ?>>Dropout</option>
        </select>

        <button type="submit" class="btn btn-secondary">Filter</button>
    </form>

    <?php if ($learners): ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Full Name</th>
                    <th>Hub</th>
                    <th>Course</th>
                    <th>Status</th>
                    <th>Email</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($learners as $l): ?>
                    <tr>
                        <td><?= htmlspecialchars($l['full_name']) ?></td>
                        <td><?= htmlspecialchars($l['hub_name']) ?></td>
                        <td><?= htmlspecialchars($l['course_name']) ?></td>
                        <td><?= htmlspecialchars($l['status']) ?></td>
                        <td><?= htmlspecialchars($l['email']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No learners found for selected filters.</p>
    <?php endif; ?>
</div>

<?php include("../../includes/footer.php"); ?>
