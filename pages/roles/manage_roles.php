<?php
session_start();
require_once("../config/db.php");
require_once("../includes/auth.php");

// Only Admin can access
if ($_SESSION['role_id'] != 1) {
    header("Location: dashboard.php");
    exit();
}

// Fetch all permissions
$permissions = $pdo->query("SELECT * FROM permissions ORDER BY permission_name")->fetchAll();

// Handle Add Role
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_role'])) {
    $role_name = $_POST['role_name'];
    $stmt = $pdo->prepare("INSERT INTO roles (role_name) VALUES (?)");
    $stmt->execute([$role_name]);
    $success = "Role added successfully!";
}

// Handle Delete Role
if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM roles WHERE role_id = ?");
    $stmt->execute([$delete_id]);
    header("Location: manage_roles.php");
    exit();
}

// Handle Assign Permissions
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['assign_permissions'])) {
    $role_id = $_POST['role_id'];
    $selected_permissions = $_POST['permissions'] ?? [];

    // Clear old permissions
    $stmt = $pdo->prepare("DELETE FROM role_permissions WHERE role_id = ?");
    $stmt->execute([$role_id]);

    // Insert new permissions
    foreach ($selected_permissions as $perm_id) {
        $stmt = $pdo->prepare("INSERT INTO role_permissions (role_id, permission_id) VALUES (?, ?_
