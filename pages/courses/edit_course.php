<?php
session_start();
require_once("../../config/db.php");
require_once("../../includes/auth.php");
require_once("../../includes/roles.php");

// Only Admin and Training Manager can edit
if (!hasRole(['Admin', 'Training Manager'])) {
    header("Location: ../dashboard.php");
    exit;
}

$course_id = $_GET['id'] ?? 0;
$message = "";

// Fetch course
$stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->execute([$course_id]);
$course = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$course) {
    die("Course not found");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $course_name = $_POST['course_name'];
    $description = $_POST['description'];
    $duration = $_POST['duration'];

    $update = $pdo->prepare("UPDATE courses SET course_name=?, description=?, duration=? WHERE id=?");
    if ($update->execute([$course_name, $description, $duration, $course_id])) {
        $message = "Course updated successfully!";
    } else {
        $message = "Error updating course.";
    }
}

include("../../includes/header.php");
include("../../includes/sidebar.php");
?>

<div class="main-content">
    <h2>Edit Course</h2>

    <?php if ($message): ?>
        <div class="alert"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="post">
        <label>Course Name:</label>
        <input type="text" name="course_name" value="<?= htmlspecialchars($course['course_name']) ?>" required>

        <label>Description:</label>
        <textarea name="description" rows="4" required><?= htmlspecialchars($course['description']) ?></textarea>

        <label>Duration:</label>
        <input type="text" name="duration" value="<?= htmlspecialchars($course['duration']) ?>" required>

        <button type="submit" class="btn btn-primary">Update Course</button>
    </form>
</div>

<?php include("../../includes/footer.php"); ?>
