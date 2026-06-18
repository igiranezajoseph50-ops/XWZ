<?php
$pageTitle = 'Add Student';
require_once __DIR__ . '/../templates/header.php';
requireRole('admin', 'registrar');

$errors = [];
$old = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid form submission. Please try again.';
    }

    $old = [
        'student_id' => trim($_POST['student_id'] ?? ''),
        'name'       => trim($_POST['name'] ?? ''),
        'course'     => trim($_POST['course'] ?? ''),
        'year'       => (int)($_POST['year'] ?? 0),
        'contact'    => trim($_POST['contact'] ?? ''),
        'email'      => trim($_POST['email'] ?? ''),
    ];

    if (empty($old['student_id'])) {
        $errors[] = 'Student ID is required.';
    } elseif (!validateStudentId($old['student_id'])) {
        $errors[] = 'Student ID must be 3-20 alphanumeric characters.';
    } elseif (studentIdExists($old['student_id'])) {
        $errors[] = 'This Student ID is already registered.';
    }
    if (empty($old['name'])) $errors[] = 'Name is required.';
    if (empty($old['course'])) $errors[] = 'Course is required.';
    if (!validateYear($old['year'])) $errors[] = 'Year must be between 1 and 6.';
    if (empty($old['contact'])) {
        $errors[] = 'Contact number is required.';
    } elseif (!validateContact($old['contact'])) {
        $errors[] = 'Please enter a valid contact number.';
    }
    if (!empty($old['email']) && !validateEmail($old['email'])) {
        $errors[] = 'Please enter a valid email address.';
    }

    if (empty($errors)) {
        $db = getDB();
        $stmt = $db->prepare("INSERT INTO students (student_id, name, course, year, contact, email, registered_by) VALUES (:sid, :name, :course, :year, :contact, :email, :rb)");
        $stmt->execute([
            'sid'     => $old['student_id'],
            'name'    => $old['name'],
            'course'  => $old['course'],
            'year'    => $old['year'],
            'contact' => $old['contact'],
            'email'   => $old['email'] ?: null,
            'rb'      => $_SESSION['user_id'],
        ]);
        $studentDbId = $db->lastInsertId();
        $logStmt = $db->prepare("INSERT INTO registration_logs (student_id, action, performed_by) VALUES (:sid, 'created', :uid)");
        $logStmt->execute(['sid' => $studentDbId, 'uid' => $_SESSION['user_id']]);
        setFlash('success', 'Student registered successfully!');
        header('Location: /admin/students.php');
        exit;
    }
}
?>

<div class="page-header">
    <div>
        <h1>Register New Student</h1>
        <p class="page-subtitle">Add a new student record to the system</p>
    </div>
    <div class="page-actions">
        <a href="/admin/students.php" class="btn btn-outline">← Back to Students</a>
    </div>
</div>

<div class="card form-card">
    <?= !empty($errors) ? displayErrors($errors) : '' ?>

    <form method="POST" action="/admin/student-add.php" novalidate>
        <?= csrfField() ?>

        <div class="form-group">
            <label for="student_id">Student ID *</label>
            <input type="text" id="student_id" name="student_id" class="form-control"
                   value="<?= htmlspecialchars($old['student_id'] ?? '') ?>" placeholder="e.g., STU-2024-001" required>
        </div>

        <div class="form-group">
            <label for="name">Full Name *</label>
            <input type="text" id="name" name="name" class="form-control"
                   value="<?= htmlspecialchars($old['name'] ?? '') ?>" placeholder="e.g., John Doe" required>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="course">Course *</label>
                <input type="text" id="course" name="course" class="form-control"
                       value="<?= htmlspecialchars($old['course'] ?? '') ?>" placeholder="e.g., Computer Science" required>
            </div>
            <div class="form-group">
                <label for="year">Year *</label>
                <select id="year" name="year" class="form-control" required>
                    <option value="">Select Year</option>
                    <?php for ($i = 1; $i <= 6; $i++): ?>
                    <option value="<?= $i ?>" <?= ($old['year'] ?? 0) === $i ? 'selected' : '' ?>>Year <?= $i ?></option>
                    <?php endfor; ?>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="contact">Contact Number *</label>
                <input type="text" id="contact" name="contact" class="form-control"
                       value="<?= htmlspecialchars($old['contact'] ?? '') ?>" placeholder="e.g., +263 77 123 4567" required>
            </div>
            <div class="form-group">
                <label for="email">Email <span style="font-weight:400;color:var(--gray-400);">(optional)</span></label>
                <input type="email" id="email" name="email" class="form-control"
                       value="<?= htmlspecialchars($old['email'] ?? '') ?>" placeholder="e.g., john@example.com">
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-success">✅ Register Student</button>
            <a href="/admin/students.php" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>
