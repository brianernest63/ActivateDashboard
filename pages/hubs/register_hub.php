<?php
// /pages/hubs/register_hub.php
require_once("../../config/db.php");
require_once("../../includes/auth.php");
require_once("../../includes/header.php");
require_once("../../includes/sidebar.php");

// Only Admin can register hubs
if ($_SESSION['role_id'] != 1) {
    header("Location: ../dashboard.php");
    exit();
}

$errors = [];
$success = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hub_name = trim($_POST['hub_name']);
    $region   = trim($_POST['region']);
    $district = trim($_POST['district']);
    $town     = trim($_POST['town']);

    if (empty($hub_name) || empty($region) || empty($district) || empty($town)) {
        $errors[] = "All fields are required.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO hubs (hub_name, region, district, town) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$hub_name, $region, $district, $town])) {
            $success = "Hub registered successfully!";
        } else {
            $errors[] = "Failed to register hub.";
        }
    }
}
?>

<div class="content">
    <h2>Register Hub</h2>

    <?php if (!empty($errors)): ?>
        <div style="color:red;">
            <?php foreach ($errors as $e) echo "<p>$e</p>"; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <p style="color:green;"><?= $success ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Hub Name:</label><br>
        <input type="text" name="hub_name" required><br><br>

        <label>Region:</label><br>
        <input type="text" name="region" required><br><br>

        <label>District:</label><br>
        <input type="text" name="district" required><br><br>

        <label>Town:</label><br>
        <input type="text" name="town" required><br><br>

        <button type="submit">Register Hub</button>
    </form>
</div>

<?php require_once("../../includes/footer.php"); ?>
