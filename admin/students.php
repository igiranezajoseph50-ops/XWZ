<?php
$pageTitle = 'Manage Students';
require_once __DIR__ . '/../templates/header.php';
requireRole('admin', 'registrar');

$db = getDB();

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $checkStmt = $db->prepare("SELECT id FROM students WHERE id = :id");
    $checkStmt->execute(['id' => $id]);
    if ($checkStmt->fetch()) {
        $delStmt = $db->prepare("DELETE FROM students WHERE id = :id");
        $delStmt->execute(['id' => $id]);
        setFlash('success', 'Student record deleted successfully.');
    }
    header('Location: /admin/students.php' . (isset($_GET['search']) ? '?search=' . urlencode($_GET['search']) : ''));
    exit;
}

$search = trim($_GET['search'] ?? '');
$courseFilter = trim($_GET['course'] ?? '');
$yearFilter = (int)($_GET['year'] ?? 0);

$where = [];
$params = [];

if ($search) {
    $where[] = "(student_id LIKE :search OR name LIKE :search_name OR contact LIKE :search_contact)";
    $params['search'] = "%$search%";
    $params['search_name'] = "%$search%";
    $params['search_contact'] = "%$search%";
}
if ($courseFilter) {
    $where[] = "course = :course";
    $params['course'] = $courseFilter;
}
if ($yearFilter >= 1 && $yearFilter <= 6) {
    $where[] = "year = :year";
    $params['year'] = $yearFilter;
}

$whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

$perPage = 10;
$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $perPage;

$countStmt = $db->prepare("SELECT COUNT(*) FROM students $whereClause");
$countStmt->execute($params);
$totalRecords = $countStmt->fetchColumn();
$totalPages = max(1, ceil($totalRecords / $perPage));

$sql = "SELECT * FROM students $whereClause ORDER BY created_at DESC LIMIT $perPage OFFSET $offset";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$students = $stmt->fetchAll();

$courses = $db->query("SELECT DISTINCT course FROM students ORDER BY course")->fetchAll(PDO::FETCH_COLUMN);
?>

<div class="page-header">
    <div>
        <h1>Manage Students</h1>
        <p class="page-subtitle"><?= $totalRecords ?> total record<?= $totalRecords !== 1 ? 's' : '' ?></p>
    </div>
    <div class="page-actions">
        <a href="/admin/student-add.php" class="btn btn-success">➕ Add Student</a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2>📋 Student Records</h2>
    </div>

    <!-- Search & Filter -->
    <form method="GET" action="/admin/students.php" class="filter-bar">
        <div class="form-group">
            <label>Search</label>
            <input type="text" name="search" class="form-control"
                   placeholder="ID, name, or contact..." value="<?= htmlspecialchars($search) ?>">
        </div>
        <div class="form-group">
            <label>Course</label>
            <select name="course" class="form-control">
                <option value="">All Courses</option>
                <?php foreach ($courses as $c): ?>
                <option value="<?= htmlspecialchars($c) ?>" <?= $courseFilter === $c ? 'selected' : '' ?>><?= htmlspecialchars($c) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group" style="max-width:120px;">
            <label>Year</label>
            <select name="year" class="form-control">
                <option value="0">All Years</option>
                <?php for ($i = 1; $i <= 6; $i++): ?>
                <option value="<?= $i ?>" <?= $yearFilter === $i ? 'selected' : '' ?>>Year <?= $i ?></option>
                <?php endfor; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary btn-sm">🔍 Search</button>
        <a href="/admin/students.php" class="btn btn-ghost btn-sm">Clear</a>
    </form>

    <!-- Table -->
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Student ID</th>
                    <th>Name</th>
                    <th>Course</th>
                    <th>Year</th>
                    <th>Contact</th>
                    <th>Email</th>
                    <th>Registered</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($students)): ?>
                    <tr><td colspan="8" class="empty-state">📭 No student records found.</td></tr>
                <?php else: ?>
                    <?php foreach ($students as $s): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($s['student_id']) ?></strong></td>
                        <td><?= htmlspecialchars($s['name']) ?></td>
                        <td><?= htmlspecialchars($s['course']) ?></td>
                        <td>Year <?= (int)$s['year'] ?></td>
                        <td><?= htmlspecialchars($s['contact']) ?></td>
                        <td><?= htmlspecialchars($s['email'] ?? '—') ?></td>
                        <td><?= date('M d, Y', strtotime($s['created_at'])) ?></td>
                        <td class="actions">
                            <a href="/admin/student-edit.php?id=<?= $s['id'] ?>" class="btn btn-sm btn-outline">✏️ Edit</a>
                            <a href="/admin/students.php?delete=<?= $s['id'] ?>&search=<?= urlencode($search) ?>&course=<?= urlencode($courseFilter) ?>&year=<?= $yearFilter ?>"
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Are you sure you want to delete this student?');">🗑️ Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
    <div class="pagination">
        <?php
        $queryParams = [];
        if ($search) $queryParams['search'] = $search;
        if ($courseFilter) $queryParams['course'] = $courseFilter;
        if ($yearFilter) $queryParams['year'] = $yearFilter;
        $queryString = http_build_query($queryParams);
        $baseUrl = '/admin/students.php?' . ($queryString ? $queryString . '&' : '');
        for ($i = 1; $i <= $totalPages; $i++):
        ?>
            <?php if ($i === $page): ?>
                <span class="active"><?= $i ?></span>
            <?php else: ?>
                <a href="<?= $baseUrl ?>page=<?= $i ?>"><?= $i ?></a>
            <?php endif; ?>
        <?php endfor; ?>
    </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>
