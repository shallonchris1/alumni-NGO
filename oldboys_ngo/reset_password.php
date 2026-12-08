<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/languages/languages/language.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$token = trim($_GET['token'] ?? $_POST['token'] ?? '');
$error_message = '';
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (strlen($token) !== 64) {
        $error_message = 'This password reset link is invalid or has expired.';
    } elseif (strlen($password) < 8) {
        $error_message = 'Password must be at least 8 characters long.';
    } elseif ($password !== $confirm_password) {
        $error_message = 'Passwords do not match.';
    } elseif (!reset_password_with_token($token, $password)) {
        $error_message = 'This password reset link is invalid or has expired.';
    } else {
        $success_message = 'Your password has been changed successfully.';
        $token = '';
    }
}
?>
<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars($current_language); ?>">
<head>
  <link rel="stylesheet" href="site-animations.css?v=2" />
  <script src="site-animations.js?v=3" defer></script>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reset Password | Sciencesem Old boys</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: linear-gradient(180deg, #eaf5ff 0%, #f3f9ff 100%); min-height: 100vh; display: grid; place-items: center; font-family: Inter, Arial, sans-serif; }
    .card { max-width: 460px; width: 92%; border: 0; border-radius: 16px; box-shadow: 0 20px 60px rgba(0,0,0,.1); }
    .btn-primary { background: #f5b042; border: 0; color: #0b2a3e; font-weight: 700; }
    .btn-primary:hover { background: #ffc107; color: #0b2a3e; }
  </style>
</head>
<body>
  <main class="card p-4 p-md-5">
    <h2 class="mb-2">Choose a new password</h2>
    <p class="text-secondary mb-4">Your new password must be at least 8 characters long.</p>

    <?php if ($success_message): ?>
      <div class="alert alert-success"><?php echo htmlspecialchars($success_message); ?> <a href="login.php">Log in</a></div>
    <?php elseif ($error_message): ?>
      <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
    <?php endif; ?>

    <?php if ($token !== '' && !$success_message): ?>
      <form method="POST">
        <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
        <div class="mb-3">
          <label class="form-label" for="password">New password</label>
          <input class="form-control" type="password" id="password" name="password" minlength="8" required>
        </div>
        <div class="mb-4">
          <label class="form-label" for="confirm_password">Confirm new password</label>
          <input class="form-control" type="password" id="confirm_password" name="confirm_password" minlength="8" required>
        </div>
        <button class="btn btn-primary w-100 py-2" type="submit" name="change_password">Change password</button>
      </form>
    <?php elseif (!$success_message): ?>
      <div class="alert alert-danger">This password reset link is invalid or has expired.</div>
      <a href="login.php">Request a new link</a>
    <?php endif; ?>
  </main>
</body>
</html>
