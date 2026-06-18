<?php
$pageTitle = 'Admin Dashboard';
require_once __DIR__ . '/../templates/header.php';
requireRole('admin');

$db = getDB();

$totalStudents = $db->query("SELECT COUNT(*) FROM students")->fetchColumn();
$totalUsers = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
$todayRegistrations = $db->query("SELECT COUNT(*) FROM students WHERE DATE(created_at) = CURDATE()")->fetchColumn();
$weekRegistrations = $db->query("SELECT COUNT(*) FROM students WHERE YEARWEEK(created_at) = YEARWEEK(NOW())")->fetchColumn();

$recentStudents = $db->query("SELECT * FROM students ORDER BY created_at DESC LIMIT 5")->fetchAll();

$trend = $db->query("
    SELECT DATE(created_at) as date, COUNT(*) as count
    FROM students
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
    GROUP BY DATE(created_at) ORDER BY date ASC
")->fetchAll();
?>

<div class="page-header">
    <div>
        <h1>Admin Dashboard</h1>
        <p class="page-subtitle">Overview of the student registration system</p>
    </div>
    <div class="page-actions">
        <a href="/admin/student-add.php" class="btn btn-success">➕ Add Student</a>
        <a href="/admin/reports.php" class="btn btn-outline">📈 View Reports</a>
    </div>
</div>

<!-- Stats -->
<div class="stats-grid">
    <div class="stat-card blue animate-in-delay-1">
        <div class="stat-icon blue">👨‍🎓</div>
        <div class="stat-info">
            <h3><?= $totalStudents ?></h3>
            <p>Total Students</p>
        </div>
    </div>
    <div class="stat-card green animate-in-delay-2">
        <div class="stat-icon green">👥</div>
        <div class="stat-info">
            <h3><?= $totalUsers ?></h3>
            <p>Total Users</p>
        </div>
    </div>
    <div class="stat-card yellow animate-in-delay-3">
        <div class="stat-icon yellow">📅</div>
        <div class="stat-info">
            <h3><?= $todayRegistrations ?></h3>
            <p>Today's Registrations</p>
        </div>
    </div>
    <div class="stat-card purple animate-in-delay-4">
        <div class="stat-icon purple">📊</div>
        <div class="stat-info">
            <h3><?= $weekRegistrations ?></h3>
            <p>This Week</p>
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;">
    <!-- Registration Trend -->
    <div class="card">
        <div class="card-header">
            <h2>📈 Registration Trend (Last 7 Days)</h2>
        </div>
        <?php
        $dates = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $dates[$date] = 0;
        }
        foreach ($trend as $row) { $dates[$row['date']] = (int)$row['count']; }
        $maxCount = max(max($dates), 1);
        ?>
        <div class="chart-bar-group">
            <?php foreach ($dates as $date => $count):
                $height = ($count / $maxCount) * 160;
                $label = date('D', strtotime($date));
            ?>
            <div class="chart-bar-item">
                <div class="chart-bar" style="height:<?= $height ?>px;" title="<?= $date ?>: <?= $count ?> student(s)">
                    <?php if ($count > 0): ?>
                    <span class="chart-bar-value"><?= $count ?></span>
                    <?php endif; ?>
                </div>
                <span class="chart-bar-label"><?= $label ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="card">
        <div class="card-header">
            <h2>⚡ Quick Actions</h2>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.75rem;">
            <a href="/admin/student-add.php" style="display:flex;flex-direction:column;align-items:center;gap:0.5rem;padding:1.5rem;background:var(--gray-50);border:1px solid var(--gray-200);border-radius:var(--radius);transition:all 0.2s;">
                <span style="font-size:1.5rem;">➕</span>
                <span style="font-size:0.85rem;font-weight:600;color:var(--gray-700);">Add Student</span>
            </a>
            <a href="/admin/students.php" style="display:flex;flex-direction:column;align-items:center;gap:0.5rem;padding:1.5rem;background:var(--gray-50);border:1px solid var(--gray-200);border-radius:var(--radius);transition:all 0.2s;">
                <span style="font-size:1.5rem;">📋</span>
                <span style="font-size:0.85rem;font-weight:600;color:var(--gray-700);">View Students</span>
            </a>
            <a href="/admin/users.php" style="display:flex;flex-direction:column;align-items:center;gap:0.5rem;padding:1.5rem;background:var(--gray-50);border:1px solid var(--gray-200);border-radius:var(--radius);transition:all 0.2s;">
                <span style="font-size:1.5rem;">👥</span>
                <span style="font-size:0.85rem;font-weight:600;color:var(--gray-700);">Manage Users</span>
            </a>
            <a href="/admin/reports.php" style="display:flex;flex-direction:column;align-items:center;gap:0.5rem;padding:1.5rem;background:var(--gray-50);border:1px solid var(--gray-200);border-radius:var(--radius);transition:all 0.2s;">
                <span style="font-size:1.5rem;">📈</span>
                <span style="font-size:0.85rem;font-weight:600;color:var(--gray-700);">Reports</span>
            </a>
        </div>
    </div>
</div>

<!-- Recent Students -->
<div class="card">
    <div class="card-header">
        <h2>🕐 Recent Registrations</h2>
        <a href="/admin/students.php" class="btn btn-sm btn-primary">View All</a>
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
                <?php if (empty($recentStudents)): ?>
                    <tr><td colspan="6" class="empty-state">No students registered yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($recentStudents as $s): ?>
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
