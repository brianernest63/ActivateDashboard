<?php
session_start();
require_once("../../config/db.php");
require_once("../../includes/auth.php");
require_once("../../includes/roles.php");

// Only Admin and Training Manager can add courses
if (!hasRole(['Admin', 'Training Manager'])) {
    header("Location: ../dashboard.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $course_name = $_POST['course_name'];
    $description = $_POST['description'];
    $duration = $_POST['duration'];

    $stmt = $pdo->prepare("INSERT INTO courses (course_name, description, duration) VALUES (?, ?, ?)");
    if ($stmt->execute([$course_name, $description, $duration])) {
        $message = "Course registered successfully!";
    } else {
        $message = "Error registering course.";
    }
}

include("../../includes/header.php");
include("../../includes/sidebar.php");
?>

<div class="main-content">
    <h2>Register New Course</h2>

    <?php if ($message): ?>
        <div class="alert"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="post">
        <label>Course Name:</label>
        <input type="text" name="course_name" required>

        <label>Description:</label>
        <textarea name="description" rows="4" required></textarea>

        <label>Duration:</label>
        <input type="text" name="duration" placeholder="e.g. 6 months" required>

        <button type="submit" class="btn btn-primary">Save Course</button>
    </form>
</div>

<?php include("../../includes/footer.php"); ?>
