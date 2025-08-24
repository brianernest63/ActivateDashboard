<?php
session_start();
require_once("../config/db.php");
require_once("../includes/auth.php");

if ($_SESSION['role_id'] != 1) {
    header("Location: dashboard.php");
    exit();
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: manage_users.php");
    exit();
}

// Fetch roles + hubs
$roles = $pdo->query("SELECT * FROM roles")->fetchAll();
$hubs  = $pdo->query("SELECT * FROM hubs")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name  = $_POST['full_name'];
    $age        = $_POST['age'];
    $gender     = $_POST['gender'];
    $email      = $_POST['email'];
    $ghana_card = $_POST['ghana_card_number'];
    $role_id    = $_POST['role_id'];
    $hub_id     = !empty($_POST['hub_id']) ? $_POST['hub_id'] : NULL;

    $stmt = $pdo->prepare("UPDATE users SET full_name=?, age=?, gender=?, email=?, ghana_card_number=?, role_id=?, hub_id=? WHERE user_id=?");
    $stmt->execute([$full_name, $age, $gender, $email, $ghana_card, $role_id, $hub_id, $id]);

    header("Location: manage_users.php");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();

include("../includes/header.php");
include("../includes/sidebar.php");
?>

<div class="main-content">
    <h1>Edit User</h1>
    <form method="post">
        <input type="text" name="full_name" value="<?= htmlspecialchars($user['full_name']) ?>" required>
        <input type="number" name="age" value="<?= $user['age'] ?>" required>
        <select name="gender">
            <option <?= $user['gender']=='Male'?'selected':'' ?>>Male</option>
            <option <?= $user['gender']=='Female'?'selected':'' ?>>Female</option>
            <option <?= $user['gender']=='Other'?'selected':'' ?>>Other</option>
        </select>
        <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
        <input type="text" name="ghana_card_number" value="<?= htmlspecialchars($user['ghana_card_number']) ?>" required>
        
        <select name="role_id">
            <?php foreach ($roles as $r): ?>
                <option value="<?= $r['role_id'] ?>" <?= $r['role_id']==$user['role_id']?'selected':'' ?>><?= $r['role_name'] ?></option>
            <?php endforeach; ?>
        </select>

        <select name="hub_id">
            <option value="">No Hub</option>
            <?php foreach ($hubs as $h): ?>
                <option value="<?= $h['hub_id'] ?>" <?= $h['hub_id']==$user['hub_id']?'selected':'' ?>><?= $h['hub_name'] ?></option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Update User</button>
    </form>
</div>

<?php include("../includes/footer.php"); ?>
