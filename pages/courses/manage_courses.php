<?php
session_start();
require_once("../../config/db.php");
require_once("../../includes/auth.php");
require_once("../../includes/roles.php");

// Only Admin and Training Manager can manage courses
if (!hasRole(['Admin', 'Training Manager'])) {
    header("Location: ../dashboard.php");
    exit;
}

// Delete course if requested
if (isset($_GET['delete'])) {
    $course_id = intval($_GET['delete']);
    $pdo->prepare("DELETE FROM courses WHERE id = ?")->execute([$course_id]);
    header("Location: manage_courses.php?msg=deleted");
    exit;
}

// Fetch all courses
$stmt = $pdo->query("SELECT * FROM courses ORDER BY course_name ASC");
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

include("../../includes/header.php");
include("../../includes/sidebar.php");
?>

<div class="main-content">
    <h2>Manage Courses</h2>

    <?php if (isset($_GET['msg']) && $_GET['msg'] == "deleted"): ?>
        <div class="alert">Course deleted successfully.</div>
    <?php endif; ?>

    <a href="register_course.php" class="btn btn-success">+ Add New Course</a>

    <?php if ($courses): ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Course Name</th>
                    <th>Description</th>
                    <th>Duration</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($courses as $c): ?>
                    <tr>
                        <td><?= htmlspecialchars($c['course_name']) ?></td>
                        <td><?= htmlspecialchars($c['description']) ?></td>
                        <td><?= htmlspecialchars($c['duration']) ?></td>
                        <td>
                            <a href="edit_course.php?id=<?= $c['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="manage_courses.php?delete=<?= $c['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this course?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No courses found.</p>
    <?php endif; ?>
</div>

<?php include("../../includes/footer.php"); ?>
