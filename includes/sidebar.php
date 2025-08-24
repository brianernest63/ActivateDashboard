<?php
if (!isset($role_name)) $role_name = "";

// Common items
echo '<div class="sidebar">';
echo '<ul>';
echo '<li><a href="../pages/dashboard.php">Dashboard</a></li>';

switch ($role_name) {
    case "Admin":
        echo '<li><a href="../pages/manage_users.php">Manage Users</a></li>';
        echo '<li><a href="../pages/manage_roles.php">Roles & Permissions</a></li>';
        echo '<li><a href="../pages/manage_hubs.php">Manage Hubs</a></li>';
        echo '<li><a href="../pages/manage_courses.php">Manage Courses</a></li>';
        echo '<li><a href="../pages/reports.php">Reports & Analytics</a></li>';
        break;

    case "Hub Manager":
        echo '<li><a href="../pages/register_learner.php">Register Learner</a></li>';
        echo '<li><a href="../pages/manage_learners.php">Manage Learners</a></li>';
        echo '<li><a href="../pages/register_training_manager.php">Register Training Manager</a></li>';
        break;

    case "Training Manager":
        echo '<li><a href="../pages/attendance.php">Mark Attendance</a></li>';
        echo '<li><a href="../pages/resources.php">Access Resources</a></li>';
        break;

    case "Finance":
        echo '<li><a href="../pages/stipends.php">Manage Stipends</a></li>';
        break;

    case "Monitoring & Evaluation":
        echo '<li><a href="../pages/mne_reports.php">M&E Reports</a></li>';
        break;

    case "Procurement":
        echo '<li><a href="../pages/procurement_reports.php">Procurement Reports</a></li>';
        break;

    case "Private Sector":
        echo '<li><a href="../pages/private_reports.php">Private Sector Reports</a></li>';
        break;

    case "Learner":
        echo '<li><a href="../pages/learner_profile.php">My Profile</a></li>';
        echo '<li><a href="../pages/learner_portfolio.php">My Portfolio</a></li>';
        echo '<li><a href="../pages/learner_attendance.php">My Attendance</a></li>';
        break;
}

echo '<li><a href="../auth/logout.php">Logout</a></li>';
echo '</ul>';
echo '</div>';
