<?php
require_once __DIR__ . '/db.php';
session_start();

// CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (empty($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $errors[] = 'Invalid form submission.';
    }

    $fullname = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $email = strtolower($email);
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Basic validation
    if ($fullname === '') $errors[] = 'Full name is required.';
    if (strlen($fullname) > 100) $errors[] = 'Full name must be 100 characters or fewer.';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
    if (strlen($email) > 255) $errors[] = 'Email must be 255 characters or fewer.';
    if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
    if ($password !== $confirm_password) $errors[] = 'Passwords do not match.';

    if (empty($errors)) {
        // Check if email exists
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'Email is already registered.';
        } else {
            // Insert user
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $pdo->prepare('INSERT INTO users (fullname, email, password) VALUES (?, ?, ?)');
            $ins->execute([$fullname, $email, $hash]);
            $success = 'Registration successful! You can now log in.';
            // Clear POST to avoid resubmission
            $_POST = [];
            // Regenerate CSRF token after successful action
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Register — FastAction</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="container">
    <h1>Register</h1>

    <?php if ($success): ?>
      <div class="notice success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
      <div class="notice error">
        <ul>
          <?php foreach ($errors as $e): ?>
            <li><?php echo htmlspecialchars($e); ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="post" action="register.php" novalidate>
      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
      <label>Full name
        <input required type="text" name="fullname" value="<?php echo htmlspecialchars($_POST['fullname'] ?? ''); ?>">
      </label>

      <label>Email
        <input required type="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
      </label>

      <label>Password
        <input required type="password" name="password" minlength="8">
      </label>

      <label>Confirm Password
        <input required type="password" name="confirm_password" minlength="8">
      </label>

      <button type="submit">Register</button>
    </form>

    <div id="pw-match" class="notice" style="display:none;"></div>

  </div>

  <script>
  (function(){
    const form = document.querySelector('form');
    const pw = form.querySelector('input[name="password"]');
    const cpw = form.querySelector('input[name="confirm_password"]');
    const notice = document.getElementById('pw-match');

    function check() {
      if (pw.value === '' && cpw.value === '') {
        notice.style.display = 'none';
        form.querySelector('button[type="submit"]').disabled = false;
        return;
      }
      if (pw.value !== cpw.value) {
        notice.style.display = 'block';
        notice.textContent = 'Passwords do not match.';
        notice.className = 'notice error';
        form.querySelector('button[type="submit"]').disabled = true;
      } else {
        notice.style.display = 'block';
        notice.textContent = 'Passwords match.';
        notice.className = 'notice success';
        form.querySelector('button[type="submit"]').disabled = false;
      }
    }

    pw.addEventListener('input', check);
    cpw.addEventListener('input', check);
  })();
  </script>
</body>
</html>