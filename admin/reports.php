<?php
$pageTitle = 'Reports';
require_once __DIR__ . '/../templates/header.php';
requireRole('admin');

$db = getDB();

$range = $_GET['range'] ?? 'week';
$startDate = '';
$endDate = '';

switch ($range) {
    case 'today':
        $startDate = date('Y-m-d');
        $endDate = date('Y-m-d');
        break;
    case 'week':
        $startDate = date('Y-m-d', strtotime('monday this week'));
        $endDate = date('Y-m-d', strtotime('sunday this week'));
        break;
    case 'month':
        $startDate = date('Y-m-01');
        $endDate = date('Y-m-t');
        break;
    case 'year':
        $startDate = date('Y-01-01');
        $endDate = date('Y-12-31');
        break;
    case 'custom':
        $startDate = $_GET['start'] ?? date('Y-m-d', strtotime('-30 days'));
        $endDate = $_GET['end'] ?? date('Y-m-d');
        break;
}

$regStmt = $db->prepare("SELECT DATE(created_at) as date, COUNT(*) as count FROM students WHERE DATE(created_at) BETWEEN :start AND :end GROUP BY DATE(created_at) ORDER BY date ASC");
$regStmt->execute(['start' => $startDate, 'end' => $endDate]);
$registrations = $regStmt->fetchAll();

$courseStmt = $db->query("SELECT course, COUNT(*) as count FROM students GROUP BY course ORDER BY count DESC");
$byCourse = $courseStmt->fetchAll();

$yearStmt = $db->query("SELECT year, COUNT(*) as count FROM students GROUP BY year ORDER BY year ASC");
$byYear = $yearStmt->fetchAll();

$totalInRange = array_sum(array_column($registrations, 'count'));
$totalAllTime = $db->query("SELECT COUNT(*) FROM students")->fetchColumn();
$totalCourses = count($byCourse);
?>

<div class="page-header">
    <div>
        <h1>Reports</h1>
        <p class="page-subtitle">Analytics and insights for student registrations</p>
    </div>
</div>

<!-- Date Range Filter -->
<div class="card" style="margin-bottom:1.5rem;">
    <form method="GET" action="/admin/reports.php" class="filter-bar" style="margin-bottom:0;padding:0;border:none;background:transparent;">
        <div class="form-group" style="max-width:180px;">
            <label>Period</label>
            <select name="range" class="form-control" onchange="this.form.submit()">
                <option value="today" <?= $range === 'today' ? 'selected' : '' ?>>Today</option>
                <option value="week" <?= $range === 'week' ? 'selected' : '' ?>>This Week</option>
                <option value="month" <?= $range === 'month' ? 'selected' : '' ?>>This Month</option>
                <option value="year" <?= $range === 'year' ? 'selected' : '' ?>>This Year</option>
                <option value="custom" <?= $range === 'custom' ? 'selected' : '' ?>>Custom Range</option>
            </select>
        </div>
        <?php if ($range === 'custom'): ?>
        <div class="form-group" style="max-width:160px;">
            <label>Start</label>
            <input type="date" name="start" class="form-control" value="<?= htmlspecialchars($startDate) ?>">
        </div>
        <div class="form-group" style="max-width:160px;">
            <label>End</label>
            <input type="date" name="end" class="form-control" value="<?= htmlspecialchars($endDate) ?>">
        </div>
        <button type="submit" class="btn btn-primary btn-sm">Apply</button>
        <?php endif; ?>
    </form>
</div>

<!-- Summary Stats -->
<div class="stats-grid">
    <div class="stat-card blue animate-in-delay-1">
        <div class="stat-icon blue">📋</div>
        <div class="stat-info">
            <h3><?= $totalInRange ?></h3>
            <p>Registrations (Selected Period)</p>
        </div>
    </div>
    <div class="stat-card green animate-in-delay-2">
        <div class="stat-icon green">📚</div>
        <div class="stat-info">
            <h3><?= $totalCourses ?></h3>
            <p>Total Courses</p>
        </div>
    </div>
    <div class="stat-card purple animate-in-delay-3">
        <div class="stat-icon purple">👨‍🎓</div>
        <div class="stat-info">
            <h3><?= $totalAllTime ?></h3>
            <p>All-Time Registrations</p>
        </div>
    </div>
    <div class="stat-card yellow animate-in-delay-4">
        <div class="stat-icon yellow">📅</div>
        <div class="stat-info">
            <h3><?= count($registrations) ?></h3>
            <p>Active Days</p>
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;">
    <!-- Daily Registrations -->
    <div class="card">
        <div class="card-header">
            <h2>📈 Daily Registrations</h2>
        </div>
        <?php if (empty($registrations)): ?>
            <p style="color:var(--gray-400);text-align:center;padding:2rem;">No data for selected period.</p>
        <?php else:
            $maxReg = max(array_column($registrations, 'count'));
        ?>
        <div class="chart-bar-group">
            <?php foreach ($registrations as $r):
                $h = ($r['count'] / $maxReg) * 140;
            ?>
            <div class="chart-bar-item">
                <div class="chart-bar" style="height:<?= $h ?>px;" title="<?= $r['date'] ?>: <?= $r['count'] ?>">
                    <span class="chart-bar-value"><?= $r['count'] ?></span>
                </div>
                <span class="chart-bar-label"><?= date('d', strtotime($r['date'])) ?></span>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>

    <!-- By Course -->
    <div class="card">
        <div class="card-header">
            <h2>📚 Students by Course</h2>
        </div>
        <?php if (empty($byCourse)): ?>
            <p style="color:var(--gray-400);text-align:center;padding:2rem;">No data available.</p>
        <?php else:
            $maxCourse = max(array_column($byCourse, 'count'));
        ?>
        <div class="progress-bar-group">
            <?php foreach ($byCourse as $c):
                $pct = ($c['count'] / $maxCourse) * 100;
            ?>
            <div class="progress-item">
                <div class="progress-header">
                    <span><?= htmlspecialchars($c['course']) ?></span>
                    <span><?= $c['count'] ?> student<?= $c['count'] !== 1 ? 's' : '' ?></span>
                </div>
                <div class="progress-track">
                    <div class="progress-fill" style="width:<?= $pct ?>%;"></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- By Year -->
<div class="card">
    <div class="card-header">
        <h2>🎓 Students by Year</h2>
    </div>
    <?php if (empty($byYear)): ?>
        <p style="color:var(--gray-400);text-align:center;padding:2rem;">No data available.</p>
    <?php else: ?>
    <div class="year-grid">
        <?php foreach ($byYear as $y): ?>
        <div class="year-card">
            <div class="year-count"><?= $y['count'] ?></div>
            <div class="year-label">Year <?= $y['year'] ?></div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>
