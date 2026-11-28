<?php
function render_nav(string $active = ''): void {
    $u  = current_user();
    $on = fn(string $p) => $active === $p ? ' class="on"' : '';
?>
<nav><div class="wrap">
  <a class="brand" href="index.php"><img src="images/White_OceansightTechnologies_USTPPanaon_logo_PSC11.png" alt="PELAGO"></a>
  <div class="links">
    <a href="index.php"<?= $on('home') ?>>Home</a>
    <a href="index.php#about">About</a>
    <a href="index.php#team">Team</a>
    <a href="map.php"<?= $on('map') ?>>Map</a>
    <?php if ($u && $u['role'] === 'admin'): ?><a href="admin.php"<?= $on('admin') ?>>Admin</a><?php endif; ?>
  </div>
  <div class="auth">
    <?php if ($u): ?>
      <span style="color:#cfe3f5;font-size:12px"><?= e($u['name']) ?></span>
      <a class="btn sm" href="logout.php">Log out</a>
    <?php else: ?>
      <a href="login.php">Login</a>
      <a class="btn sm" href="login.php?mode=register">Register</a>
    <?php endif; ?>
  </div>
</div></nav>
<?php } ?>
