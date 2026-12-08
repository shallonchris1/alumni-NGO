<?php
require_once __DIR__ . '/admin_auth.php';
admin_require_login();

$content = site_content_load();
$message = '';
$message_type = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_verify()) {
        $message = 'Security token mismatch. Please try again.';
        $message_type = 'danger';
    } else {
        $section = $_POST['section'] ?? '';

        if ($section === 'donation') {
            site_content_set($content, 'donation.paypal_email',    trim($_POST['paypal_email'] ?? ''));
            site_content_set($content, 'donation.bank_name',       trim($_POST['bank_name'] ?? ''));
            site_content_set($content, 'donation.account_name',    trim($_POST['account_name'] ?? ''));
            site_content_set($content, 'donation.account_number',  trim($_POST['account_number'] ?? ''));
            $message = 'Donation details saved.';
        } elseif ($section === 'text') {
            foreach ([
                'hero_badge','hero_title','hero_description','hero_donate_btn','hero_vision_btn',
                'hero_funded','hero_alumni','hero_classrooms','hero_card_title','hero_card_text',
                'contact_address','contact_email_general','contact_email_rebuild','footer_tagline'
            ] as $key) {
                if (isset($_POST[$key])) {
                    site_content_set($content, "site_text.$key", trim((string) $_POST[$key]));
                }
            }
            $message = 'Site text saved.';
        }

        if (!site_content_save($content)) {
            $message = 'Could not save changes. Check folder permissions.';
            $message_type = 'danger';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<link rel="stylesheet" href="site-animations.css?v=2">
<script src="site-animations.js?v=3" defer></script>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Site Settings · Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<style>
* { font-family: 'Inter', sans-serif; }
body { background: #f0f4f9; }
.admin-sidebar { width: 260px; background: #0b2a3e; color: #fff; position: fixed; top:0;left:0;bottom:0;padding:1.5rem 1rem;overflow-y:auto;z-index:100; transition:transform 0.3s ease; }
.admin-sidebar .brand { display:flex;align-items:center;gap:10px;padding-bottom:1.5rem;border-bottom:1px solid rgba(255,255,255,0.08);margin-bottom:1.5rem;text-decoration:none; }
.admin-sidebar .brand-icon { width:42px;height:42px;border-radius:10px;background:#f5b042;color:#0b2a3e;display:flex;align-items:center;justify-content:center;font-size:1.4rem;font-weight:900;flex-shrink:0; }
.admin-sidebar .brand-text .main { font-weight:900;font-size:1rem;color:#fff; }
.admin-sidebar .brand-text .sub { font-size:0.65rem;color:#f5b042;font-weight:700;letter-spacing:1px;text-transform:uppercase; }
.admin-sidebar .nav-section { font-size:0.65rem;text-transform:uppercase;letter-spacing:1.5px;color:#6c8199;font-weight:700;margin:1.2rem 0 0.5rem 0.5rem; }
.admin-sidebar .nav-link { color:rgba(255,255,255,0.75);padding:0.65rem 0.9rem;border-radius:10px;font-size:0.9rem;font-weight:500;display:flex;align-items:center;gap:12px;transition:all 0.2s;text-decoration:none;margin-bottom:2px; }
.admin-sidebar .nav-link i { font-size:1.05rem;width:20px;text-align:center; }
.admin-sidebar .nav-link:hover { background:rgba(255,255,255,0.06);color:#fff; }
.admin-sidebar .nav-link.active { background:#f5b042;color:#0b2a3e;font-weight:700; }
.admin-sidebar .nav-link.text-danger-soft { color:#ff9a9a; }
.admin-sidebar .nav-link.text-danger-soft:hover { background:rgba(220,53,69,0.15);color:#ffc1c1; }

.admin-main { margin-left:260px;min-height:100vh; }
.admin-topbar { background:#fff;padding:1rem 2rem;border-bottom:1px solid #e9edf2;display:flex;justify-content:space-between;align-items:center;position:sticky;top:0;z-index:50; }
.admin-topbar h1 { font-size:1.3rem;font-weight:800;color:#0b2a3e;margin:0; }
.admin-content { padding:2rem; }
.panel { background:#fff;border-radius:16px;padding:1.8rem;box-shadow:0 4px 20px rgba(0,0,0,0.04);margin-bottom:1.5rem;border:1px solid rgba(0,0,0,0.02); }
.panel-title { font-weight:800;color:#0b2a3e;font-size:1.05rem;margin-bottom:1.2rem;display:flex;align-items:center;gap:8px;padding-bottom:0.8rem;border-bottom:1px solid #f0f3f7; }
.panel-title i { color:#f5b042; }

.form-label { font-weight:600; font-size:0.85rem; color:#1a2a3a; }
.form-control { border-radius:12px;padding:0.65rem 1rem;border:1.5px solid #e9edf2;font-size:0.9rem;background:#fafbfc; }
.form-control:focus { border-color:#f5b042;box-shadow:0 0 0 4px rgba(245,176,66,0.10);background:#fff; }
.btn-save { background:#f5b042;border:none;color:#0b2a3e;font-weight:700;padding:0.6rem 2rem;border-radius:60px;transition:all 0.3s; }
.btn-save:hover { background:#ffc107;transform:translateY(-2px);box-shadow:0 8px 20px rgba(245,176,66,0.3); }

.sidebar-toggle { display:none;background:#0b2a3e;border:none;color:#fff;width:40px;height:40px;border-radius:10px;font-size:1.3rem; }
@media (max-width:992px) {
    .admin-sidebar { transform:translateX(-100%); }
    .admin-sidebar.open { transform:translateX(0); }
    .admin-main { margin-left:0; }
    .sidebar-toggle { display:flex;align-items:center;justify-content:center; }
    .admin-topbar { padding:0.8rem 1rem; }
    .admin-content { padding:1rem; }
}
</style>
</head>
<body>

<aside class="admin-sidebar" id="adminSidebar">
    <a href="admin_dashboard.php" class="brand">
        <div class="brand-icon"><i class="bi bi-shield-lock-fill"></i></div>
        <div class="brand-text">
            <div class="main">Admin Panel</div>
            <div class="sub">Sciencesem</div>
        </div>
    </a>
    <div class="nav-section">Overview</div>
    <a class="nav-link" href="admin_dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <div class="nav-section">Manage</div>
    <a class="nav-link" href="admin_users.php"><i class="bi bi-people-fill"></i> Users</a>
    <a class="nav-link" href="admin_alumni.php"><i class="bi bi-person-badge-fill"></i> View Alumni</a>
    <a class="nav-link" href="admin_chat.php"><i class="bi bi-chat-dots-fill"></i> Chat Moderation</a>
    <a class="nav-link" href="admin_projects.php"><i class="bi bi-images"></i> Project Media</a>
    <a class="nav-link active" href="admin_settings.php"><i class="bi bi-gear-fill"></i> Site Settings</a>
    <div class="nav-section">Site</div>
    <a class="nav-link" href="index.php" target="_blank"><i class="bi bi-house-fill"></i> View Homepage</a>
    <a class="nav-link" href="projects.php" target="_blank"><i class="bi bi-building"></i> View Projects</a>
    <div class="nav-section">Account</div>
    <a class="nav-link text-danger-soft" href="logout.php?admin=1"><i class="bi bi-box-arrow-right"></i> Logout</a>
</aside>

<div class="admin-main">
    <div class="admin-topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="sidebar-toggle" onclick="document.getElementById('adminSidebar').classList.toggle('open')">
                <i class="bi bi-list"></i>
            </button>
            <h1><i class="bi bi-gear-fill me-2" style="color:#f5b042;"></i>Site Settings</h1>
        </div>
    </div>

    <div class="admin-content">

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?> rounded-3">
                <i class="bi bi-<?php echo $message_type === 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill'; ?> me-2"></i>
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <!-- DONATION DETAILS -->
        <div class="panel" id="donation">
            <div class="panel-title">
                <i class="bi bi-credit-card-fill"></i> Donation Account Details
                <small class="ms-auto text-secondary" style="font-weight:400;">Shown on homepage donation section</small>
            </div>
            <form method="POST">
                <?php echo admin_csrf_field(); ?>
                <input type="hidden" name="section" value="donation">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">PayPal Email</label>
                        <input type="email" name="paypal_email" class="form-control"
                               value="<?php echo htmlspecialchars(site_content_get($content, 'donation.paypal_email', '')); ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Bank Name</label>
                        <input type="text" name="bank_name" class="form-control"
                               value="<?php echo htmlspecialchars(site_content_get($content, 'donation.bank_name', '')); ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Account Name</label>
                        <input type="text" name="account_name" class="form-control"
                               value="<?php echo htmlspecialchars(site_content_get($content, 'donation.account_name', '')); ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Account Number</label>
                        <input type="text" name="account_number" class="form-control"
                               value="<?php echo htmlspecialchars(site_content_get($content, 'donation.account_number', '')); ?>">
                    </div>
                </div>
                <button type="submit" class="btn btn-save mt-3"><i class="bi bi-save me-2"></i>Save Donation Details</button>
            </form>
        </div>

        <!-- SITE TEXT -->
        <div class="panel" id="text">
            <div class="panel-title"><i class="bi bi-pencil-square"></i> Homepage Text</div>
            <form method="POST">
                <?php echo admin_csrf_field(); ?>
                <input type="hidden" name="section" value="text">

                <h6 class="fw-bold text-secondary mb-3" style="font-size:0.8rem;text-transform:uppercase;letter-spacing:1px;">Hero Section</h6>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Hero Badge Text</label>
                        <input type="text" name="hero_badge" class="form-control" value="<?php echo htmlspecialchars(site_content_get($content, 'site_text.hero_badge', '')); ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Hero Title</label>
                        <input type="text" name="hero_title" class="form-control" value="<?php echo htmlspecialchars(site_content_get($content, 'site_text.hero_title', '')); ?>">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Hero Description</label>
                        <textarea name="hero_description" class="form-control" rows="2"><?php echo htmlspecialchars(site_content_get($content, 'site_text.hero_description', '')); ?></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Donate Button Text</label>
                        <input type="text" name="hero_donate_btn" class="form-control" value="<?php echo htmlspecialchars(site_content_get($content, 'site_text.hero_donate_btn', '')); ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Vision Button Text</label>
                        <input type="text" name="hero_vision_btn" class="form-control" value="<?php echo htmlspecialchars(site_content_get($content, 'site_text.hero_vision_btn', '')); ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Stat Label 1</label>
                        <input type="text" name="hero_funded" class="form-control" value="<?php echo htmlspecialchars(site_content_get($content, 'site_text.hero_funded', '')); ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Stat Label 2</label>
                        <input type="text" name="hero_alumni" class="form-control" value="<?php echo htmlspecialchars(site_content_get($content, 'site_text.hero_alumni', '')); ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Stat Label 3</label>
                        <input type="text" name="hero_classrooms" class="form-control" value="<?php echo htmlspecialchars(site_content_get($content, 'site_text.hero_classrooms', '')); ?>">
                    </div>
                </div>

                <h6 class="fw-bold text-secondary mb-3 mt-4" style="font-size:0.8rem;text-transform:uppercase;letter-spacing:1px;">Contact &amp; Footer</h6>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">General Email</label>
                        <input type="text" name="contact_email_general" class="form-control" value="<?php echo htmlspecialchars(site_content_get($content, 'site_text.contact_email_general', '')); ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Rebuild Email</label>
                        <input type="text" name="contact_email_rebuild" class="form-control" value="<?php echo htmlspecialchars(site_content_get($content, 'site_text.contact_email_rebuild', '')); ?>">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Contact Address</label>
                        <textarea name="contact_address" class="form-control" rows="2"><?php echo htmlspecialchars(site_content_get($content, 'site_text.contact_address', '')); ?></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Footer Tagline</label>
                        <input type="text" name="footer_tagline" class="form-control" value="<?php echo htmlspecialchars(site_content_get($content, 'site_text.footer_tagline', '')); ?>">
                    </div>
                </div>

                <button type="submit" class="btn btn-save mt-4"><i class="bi bi-save me-2"></i>Save Site Text</button>
            </form>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>