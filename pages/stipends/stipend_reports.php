<?php
session_start();
require_once("../../config/db.php");
require_once("../../includes/auth.php");
require_once("../../includes/roles.php");

// Restrict access
if (!hasRole(['Admin', 'Finance'])) {
    header("Location: ../dashboard.php");
    exit;
}

// Filters
$filterStatus = $_GET['status'] ?? 'All';
$filterHub = $_GET['hub'] ?? 'All';
$filterCourse = $_GET['course'] ?? 'All';

// Fetch hubs
$hubs = $pdo->query("SELECT id, hub_name FROM hubs ORDER BY hub_name")->fetchAll(PDO::FETCH_ASSOC);

// Fetch courses
$courses = $pdo->query("SELECT id, course_name FROM courses ORDER BY course_name")->fetchAll(PDO::FETCH_ASSOC);

// Build SQL
$sql = "
    SELECT l.id, l.first_name, l.surname, l.gender, l.stipend_status,
           c.course_name, h.hub_name
    FROM learners l
    JOIN courses c ON l.course_id = c.id
    JOIN hubs h ON l.hub_id = h.id
    WHERE l.status = 'Completed'
";
$params = [];

if ($filterStatus !== 'All') {
    $sql .= " AND l.stipend_status = :status";
    $params[':status'] = $filterStatus;
}
if ($filterHub !== 'All') {
    $sql .= " AND l.hub_id = :hub_id";
    $params[':hub_id'] = $filterHub;
}
if ($filterCourse !== 'All') {
    $sql .= " AND l.course_id = :course_id";
    $params[':course_id'] = $filterCourse;
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$learners = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle CSV Export
if (isset($_GET['export']) && $_GET['export'] === "csv") {
    header("Content-Type: text/csv");
    header("Content-Disposition: attachment;filename=stipend_report.csv");

    $output = fopen("php://output", "w");
    fputcsv($output, ["Learner", "Gender", "Course", "Hub", "Stipend Status"]);

    foreach ($learners as $learner) {
        fputcsv($output, [
            $learner['first_name'] . " " . $learner['surname'],
            $learner['gender'],
            $learner['course_name'],
            $learner['hub_name'],
            $learner['stipend_status'] ?? "Pending"
        ]);
    }
    fclose($output);
    exit;
}

include("../../includes/header.php");
include("../../includes/sidebar.php");
?>

<div class="main-content">
    <h2>Stipend Reports</h2>

    <!-- Filters -->
    <form method="get" class="filter-form mb-3">
        <label>Status:</label>
        <select name="status" onchange="this.form.submit()">
            <option value="All" <?= $filterStatus == 'All' ? 'selected' : '' ?>>All</option>
            <option value="Pending" <?= $filterStatus == 'Pending' ? 'selected' : '' ?>>Pending</option>
            <option value="Paid" <?= $filterStatus == 'Paid' ? 'selected' : '' ?>>Paid</option>
            <option value="Declined" <?= $filterStatus == 'Declined' ? 'selected' : '' ?>>Declined</option>
        </select>

        <label>Hub:</label>
        <select name="hub" onchange="this.form.submit()">
            <option value="All">All</option>
            <?php foreach ($hubs as $hub): ?>
                <option value="<?= $hub['id'] ?>" <?= $filterHub == $hub['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($hub['hub_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Course:</label>
        <select name="course" onchange="this.form.submit()">
            <option value="All">All</option>
            <?php foreach ($courses as $course): ?>
                <option value="<?= $course['id'] ?>" <?= $filterCourse == $course['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($course['course_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit" name="export" value="csv" class="btn btn-primary">Export CSV</button>
    </form>

    <!-- Report Table -->
    <table class="table">
        <thead>
            <tr>
                <th>Learner</th>
                <th>Gender</th>
                <th>Course</th>
                <th>Hub</th>
                <th>Stipend Status</th>
            </tr>
        </thead>
        <tbody>
        <?php if (count($learners) > 0): ?>
            <?php foreach ($learners as $learner): ?>
                <tr>
                    <td><?= htmlspecialchars($learner['first_name'] . " " . $learner['surname']) ?></td>
                    <td><?= htmlspecialchars($learner['gender']) ?></td>
                    <td><?= htmlspecialchars($learner['course_name']) ?></td>
                    <td><?= htmlspecialchars($learner['hub_name']) ?></td>
                    <td><b><?= htmlspecialchars($learner['stipend_status'] ?? 'Pending') ?></b></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="5" class="text-center">No data available for this filter.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include("../../includes/footer.php"); ?>
