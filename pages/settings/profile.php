<?php
session_start();
require_once "../../config/db.php";
require_once "../../includes/auth.php";

// ✅ Any logged-in user can access
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$message = "";

// Handle profile update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name       = trim($_POST['full_name']);
    $email           = trim($_POST['email']);
    $ghana_card      = trim($_POST['ghana_card']);
    $password        = $_POST['password'];
    $hashed_password = null;

    if (!empty($password)) {
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
    }

    if ($hashed_password) {
        $sql = "UPDATE users SET full_name=?, email=?, ghana_card_number=?, password_hash=? WHERE id=?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$full_name, $email, $ghana_card, $hashed_password, $user_id]);
    } else {
        $sql = "UPDATE users SET full_name=?, email=?, ghana_card_number=? WHERE id=?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$full_name, $email, $ghana_card, $user_id]);
    }

    $message = "Profile updated successfully!";
}

// Fetch current user info
$stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<?php include "../../includes/header.php"; ?>
<?php include "../../includes/sidebar.php"; ?>

<div class="main-content">
    <h2>My Profile</h2>

    <?php if (!empty($message)) : ?>
        <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Full Name</label>
        <input type="text" name="full_name" value="<?= htmlspecialchars($user['full_name']) ?>" required><br>

        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required><br>

        <label>Ghana Card Number</label>
        <input type="text" name="ghana_card" value="<?= htmlspecialchars($user['ghana_card_number']) ?>" required><br>

        <label>New Password (leave blank to keep current)</label>
        <input type="password" name="password"><br>

        <button type="submit">Update Profile</button>
    </form>
</div>

<?php include "../../includes/footer.php"; ?>
