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

if (!isset($_GET['id'])) {
    header("Location: manage_learners.php");
    exit;
}

$learner_id = $_GET['id'];

// Fetch learner details
$stmt = $pdo->prepare("SELECT l.*, h.hub_name, c.course_name 
                       FROM learners l
                       LEFT JOIN hubs h ON l.hub_id = h.id
                       LEFT JOIN courses c ON l.course_id = c.id
                       WHERE l.id = :id AND l.hub_id = :hub_id");
$stmt->execute([
    ":id" => $learner_id,
    ":hub_id" => $_SESSION['hub_id']
]);
$learner = $stmt->fetch();

if (!$learner) {
    $_SESSION['error'] = "Learner not found or not in your hub.";
    header("Location: manage_learners.php");
    exit;
}

// Fetch attendance summary
$attStmt = $pdo->prepare("SELECT COUNT(*) as total_days, 
                                  SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present_days
                           FROM attendance WHERE learner_id = :id");
$attStmt->execute([":id" => $learner_id]);
$attendance = $attStmt->fetch();

// Fetch portfolio if exists
$portStmt = $pdo->prepare("SELECT * FROM portfolios WHERE learner_id = :id LIMIT 1");
$portStmt->execute([":id" => $learner_id]);
$portfolio = $portStmt->fetch();

include "../../includes/header.php";
include "../../includes/sidebar.php";
?>

<div class="container mt-4">
    <h2 class="mb-3">Learner Profile</h2>

    <div class="card mb-4">
        <div class="card-body d-flex align-items-center">
            <img src="../../assets/images/learners/<?= htmlspecialchars($learner['profile_picture']); ?>" 
                 width="120" class="rounded-circle me-4">
            <div>
                <h4><?= htmlspecialchars($learner['first_name'] . " " . $learner['surname']); ?></h4>
                <p><strong>Email:</strong> <?= htmlspecialchars($learner['email']); ?></p>
                <p><strong>Phone:</strong> <?= htmlspecialchars($learner['phone']); ?></p>
                <p><strong>Status:</strong> <span class="badge bg-info"><?= ucfirst($learner['status']); ?></span></p>
            </div>
        </div>
    </div>

    <!-- Registration Details -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">Registration Details</div>
        <div class="card-body">
            <p><strong>Ghana Card Number:</strong> <?= htmlspecialchars($learner['ghana_card_number']); ?></p>
            <p><strong>Gender:</strong> <?= htmlspecialchars($learner['gender']); ?></p>
            <p><strong>Date of Birth:</strong> <?= htmlspecialchars($learner['dob']); ?></p>
            <p><strong>Address:</strong> <?= htmlspecialchars($learner['address']); ?></p>
            <p><strong>Hub:</strong> <?= htmlspecialchars($learner['hub_name']); ?></p>
            <p><strong>Course:</strong> <?= htmlspecialchars($learner['course_name']); ?></p>
        </div>
    </div>

    <!-- Ghana Card Image -->
    <?php if (!empty($learner['ghana_card_image'])): ?>
    <div class="card mb-4">
        <div class="card-header bg-secondary text-white">Ghana Card</div>
        <div class="card-body">
            <img src="../../assets/images/ghana_cards/<?= htmlspecialchars($learner['ghana_card_image']); ?>" 
                 alt="Ghana Card" class="img-fluid">
        </div>
    </div>
    <?php endif; ?>

    <!-- Attendance Summary -->
    <div class="card mb-4">
        <div class="card-header bg-success text-white">Attendance Summary</div>
        <div class="card-body">
            <p><strong>Total Days:</strong> <?= $attendance['total_days'] ?? 0; ?></p>
            <p><strong>Present Days:</strong> <?= $attendance['present_days'] ?? 0; ?></p>
            <p><strong>Attendance Rate:</strong> 
                <?= ($attendance['total_days'] > 0) ? round(($attendance['present_days'] / $attendance['total_days']) * 100, 2) : 0; ?>%
            </p>
        </div>
    </div>

    <!-- Portfolio -->
    <?php if ($portfolio): ?>
    <div class="card mb-4">
        <div class="card-header bg-warning text-dark">Portfolio</div>
        <div class="card-body">
            <p><strong>Title:</strong> <?= htmlspecialchars($portfolio['title']); ?></p>
            <p><strong>Description:</strong> <?= htmlspecialchars($portfolio['description']); ?></p>
            <?php if (!empty($portfolio['file_path'])): ?>
                <a href="../../assets/portfolios/<?= htmlspecialchars($portfolio['file_path']); ?>" target="_blank" class="btn btn-outline-dark">
                    View Portfolio File
                </a>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <a href="manage_learners.php" class="btn btn-secondary">← Back to Learners</a>
</div>

<?php include "../../includes/footer.php"; ?>
