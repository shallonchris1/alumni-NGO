<?php
require_once __DIR__ . '/admin_auth.php';

// Already logged in? Go to dashboard.
if ($admin_is_authenticated) {
    header('Location: admin_dashboard.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_verify()) {
        $error = 'Session expired. Please try again.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $password === '') {
            $error = 'Enter both username and password.';
        } elseif (admin_login($username, $password)) {
            header('Location: admin_dashboard.php');
            exit();
        } else {
            $error = 'Invalid admin credentials.';
            sleep(1); // slow down brute force
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <link rel="stylesheet" href="site-animations.css?v=2" />
  <script src="site-animations.js?v=3" defer></script>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login · Sciencesem Old boys</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<style>
* { font-family: 'Inter', sans-serif; }
body {
    min-height: 100vh;
    background:
        radial-gradient(circle at 15% 20%, rgba(245,176,66,0.10), transparent 40%),
        radial-gradient(circle at 85% 80%, rgba(245,176,66,0.08), transparent 40%),
        linear-gradient(135deg, #0b2a3e 0%, #061a28 100%);
    display: flex; align-items: center; justify-content: center;
    padding: 2rem 1rem;
}
.admin-login-card {
    background: rgba(255,255,255,0.97);
    backdrop-filter: blur(20px);
    border-radius: 24px;
    padding: 3rem 2.5rem;
    box-shadow: 0 30px 80px rgba(0,0,0,0.35), 0 0 0 1px rgba(255,255,255,0.08) inset;
    max-width: 440px;
    width: 100%;
    position: relative;
    overflow: hidden;
}
.admin-login-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0; height: 5px;
    background: linear-gradient(90deg, #f5b042, #ffc107, #f5b042);
}
.admin-badge {
    display: inline-flex; align-items: center; gap: 8px;
    background: rgba(11,42,62,0.06);
    color: #0b2a3e;
    padding: 0.35rem 1rem;
    border-radius: 60px;
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    margin-bottom: 1rem;
}
.admin-badge i { color: #f5b042; font-size: 0.9rem; }
.admin-icon-wrap {
    width: 70px; height: 70px;
    background: linear-gradient(135deg, #0b2a3e, #1a4b6d);
    border-radius: 20px;
    display: flex; align-items: center; justify-content: center;
    font-size: 2rem; color: #f5b042;
    margin: 0 auto 1.2rem;
    box-shadow: 0 10px 30px rgba(11,42,62,0.25);
}
h2 { font-weight: 900; color: #0b2a3e; letter-spacing: -0.5px; font-size: 1.6rem; margin-bottom: 0.3rem; text-align: center; }
.subtitle { text-align: center; color: #6c7a8a; font-size: 0.9rem; margin-bottom: 2rem; }

.form-label { font-weight: 700; font-size: 0.8rem; color: #1a2a3a; margin-bottom: 0.4rem; }
.form-control {
    border-radius: 14px;
    padding: 0.8rem 1.1rem;
    border: 2px solid #eef2f7;
    background: #fafcff;
    font-size: 0.95rem;
    transition: all 0.25s ease;
}
.form-control:focus { border-color: #f5b042; box-shadow: 0 0 0 5px rgba(245,176,66,0.12); background: #fff; }

.password-wrapper { position: relative; }
.password-wrapper .form-control { padding-right: 45px; }
.password-toggle {
    position: absolute; right: 12px; top: 50%; transform: translateY(-50%);
    background: none; border: none; color: #6c7a8a; cursor: pointer;
    font-size: 1rem; padding: 6px;
}
.password-toggle:hover { color: #0b2a3e; }

.btn-admin-login {
    background: linear-gradient(135deg, #0b2a3e, #1a4b6d);
    border: none; color: #ffffff; font-weight: 700;
    padding: 0.9rem 2rem; border-radius: 60px; width: 100%;
    font-size: 0.95rem; letter-spacing: 0.3px;
    transition: all 0.3s ease;
    box-shadow: 0 8px 25px rgba(11,42,62,0.25);
    margin-top: 0.5rem;
}
.btn-admin-login:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 30px rgba(11,42,62,0.35);
    color: #f5b042;
}

.admin-footer-links {
    text-align: center; margin-top: 1.8rem;
    padding-top: 1.5rem; border-top: 1px solid #eef2f7;
    font-size: 0.8rem; color: #8a9aaa;
}
.admin-footer-links a { color: #f5b042; text-decoration: none; font-weight: 600; }
.admin-footer-links a:hover { color: #0b2a3e; }

.alert { border-radius: 14px; border: none; font-size: 0.85rem; padding: 0.8rem 1rem; }
.alert-danger { background: #fdecec; color: #b02a37; }

@media (max-width: 480px) {
    .admin-login-card { padding: 2rem 1.5rem; border-radius: 20px; }
    h2 { font-size: 1.35rem; }
    .admin-icon-wrap { width: 60px; height: 60px; font-size: 1.7rem; }
}
</style>
</head>
<body>

<div class="admin-login-card">
    <div class="text-center">
        <span class="admin-badge"><i class="bi bi-shield-lock-fill"></i> Restricted Access</span>
        <div class="admin-icon-wrap">
            <i class="bi bi-shield-lock-fill"></i>
        </div>
        <h2>Admin Panel</h2>
        <p class="subtitle">Sign in to manage the website</p>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">
        <?php echo admin_csrf_field(); ?>
        <div class="mb-3">
            <label class="form-label"><i class="bi bi-person-fill me-1"></i> Admin Username</label>
            <input type="text" name="username" class="form-control" placeholder="Enter admin username"
                   value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" autofocus required>
        </div>
        <div class="mb-3">
            <label class="form-label"><i class="bi bi-key-fill me-1"></i> Password</label>
            <div class="password-wrapper">
                <input type="password" name="password" id="adminPassword" class="form-control" placeholder="Enter password" required>
                <button type="button" class="password-toggle" onclick="toggleAdminPassword()">
                    <i class="bi bi-eye" id="adminToggleIcon"></i>
                </button>
            </div>
        </div>
        <button type="submit" class="btn-admin-login">
            <i class="bi bi-box-arrow-in-right me-2"></i> Sign In to Admin Panel
        </button>
    </form>

    <div class="admin-footer-links">
        <a href="index.php"><i class="bi bi-arrow-left me-1"></i> Back to main site</a>
    </div>
</div>

<script>
function toggleAdminPassword() {
    const field = document.getElementById('adminPassword');
    const icon  = document.getElementById('adminToggleIcon');
    if (field.type === 'password') { field.type = 'text'; icon.className = 'bi bi-eye-slash'; }
    else { field.type = 'password'; icon.className = 'bi bi-eye'; }
}
</script>

</body>
</html>