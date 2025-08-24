<?php
session_start();
require_once("../../config/db.php");
require_once("../../includes/auth.php");
require_once("../../includes/roles.php");

// Only Admin, Training Manager, Hub Manager, M_E can view attendance reports
if (!hasRole(['Admin', 'Training Manager', 'Hub Manager', 'M_E'])) {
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
if (!empty($_GET['date'])) {
    $where .= " AND a.attendance_date = ?";
    $params[] = $_GET['date'];
}

// Fetch hubs and courses for filter dropdowns
$hubs = $pdo->query("SELECT id, hub_name FROM hubs ORDER BY hub_name")->fetchAll(PDO::FETCH_ASSOC);
$courses = $pdo->query("SELECT id, course_name FROM courses ORDER BY course_name")->fetchAll(PDO::FETCH_ASSOC);

// Fetch attendance records
$stmt = $pdo->prepare("
    SELECT a.attendance_date, a.status AS attendance_status,
           l.full_name, l.email,
           h.hub_name, c.course_name
    FROM attendance a
    JOIN learners l ON a.learner_id = l.id
    LEFT JOIN hubs h ON l.hub_id = h.id
    LEFT JOIN courses c ON l.course_id = c.id
    WHERE $where
    ORDER BY a.attendance_date DESC, l.full_name ASC
");
$stmt->execute($params);
$records = $stmt->fetchAll(PDO::FETCH_ASSOC);

include("../../includes/header.php");
include("../../includes/sidebar.php");
?>

<div class="main-content">
    <h2>Attendance Reports</h2>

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

        <label>Date:</label>
        <input type="date" name="date" value="<?= htmlspecialchars($_GET['date'] ?? '') ?>">

        <button type="submit" class="btn btn-secondary">Filter</button>
    </form>

    <?php if ($records): ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Learner</th>
                    <th>Email</th>
                    <th>Hub</th>
                    <th>Course</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($records as $r): ?>
                    <tr>
                        <td><?= htmlspecialchars($r['attendance_date']) ?></td>
                        <td><?= htmlspecialchars($r['full_name']) ?></td>
                        <td><?= htmlspecialchars($r['email']) ?></td>
                        <td><?= htmlspecialchars($r['hub_name']) ?></td>
                        <td><?= htmlspecialchars($r['course_name']) ?></td>
                        <td><?= htmlspecialchars($r['attendance_status']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No attendance records found for selected filters.</p>
    <?php endif; ?>
</div>

<?php include("../../includes/footer.php"); ?>
