<?php
// /pages/learners/register_learner.php
require_once("../../config/db.php");
require_once("../../includes/auth.php");
require_once("../../includes/header.php");
require_once("../../includes/sidebar.php");

// Permissions: Only Admin or Hub Manager can register learners
if (!in_array($_SESSION['role_id'], [1, 2])) {  // 1=Admin, 2=Hub Manager
    header("Location: ../dashboard.php");
    exit();
}

// Fetch hubs (Hub Manager can only see their hub)
if ($_SESSION['role_id'] == 2) {
    $stmt = $pdo->prepare("SELECT * FROM hubs WHERE id = ?");
    $stmt->execute([$_SESSION['hub_id']]); // hub_id stored in session at login
    $hubs = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $stmt = $pdo->query("SELECT * FROM hubs ORDER BY hub_name ASC");
    $hubs = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Fetch courses
$stmt = $pdo->query("SELECT * FROM courses ORDER BY course_name ASC");
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name   = $_POST['first_name'];
    $middle_name  = $_POST['middle_name'] ?? null;
    $last_name    = $_POST['last_name'];
    $age          = $_POST['age'];
    $gender       = $_POST['gender'];
    $email        = $_POST['email'];
    $password     = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $ghana_card   = $_POST['ghana_card_number'];
    $hub_id       = $_POST['hub_id'];
    $course_id    = $_POST['course_id'];
    $location     = $_POST['location'];
    $payment_name = $_POST['payment_name'];
    $nok          = $_POST['next_of_kin'];
    $school       = $_POST['school'];
    $school_start = $_POST['school_start'];
    $school_end   = $_POST['school_end'];
    $guarantor1   = $_POST['guarantor1'];
    $guarantor2   = $_POST['guarantor2'];

    // Insert learner into DB
    $stmt = $pdo->prepare("INSERT INTO learners 
        (first_name, middle_name, last_name, age, gender, email, password, ghana_card_number, hub_id, course_id, location, payment_name, next_of_kin, school, school_start, school_end, guarantor1, guarantor2, status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'new')");

    $stmt->execute([$first_name, $middle_name, $last_name, $age, $gender, $email, $password, $ghana_card, $hub_id, $course_id, $location, $payment_name, $nok, $school, $school_start, $school_end, $guarantor1, $guarantor2]);

    $success = "Learner registered successfully!";
}
?>

<div class="content">
    <h2>Register Learner</h2>

    <?php if (isset($success)) echo "<p class='success'>$success</p>"; ?>

    <form method="POST">
        <label>First Name:</label>
        <input type="text" name="first_name" required><br>

        <label>Middle Name:</label>
        <input type="text" name="middle_name"><br>

        <label>Last Name:</label>
        <input type="text" name="last_name" required><br>

        <label>Age:</label>
        <input type="number" name="age" required><br>

        <label>Gender:</label>
        <select name="gender" required>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
        </select><br>

        <label>Email:</label>
        <input type="email" name="email" required><br>

        <label>Password:</label>
        <input type="password" name="password" required><br>

        <label>Ghana Card Number:</label>
        <input type="text" name="ghana_card_number" required><br>

        <label>Hub:</label>
        <select name="hub_id" required>
            <?php foreach ($hubs as $hub): ?>
                <option value="<?= $hub['id'] ?>"><?= htmlspecialchars($hub['hub_name']) ?></option>
            <?php endforeach; ?>
        </select><br>

        <label>Course:</label>
        <select name="course_id" required>
            <?php foreach ($courses as $course): ?>
                <option value="<?= $course['id'] ?>"><?= htmlspecialchars($course['course_name']) ?></option>
            <?php endforeach; ?>
        </select><br>

        <label>Location (Region, District, Town, Digital Address):</label>
        <input type="text" name="location" required><br>

        <label>Payment Details (Bank / MoMo):</label>
        <input type="text" name="payment_name" required><br>

        <label>Next of Kin:</label>
        <input type="text" name="next_of_kin" required><br>

        <h3>Educational Background</h3>
        <label>School:</label>
        <input type="text" name="school"><br>
        <label>Start Year:</label>
        <input type="text" name="school_start"><br>
        <label>End Year:</label>
        <input type="text" name="school_end"><br>

        <h3>Guarantors</h3>
        <label>Guarantor 1 (Name & Number):</label>
        <input type="text" name="guarantor1" required><br>

        <label>Guarantor 2 (Name & Number):</label>
        <input type="text" name="guarantor2" required><br>

        <button type="submit">Register Learner</button>
    </form>
</div>

<?php require_once("../../includes/footer.php"); ?>
