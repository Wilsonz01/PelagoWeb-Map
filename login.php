<?php
require __DIR__ . '/config.php';
if (current_user()) { header('Location: map.php'); exit; }

$error = '';
$mode  = (($_POST['action'] ?? $_GET['mode'] ?? '') === 'register') ? 'register' : 'login';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass  = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter a valid email address.';

    } elseif ($mode === 'register') {
        $name = trim($_POST['name'] ?? '');
        if ($name === '' || mb_strlen($name) > 100)      $error = 'Enter your full name.';
        elseif (strlen($pass) < 8)                       $error = 'Password must be at least 8 characters.';
        elseif ($pass !== ($_POST['confirm'] ?? ''))     $error = 'Passwords do not match.';
        else {
            $st = db()->prepare('SELECT 1 FROM users WHERE email = ?');
            $st->execute([$email]);
            if ($st->fetch()) {
                $error = 'This email already has an account. Try logging in.';
            } else {
                // the very first account becomes the admin
                $isFirst = (int)db()->query('SELECT COUNT(*) FROM users')->fetchColumn() === 0;
                db()->prepare('INSERT INTO users (name, email, password_hash, role, last_login) VALUES (?,?,?,?,NOW())')
                    ->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT), $isFirst ? 'admin' : 'user']);
                session_regenerate_id(true);
                $_SESSION['uid'] = (int)db()->lastInsertId();
                header('Location: map.php'); exit;
            }
        }

    } else { // login
        $st = db()->prepare('SELECT id, password_hash, status FROM users WHERE email = ?');
        $st->execute([$email]);
        $row = $st->fetch();

        if (!$row || !password_verify($pass, $row['password_hash'])) {
            usleep(400000); // slows down password guessing
            $error = 'Wrong email or password.';
        } elseif ($row['status'] !== 'active') {
            $error = 'This account has been disabled. Contact the administrator.';
        } else {
            session_regenerate_id(true);
            $_SESSION['uid'] = (int)$row['id'];
            db()->prepare('UPDATE users SET last_login = NOW() WHERE id = ?')->execute([$row['id']]);
            header('Location: map.php'); exit;
        }
    }
}
$reg = $mode === 'register';
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>PELAGO | Sign in</title>
<link rel="stylesheet" href="css/style.css"><link rel="stylesheet" href="css/auth.css"></head>
<body class="authbody">
<main class="auth">

  <section class="brand-side sea">
    <span class="bubble b1"></span><span class="bubble b2"></span><span class="bubble b3"></span><span class="bubble b4"></span>
    <a href="index.php" class="back">← Back to home</a>
    <div class="brand-body">
      <img src="images/White_OceansightTechnologies_USTPPanaon_logo_PSC11.png" alt="PELAGO logo" class="brand-logo">
      <h1>Explore below.<span>Understand more.</span></h1>
      <p>Sign in to follow the PELAGO ROV live on the map, review its route, and export mission data.</p>
      <ul class="chips"><li>GPS position</li><li>Cloud data</li><li>Route records</li></ul>
    </div>
    <div class="waves"><i></i><i></i></div>
  </section>

  <section class="form-side">
    <div class="panel">
      <div class="tabs" role="tablist">
        <button type="button" id="tab-login" role="tab" class="<?= $reg ? '' : 'on' ?>">Log in</button>
        <button type="button" id="tab-register" role="tab" class="<?= $reg ? 'on' : '' ?>">Register</button>
      </div>

      <h2 id="title"><?= $reg ? 'Create your account' : 'Welcome back' ?></h2>
      <p class="sub" id="sub"><?= $reg ? 'Register to access the PELAGO ROV platform.' : 'Enter your account details to open the platform.' ?></p>

      <form id="form" method="post" action="login.php" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="action" id="action" value="<?= e($mode) ?>">

        <label class="field" id="f-name" <?= $reg ? '' : 'hidden' ?>>Full name
          <input name="name" type="text" autocomplete="name" placeholder="Juan Dela Cruz" value="<?= e($_POST['name'] ?? '') ?>"></label>
        <label class="field">Email
          <input name="email" type="email" autocomplete="email" placeholder="you@example.com" required value="<?= e($_POST['email'] ?? '') ?>"></label>
        <label class="field">Password
          <span class="pw"><input name="password" id="password" type="password" autocomplete="<?= $reg ? 'new-password' : 'current-password' ?>" placeholder="At least 8 characters" required>
          <button type="button" id="toggle">Show</button></span></label>
        <label class="field" id="f-confirm" <?= $reg ? '' : 'hidden' ?>>Confirm password
          <input name="confirm" type="password" autocomplete="new-password" placeholder="Repeat your password"></label>

        <p id="msg" class="msg <?= $error ? 'err' : '' ?>" role="alert"><?= e($error) ?></p>
        <button class="btn pri submit" id="submit" type="submit"><?= $reg ? 'Create account' : 'Log in' ?></button>
      </form>
    </div>
  </section>
</main>

<script>
const $ = id => document.getElementById(id);
function setMode(m) {
  const reg = m === 'register';
  $('action').value = m;
  $('tab-login').classList.toggle('on', !reg);
  $('tab-register').classList.toggle('on', reg);
  $('f-name').hidden = $('f-confirm').hidden = !reg;
  $('title').textContent  = reg ? 'Create your account' : 'Welcome back';
  $('sub').textContent    = reg ? 'Register to access the PELAGO ROV platform.' : 'Enter your account details to open the platform.';
  $('submit').textContent = reg ? 'Create account' : 'Log in';
  $('password').autocomplete = reg ? 'new-password' : 'current-password';
  $('msg').textContent = ''; $('msg').className = 'msg';
}
$('tab-login').onclick    = () => setMode('login');
$('tab-register').onclick = () => setMode('register');
$('toggle').onclick = () => {
  const show = $('password').type === 'password';
  $('password').type = show ? 'text' : 'password';
  $('toggle').textContent = show ? 'Hide' : 'Show';
};
</script>
</body></html>
