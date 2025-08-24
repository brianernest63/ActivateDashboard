<?php
// includes/auth.php
// Session + authentication helpers aligned to the `se-ghana` DB

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/db.php';

/**
 * Log a user in by email/password (from `users` table).
 * Sets session variables on success.
 */
function login(string $email, string $password, ?string &$error = null): bool
{
    global $pdo;

    $stmt = $pdo->prepare("SELECT id, full_name, email, password_hash, role_id, is_active
                           FROM users WHERE email = :email LIMIT 1");
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch();

    if (!$user) {
        $error = "Account not found.";
        return false;
    }
    if (!$user['is_active']) {
        $error = "Account is inactive. Contact admin.";
        return false;
    }
    if (!password_verify($password, $user['password_hash'])) {
        $error = "Invalid credentials.";
        return false;
    }

    // Set session
    $_SESSION['user_id']   = (int)$user['id'];
    $_SESSION['role_id']   = (int)$user['role_id'];
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['email']     = $user['email'];

    // Optional: cache permissions in session for quick checks (filled on first use)
    $_SESSION['permissions'] = null;

    // Update last login
    $upd = $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = :id");
    $upd->execute(['id' => $user['id']]);

    return true;
}

/** Destroy session and log out. */
function logout(): void
{
    session_unset();
    session_destroy();
}

/** Is someone logged in? */
function is_logged_in(): bool
{
    return !empty($_SESSION['user_id']);
}

/** Redirect to login if not authenticated. */
function require_login(): void
{
    if (!is_logged_in()) {
        header("Location: /auth/login.php");
        exit;
    }
}

/** Fetch the current user row from `users`. */
function current_user(): ?array
{
    global $pdo;
    if (!is_logged_in()) return null;

    $stmt = $pdo->prepare("SELECT u.*, r.role_name
                           FROM users u
                           LEFT JOIN roles r ON r.id = u.role_id
                           WHERE u.id = :id LIMIT 1");
    $stmt->execute(['id' => $_SESSION['user_id']]);
    $user = $stmt->fetch();
    return $user ?: null;
}

/** CSRF helpers (use in forms) */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}
function verify_csrf(?string $token): bool
{
    return isset($_SESSION['csrf'], $token) && hash_equals($_SESSION['csrf'], $token);
}

/**
 * Register a learner:
 *  - Creates a `users` row with role = 'Learner'
 *  - Optionally creates a `learners` profile row (minimal required fields)
 * Returns the new user_id on success.
 *
 * $userData = [
 *   'full_name','email','password','age' (int|nullable),
 *   'gender' ('Male'|'Female'|'Other'|null),
 *   'phone_number','ghana_card_number'
 * ]
 * $learnerData = [
 *   'first_name','surname',        // REQUIRED by schema
 *   'middle_name', 'age','gender','email', 'password' (same as above),
 *   'hub_id','course_id','region','district','town','digital_address',
 *   'payment_details','next_of_kin','education_background',
 *   'guarantor1_name','guarantor1_number','guarantor2_name','guarantor2_number','phone_number'
 * ]
 */
function register_learner(array $userData, array $learnerData, ?string &$error = null): ?int
{
    global $pdo;

    // Basic validations for required fields
    foreach (['full_name','email','password'] as $k) {
        if (empty($userData[$k])) { $error = "Missing required user field: $k"; return null; }
    }
    foreach (['first_name','surname'] as $k) {
        if (empty($learnerData[$k])) { $error = "Missing required learner field: $k"; return null; }
    }

    // Check email uniqueness (users + learners have unique email constraints)
    $chk = $pdo->prepare("SELECT 1 FROM users WHERE email = :e LIMIT 1");
    $chk->execute(['e' => $userData['email']]);
    if ($chk->fetch()) { $error = "Email already in use (users)."; return null; }

    $chk2 = $pdo->prepare("SELECT 1 FROM learners WHERE email = :e LIMIT 1");
    $chk2->execute(['e' => $userData['email']]);
    if ($chk2->fetch()) { $error = "Email already in use (learners)."; return null; }

    try {
        $pdo->beginTransaction();

        // Fetch role_id for 'Learner'
        $ridStmt = $pdo->prepare("SELECT id FROM roles WHERE role_name = 'Learner' LIMIT 1");
        $ridStmt->execute();
        $role = $ridStmt->fetch();
        if (!$role) { throw new RuntimeException("Role 'Learner' not found. Seed roles first."); }
        $role_id = (int)$role['id'];

        // Insert user
        $passHash = password_hash($userData['password'], PASSWORD_DEFAULT);
        $u = $pdo->prepare("INSERT INTO users
            (full_name, age, gender, email, password_hash, ghana_card_number, phone_number, role_id, is_active, created_at)
            VALUES (:full_name, :age, :gender, :email, :password_hash, :ghana_card_number, :phone_number, :role_id, 1, NOW())");
        $u->execute([
            'full_name'         => $userData['full_name'],
            'age'               => $userData['age']   ?? null,
            'gender'            => $userData['gender']?? null,
            'email'             => $userData['email'],
            'password_hash'     => $passHash,
            'ghana_card_number' => $userData['ghana_card_number'] ?? null,
            'phone_number'      => $userData['phone_number'] ?? null,
            'role_id'           => $role_id,
        ]);
        $user_id = (int)$pdo->lastInsertId();

        // Insert learner profile (minimal required + any provided)
        $l = $pdo->prepare("INSERT INTO learners
            (first_name, middle_name, surname, age, gender, email, password_hash, ghana_card_number,
             hub_id, course_id, region, district, town, digital_address, payment_details, next_of_kin,
             education_background, guarantor1_name, guarantor1_number, guarantor2_name, guarantor2_number,
             phone_number, is_active, created_at)
            VALUES
            (:first_name, :middle_name, :surname, :age, :gender, :email, :password_hash, :ghana_card_number,
             :hub_id, :course_id, :region, :district, :town, :digital_address, :payment_details, :next_of_kin,
             :education_background, :guarantor1_name, :guarantor1_number, :guarantor2_name, :guarantor2_number,
             :phone_number, 1, NOW())");
        $l->execute([
            'first_name'          => $learnerData['first_name'],
            'middle_name'         => $learnerData['middle_name']        ?? null,
            'surname'             => $learnerData['surname'],
            'age'                 => $learnerData['age']                ?? ($userData['age'] ?? null),
            'gender'              => $learnerData['gender']             ?? ($userData['gender'] ?? null),
            'email'               => $userData['email'], // keep same
            'password_hash'       => $passHash,          // keep same
            'ghana_card_number'   => $userData['ghana_card_number']     ?? null,
            'hub_id'              => $learnerData['hub_id']             ?? null,
            'course_id'           => $learnerData['course_id']          ?? null,
            'region'              => $learnerData['region']             ?? null,
            'district'            => $learnerData['district']           ?? null,
            'town'                => $learnerData['town']               ?? null,
            'digital_address'     => $learnerData['digital_address']    ?? null,
            'payment_details'     => $learnerData['payment_details']    ?? null,
            'next_of_kin'         => $learnerData['next_of_kin']        ?? null,
            'education_background'=> $learnerData['education_background'] ?? null,
            'guarantor1_name'     => $learnerData['guarantor1_name']    ?? null,
            'guarantor1_number'   => $learnerData['guarantor1_number']  ?? null,
            'guarantor2_name'     => $learnerData['guarantor2_name']    ?? null,
            'guarantor2_number'   => $learnerData['guarantor2_number']  ?? null,
            'phone_number'        => $learnerData['phone_number']       ?? ($userData['phone_number'] ?? null),
        ]);

        // Seed initial status as 'New'
        $learner_id = (int)$pdo->lastInsertId();
        $ls = $pdo->prepare("INSERT INTO learner_status (learner_id, status, notes, updated_by)
                             VALUES (:learner_id, 'New', 'Self-registered', :updated_by)");
        $ls->execute([
            'learner_id' => $learner_id,
            'updated_by' => $user_id
        ]);

        $pdo->commit();
        return $user_id;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        $error = "Registration failed: " . $e->getMessage();
        return null;
    }
}
