<?php
// login.php - Alumni Login Page
// This page handles user authentication for Sciencesem Old boys association
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/mail.php';
require_once __DIR__ . '/languages/languages/language.php';

// ============================================================
// CONFIGURATION - Update these with your actual settings
// ============================================================
// Database configuration (uncomment and update when ready)
// $db_host = 'localhost';
// $db_user = 'root';
// $db_pass = '';
// $db_name = 'ezihe_alumni';
// $conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// Start session for user login only if one is not already active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Handle login form submission
$login_error = '';
$login_success = false;
$show_password_reset = false;
$reset_email_sent = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['login'])) {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $remember = isset($_POST['remember']) ? true : false;
        
        if (empty($username) || empty($password)) {
            $login_error = 'Please enter both username/email and password.';
        } else {
            $user = find_user_by_login($username);

            if ($user && password_verify($password, $user['password'])) {
              $previous_login_count = (int) ($user['login_count'] ?? 0);
              update_user($user['id'], ['login_count' => $previous_login_count + 1]);
              session_regenerate_id(true);
              $_SESSION['user_id'] = $user['id'];
              $_SESSION['username'] = $user['username'];
              $_SESSION['fullname'] = $user['fullname'];
              $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = 'alumni';
                $_SESSION['logged_in'] = true;
                $_SESSION['welcome_back'] = $previous_login_count > 0;
                
                // Set remember me cookie
                if ($remember) {
                    setcookie('remember_username', $username, time() + (86400 * 30), '/'); // 30 days
                }
                
                $login_success = true;
                
                header('Location: dashboard.php');
                exit();
            } else {
                $login_error = 'Invalid username or password. Please try again.';
            }
        }
    } elseif (isset($_POST['reset_password'])) {
        $reset_email = trim($_POST['reset_email'] ?? '');
        if (!empty($reset_email) && filter_var($reset_email, FILTER_VALIDATE_EMAIL)) {
          $reset_request = create_password_reset_token($reset_email);
          if ($reset_request) {
            $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            $reset_url = $scheme . '://' . $_SERVER['HTTP_HOST'] . rtrim(dirname($_SERVER['PHP_SELF']), '/\\') . '/reset_password.php?token=' . urlencode($reset_request['token']);
            $reset_email_sent = sendPasswordResetEmail($reset_request['user']['email'], $reset_request['user']['fullname'], $reset_url);
            if (!$reset_email_sent) {
              clear_password_reset_token($reset_request['user']['id']);
              $login_error = mail_is_configured()
                ? 'We could not send the reset email. Check your SMTP settings and try again.'
                : 'Email delivery is not configured. Replace the placeholders in mail_config.php with your real SMTP email and app password.';
            }
          } else {
            $login_error = 'No account was found with that email address. Use the email you used during registration.';
          }

          $show_password_reset = $reset_email_sent;
        } else {
            $login_error = 'Please enter a valid email address.';
        }
    }
}

