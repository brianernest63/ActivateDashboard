<?php
session_start();
require_once("../../config/db.php");
require_once("../../includes/auth.php");
require_once("../../includes/roles.php");

// Restrict access: only Admin or Hub Manager can edit training managers
if (!hasRole(['Admin', 'Hub Manager'])) {
    header("Location: ../dashboard.php");
    exit;
}

$success = $error = "";

// Get training manager ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: manage_training_managers.php");
    exit;
}

$id = intval($_GET['id']);

// Fetch training manager details
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? AND role_id = ?");
$stmt->execute([$id, getRoleId('Training Manager', $pdo)]);
$manager = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$manager) {
    header("Location: manage_training_managers.php");
    exit;
}

// Fetch hubs for dropdown
$hubs = $pdo->query("SELECT id, hub_name FROM hubs ORDER BY hub_name ASC")->fetchAll(PDO::FETCH_ASSOC);

// Handle update form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name  = trim($_POST['full_name']);
    $age        = trim($_POST['age']);
    $gender     = trim($_POST['gender']);
    $email      = trim($_POST['email']);
    $ghana_card = trim($_POST['ghana_card']);
    $hub_id     = trim($_POST['hub_id']);
    $password   = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : null;

    try {
        // Check if email is taken by another user
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $check->execute([$email, $id]);

        if ($check->rowCount() > 0) {
            $error = "Another user with this email already exists!";
        } else {
            // Update query
            if ($password) {
                $stmt = $pdo->prepare("UPDATE users 
                    SET full_name=?, age=?, gender=?, email=?, password=?, ghana_card_number=?, hub_id=? 
                    WHERE id=? AND role_id=?");
                $stmt->execute([$full_name, $age, $gender, $email, $password, $ghana_card, $hub_id, $id, getRoleId('Training Manager', $pdo)]);
            } else {
                $stmt = $pdo->prepare("UPDATE users 
                    SET full_name=?, age=?, gender=?, email=?, ghana_card_number=?, hub_id=? 
                    WHERE id=? AND role_id=?");
                $stmt->execute([$full_name, $age, $gender, $email, $ghana_card, $hub_id, $id, getRoleId('Training Manager', $pdo)]);
            }

            $success = "Training Manager updated successfully!";
            // Refresh manager data
            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$id]);
            $manager = $stmt->fetch(PDO::FETCH_ASSOC);
        }
    } catch (Exception $e) {
        $error = "Error: " . $e->getMessage();
    }
}

include("../../includes/header.php");
include("../../includes/sidebar.php");
?>

<div class="main-content">
    <h2>Edit Training Manager</h2>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label>Full Name:</label>
            <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($manager['full_name']) ?>" required>
        </div>

        <div class="form-group">
            <label>Age:</label>
            <input type="number" name="age" class="form-control" value="<?= htmlspecialchars($manager['age']) ?>" required>
        </div>

        <div class="form-group">
            <label>Gender:</label>
            <select name="gender" class="form-control" required>
                <option value="Male" <?= $manager['gender'] === 'Male' ? 'selected' : '' ?>>Male</option>
                <option value="Female" <?= $manager['gender'] === 'Female' ? 'selected' : '' ?>>Female</option>
                <option value="Other" <?= $manager['gender'] === 'Other' ? 'selected' : '' ?>>Other</option>
            </select>
        </div>

        <div class="form-group">
            <label>Email Address:</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($manager['email']) ?>" required>
        </div>

        <div class="form-group">
            <label>New Password (leave blank to keep old):</label>
            <input type="password" name="password" class="form-control">
        </div>

        <div class="form-group">
            <label>Ghana Card Number:</label>
            <input type="text" name="ghana_card" class="form-control" value="<?= htmlspecialchars($manager['ghana_card_number']) ?>" required>
        </div>

        <div class="form-group">
            <label>Assign Hub:</label>
            <select name="hub_id" class="form-control" required>
                <option value="">-- Select Hub --</option>
                <?php foreach ($hubs as $hub): ?>
                    <option value="<?= $hub['id'] ?>" <?= ($manager['hub_id'] == $hub['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($hub['hub_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update Training Manager</button>
        <a href="manage_training_managers.php" class="btn btn-secondary">Back</a>
    </form>
</div>

<?php include("../../includes/footer.php"); ?>
