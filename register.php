<?php
$pageTitle = 'Register';
$layout = 'auth';
require_once __DIR__ . '/templates/header.php';
redirectIfLoggedIn();

$errors = [];
$old = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid form submission. Please try again.';
    }

    $old = [
        'first_name' => trim($_POST['first_name'] ?? ''),
        'last_name'  => trim($_POST['last_name'] ?? ''),
        'email'      => trim($_POST['email'] ?? ''),
        'role'       => $_POST['role'] ?? 'student',
    ];

    if (empty($old['first_name'])) $errors[] = 'First name is required.';
    if (empty($old['last_name'])) $errors[] = 'Last name is required.';
    if (empty($old['email'])) {
        $errors[] = 'Email is required.';
    } elseif (!validateEmail($old['email'])) {
        $errors[] = 'Please enter a valid email address.';
    } elseif (emailExists($old['email'])) {
        $errors[] = 'This email is already registered.';
    }

    $password = $_POST['password'] ?? '';
    $passwordConfirm = $_POST['password_confirm'] ?? '';
    $passwordErrors = validatePassword($password);
    $errors = array_merge($errors, $passwordErrors);
    if ($password !== $passwordConfirm) $errors[] = 'Passwords do not match.';
    if (!in_array($old['role'], ['student', 'registrar'])) $old['role'] = 'student';

    if (empty($errors)) {
        $db = getDB();
        $stmt = $db->prepare("INSERT INTO users (first_name, last_name, email, password, role) VALUES (:fn, :ln, :em, :pw, :role)");
        $stmt->execute([
            'fn'   => $old['first_name'],
            'ln'   => $old['last_name'],
            'em'   => $old['email'],
            'pw'   => password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]),
            'role' => $old['role'],
        ]);
        setFlash('success', 'Registration successful! Please log in.');
        header('Location: /login.php');
        exit;
    }
}
?>

<div class="auth-page">
    <div class="auth-card">
        <div class="auth-header">
            <div class="auth-logo">🎓</div>
            <h1>Create Account</h1>
            <p class="subtitle">Join the XWZ School Student Registration System</p>
        </div>

        <?= !empty($errors) ? displayErrors($errors) : '' ?>

        <form method="POST" action="/register.php" novalidate>
            <?= csrfField() ?>

            <div class="form-row">
                <div class="form-group">
                    <label for="first_name">First Name</label>
                    <input type="text" id="first_name" name="first_name" class="form-control"
                           value="<?= htmlspecialchars($old['first_name'] ?? '') ?>" placeholder="John" required>
                </div>
                <div class="form-group">
                    <label for="last_name">Last Name</label>
                    <input type="text" id="last_name" name="last_name" class="form-control"
                           value="<?= htmlspecialchars($old['last_name'] ?? '') ?>" placeholder="Doe" required>
                </div>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control"
                       value="<?= htmlspecialchars($old['email'] ?? '') ?>" placeholder="you@school.edu" required>
            </div>

            <div class="form-group">
                <label for="role">I am a</label>
                <select id="role" name="role" class="form-control">
                    <option value="student" <?= ($old['role'] ?? '') === 'student' ? 'selected' : '' ?>>Student</option>
                    <option value="registrar" <?= ($old['role'] ?? '') === 'registrar' ? 'selected' : '' ?>>Registrar</option>
                </select>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control"
                       placeholder="Min 8 chars · Upper · Lower · Number · Special" required>
            </div>

            <div class="form-group">
                <label for="password_confirm">Confirm Password</label>
                <input type="password" id="password_confirm" name="password_confirm" class="form-control"
                       placeholder="Repeat your password" required>
            </div>

            <button type="submit" class="btn btn-primary btn-block btn-lg">Create Account</button>
        </form>

        <div class="auth-footer">
            Already have an account? <a href="/login.php">Sign in</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/templates/footer.php'; ?>
