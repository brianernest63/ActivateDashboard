<?php
// test.php - System Test Page
require_once("config/db.php");
require_once("includes/roles.php");

$errors = [];
$success = [];

try {
    // Test database connection
    $pdo->query("SELECT 1");
    $success[] = "✅ Database connection successful";
} catch (Exception $e) {
    $errors[] = "❌ Database connection failed: " . $e->getMessage();
}

try {
    // Test roles table
    $roles = getAllRoles($pdo);
    $success[] = "✅ Roles table accessible - Found " . count($roles) . " roles";
} catch (Exception $e) {
    $errors[] = "❌ Roles table error: " . $e->getMessage();
}

try {
    // Test users table
    $stmt = $pdo->query("SELECT COUNT(*) FROM users");
    $user_count = $stmt->fetchColumn();
    $success[] = "✅ Users table accessible - Found " . $user_count . " users";
} catch (Exception $e) {
    $errors[] = "❌ Users table error: " . $e->getMessage();
}

try {
    // Test learners table
    $stmt = $pdo->query("SELECT COUNT(*) FROM learners");
    $learner_count = $stmt->fetchColumn();
    $success[] = "✅ Learners table accessible - Found " . $learner_count . " learners";
} catch (Exception $e) {
    $errors[] = "❌ Learners table error: " . $e->getMessage();
}

try {
    // Test hubs table
    $stmt = $pdo->query("SELECT COUNT(*) FROM hubs");
    $hub_count = $stmt->fetchColumn();
    $success[] = "✅ Hubs table accessible - Found " . $hub_count . " hubs";
} catch (Exception $e) {
    $errors[] = "❌ Hubs table error: " . $e->getMessage();
}

try {
    // Test courses table
    $stmt = $pdo->query("SELECT COUNT(*) FROM courses");
    $course_count = $stmt->fetchColumn();
    $success[] = "✅ Courses table accessible - Found " . $course_count . " courses";
} catch (Exception $e) {
    $errors[] = "❌ Courses table error: " . $e->getMessage();
}

// Check PHP version
if (version_compare(PHP_VERSION, '8.0.0') >= 0) {
    $success[] = "✅ PHP version " . PHP_VERSION . " is compatible";
} else {
    $errors[] = "❌ PHP version " . PHP_VERSION . " is too old. Need 8.0+";
}

// Check required extensions
$required_extensions = ['pdo', 'pdo_mysql', 'json', 'mbstring'];
foreach ($required_extensions as $ext) {
    if (extension_loaded($ext)) {
        $success[] = "✅ PHP extension '$ext' is loaded";
    } else {
        $errors[] = "❌ PHP extension '$ext' is missing";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SEGHANA System Test</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'seghana-orange': '#FF6B35'
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto py-8 px-4">
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-seghana-orange mb-2">SEGHANA System Test</h1>
            <p class="text-gray-600">System diagnostics and status check</p>
        </div>

        <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
            <h2 class="text-2xl font-semibold text-gray-900 mb-4">System Status</h2>
            
            <?php if (!empty($success)): ?>
                <div class="space-y-2 mb-4">
                    <?php foreach ($success as $msg): ?>
                        <div class="text-green-700"><?= htmlspecialchars($msg) ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="space-y-2 mb-4">
                    <?php foreach ($errors as $msg): ?>
                        <div class="text-red-700"><?= htmlspecialchars($msg) ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="mt-4 p-4 bg-gray-100 rounded-lg">
                <h3 class="font-semibold text-gray-900 mb-2">System Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div><strong>PHP Version:</strong> <?= PHP_VERSION ?></div>
                    <div><strong>Server Software:</strong> <?= $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown' ?></div>
                    <div><strong>Database:</strong> MySQL/MariaDB</div>
                    <div><strong>Document Root:</strong> <?= $_SERVER['DOCUMENT_ROOT'] ?? 'Unknown' ?></div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
            <h2 class="text-2xl font-semibold text-gray-900 mb-4">Quick Actions</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <a href="index.php" class="bg-seghana-orange text-white px-6 py-3 rounded-lg text-center hover:bg-orange-600 transition-colors">
                    🏠 Go to Landing Page
                </a>
                <a href="auth/login.php" class="bg-blue-600 text-white px-6 py-3 rounded-lg text-center hover:bg-blue-700 transition-colors">
                    🔐 Go to Login
                </a>
                <a href="auth/register.php" class="bg-green-600 text-white px-6 py-3 rounded-lg text-center hover:bg-green-700 transition-colors">
                    📝 Go to Registration
                </a>
            </div>
        </div>
        
        <div class="bg-green-50 border border-green-200 rounded-lg p-6 mb-6">
            <h2 class="text-xl font-semibold text-green-800 mb-4">🔐 Admin Login System</h2>
            <div class="text-green-700 space-y-2">
                <div><strong>Status:</strong> ✅ Hardcoded in PHP (No database dependency)</div>
                <div><strong>Email:</strong> unlimitedstar@seghana.net</div>
                <div><strong>Password:</strong> BrianDollar12....</div>
                <div><strong>Role:</strong> Admin (Full System Access)</div>
                <div><strong>Features:</strong> Can query all database data for comprehensive dashboard</div>
            </div>
            <div class="mt-4">
                <a href="auth/login.php" class="inline-block bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition-colors">
                    Login as Admin
                </a>
            </div>
        </div>

        <?php if (empty($errors)): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                <strong>🎉 System Ready!</strong> All tests passed. Your SEGHANA system is working correctly.
            </div>
        <?php else: ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                <strong>⚠️ System Issues Detected!</strong> Please fix the errors above before using the system.
            </div>
        <?php endif; ?>

        <div class="mt-6 text-center text-gray-500">
            <p>Delete this file (test.php) after confirming system functionality</p>
        </div>
    </div>
</body>
</html>
