<?php
session_start();
require_once("../../config/db.php");
require_once("../../includes/auth.php");
require_once("../../includes/roles.php");

// Only Learners can upload
if (!hasRole(['Learner'])) {
    header("Location: ../dashboard.php");
    exit;
}

$message = "";

// Handle upload
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $learner_id = $_SESSION['user']['id']; 

    // File upload
    $filePath = null;
    if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
        $targetDir = "../../uploads/portfolios/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        $fileName = time() . "_" . basename($_FILES['file']['name']);
        $filePath = $targetDir . $fileName;

        if (move_uploaded_file($_FILES['file']['tmp_name'], $filePath)) {
            $filePath = "uploads/portfolios/" . $fileName; // relative path
        } else {
            $message = "Error uploading file.";
        }
    }

    if (!$message) {
        $stmt = $pdo->prepare("
            INSERT INTO portfolios (learner_id, title, description, file_path, created_at)
            VALUES (?, ?, ?, ?, NOW())
        ");
        $stmt->execute([$learner_id, $title, $description, $filePath]);
        $message = "Portfolio uploaded successfully!";
    }
}

include("../../includes/header.php");
include("../../includes/sidebar.php");
?>

<div class="main-content">
    <h2>Upload Portfolio</h2>

    <?php if ($message): ?>
        <div class="alert"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <label>Title:</label>
        <input type="text" name="title" required>

        <label>Description:</label>
        <textarea name="description" rows="4"></textarea>

        <label>Upload File (PDF, DOC, Image):</label>
        <input type="file" name="file">

        <button type="submit" class="btn btn-primary">Upload</button>
    </form>
</div>

<?php include("../../includes/footer.php"); ?>
