<?php
$pageTitle = 'Edit Student';
require_once __DIR__ . '/../templates/header.php';
requireRole('admin', 'registrar');

$db = getDB();
$errors = [];

$id = (int)($_GET['id'] ?? 0);
$stmt = $db->prepare("SELECT * FROM students WHERE id = :id");
$stmt->execute(['id' => $id]);
$student = $stmt->fetch();

if (!$student) {
    setFlash('error', 'Student not found.');
    header('Location: /admin/students.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid form submission. Please try again.';
    }

    $data = [
        'student_id' => trim($_POST['student_id'] ?? ''),
        'name'       => trim($_POST['name'] ?? ''),
        'course'     => trim($_POST['course'] ?? ''),
        'year'       => (int)($_POST['year'] ?? 0),
        'contact'    => trim($_POST['contact'] ?? ''),
        'email'      => trim($_POST['email'] ?? ''),
    ];

    if (empty($data['student_id'])) {
        $errors[] = 'Student ID is required.';
    } elseif (!validateStudentId($data['student_id'])) {
        $errors[] = 'Student ID must be 3-20 alphanumeric characters.';
    } elseif (studentIdExists($data['student_id'], $id)) {
        $errors[] = 'This Student ID is already taken.';
    }
    if (empty($data['name'])) $errors[] = 'Name is required.';
    if (empty($data['course'])) $errors[] = 'Course is required.';
    if (!validateYear($data['year'])) $errors[] = 'Year must be between 1 and 6.';
    if (empty($data['contact'])) {
        $errors[] = 'Contact number is required.';
    } elseif (!validateContact($data['contact'])) {
        $errors[] = 'Please enter a valid contact number.';
    }
    if (!empty($data['email']) && !validateEmail($data['email'])) {
        $errors[] = 'Please enter a valid email address.';
    }

    if (empty($errors)) {
        $updateStmt = $db->prepare("UPDATE students SET student_id = :sid, name = :name, course = :course, year = :year, contact = :contact, email = :email WHERE id = :id");
        $updateStmt->execute([
            'sid'     => $data['student_id'],
            'name'    => $data['name'],
            'course'  => $data['course'],
            'year'    => $data['year'],
            'contact' => $data['contact'],
            'email'   => $data['email'] ?: null,
            'id'      => $id,
        ]);
        $logStmt = $db->prepare("INSERT INTO registration_logs (student_id, action, performed_by) VALUES (:sid, 'updated', :uid)");
        $logStmt->execute(['sid' => $id, 'uid' => $_SESSION['user_id']]);
        setFlash('success', 'Student record updated successfully!');
        header('Location: /admin/students.php');
        exit;
    }
} else {
    $data = $student;
}
?>

<div class="page-header">
    <div>
        <h1>Edit Student</h1>
        <p class="page-subtitle">Update record for <?= htmlspecialchars($data['name']) ?></p>
    </div>
    <div class="page-actions">
        <a href="/admin/students.php" class="btn btn-outline">← Back to Students</a>
    </div>
</div>

<div class="card form-card">
    <?= !empty($errors) ? displayErrors($errors) : '' ?>

    <form method="POST" action="/admin/student-edit.php?id=<?= $id ?>" novalidate>
        <?= csrfField() ?>

        <div class="form-group">
            <label for="student_id">Student ID *</label>
            <input type="text" id="student_id" name="student_id" class="form-control"
                   value="<?= htmlspecialchars($data['student_id']) ?>" required>
        </div>

        <div class="form-group">
            <label for="name">Full Name *</label>
            <input type="text" id="name" name="name" class="form-control"
                   value="<?= htmlspecialchars($data['name']) ?>" required>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="course">Course *</label>
                <input type="text" id="course" name="course" class="form-control"
                       value="<?= htmlspecialchars($data['course']) ?>" required>
            </div>
            <div class="form-group">
                <label for="year">Year *</label>
                <select id="year" name="year" class="form-control" required>
                    <option value="">Select Year</option>
                    <?php for ($i = 1; $i <= 6; $i++): ?>
                    <option value="<?= $i ?>" <?= (int)$data['year'] === $i ? 'selected' : '' ?>>Year <?= $i ?></option>
                    <?php endfor; ?>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="contact">Contact Number *</label>
                <input type="text" id="contact" name="contact" class="form-control"
                       value="<?= htmlspecialchars($data['contact']) ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email <span style="font-weight:400;color:var(--gray-400);">(optional)</span></label>
                <input type="email" id="email" name="email" class="form-control"
                       value="<?= htmlspecialchars($data['email'] ?? '') ?>">
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">💾 Update Student</button>
            <a href="/admin/students.php" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>
