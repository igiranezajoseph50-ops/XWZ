<?php
$pageTitle = 'Registrar Dashboard';
require_once __DIR__ . '/../templates/header.php';
requireRole('registrar');

$db = getDB();

$totalStudents = $db->query("SELECT COUNT(*) FROM students")->fetchColumn();
$todayRegistrations = $db->query("SELECT COUNT(*) FROM students WHERE DATE(created_at) = CURDATE()")->fetchColumn();
$myRegistrations = $db->prepare("SELECT COUNT(*) FROM students WHERE registered_by = :uid");
$myRegistrations->execute(['uid' => $_SESSION['user_id']]);
$myCount = $myRegistrations->fetchColumn();

$recent = $db->query("SELECT * FROM students ORDER BY created_at DESC LIMIT 5")->fetchAll();
?>

<div class="page-header">
    <div>
        <h1>Registrar Dashboard</h1>
        <p class="page-subtitle">Manage student registrations</p>
    </div>
    <div class="page-actions">
        <a href="/admin/student-add.php" class="btn btn-success">➕ Add Student</a>
        <a href="/admin/students.php" class="btn btn-outline">📋 All Students</a>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card blue animate-in-delay-1">
        <div class="stat-icon blue">👨‍🎓</div>
        <div class="stat-info">
            <h3><?= $totalStudents ?></h3>
            <p>Total Students</p>
        </div>
    </div>
    <div class="stat-card green animate-in-delay-2">
        <div class="stat-icon green">📅</div>
        <div class="stat-info">
            <h3><?= $todayRegistrations ?></h3>
            <p>Today's Registrations</p>
        </div>
    </div>
    <div class="stat-card yellow animate-in-delay-3">
        <div class="stat-icon yellow">✍️</div>
        <div class="stat-info">
            <h3><?= $myCount ?></h3>
            <p>My Registrations</p>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2>🕐 Recent Registrations</h2>
        <div style="display:flex;gap:0.5rem;">
            <a href="/admin/student-add.php" class="btn btn-sm btn-success">➕ Add Student</a>
            <a href="/admin/students.php" class="btn btn-sm btn-primary">View All</a>
        </div>
    </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Student ID</th>
                    <th>Name</th>
                    <th>Course</th>
                    <th>Year</th>
                    <th>Contact</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recent)): ?>
                    <tr><td colspan="6" class="empty-state">No students registered yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($recent as $s): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($s['student_id']) ?></strong></td>
                        <td><?= htmlspecialchars($s['name']) ?></td>
                        <td><?= htmlspecialchars($s['course']) ?></td>
                        <td>Year <?= (int)$s['year'] ?></td>
                        <td><?= htmlspecialchars($s['contact']) ?></td>
                        <td><?= date('M d, Y', strtotime($s['created_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>
