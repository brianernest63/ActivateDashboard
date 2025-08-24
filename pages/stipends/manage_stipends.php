<?php
session_start();
require_once("../../config/db.php");
require_once("../../includes/auth.php");
require_once("../../includes/roles.php");

// Restrict access: Finance + Admin only
if (!hasRole(['Admin', 'Finance'])) {
    header("Location: ../dashboard.php");
    exit;
}

// Handle stipend actions
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['action'], $_POST['learner_id'])) {
    $learner_id = intval($_POST['learner_id']);
    $action = $_POST['action'];

    if ($action === "pay") {
        $stmt = $pdo->prepare("UPDATE learners SET stipend_status = 'Paid' WHERE id = ?");
        $stmt->execute([$learner_id]);
        $_SESSION['success'] = "Stipend paid successfully.";
    } elseif ($action === "decline") {
        $stmt = $pdo->prepare("UPDATE learners SET stipend_status = 'Declined' WHERE id = ?");
        $stmt->execute([$learner_id]);
        $_SESSION['error'] = "Stipend declined.";
    }

    header("Location: manage_stipends.php");
    exit;
}

// Apply filter
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'All';
$sql = "
    SELECT l.id, l.first_name, l.surname, l.gender, l.stipend_status, c.course_name, h.hub_name
    FROM learners l
    JOIN courses c ON l.course_id = c.id
    JOIN hubs h ON l.hub_id = h.id
    WHERE l.status = 'Completed'
";
if ($filter !== 'All') {
    $sql .= " AND l.stipend_status = :filter";
}
$stmt = $pdo->prepare($sql);
if ($filter !== 'All') {
    $stmt->execute([':filter' => $filter]);
} else {
    $stmt->execute();
}
$learners = $stmt->fetchAll(PDO::FETCH_ASSOC);

include("../../includes/header.php");
include("../../includes/sidebar.php");
?>

<div class="main-content">
    <h2>Manage Stipends</h2>

    <!-- Alerts -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php elseif (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <!-- Filter Dropdown -->
    <form method="get" class="filter-form mb-3">
        <label for="filter">Filter by Stipend Status:</label>
        <select name="filter" id="filter" onchange="this.form.submit()">
            <option value="All" <?= $filter == 'All' ? 'selected' : '' ?>>All</option>
            <option value="Pending" <?= $filter == 'Pending' ? 'selected' : '' ?>>Pending</option>
            <option value="Paid" <?= $filter == 'Paid' ? 'selected' : '' ?>>Paid</option>
            <option value="Declined" <?= $filter == 'Declined' ? 'selected' : '' ?>>Declined</option>
        </select>
    </form>

    <!-- Learner Stipend Table -->
    <table class="table">
        <thead>
            <tr>
                <th>Learner</th>
                <th>Gender</th>
                <th>Course</th>
                <th>Hub</th>
                <th>Stipend Status</th>
                <th>Action</th>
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
                    <td>
                        <?php if ($learner['stipend_status'] !== 'Paid'): ?>
                            <form method="post" style="display:inline-block;">
                                <input type="hidden" name="learner_id" value="<?= $learner['id'] ?>">
                                <button type="submit" name="action" value="pay" class="btn btn-success btn-sm">Pay</button>
                            </form>
                            <form method="post" style="display:inline-block;">
                                <input type="hidden" name="learner_id" value="<?= $learner['id'] ?>">
                                <button type="submit" name="action" value="decline" class="btn btn-danger btn-sm">Decline</button>
                            </form>
                        <?php else: ?>
                            ✅ Already Paid
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="6" class="text-center">No learners found for this filter.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include("../../includes/footer.php"); ?>
