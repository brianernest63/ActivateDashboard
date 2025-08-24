<?php
// /auth/register.php
require_once("../config/db.php");
session_start();

$errors = [];
$success = false;

// Fetch hubs and courses for dropdowns
$hubs = $pdo->query("SELECT id, hub_name, region, town FROM hubs WHERE is_active = 1 ORDER BY hub_name")->fetchAll();
$courses = $pdo->query("SELECT id, course_name, duration FROM courses WHERE is_active = 1 ORDER BY course_name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Validate required fields
        $required_fields = ['first_name', 'surname', 'age', 'gender', 'email', 'phone_number', 'ghana_card_number', 'password', 'confirm_password'];
        foreach ($required_fields as $field) {
            if (empty($_POST[$field])) {
                $errors[] = ucfirst(str_replace('_', ' ', $field)) . " is required.";
            }
        }

        // Validate password confirmation
        if ($_POST['password'] !== $_POST['confirm_password']) {
            $errors[] = "Passwords do not match.";
        }

        // Validate email format
        if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Invalid email format.";
        }

        // Check if email already exists
        $stmt = $pdo->prepare("SELECT 1 FROM learners WHERE email = ?");
        $stmt->execute([$_POST['email']]);
        if ($stmt->fetch()) {
            $errors[] = "Email already registered.";
        }

        // Check if Ghana Card number already exists
        if (!empty($_POST['ghana_card_number'])) {
            $stmt = $pdo->prepare("SELECT 1 FROM learners WHERE ghana_card_number = ?");
            $stmt->execute([$_POST['ghana_card_number']]);
            if ($stmt->fetch()) {
                $errors[] = "Ghana Card number already registered.";
            }
        }

        if (empty($errors)) {
            // Collect fields
            $first_name = trim($_POST['first_name']);
            $middle_name = trim($_POST['middle_name'] ?? '');
            $surname = trim($_POST['surname']);
            $age = intval($_POST['age']);
            $gender = $_POST['gender'];
            $email = trim($_POST['email']);
            $phone_number = trim($_POST['phone_number']);
            $ghana_card_number = trim($_POST['ghana_card_number']);
            $digital_address = trim($_POST['digital_address'] ?? '');
            $region = trim($_POST['region'] ?? '');
            $district = trim($_POST['district'] ?? '');
            $town = trim($_POST['town'] ?? '');
            $next_of_kin = trim($_POST['next_of_kin'] ?? '');
            $education_background = trim($_POST['education_background'] ?? '');
            $guarantor1_name = trim($_POST['guarantor1_name'] ?? '');
            $guarantor1_number = trim($_POST['guarantor1_number'] ?? '');
            $guarantor2_name = trim($_POST['guarantor2_name'] ?? '');
            $guarantor2_number = trim($_POST['guarantor2_number'] ?? '');
            $payment_details = trim($_POST['payment_details'] ?? '');
            $hub_id = !empty($_POST['hub_id']) ? intval($_POST['hub_id']) : null;
            $course_id = !empty($_POST['course_id']) ? intval($_POST['course_id']) : null;
            $password_hash = password_hash($_POST['password'], PASSWORD_DEFAULT);

            // Handle file uploads
            $ghana_card_front = null;
            $ghana_card_back = null;
            $passport_picture = null;

            if (isset($_FILES['ghana_card_front']) && $_FILES['ghana_card_front']['error'] === UPLOAD_ERR_OK) {
                $ghana_card_front = file_get_contents($_FILES['ghana_card_front']['tmp_name']);
            }
            if (isset($_FILES['ghana_card_back']) && $_FILES['ghana_card_back']['error'] === UPLOAD_ERR_OK) {
                $ghana_card_back = file_get_contents($_FILES['ghana_card_back']['tmp_name']);
            }
            if (isset($_FILES['passport_picture']) && $_FILES['passport_picture']['error'] === UPLOAD_ERR_OK) {
                $passport_picture = file_get_contents($_FILES['passport_picture']['tmp_name']);
            }

            // Insert learner
            $sql = "INSERT INTO learners (
                first_name, middle_name, surname, age, gender, email, phone_number,
                password_hash, ghana_card_number, ghana_card_front, ghana_card_back, passport_picture,
                hub_id, course_id, region, district, town, digital_address,
                payment_details, next_of_kin, education_background,
                guarantor1_name, guarantor1_number, guarantor2_name, guarantor2_number
            ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $first_name, $middle_name, $surname, $age, $gender, $email, $phone_number,
                $password_hash, $ghana_card_number, $ghana_card_front, $ghana_card_back, $passport_picture,
                $hub_id, $course_id, $region, $district, $town, $digital_address,
                $payment_details, $next_of_kin, $education_background,
                $guarantor1_name, $guarantor1_number, $guarantor2_name, $guarantor2_number
            ]);

            $learner_id = $pdo->lastInsertId();

            // Create initial learner status
            $stmt = $pdo->prepare("INSERT INTO learner_status (learner_id, status, notes) VALUES (?, 'New', 'Self-registered')");
            $stmt->execute([$learner_id]);

            $success = true;
            $success_message = "Registration successful! You can now login with your email and password.";
        }
    } catch (Exception $e) {
        $errors[] = "Registration failed: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - SEGHANA</title>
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
                    <a href="login.php" class="text-gray-700 hover:text-seghana-orange transition-colors">
                        <i class="fas fa-sign-in-alt mr-2"></i>Login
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
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Join SEGHANA</h1>
                <p class="text-lg text-gray-600">Register as a learner and start your journey to success</p>
            </div>

            <?php if ($success): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    <i class="fas fa-check-circle mr-2"></i>
                    <?= htmlspecialchars($success_message) ?>
                    <div class="mt-3">
                        <a href="login.php" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition-colors">
                            Proceed to Login
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    <ul class="list-disc list-inside">
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="bg-white rounded-lg shadow-lg p-8">
                <form method="POST" enctype="multipart/form-data" class="space-y-6">
                    <!-- Personal Information -->
                    <div class="border-b border-gray-200 pb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">
                            <i class="fas fa-user mr-2 text-seghana-orange"></i>Personal Information
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">First Name *</label>
                                <input type="text" name="first_name" required 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-seghana-orange"
                                       value="<?= htmlspecialchars($_POST['first_name'] ?? '') ?>">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Middle Name</label>
                                <input type="text" name="middle_name" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-seghana-orange"
                                       value="<?= htmlspecialchars($_POST['middle_name'] ?? '') ?>">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Surname *</label>
                                <input type="text" name="surname" required 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-seghana-orange"
                                       value="<?= htmlspecialchars($_POST['surname'] ?? '') ?>">
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Age *</label>
                                <input type="number" name="age" min="16" max="65" required 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-seghana-orange"
                                       value="<?= htmlspecialchars($_POST['age'] ?? '') ?>">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Gender *</label>
                                <select name="gender" required 
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-seghana-orange">
                                    <option value="">Select Gender</option>
                                    <option value="Male" <?= ($_POST['gender'] ?? '') === 'Male' ? 'selected' : '' ?>>Male</option>
                                    <option value="Female" <?= ($_POST['gender'] ?? '') === 'Female' ? 'selected' : '' ?>>Female</option>
                                    <option value="Other" <?= ($_POST['gender'] ?? '') === 'Other' ? 'selected' : '' ?>>Other</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number *</label>
                                <input type="tel" name="phone_number" required 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-seghana-orange"
                                       value="<?= htmlspecialchars($_POST['phone_number'] ?? '') ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div class="border-b border-gray-200 pb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">
                            <i class="fas fa-envelope mr-2 text-seghana-orange"></i>Contact Information
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Email Address *</label>
                                <input type="email" name="email" required 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-seghana-orange"
                                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Ghana Card Number *</label>
                                <input type="text" name="ghana_card_number" required 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-seghana-orange"
                                       value="<?= htmlspecialchars($_POST['ghana_card_number'] ?? '') ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Location Information -->
                    <div class="border-b border-gray-200 pb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">
                            <i class="fas fa-map-marker-alt mr-2 text-seghana-orange"></i>Location Information
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Region</label>
                                <input type="text" name="region" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-seghana-orange"
                                       value="<?= htmlspecialchars($_POST['region'] ?? '') ?>">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">District</label>
                                <input type="text" name="district" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-seghana-orange"
                                       value="<?= htmlspecialchars($_POST['district'] ?? '') ?>">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Town</label>
                                <input type="text" name="town" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-seghana-orange"
                                       value="<?= htmlspecialchars($_POST['town'] ?? '') ?>">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Digital Address</label>
                                <input type="text" name="digital_address" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-seghana-orange"
                                       value="<?= htmlspecialchars($_POST['digital_address'] ?? '') ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Training Information -->
                    <div class="border-b border-gray-200 pb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">
                            <i class="fas fa-graduation-cap mr-2 text-seghana-orange"></i>Training Information
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Preferred Hub</label>
                                <select name="hub_id" 
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-seghana-orange">
                                    <option value="">Select Hub</option>
                                    <?php foreach ($hubs as $hub): ?>
                                        <option value="<?= $hub['id'] ?>" <?= ($_POST['hub_id'] ?? '') == $hub['id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($hub['hub_name']) ?> - <?= htmlspecialchars($hub['town']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Preferred Course</label>
                                <select name="course_id" 
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-seghana-orange">
                                    <option value="">Select Course</option>
                                    <?php foreach ($courses as $course): ?>
                                        <option value="<?= $course['id'] ?>" <?= ($_POST['course_id'] ?? '') == $course['id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($course['course_name']) ?> (<?= htmlspecialchars($course['duration']) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Information -->
                    <div class="border-b border-gray-200 pb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">
                            <i class="fas fa-info-circle mr-2 text-seghana-orange"></i>Additional Information
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Next of Kin</label>
                                <input type="text" name="next_of_kin" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-seghana-orange"
                                       value="<?= htmlspecialchars($_POST['next_of_kin'] ?? '') ?>">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Education Background</label>
                                <textarea name="education_background" rows="3" 
                                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-seghana-orange"
                                          placeholder="Describe your educational background..."><?= htmlspecialchars($_POST['education_background'] ?? '') ?></textarea>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Guarantor 1 Name</label>
                                <input type="text" name="guarantor1_name" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-seghana-orange"
                                       value="<?= htmlspecialchars($_POST['guarantor1_name'] ?? '') ?>">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Guarantor 1 Phone</label>
                                <input type="tel" name="guarantor1_number" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-seghana-orange"
                                       value="<?= htmlspecialchars($_POST['guarantor1_number'] ?? '') ?>">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Guarantor 2 Name</label>
                                <input type="text" name="guarantor2_name" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-seghana-orange"
                                       value="<?= htmlspecialchars($_POST['guarantor2_name'] ?? '') ?>">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Guarantor 2 Phone</label>
                                <input type="tel" name="guarantor2_number" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-seghana-orange"
                                       value="<?= htmlspecialchars($_POST['guarantor2_number'] ?? '') ?>">
                            </div>
                        </div>
                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Payment Details</label>
                            <textarea name="payment_details" rows="2" 
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-seghana-orange"
                                      placeholder="Any payment information or preferences..."><?= htmlspecialchars($_POST['payment_details'] ?? '') ?></textarea>
                        </div>
                    </div>

                    <!-- Document Uploads -->
                    <div class="border-b border-gray-200 pb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">
                            <i class="fas fa-file-upload mr-2 text-seghana-orange"></i>Document Uploads
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Ghana Card Front</label>
                                <input type="file" name="ghana_card_front" accept="image/*" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-seghana-orange">
                                <p class="text-xs text-gray-500 mt-1">Upload front side of Ghana Card</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Ghana Card Back</label>
                                <input type="file" name="ghana_card_back" accept="image/*" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-seghana-orange">
                                <p class="text-xs text-gray-500 mt-1">Upload back side of Ghana Card</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Passport Picture</label>
                                <input type="file" name="passport_picture" accept="image/*" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-seghana-orange">
                                <p class="text-xs text-gray-500 mt-1">Upload recent passport photo</p>
                            </div>
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="border-b border-gray-200 pb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">
                            <i class="fas fa-lock mr-2 text-seghana-orange"></i>Account Security
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Password *</label>
                                <input type="password" name="password" required minlength="8"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-seghana-orange">
                                <p class="text-xs text-gray-500 mt-1">Minimum 8 characters</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password *</label>
                                <input type="password" name="confirm_password" required minlength="8"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-seghana-orange">
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-between items-center">
                        <a href="../index.php" class="text-seghana-orange hover:text-orange-600 transition-colors">
                            <i class="fas fa-arrow-left mr-2"></i>Back to Home
                        </a>
                        <button type="submit" class="bg-seghana-orange text-white px-8 py-3 rounded-lg font-semibold hover:bg-orange-600 transition-colors">
                            <i class="fas fa-user-plus mr-2"></i>Complete Registration
                        </button>
                    </div>
                </form>
            </div>

            <!-- Login Link -->
            <div class="text-center mt-6">
                <p class="text-gray-600">
                    Already have an account? 
                    <a href="login.php" class="text-seghana-orange hover:text-orange-600 font-semibold transition-colors">
                        Login here
                    </a>
                </p>
            </div>
        </div>
    </div>

    <script>
        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const password = document.querySelector('input[name="password"]').value;
            const confirmPassword = document.querySelector('input[name="confirm_password"]').value;
            
            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Passwords do not match!');
                return false;
            }
            
            if (password.length < 8) {
                e.preventDefault();
                alert('Password must be at least 8 characters long!');
                return false;
            }
        });
    </script>
</body>
</html>
