<?php
session_start();
require_once "../../config/db.php";
require_once "../../includes/auth.php";
require_once "../../includes/roles.php";

// ✅ Only Admin should access
requireRole(['Admin']);

$message = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $system_name   = trim($_POST['system_name']);
    $contact_email = trim($_POST['contact_email']);
    $contact_phone = trim($_POST['contact_phone']);
    $stipend_rate  = trim($_POST['stipend_rate']);

    // Optional logo upload
    $logo_path = null;
    if (!empty($_FILES['logo']['name'])) {
        $targetDir = "../../assets/images/";
        $logo_path = $targetDir . basename($_FILES["logo"]["name"]);
        move_uploaded_file($_FILES["logo"]["tmp_name"], $logo_path);
    }

    // Check if settings exist
    $stmt = $pdo->query("SELECT COUNT(*) FROM system_settings");
    $exists = $stmt->fetchColumn();

    if ($exists > 0) {
        // Update
        $sql = "UPDATE system_settings SET system_name=?, contact_email=?, contact_phone=?, stipend_rate=?, logo=? WHERE id=1";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$system_name, $contact_email, $contact_phone, $stipend_rate, $logo_path]);
        $message = "System settings updated successfully.";
    } else {
        // Insert
        $sql = "INSERT INTO system_settings (id, system_name, contact_email, contact_phone, stipend_rate, logo) VALUES (1,?,?,?,?,?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$system_name, $contact_email, $contact_phone, $stipend_rate, $logo_path]);
        $message = "System settings saved successfully.";
    }
}

// Fetch current settings
$stmt = $pdo->query("SELECT * FROM system_settings WHERE id=1");
$settings = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<?php include "../../includes/header.php"; ?>
<?php include "../../includes/sidebar.php"; ?>

<div class="main-content">
    <h2>System Settings</h2>

    <?php if (!empty($message)) : ?>
        <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <label>System Name</label>
        <input type="text" name="system_name" value="<?= htmlspecialchars($settings['system_name'] ?? '') ?>" required><br>

        <label>Contact Email</label>
        <input type="email" name="contact_email" value="<?= htmlspecialchars($settings['contact_email'] ?? '') ?>"><br>

        <label>Contact Phone</label>
        <input type="text" name="contact_phone" value="<?= htmlspecialchars($settings['contact_phone'] ?? '') ?>"><br>

        <label>Stipend Rate (GHS)</label>
        <input type="number" name="stipend_rate" step="0.01" value="<?= htmlspecialchars($settings['stipend_rate'] ?? '') ?>"><br>

        <label>System Logo</label>
        <input type="file" name="logo"><br>
        <?php if (!empty($settings['logo'])): ?>
            <img src="<?= $settings['logo'] ?>" alt="System Logo" style="max-width:150px;"><br>
        <?php endif; ?>

        <button type="submit">Save Settings</button>
    </form>
</div>

<?php include "../../includes/footer.php"; ?>
