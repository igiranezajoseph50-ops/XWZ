<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/validation.php';

// Layout mode: 'dashboard' (with sidebar) or 'auth' (centered) or 'landing'
$layout = $layout ?? 'dashboard';
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'SRS' ?> — XWZ School</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css?v=2">
</head>
<body>

<?php if ($layout === 'landing'): ?>
    <!-- Landing pages use their own full-screen layout -->
<?php elseif ($layout === 'auth'): ?>
    <!-- Auth pages use centered card layout — just render body -->
<?php else: ?>
    <!-- ═══ DASHBOARD LAYOUT ═══ -->
    <nav class="navbar">
        <div style="display:flex;align-items:center;gap:0.75rem;">
            <button class="navbar-toggle" onclick="toggleSidebar()" id="menuToggle" aria-label="Toggle menu">☰</button>
            <a href="/" class="navbar-brand">
                <div class="brand-icon">🎓</div>
                XWZ <span>School</span>
            </a>
        </div>

        <?php if (isLoggedIn()): ?>
        <div class="navbar-right">
            <div class="navbar-user">
                <div class="avatar">
                    <?= strtoupper(substr($_SESSION['user_name'] ?? 'U', 0, 1)) ?>
                </div>
                <div style="display:flex;flex-direction:column;line-height:1.3;">
                    <span class="user-name"><?= htmlspecialchars($_SESSION['user_name'] ?? '') ?></span>
                    <span class="user-role"><?= ucfirst($_SESSION['user_role'] ?? '') ?></span>
                </div>
                <span class="dropdown-arrow">▾</span>

                <div class="dropdown-menu">
                    <a href="/<?= htmlspecialchars($_SESSION['user_role'] ?? 'student') ?>/dashboard.php">📊 Dashboard</a>
                    <?php if ($_SESSION['user_role'] === 'admin'): ?>
                    <a href="/admin/users.php">👥 Manage Users</a>
                    <a href="/admin/reports.php">📈 Reports</a>
                    <?php endif; ?>
                    <?php if (in_array($_SESSION['user_role'] ?? '', ['admin', 'registrar'])): ?>
                    <a href="/admin/students.php">📋 All Students</a>
                    <?php endif; ?>
                    <div class="divider"></div>
                    <a href="/logout.php?csrf_token=<?= htmlspecialchars(generateCSRFToken()) ?>" class="danger-item">🚪 Sign Out</a>
                </div>
            </div>
        </div>
        <?php else: ?>
        <div class="navbar-right">
            <a href="/login.php" class="btn btn-sm btn-primary">Sign In</a>
            <a href="/register.php" class="btn btn-sm btn-outline">Register</a>
        </div>
        <?php endif; ?>
    </nav>

    <!-- Sidebar overlay (mobile) -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <?php if (isLoggedIn()): $role = $_SESSION['user_role'] ?? 'student'; ?>

            <?php if ($role === 'admin'): ?>
            <div class="sidebar-section">
                <div class="sidebar-label">Main</div>
                <nav class="sidebar-nav">
                    <a href="/admin/dashboard.php" class="<?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">
                        <span class="nav-icon">📊</span> Dashboard
                    </a>
                    <a href="/admin/students.php" class="<?= $currentPage === 'students.php' ? 'active' : '' ?>">
                        <span class="nav-icon">📋</span> Students
                    </a>
                    <a href="/admin/users.php" class="<?= $currentPage === 'users.php' ? 'active' : '' ?>">
                        <span class="nav-icon">👥</span> Users
                    </a>
                    <a href="/admin/reports.php" class="<?= $currentPage === 'reports.php' ? 'active' : '' ?>">
                        <span class="nav-icon">📈</span> Reports
                    </a>
                </nav>
            </div>
            <div class="sidebar-section">
                <div class="sidebar-label">Quick Actions</div>
                <nav class="sidebar-nav">
                    <a href="/admin/student-add.php">
                        <span class="nav-icon">➕</span> Add Student
                    </a>
                </nav>
            </div>

            <?php elseif ($role === 'registrar'): ?>
            <div class="sidebar-section">
                <div class="sidebar-label">Main</div>
                <nav class="sidebar-nav">
                    <a href="/registrar/dashboard.php" class="<?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">
                        <span class="nav-icon">📊</span> Dashboard
                    </a>
                    <a href="/admin/students.php" class="<?= $currentPage === 'students.php' ? 'active' : '' ?>">
                        <span class="nav-icon">📋</span> Students
                    </a>
                </nav>
            </div>
            <div class="sidebar-section">
                <div class="sidebar-label">Quick Actions</div>
                <nav class="sidebar-nav">
                    <a href="/admin/student-add.php">
                        <span class="nav-icon">➕</span> Add Student
                    </a>
                </nav>
            </div>

            <?php elseif ($role === 'student'): ?>
            <div class="sidebar-section">
                <div class="sidebar-label">Main</div>
                <nav class="sidebar-nav">
                    <a href="/student/dashboard.php" class="<?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">
                        <span class="nav-icon">📊</span> Dashboard
                    </a>
                </nav>
            </div>
            <?php endif; ?>

        <?php endif; ?>
    </aside>

    <!-- Main Content -->
    <div class="main-wrapper" id="mainWrapper">
        <?php $flash = getFlash(); if ($flash): ?>
            <div class="alert alert-<?= $flash['type'] ?> animate-in">
                <?= htmlspecialchars($flash['message']) ?>
            </div>
        <?php endif; ?>
<?php endif; ?>
