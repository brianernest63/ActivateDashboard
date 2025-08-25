<?php
session_start();

// Initialize variables
$pdo = null;
$roles = [];

// Try to connect to database, but don't fail if it's not available
try {
    require_once("../config/db.php");
    require_once("../includes/roles.php");
    // Fetch all roles for dropdown
    $roles = getAllRoles($pdo);
} catch (Exception $e) {
    // Database connection failed, but we can still handle admin login
    $roles = [
        ['id' => 1, 'name' => 'Admin'],
        ['id' => 2, 'name' => 'Hub Manager'],
        ['id' => 3, 'name' => 'Training Manager'],
        ['id' => 4, 'name' => 'Finance'],
        ['id' => 5, 'name' => 'M&E'],
        ['id' => 6, 'name' => 'Procurement'],
        ['id' => 7, 'name' => 'Private Sector'],
        ['id' => 8, 'name' => 'Project Manager'],
        ['id' => 9, 'name' => 'Learner']
    ];
}

// If already logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: ../pages/dashboard.php");
    exit();
}

$error = "";
$login_type = $_GET['type'] ?? 'staff'; // 'staff' or 'learner'

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $role_id = $_POST['role_id'] ?? null;
    $login_type = $_POST['login_type'];

    try {
        if ($login_type === 'learner') {
            // Learner login
            $stmt = $pdo->prepare("SELECT * FROM learners WHERE email = ? AND is_active = 1");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password_hash'])) {
                // Store learner info in session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role_id'] = 9; // Learner role ID
                $_SESSION['full_name'] = $user['first_name'] . ' ' . $user['surname'];
                $_SESSION['user_type'] = 'learner';
                $_SESSION['email'] = $user['email'];

                header("Location: ../pages/dashboard.php");
                exit();
            } else {
                $error = "Invalid email or password for learner account.";
            }
        } else {
            // Staff login (users table) or Admin login
            if (!$role_id) {
                $error = "Please select your role.";
            } else {
                // Check for hardcoded admin login first
                if ($email === 'unlimitedstar@seghana.net' && $password === 'BrianDollar12....' && $role_id == 1) {
                    // Hardcoded admin login - successful
                    $_SESSION['user_id'] = 'admin_system';
                    $_SESSION['role_id'] = 1; // Admin role ID
                    $_SESSION['full_name'] = 'System Administrator';
                    $_SESSION['user_type'] = 'admin';
                    $_SESSION['email'] = $email;
                    
                    header("Location: ../pages/dashboard.php");
                    exit();
                } else if ($pdo) {
                    // Regular staff login (users table)
                    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND role_id = ? AND is_active = 1");
                    $stmt->execute([$email, $role_id]);
                    $user = $stmt->fetch(PDO::FETCH_ASSOC);

                    if ($user && password_verify($password, $user['password_hash'])) {
                        // Store user info in session
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['role_id'] = $user['role_id'];
                        $_SESSION['full_name'] = $user['full_name'];
                        $_SESSION['user_type'] = 'staff';
                        $_SESSION['email'] = $user['email'];

                        // Update last login
                        $stmt = $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
                        $stmt->execute([$user['id']]);

                        header("Location: ../pages/dashboard.php");
                        exit();
                    } else {
                        $error = "Invalid email, password, or role for staff account.";
                    }
                } else {
                    $error = "Database not available. Only admin login is supported at this time.";
                }
            }
        }
    } catch (Exception $e) {
        if ($pdo) {
            $error = "Login error: " . $e->getMessage();
        } else {
            $error = "Database connection failed. Only admin login is supported at this time.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SEGHANA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'seghana-orange': '#FF6B35',
                        'seghana-dark': '#1F2937'
                    }
                }
            }
        }
    </script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="../index.php" class="flex-shrink-0">
                        <h1 class="text-2xl font-bold text-seghana-orange">SEGHANA</h1>
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="register.php" class="text-gray-700 hover:text-seghana-orange transition-colors">
                        <i class="fas fa-user-plus mr-2"></i>Register
                    </a>
                    <a href="../index.php" class="text-gray-700 hover:text-seghana-orange transition-colors">
                        <i class="fas fa-home mr-2"></i>Home
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="py-12">
        <div class="max-w-md mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Welcome Back</h1>
                <p class="text-lg text-gray-600">Sign in to your SEGHANA account</p>
            </div>

            <!-- Login Type Tabs -->
            <div class="bg-white rounded-lg shadow-lg p-8">
                <div class="flex mb-6 bg-gray-100 rounded-lg p-1">
                    <button type="button" onclick="switchLoginType('staff')" 
                            class="flex-1 py-2 px-4 rounded-md transition-colors" 
                            id="staff-tab">
                        <i class="fas fa-user-tie mr-2"></i>Staff Login
                    </button>
                    <button type="button" onclick="switchLoginType('learner')" 
                            class="flex-1 py-2 px-4 rounded-md transition-colors" 
                            id="learner-tab">
                        <i class="fas fa-user-graduate mr-2"></i>Learner Login
                    </button>
                </div>

                <?php if ($error): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <form method="POST" class="space-y-6">
                    <input type="hidden" name="login_type" id="login_type" value="<?= $login_type ?>">
                    
                    <!-- Role Selection (Staff Only) -->
                    <div id="role-selection" class="<?= $login_type === 'learner' ? 'hidden' : '' ?>">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Select Your Role *</label>
                        <select name="role_id" required 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-seghana-orange">
                            <option value="">-- Choose Role --</option>
                            <?php foreach ($roles as $role): ?>
                                <?php if ($role['role_name'] !== 'Learner'): ?>
                                    <option value="<?= $role['role_id'] ?>" <?= ($_POST['role_id'] ?? '') == $role['role_id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($role['role_name']) ?>
                                    </option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email Address *</label>
                        <input type="email" name="email" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-seghana-orange"
                               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                               placeholder="Enter your email address">
                    </div>

                    <!-- Password -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Password *</label>
                        <input type="password" name="password" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-seghana-orange"
                               placeholder="Enter your password">
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full bg-seghana-orange text-white py-3 px-4 rounded-md font-semibold hover:bg-orange-600 transition-colors">
                        <i class="fas fa-sign-in-alt mr-2"></i>Sign In
                    </button>
                </form>

                <!-- Additional Links -->
                <div class="mt-6 text-center">
                    <p class="text-gray-600">
                        Don't have an account? 
                        <a href="register.php" class="text-seghana-orange hover:text-orange-600 font-semibold transition-colors">
                            Register here
                        </a>
                    </p>
                </div>

                <!-- Demo Accounts Info -->
                <div class="mt-6 p-4 bg-blue-50 rounded-lg">
                    <h4 class="text-sm font-semibold text-blue-800 mb-2">Demo Accounts</h4>
                    <div class="text-xs text-blue-700 space-y-1">
                        <p><strong>Admin:</strong> unlimitedstar@seghana.net / BrianDollar12.... (Role: Admin)</p>
                        <p><strong>Learner:</strong> Use registration form to create account</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function switchLoginType(type) {
            const loginTypeInput = document.getElementById('login_type');
            const roleSelection = document.getElementById('role-selection');
            const staffTab = document.getElementById('staff-tab');
            const learnerTab = document.getElementById('learner-tab');

            loginTypeInput.value = type;

            if (type === 'staff') {
                roleSelection.classList.remove('hidden');
                staffTab.classList.add('bg-white', 'text-seghana-orange', 'shadow-sm');
                staffTab.classList.remove('text-gray-600');
                learnerTab.classList.remove('bg-white', 'text-seghana-orange', 'shadow-sm');
                learnerTab.classList.add('text-gray-600');
            } else {
                roleSelection.classList.add('hidden');
                learnerTab.classList.add('bg-white', 'text-seghana-orange', 'shadow-sm');
                learnerTab.classList.remove('text-gray-600');
                staffTab.classList.remove('bg-white', 'text-seghana-orange', 'shadow-sm');
                staffTab.classList.add('text-gray-600');
            }
        }

        // Initialize tab states
        document.addEventListener('DOMContentLoaded', function() {
            switchLoginType('<?= $login_type ?>');
        });
    </script>
</body>
</html>