?>
<!DOCTYPE html>
<html lang="<?php echo $current_language; ?>">
<head>
  <link rel="stylesheet" href="site-animations.css?v=2" />
  <script src="site-animations.js?v=3" defer></script>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login · Sciencesem Old boys</title>
  <!-- Bootstrap 5 + Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
  <!-- Google Font (Inter) -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,600;14..32,700;14..32,800;14..32,900&display=swap" rel="stylesheet" />
  <style>
    * { font-family: 'Inter', sans-serif; }
    body {
      background: #f4f6f8;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
    .login-stage {
      display: flex;
      flex: 1;
      align-items: center;
      padding: 3rem 0;
    }
    .login-shell {
      max-width: 480px;
      margin: 0 auto;
      overflow: hidden;
      border: 1px solid #e0e6ec;
      border-radius: 16px;
      background: #fff;
      box-shadow: 0 16px 40px rgba(11,42,62,.1);
    }
    .login-shell::before {
      display: block;
      height: 4px;
      background: #0b2a3e;
      content: "";
    }

    .btn-primary-custom {
      background: #0b2a3e;
      border: none;
      color: #ffffff;
      font-weight: 700;
      padding: 0.75rem 1.5rem;
      transition: background-color 0.2s ease;
      border-radius: 8px;
    }
    .btn-primary-custom:hover {
      background: #174965;
      color: #ffffff;
    }
    .btn-outline-gold {
      border: 2px solid #f5b042;
      color: #0b2a3e;
      font-weight: 600;
      border-radius: 60px;
      padding: 0.5rem 1.8rem;
      transition: 0.3s;
      background: transparent;
    }
    .btn-outline-gold:hover {
      background: #f5b042;
      color: #0b2a3e;
      border-color: #f5b042;
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(245,176,66,0.2);
    }

    .login-card {
      background: #fff;
      padding: 2.5rem 2.75rem;
      box-shadow: none;
      border: 0;
      max-width: none;
      width: 100%;
      margin: 0 auto;
    }
    .login-card .logo-text {
      text-align: center;
      margin-bottom: 2rem;
    }
    .login-icon {
      display: grid;
      width: 44px;
      height: 44px;
      margin: 0 auto 1rem;
      place-items: center;
      border-radius: 50%;
      background: #edf2f6;
      color: #0b2a3e;
      font-size: 1.15rem;
    }
    .login-card .logo-text h2 {
      font-weight: 800;
      color: #0b2a3e;
      letter-spacing: -.02em;
      margin-bottom: .35rem;
      font-size: 1.8rem;
    }
    .login-card .logo-text .sub {
      color: #6c7a8a;
      font-weight: 400;
      font-size: .88rem;
    }
    .login-card .form-control {
      min-height: 48px;
      border-radius: 8px;
      padding: .7rem .85rem;
      border: 1px solid #d6dde4;
      transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
      background: #fff;
    }
    .login-card .form-control:focus {
      border-color: #6b91ad;
      box-shadow: 0 0 0 3px rgba(36,113,200,.1);
      background: white;
    }
    .login-card .form-control::placeholder {
      color: #96a4b2;
    }
    .login-card .form-label {
      font-weight: 600;
      font-size: .9rem;
      color: #263b4a;
      margin-bottom: .45rem;
    }
    .login-card .input-group-text {
      background: #f8f9fa;
      border: 1px solid #d6dde4;
      border-right: none;
      border-radius: 8px 0 0 8px;
      color: #6c7a8a;
    }
    .login-card .input-group .form-control {
      border-radius: 0 8px 8px 0;
      border-left: none;
    }
    .login-card .input-group .form-control:focus + .input-group-text {
      border-color: #f5b042;
    }
    .login-card .form-check-input:checked {
      border-color: #0b2a3e;
      background-color: #0b2a3e;
    }
    .login-card .form-check-input:focus {
      border-color: #6b91ad;
      box-shadow: 0 0 0 4px rgba(36,113,200,.1);
    }

    .divider {
      display: flex;
      align-items: center;
      text-align: center;
      margin: 1.5rem 0;
    }
    .divider::before,
    .divider::after {
      content: '';
      flex: 1;
      border-bottom: 1px solid #e9edf2;
    }
    .divider span {
      padding: 0 1rem;
      color: #6c7a8a;
      font-size: 0.85rem;
      font-weight: 500;
    }

    .navbar-brand {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      padding: 0;
      text-decoration: none;
    }
    .navbar-brand .logo-wrapper {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      padding: 0;
    }
    .navbar-brand .logo-icon {
      width: 44px;
      height: 44px;
      border-radius: 10px;
      background: #0b2a3e;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      overflow: hidden;
    }
    .navbar-brand .logo-icon img {
      width: 100%;
      height: 100%;
      object-fit: contain;
    }
    .navbar-brand .logo-text {
      display: flex;
      flex-direction: column;
      line-height: 1;
    }
    .navbar-brand .logo-text .logo-main {
      font-size: 1.15rem;
      font-weight: 900;
      color: #ffffff;
      letter-spacing: 0.5px;
      margin-top: 0.3rem;
    }
    .navbar-brand .logo-text .logo-sub {
      font-size: 0.5rem;
      font-weight: 800;
      letter-spacing: 1.5px;
      color: #f5b042;
      text-transform: uppercase;
      margin-top: 0.2rem;
    }
    .back-home-wrapper .btn {
      border: none;
      background: rgba(11,42,62,0.95);
      color: #ffffff;
    }
    .back-home-wrapper .btn:hover {
      background: rgba(255,255,255,0.1);
      color: #ffffff;
    }

    .password-toggle {
      cursor: pointer;
      position: absolute;
      right: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: #6c7a8a;
      z-index: 10;
      background: transparent;
      border: none;
      padding: 0 5px;
    }
    .password-toggle:hover {
      color: #0b2a3e;
    }
    .password-wrapper {
      position: relative;
    }
    .password-wrapper .form-control {
      padding-right: 45px;
    }

    .success-animation {
      animation: fadeInDown 0.6s ease;
    }
    @keyframes fadeInDown {
      from {
        opacity: 0;
        transform: translateY(-20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .reset-card {
      background: #f8fafc;
      border-radius: 16px;
      padding: 1.5rem;
      border: 1px solid #e9edf2;
      margin-top: 1.5rem;
    }

    /* Social Login Buttons */
    .social-btn {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      padding: 0.7rem 1rem;
      border-radius: 14px;
      border: 1.5px solid #e9edf2;
      background: white;
      transition: all 0.3s ease;
      font-weight: 500;
      color: #1a2a3a;
      text-decoration: none;
      width: 100%;
    }
    .social-btn:hover {
      border-color: #f5b042;
      background: #fefcf5;
      transform: translateY(-2px);
      box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }
    .social-btn i { font-size: 1.2rem; }
    .social-btn .google i { color: #ea4335; }
    .social-btn .facebook i { color: #1877f2; }

    @media (max-width: 768px) {
      .login-stage { padding: 2rem 0; }
      .login-card { padding: 2rem 1.5rem; }
      .navbar-brand .logo-wrapper { padding: 4px 10px 4px 8px; }
      .navbar-brand .logo-icon { width: 32px; height: 32px; }
      .navbar-brand .logo-text .logo-main { font-size: 0.95rem; }
      .navbar-brand .logo-text .logo-sub { font-size: 0.4rem; letter-spacing: 1px; }
    }
    @media (max-width: 576px) {
      .navbar-brand .logo-text .logo-sub { display: inline; font-size: 0.4rem; }
      .navbar-brand .logo-wrapper { padding: 4px 8px; }
      .navbar-brand .logo-icon { width: 28px; height: 28px; }
      .navbar-brand .logo-text .logo-main { font-size: 0.85rem; }
      .login-card { padding: 1.75rem 1.25rem; }
      .login-card .logo-text { margin-bottom: 1.5rem; }
      .login-card .logo-text h2 { font-size: 1.55rem; }
      .navbar .container { justify-content: space-between; flex-wrap: nowrap; }
      .back-home-wrapper { flex: 0 0 auto; margin: 0; text-align: right; }
      .back-home-wrapper a { width: auto; padding: .35rem .55rem !important; font-size: .72rem; white-space: nowrap; }
    }
    @media (max-width: 360px) {
      .navbar-brand .logo-wrapper { gap: 5px; padding: 4px; }
      .navbar-brand .logo-icon { width: 24px; height: 24px; }
      .navbar-brand .logo-text .logo-main { font-size: .75rem; }
      .navbar-brand .logo-text .logo-sub { display: none; }
      .back-home-wrapper a { display: inline-flex; width: 34px; height: 34px; align-items: center; justify-content: center; padding: .3rem !important; }
      .back-home-wrapper a span { display: none; }
      .back-home-wrapper a i { margin: 0 !important; }
    }
  </style>
  <link rel="stylesheet" href="site-navbar.css?v=2" />
</head>
<body>

<!-- ========== NAVBAR ========== -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">
      <span class="logo-wrapper">
        <span class="logo-icon">
          <img src="logo/logoo.png?v=20260826" alt="Logo" style="width:100%; height:100%; object-fit:contain; display:block; background-color:#0b2a3e;">
        </span>
        <span class="logo-text">
          <span class="logo-main">Sciencesem Old boys</span>
          <span class="logo-sub">Sciencesem Old boys association</span>
        </span>
      </span>
    </a>
    <div class="back-home-wrapper">
      <a href="index.php" class="btn btn-outline-light btn-sm rounded-pill px-4" aria-label="Back to Home">
        <i class="bi bi-arrow-left me-1"></i> <span>Back to Home</span>
      </a>
    </div>
  </div>
</nav>

<!-- ========== LOGIN FORM ========== -->
<section class="login-stage">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12">
        <div class="login-shell">
          <div class="login-card">

            <div class="logo-text">
              <div class="login-icon"><i class="bi bi-shield-lock"></i></div>
              <h2>Welcome back</h2>
              <p class="sub">Sign in to your account.</p>
            </div>

          <!-- Success Message (after login) -->
          <?php if ($login_success): ?>
            <div class="alert alert-success rounded-4 success-animation">
              <i class="bi bi-check-circle-fill me-2"></i> 
              <strong>Login Successful!</strong> Redirecting to your profile...
            </div>
          <?php endif; ?>

          <!-- Error Message -->
          <?php if (!empty($login_error)): ?>
            <div class="alert alert-danger rounded-4">
              <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo htmlspecialchars($login_error); ?>
            </div>
          <?php endif; ?>

          <!-- Password Reset Success -->
          <?php if ($show_password_reset): ?>
            <div class="alert <?php echo $reset_email_sent ? 'alert-success' : 'alert-info'; ?> rounded-4">
              <i class="bi bi-envelope-check-fill me-2"></i>
              <?php if ($reset_email_sent): ?>
                <strong>Reset link sent!</strong> Please check your email for instructions.
              <?php endif; ?>
            </div>
          <?php endif; ?>

          <!-- Login Form -->
          <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <div class="mb-3">
              <label class="form-label">Username or Email</label>
              <input type="text" name="username" class="form-control" placeholder="Enter your username or email" 
                     value="<?php echo htmlspecialchars($_COOKIE['remember_username'] ?? ''); ?>" required autofocus />
            </div>

            <div class="mb-3">
              <label class="form-label">Password</label>
              <div class="password-wrapper">
                <input type="password" name="password" id="password" class="form-control" placeholder="Enter your password" required />
                <button type="button" class="password-toggle" onclick="togglePassword()">
                  <i class="bi bi-eye" id="toggleIcon"></i>
                </button>
              </div>
            </div>

            <div class="mb-3 d-flex justify-content-between align-items-center">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember" 
                       <?php echo isset($_COOKIE['remember_username']) ? 'checked' : ''; ?> />
                <label class="form-check-label small" for="remember">
                  Remember me
                </label>
              </div>
              <a href="#resetForm" class="small" style="color:#365f7d; cursor:pointer;" onclick="showResetForm(event); return false;">
                Forgot password?
              </a>
            </div>

            <button type="submit" name="login" class="btn btn-primary-custom w-100">
              <i class="bi bi-box-arrow-in-right me-2"></i> Sign In
            </button>
          </form>

          <!-- Register Link -->
          <p class="text-center mb-0 mt-4 small text-secondary">
            Don't have an account? <a href="signup.php" class="fw-bold" style="color:#365f7d;">Register here</a>
          </p>

          <!-- ========== PASSWORD RESET SECTION (hidden by default) ========== -->
          <div id="resetForm" class="reset-card" style="display: none;">
            <h6 class="fw-bold mb-2"><i class="bi bi-key me-2" style="color:#f5b042;"></i>Reset Password</h6>
            <p class="small text-secondary">Enter your email address and we'll send you a link to reset your password.</p>
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
              <div class="input-group mb-2">
                <input type="email" name="reset_email" class="form-control" placeholder="your@email.com" required />
                <button type="submit" name="reset_password" class="btn btn-primary-custom">
                  <i class="bi bi-envelope me-1"></i> Send
                </button>
              </div>
              <button type="button" class="btn btn-link btn-sm p-0 text-secondary" onclick="hideResetForm()">
                <i class="bi bi-arrow-left me-1"></i> Back to login
              </button>
            </form>
          </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ========== JAVASCRIPT ========== -->
<script>
  // Toggle password visibility
  function togglePassword() {
    const passwordField = document.getElementById('password');
    const toggleIcon = document.getElementById('toggleIcon');
    if (passwordField.type === 'password') {
      passwordField.type = 'text';
      toggleIcon.className = 'bi bi-eye-slash';
    } else {
      passwordField.type = 'password';
      toggleIcon.className = 'bi bi-eye';
    }
  }

  // Show password reset form
  function showResetForm(event) {
    if (event) event.preventDefault();
    const resetForm = document.getElementById('resetForm');
    resetForm.style.display = 'block';
    resetForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }

  // Hide password reset form
  function hideResetForm() {
    document.getElementById('resetForm').style.display = 'none';
  }

  // Auto-hide alerts after 5 seconds
  document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
      setTimeout(() => {
        alert.style.transition = 'opacity 0.5s ease';
        alert.style.opacity = '0';
        setTimeout(() => { alert.style.display = 'none'; }, 500);
      }, 5000);
    });
  });

  // Enter key triggers login
  document.addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
      const form = document.querySelector('form');
      if (form) form.submit();
    }
  });
</script>

</body>
</html>

