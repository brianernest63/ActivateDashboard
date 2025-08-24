<?php
// /pages/hubs/edit_hub.php
require_once("../../config/db.php");
require_once("../../includes/auth.php");
require_once("../../includes/header.php");
require_once("../../includes/sidebar.php");

// Only Admin can edit hubs
if ($_SESSION['role_id'] != 1) {
    header("Location: ../dashboard.php");
    exit();
}

// Check if hub ID is passed
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: manage_hubs.php");
    exit();
}

$hub_id = intval($_GET['id']);
$success = "";
$errors = [];

// Fetch hub details
$stmt = $pdo->prepare("SELECT * FROM hubs WHERE hub_id = ?");
$stmt->execute([$hub_id]);
$hub = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$hub) {
    $errors[] = "Hub not found.";
}

// Update hub
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $hub_name = trim($_POST['hub_name']);
    $region   = trim($_POST['region']);
    $district = trim($_POST['district']);
    $town     = trim($_POST['town']);

    if (empty($hub_name)) $errors[] = "Hub name is required.";
    if (empty($region)) $errors[]   = "Region is required.";
    if (empty($district)) $errors[] = "District is required.";
    if (empty($town)) $errors[]     = "Town is required.";

    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE hubs SET hub_name=?, region=?, district=?, town=? WHERE hub_id=?");
        if ($stmt->execute([$hub_name, $region, $district, $town, $hub_id])) {
            $success = "Hub updated successfully.";
            // Refresh hub data
            $stmt = $pdo->prepare("SELECT * FROM hubs WHERE hub_id = ?");
            $stmt->execute([$hub_id]);
            $hub = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            $errors[] = "Failed to update hub.";
        }
    }
}
?>

<div class="content">
    <h2>Edit Hub</h2>

    <?php if (!empty($errors)): ?>
        <div style="color:red;">
            <?php foreach ($errors as $e) echo "<p>$e</p>"; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <p style="color:green;"><?= $success ?></p>
    <?php endif; ?>

    <?php if ($hub): ?>
    <form method="POST">
        <label>Hub Name:</label><br>
        <input type="text" name="hub_name" value="<?= htmlspecialchars($hub['hub_name']) ?>"><br><br>

        <label>Region:</label><br>
        <input type="text" name="region" value="<?= htmlspecialchars($hub['region']) ?>"><br><br>

        <label>District:</label><br>
        <input type="text" name="district" value="<?= htmlspecialchars($hub['district']) ?>"><br><br>

        <label>Town:</label><br>
        <input type="text" name="town" value="<?= htmlspecialchars($hub['town']) ?>"><br><br>

        <button type="submit">Update Hub</button>
    </form>
    <?php endif; ?>

    <br>
    <a href="manage_hubs.php">← Back to Manage Hubs</a>
</div>

<?php require_once("../../includes/footer.php"); ?>
