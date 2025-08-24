<?php
session_start();
require_once "../../config/db.php";
require_once "../../includes/auth.php";
require_once "../../includes/roles.php";

// Check Hub Manager access
if (!isHubManager()) {
    header("Location: ../dashboard.php");
    exit;
}

// Handle learner actions
if (isset($_POST['action']) && isset($_POST['learner_id'])) {
    $learner_id = $_POST['learner_id'];
    $action = $_POST['action'];

    $statusMap = [
        "admit"     => "admitted",
        "complete"  => "completed",
        "dropout"   => "dropout",
        "wel"       => "wel"
    ];

    if (isset($statusMap[$action])) {
        $stmt = $pdo->prepare("UPDATE learners SET status = :status WHERE id = :id AND hub_id = :hub_id");
        $success = $stmt->execute([
            ":status" => $statusMap[$action],
            ":id" => $learner_id,
            ":hub_id" => $_SESSION['hub_id']
        ]);

        if ($success) {
            $_SESSION['success'] = "Learner updated successfully.";
        } else {
            $_SESSION['error'] = "Something went wrong.";
        }
    }
    header("Location: manage_learners.php");
    exit;
}

// Apply filters
$statusFilter = "";
$params = [":hub_id" => $_SESSION['hub_id']];

if (!empty($_GET['status'])) {
    $statusFilter = " AND l.status = :status ";
    $params[":status"] = $_GET['status'];
}

$query = "SELECT l.* 
          FROM learners l
          WHERE l.hub_id = :hub_id $statusFilter
          ORDER BY l.created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$learners = $stmt->fetchAll();

include "../../includes/header.php";
include "../../includes/sidebar.php";
?>

<div class="container mt-4">
    <h2 class="mb-3">Manage Learners</h2>

    <!-- Alerts -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <!-- Filter Dropdown -->
    <form method="GET" action="manage_learners.php" class="mb-3">
        <label for="status"><strong>Filter by Status:</strong></label>
        <select name="status" id="status" onchange="this.form.submit()" class="form-control w-auto d-inline-block">
            <option value="">All Learners</option>
            <option value="new" <?= (isset($_GET['status']) && $_GET['status'] === 'new') ? 'selected' : '' ?>>New</option>
            <option value="admitted" <?= (isset($_GET['status']) && $_GET['status'] === 'admitted') ? 'selected' : '' ?>>Admitted</option>
            <option value="completed" <?= (isset($_GET['status']) && $_GET['status'] === 'completed') ? 'selected' : '' ?>>Completed</option>
            <option value="dropout" <?= (isset($_GET['status']) && $_GET['status'] === 'dropout') ? 'selected' : '' ?>>Dropouts</option>
            <option value="wel" <?= (isset($_GET['status']) && $_GET['status'] === 'wel') ? 'selected' : '' ?>>Wel</option>
        </select>
    </form>

    <!-- Learners Table -->
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Profile</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($learners): ?>
            <?php foreach ($learners as $learner): ?>
                <tr>
                    <td><img src="../../assets/images/learners/<?= htmlspecialchars($learner['profile_picture']); ?>" width="50" class="rounded-circle"></td>
                    <td><?= htmlspecialchars($learner['first_name'] . " " . $learner['surname']); ?></td>
                    <td><?= htmlspecialchars($learner['email']); ?></td>
                    <td><?= htmlspecialchars($learner['course_id']); ?></td>
                    <td><span class="badge bg-info"><?= ucfirst($learner['status']); ?></span></td>
                    <td>
                        <form method="POST" style="display:inline-block;">
                            <input type="hidden" name="learner_id" value="<?= $learner['id']; ?>">
                            <?php if ($learner['status'] == 'new'): ?>
                                <button type="submit" name="action" value="admit" class="btn btn-success btn-sm">Admit</button>
                            <?php elseif ($learner['status'] == 'admitted'): ?>
                                <button type="submit" name="action" value="complete" class="btn btn-primary btn-sm">Complete</button>
                                <button type="submit" name="action" value="dropout" class="btn btn-danger btn-sm">Dropout</button>
                            <?php elseif ($learner['status'] == 'completed'): ?>
                                <button type="submit" name="action" value="wel" class="btn btn-warning btn-sm">Move to Wel</button>
                            <?php else: ?>
                                <em>No actions</em>
                            <?php endif; ?>
                        </form>
                        <a href="view_learner.php?id=<?= $learner['id']; ?>" class="btn btn-info btn-sm">View</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="6" class="text-center">No learners found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include "../../includes/footer.php"; ?>
