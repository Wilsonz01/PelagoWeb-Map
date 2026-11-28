<?php
require __DIR__ . '/config.php';
require __DIR__ . '/includes/nav.php';
$me = require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $id  = (int)($_POST['id'] ?? 0);
    $act = $_POST['action'] ?? '';
    $val = $_POST['value'] ?? '';

    if ($id && $id !== (int)$me['id']) { // you cannot change or delete yourself
        if ($act === 'role' && in_array($val, ['user', 'admin'], true)) {
            db()->prepare('UPDATE users SET role = ? WHERE id = ?')->execute([$val, $id]);
        } elseif ($act === 'status' && in_array($val, ['active', 'disabled'], true)) {
            db()->prepare('UPDATE users SET status = ? WHERE id = ?')->execute([$val, $id]);
        } elseif ($act === 'delete') {
            db()->prepare('DELETE FROM users WHERE id = ?')->execute([$id]);
        }
    }
    header('Location: admin.php'); exit;
}

$q = trim($_GET['q'] ?? '');
if ($q !== '') {
    $like = '%' . addcslashes($q, '%_') . '%';
    $st = db()->prepare('SELECT * FROM users WHERE name LIKE ? OR email LIKE ? ORDER BY created_at DESC');
    $st->execute([$like, $like]);
} else {
    $st = db()->query('SELECT * FROM users ORDER BY created_at DESC');
}
$users = $st->fetchAll();
$c = db()->query("SELECT COUNT(*) t, SUM(role='admin') a, SUM(status='active') s, SUM(status='disabled') d FROM users")->fetch();
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PELAGO | User management</title>
<link rel="stylesheet" href="css/style.css"><link rel="stylesheet" href="css/map.css"><link rel="stylesheet" href="css/admin.css"></head>
<body class="mapbody">
<?php render_nav('admin'); ?>

<div class="bar">
  <div><h1>User management</h1><div class="subtitle">ACCOUNTS · ROLES · ACCESS</div></div>
  <form method="get" class="inl"><input name="q" type="search" placeholder="Search name or email, then press Enter" value="<?= e($q) ?>"></form>
</div>

<section class="stats">
  <div class="stat"><label>TOTAL USERS</label><strong><?= (int)$c['t'] ?></strong></div>
  <div class="stat"><label>ADMINS</label><strong><?= (int)$c['a'] ?></strong></div>
  <div class="stat"><label>ACTIVE</label><strong><?= (int)$c['s'] ?></strong></div>
  <div class="stat"><label>DISABLED</label><strong><?= (int)$c['d'] ?></strong></div>
</section>

<div class="adminwrap">
  <div class="tablebox">
    <table class="utable">
      <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Created</th><th>Last login</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($users as $u):
          $self = (int)$u['id'] === (int)$me['id'];
          $off  = $u['status'] === 'disabled'; ?>
        <tr>
          <td><?= e($u['name']) ?><?php if ($self): ?><span class="me">(you)</span><?php endif; ?></td>
          <td><?= e($u['email']) ?></td>
          <td>
            <form method="post" class="inl"><?= csrf_field() ?>
              <input type="hidden" name="id" value="<?= (int)$u['id'] ?>"><input type="hidden" name="action" value="role">
              <select name="value" onchange="this.form.submit()" <?= $self ? 'disabled' : '' ?>>
                <option value="user"  <?= $u['role'] === 'user'  ? 'selected' : '' ?>>User</option>
                <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
              </select>
            </form>
          </td>
          <td><span class="pill <?= $off ? 'disabled' : 'active' ?>"><?= $off ? 'Disabled' : 'Active' ?></span></td>
          <td class="dim"><?= e($u['created_at']) ?></td>
          <td class="dim"><?= e($u['last_login'] ?? '–') ?></td>
          <td>
            <form method="post" class="inl"><?= csrf_field() ?>
              <input type="hidden" name="id" value="<?= (int)$u['id'] ?>"><input type="hidden" name="action" value="status">
              <input type="hidden" name="value" value="<?= $off ? 'active' : 'disabled' ?>">
              <button <?= $self ? 'disabled' : '' ?>><?= $off ? 'Enable' : 'Disable' ?></button>
            </form>
            <form method="post" class="inl" onsubmit="return confirm('Delete this user permanently?')"><?= csrf_field() ?>
              <input type="hidden" name="id" value="<?= (int)$u['id'] ?>"><input type="hidden" name="action" value="delete">
              <button <?= $self ? 'disabled' : '' ?>>Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    <?php if (!$users): ?><p class="hint">No users found.</p><?php endif; ?>
  </div>
</div>
</body></html>
