<?php
session_start();
require_once("../../config/db.php");
require_once("../../includes/auth.php");
require_once("../../includes/roles.php");

// Restrict access: only Admin or Hub Manager can register training managers
if (!hasRole(['Admin', 'Hub Manager'])) {
    header("Location: ../dashboard.php");
    exit;
}

$success = $error = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name   = trim($_POST['full_name']);
    $age         = trim($_POST['age']);
    $gender      = trim($_POST['gender']);
    $email       = trim($_POST['email']);
    $password    = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $ghana_card  = trim($_POST['ghana_card']);
    $hub_id      = trim($_POST['hub_id']);

    try {
        // Check if email already exists
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);

        if ($check->rowCount() > 0) {
            $error = "A user with this email already exists!";
        } else {
            // Insert into users table
            $stmt = $pdo->prepare("INSERT INTO users (full_name, age, gender, email, password, ghana_card_number, role_id, hub_id) 
                                   VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

            // role_id for Training Manager (must match your roles table ID)
            $role_id = getRoleId('Training Manager', $pdo);

            $stmt->execute([$full_name, $age, $gender, $email, $password, $ghana_card, $role_id, $hub_id]);

            $success = "Training Manager registered successfully!";
        }
    } catch (Exception $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Fetch hubs for dropdown
$hubs = $pdo->query("SELECT id, hub_name FROM hubs ORDER BY hub_name ASC")->fetchAll(PDO::FETCH_ASSOC);

include("../../includes/header.php");
include("../../includes/sidebar.php");
?>

<div class="main-content">
    <h2>Register Training Manager</h2>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label>Full Name:</label>
            <input type="text" name="full_name" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Age:</label>
            <input type="number" name="age" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Gender:</label>
            <select name="gender" class="form-control" required>
                <option value="">-- Select Gender --</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
            </select>
        </div>

        <div class="form-group">
            <label>Email Address:</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Password:</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Ghana Card Number:</label>
            <input type="text" name="ghana_card" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Assign Hub:</label>
            <select name="hub_id" class="form-control" required>
                <option value="">-- Select Hub --</option>
                <?php foreach ($hubs as $hub): ?>
                    <option value="<?= $hub['id'] ?>"><?= htmlspecialchars($hub['hub_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Register Training Manager</button>
    </form>
</div>

<?php include("../../includes/footer.php"); ?>
