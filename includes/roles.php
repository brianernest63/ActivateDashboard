<?php
// includes/roles.php
require_once __DIR__ . "/../config/db.php";

/**
 * Get all roles (id + role_name)
 */
function getAllRoles($pdo) {
    $stmt = $pdo->query("SELECT id AS role_id, role_name FROM roles ORDER BY role_name ASC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Get role name by ID
 */
function getRoleName($pdo, $role_id) {
    $stmt = $pdo->prepare("SELECT role_name FROM roles WHERE id = ?");
    $stmt->execute([$role_id]);
    return $stmt->fetchColumn();
}

/**
 * Check if user has a specific role
 */
function hasRole($pdo, $user_id, $role_name) {
    $stmt = $pdo->prepare("
        SELECT COUNT(*) FROM users u 
        JOIN roles r ON u.role_id = r.id 
        WHERE u.id = ? AND r.role_name = ?
    ");
    $stmt->execute([$user_id, $role_name]);
    return $stmt->fetchColumn() > 0;
}

/**
 * Check if user is a Hub Manager
 */
function isHubManager($pdo, $user_id) {
    return hasRole($pdo, $user_id, 'Hub Manager');
}

/**
 * Check if user has specific permission
 */
function hasPermission($pdo, $user_id, $permission_name) {
    $stmt = $pdo->prepare("
        SELECT COUNT(*) FROM users u 
        JOIN role_permissions rp ON u.role_id = rp.role_id 
        JOIN permissions p ON rp.permission_id = p.id 
        WHERE u.id = ? AND p.permission_name = ?
    ");
    $stmt->execute([$user_id, $permission_name]);
    return $stmt->fetchColumn() > 0;
}
