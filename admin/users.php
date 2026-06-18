<?php
$pageTitle = 'Manage Users';
require_once __DIR__ . '/../templates/header.php';
requireRole('admin');

$db = getDB();

if (isset($_POST['change_role']) && validateCSRFToken($_POST['csrf_token'] ?? '')) {
    $userId = (int)($_POST['user_id'] ?? 0);
    $newRole = $_POST['new_role'] ?? '';
    if (in_array($newRole, ['admin', 'registrar', 'student']) && $userId !== $_SESSION['user_id']) {
        $stmt = $db->prepare("UPDATE users SET role = :role WHERE id = :id");
        $stmt->execute(['role' => $newRole, 'id' => $userId]);
        setFlash('success', 'User role updated successfully.');
    }
    header('Location: /admin/users.php');
    exit;
}

if (isset($_POST['reset_password']) && validateCSRFToken($_POST['csrf_token'] ?? '')) {
    $userId = (int)($_POST['user_id'] ?? 0);
    $newPassword = $_POST['new_password'] ?? '';
    $pwErrors = validatePassword($newPassword);
    if (empty($pwErrors) && $userId > 0) {
        $hash = password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => 12]);
        $stmt = $db->prepare("UPDATE users SET password = :pw WHERE id = :id");
        $stmt->execute(['pw' => $hash, 'id' => $userId]);
        setFlash('success', 'Password reset successfully.');
    } else {
        setFlash('error', 'Password does not meet requirements.');
    }
    header('Location: /admin/users.php');
    exit;
}

if (isset($_GET['delete_user']) && is_numeric($_GET['delete_user'])) {
    $userId = (int)$_GET['delete_user'];
    if ($userId !== $_SESSION['user_id']) {
        $stmt = $db->prepare("DELETE FROM users WHERE id = :id");
        $stmt->execute(['id' => $userId]);
        setFlash('success', 'User removed successfully.');
    } else {
        setFlash('error', 'You cannot delete your own account.');
    }
    header('Location: /admin/users.php');
    exit;
}

$users = $db->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
?>

<div class="page-header">
    <div>
        <h1>Manage Users</h1>
        <p class="page-subtitle"><?= count($users) ?> user<?= count($users) !== 1 ? 's' : '' ?> registered</p>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2>👥 All Users</h2>
    </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Registered</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                <tr>
                    <td><span style="color:var(--gray-400);">#<?= $u['id'] ?></span></td>
                    <td><strong><?= htmlspecialchars($u['first_name'] . ' ' . $u['last_name']) ?></strong></td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td>
                        <span class="badge badge-<?= $u['role'] ?>"><?= ucfirst($u['role']) ?></span>
                    </td>
                    <td><?= date('M d, Y', strtotime($u['created_at'])) ?></td>
                    <td class="actions">
                        <?php if ($u['id'] !== $_SESSION['user_id']): ?>
                        <form method="POST" style="display:inline;">
                            <?= csrfField() ?>
                            <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                            <input type="hidden" name="change_role" value="1">
                            <select name="new_role" onchange="this.form.submit()" class="form-control"
                                    style="width:auto;padding:0.3rem 1.5rem 0.3rem 0.5rem;font-size:0.8rem;display:inline;background:var(--gray-50);border-color:var(--gray-200);">
                                <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                                <option value="registrar" <?= $u['role'] === 'registrar' ? 'selected' : '' ?>>Registrar</option>
                                <option value="student" <?= $u['role'] === 'student' ? 'selected' : '' ?>>Student</option>
                            </select>
                        </form>
                        <form method="POST" style="display:inline;" onsubmit="return confirm('Reset password for this user?');">
                            <?= csrfField() ?>
                            <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                            <input type="hidden" name="reset_password" value="1">
                            <input type="hidden" name="new_password" value="Password@1">
                            <button type="submit" class="btn btn-sm btn-ghost" title="Reset password">🔑</button>
                        </form>
                        <a href="/admin/users.php?delete_user=<?= $u['id'] ?>"
                           class="btn btn-sm btn-danger" title="Delete user"
                           onclick="return confirm('Are you sure you want to remove this user?');">🗑️</a>
                        <?php else: ?>
                        <span style="color:var(--gray-400);font-size:0.82rem;font-weight:500;">(You)</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>
