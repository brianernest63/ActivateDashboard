<?php
session_start();
require_once("../config/db.php");
require_once("../includes/auth.php");

// Only Admin can access
if ($_SESSION['role_id'] != 1) {  // assuming role_id = 1 is Admin
    header("Location: dashboard.php");
    exit();
}

// Fetch all roles
$roles = $pdo->query("SELECT role_id, role_name FROM roles ORDER BY role_name")->fetchAll();

// Fetch all hubs
$hubs = $pdo->query("SELECT hub_id, hub_name FROM hubs ORDER BY hub_name")->fetchAll();

// Handle Add User
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_user'])) {
    $full_name  = $_POST['full_name'];
    $age        = $_POST['age'];
    $gender     = $_POST['gender'];
    $email      = $_POST['email'];
    $password   = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $ghana_card = $_POST['ghana_card_number'];
    $role_id    = $_POST['role_id'];
    $hub_id     = !empty($_POST['hub_id']) ? $_POST['hub_id'] : NULL;

    $stmt = $pdo->prepare("INSERT INTO users (full_name, age, gender, email, password_hash, ghana_card_number, role_id, hub_id) 
                           VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$full_name, $age, $gender, $email, $password, $ghana_card, $role_id, $hub_id]);

    $success = "User added successfully!";
}

// Handle Delete User
if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM users WHERE user_id = ?");
    $stmt->execute([$delete_id]);
    header("Location: manage_users.php");
    exit();
}

// Fetch all users
$users = $pdo->query("SELECT u.user_id, u.full_name, u.email, u.age, u.gender, u.ghana_card_number, r.role_name, h.hub_name 
                      FROM users u
                      JOIN roles r ON u.role_id = r.role_id
                      LEFT JOIN hubs h ON u.hub_id = h.hub_id
                      ORDER BY u.user_id DESC")->fetchAll();

include("../includes/header.php");
include("../includes/sidebar.php");
?>

<div class="main-content">
    <h1>Manage Users</h1>

    <?php if (!empty($success)): ?>
        <p style="color:green;"><?= $success ?></p>
    <?php endif; ?>

    <h2>Add New User</h2>
    <form method="post">
        <input type="text" name="full_name" placeholder="Full Name" required>
        <input type="number" name="age" placeholder="Age" required>
        <select name="gender" required>
            <option value="">Select Gender</option>
            <option>Male</option>
            <option>Female</option>
            <option>Other</option>
        </select>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="ghana_card_number" placeholder="Ghana Card Number" required>
        <input type="password" name="password" placeholder="Password" required>
        
        <select name="role_id" required>
            <option value="">Select Role</option>
            <?php foreach ($roles as $r): ?>
                <option value="<?= $r['role_id'] ?>"><?= $r['role_name'] ?></option>
            <?php endforeach; ?>
        </select>

        <select name="hub_id">
            <option value="">Assign Hub (Optional)</option>
            <?php foreach ($hubs as $h): ?>
                <option value="<?= $h['hub_id'] ?>"><?= $h['hub_name'] ?></option>
            <?php endforeach; ?>
        </select>

        <button type="submit" name="add_user">Add User</button>
    </form>

    <h2>All Users</h2>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Age</th>
            <th>Gender</th>
            <th>Ghana Card</th>
            <th>Role</th>
            <th>Hub</th>
            <th>Action</th>
        </tr>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><?= $u['user_id'] ?></td>
                <td><?= htmlspecialchars($u['full_name']) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><?= $u['age'] ?></td>
                <td><?= $u['gender'] ?></td>
                <td><?= htmlspecialchars($u['ghana_card_number']) ?></td>
                <td><?= $u['role_name'] ?></td>
                <td><?= $u['hub_name'] ?? 'N/A' ?></td>
                <td>
                    <a href="edit_user.php?id=<?= $u['user_id'] ?>">Edit</a> | 
                    <a href="manage_users.php?delete=<?= $u['user_id'] ?>" onclick="return confirm('Delete this user?')">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>

<?php include("../includes/footer.php"); ?>
