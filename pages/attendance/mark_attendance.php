<?php
session_start();
require_once("../../config/db.php");
require_once("../../includes/auth.php");
require_once("../../includes/roles.php");

// Only Admin, Training Manager, Hub Manager can mark attendance
if (!hasRole(['Admin', 'Training Manager', 'Hub Manager'])) {
    header("Location: ../dashboard.php");
    exit;
}

$message = "";

// Get learners for selection
$learners = $pdo->query("SELECT id, full_name FROM learners ORDER BY full_name ASC")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $learner_id = $_POST['learner_id'];
    $date = $_POST['date'];
    $status = $_POST['status'];

    $stmt = $pdo->prepare("INSERT INTO attendance (learner_id, date, status) VALUES (?, ?, ?)");
    if ($stmt->execute([$learner_id, $date, $status])) {
        $message = "Attendance marked successfully!";
    } else {
        $message = "Error saving attendance.";
    }
}

include("../../includes/header.php");
include("../../includes/sidebar.php");
?>

<div class="main-content">
    <h2>Mark Attendance</h2>

    <?php if ($message): ?>
        <div class="alert"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="post">
        <label for="learner">Select Learner:</label>
        <select name="learner_id" required>
            <option value="">-- Select Learner --</option>
            <?php foreach ($learners as $l): ?>
                <option value="<?= $l['id'] ?>"><?= htmlspecialchars($l['full_name']) ?></option>
            <?php endforeach; ?>
        </select>

        <label for="date">Date:</label>
        <input type="date" name="date" value="<?= date('Y-m-d') ?>" required>

        <label for="status">Status:</label>
        <select name="status" required>
            <option value="Present">Present</option>
            <option value="Absent">Absent</option>
            <option value="Late">Late</option>
        </select>

        <button type="submit" class="btn btn-primary">Save Attendance</button>
    </form>
</div>

<?php include("../../includes/footer.php"); ?>
