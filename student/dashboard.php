<?php
$pageTitle = 'Student Portal';
require_once __DIR__ . '/../templates/header.php';
requireRole('student');

$db = getDB();

$totalStudents = $db->query("SELECT COUNT(*) FROM students")->fetchColumn();

$search = trim($_GET['search'] ?? '');
$where = '';
$params = [];
if ($search) {
    $where = "WHERE student_id LIKE :s OR name LIKE :s2 OR course LIKE :s3";
    $params = ['s' => "%$search%", 's2' => "%$search%", 's3' => "%$search%"];
}

$perPage = 10;
$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $perPage;

$countStmt = $db->prepare("SELECT COUNT(*) FROM students $where");
$countStmt->execute($params);
$totalRecords = $countStmt->fetchColumn();
$totalPages = max(1, ceil($totalRecords / $perPage));

$sql = "SELECT student_id, name, course, year, contact FROM students $where ORDER BY created_at DESC LIMIT $perPage OFFSET $offset";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$students = $stmt->fetchAll();
?>

<div class="page-header">
    <div>
        <h1>Student Portal</h1>
        <p class="page-subtitle">Browse registered students</p>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card blue animate-in">
        <div class="stat-icon blue">👨‍🎓</div>
        <div class="stat-info">
            <h3><?= $totalStudents ?></h3>
            <p>Registered Students</p>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2>📋 Registered Students</h2>
    </div>

    <form method="GET" action="/student/dashboard.php" class="filter-bar">
        <div class="form-group">
            <label>Search</label>
            <input type="text" name="search" class="form-control"
                   placeholder="Search by ID, name, or course..." value="<?= htmlspecialchars($search) ?>">
        </div>
        <button type="submit" class="btn btn-primary btn-sm">🔍 Search</button>
        <a href="/student/dashboard.php" class="btn btn-ghost btn-sm">Clear</a>
    </form>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Student ID</th>
                    <th>Name</th>
                    <th>Course</th>
                    <th>Year</th>
                    <th>Contact</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($students)): ?>
                    <tr><td colspan="5" class="empty-state">📭 No students found.</td></tr>
                <?php else: ?>
                    <?php foreach ($students as $s): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($s['student_id']) ?></strong></td>
                        <td><?= htmlspecialchars($s['name']) ?></td>
                        <td><?= htmlspecialchars($s['course']) ?></td>
                        <td>Year <?= (int)$s['year'] ?></td>
                        <td><?= htmlspecialchars($s['contact']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if ($totalPages > 1): ?>
    <div class="pagination">
        <?php
        $qs = $search ? 'search=' . urlencode($search) . '&' : '';
        for ($i = 1; $i <= $totalPages; $i++):
            $url = "/student/dashboard.php?{$qs}page=$i";
        ?>
            <?php if ($i === $page): ?>
                <span class="active"><?= $i ?></span>
            <?php else: ?>
                <a href="<?= $url ?>"><?= $i ?></a>
            <?php endif; ?>
        <?php endfor; ?>
    </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>
