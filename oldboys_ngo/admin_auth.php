<?php
/**
 * admin_auth.php
 * Standalone admin authentication — completely separate from user login.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/auth.php'; // for site_content helpers only (safe, no login required)

// ============================================================
// LOAD ADMIN CONFIG
// ============================================================
$admin_config = require __DIR__ . '/admin_config.php';

// ============================================================
// ADMIN SESSION STATE
// ============================================================
$session_credential_hash = $_SESSION['admin_credential_hash'] ?? '';
$admin_is_authenticated = !empty($_SESSION['admin_logged_in'])
    && $_SESSION['admin_logged_in'] === true
    && is_string($session_credential_hash)
    && hash_equals($admin_config['password_hash'], $session_credential_hash);
$admin_username = $_SESSION['admin_username'] ?? null;

// ============================================================
// SITE CONTENT HELPERS (kept here so all admin pages can use them)
// ============================================================
function site_content_file(): string {
    return __DIR__ . '/site_content.json';
}

function site_content_load(): array {
    $file = site_content_file();
    if (!is_file($file)) return [];
    $json = file_get_contents($file);
    $data = json_decode($json, true);
    return is_array($data) ? $data : [];
}

function site_content_save(array $data): bool {
    $file = site_content_file();
    $tmp  = $file . '.tmp';
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    if ($json === false) return false;
    if (file_put_contents($tmp, $json, LOCK_EX) === false) return false;
    return rename($tmp, $file);
}

function site_content_set(array &$data, string $path, $value): void {
    $keys = explode('.', $path);
    $ref = &$data;
    foreach ($keys as $key) {
        if (!isset($ref[$key]) || !is_array($ref[$key])) $ref[$key] = [];
        $ref = &$ref[$key];
    }
    $ref = $value;
}

function site_content_get(array $data, string $path, $default = null) {
    $keys = explode('.', $path);
    $ref = $data;
    foreach ($keys as $key) {
        if (!is_array($ref) || !array_key_exists($key, $ref)) return $default;
        $ref = $ref[$key];
    }
    return $ref;
}

// ============================================================
// CSRF
// ============================================================
function admin_csrf_token(): string {
    if (empty($_SESSION['admin_csrf'])) {
        $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['admin_csrf'];
}

function admin_csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(admin_csrf_token(), ENT_QUOTES, 'UTF-8') . '">';
}

function admin_csrf_verify(): bool {
    $sent = $_POST['csrf_token'] ?? $_GET['csrf_token'] ?? '';
    return is_string($sent) && $sent !== '' && hash_equals($_SESSION['admin_csrf'] ?? '', $sent);
}

// ============================================================
// GUARDS
// ============================================================
function admin_require_login(): void {
    global $admin_is_authenticated;
    if (!$admin_is_authenticated) {
        header('Location: admin_login.php');
        exit();
    }
}

function admin_require_csrf_or_die(): void {
    if (!admin_csrf_verify()) {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => 'Invalid CSRF token.']);
        exit();
    }
}

// ============================================================
// LOGIN / LOGOUT
// ============================================================
function admin_login(string $username, string $password): bool {
    global $admin_config;
    $username_lc = strtolower(trim($username));

    if ($username_lc !== strtolower($admin_config['username'])) {
        return false;
    }
    if (!password_verify($password, $admin_config['password_hash'])) {
        return false;
    }
    session_regenerate_id(true);
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_username']  = $admin_config['username'];
    $_SESSION['admin_credential_hash'] = $admin_config['password_hash'];
    $_SESSION['admin_login_time'] = time();
    return true;
}

function admin_logout(): void {
    unset($_SESSION['admin_logged_in'], $_SESSION['admin_username'], $_SESSION['admin_login_time'], $_SESSION['admin_credential_hash']);
    // keep CSRF token intact for other flows; or regenerate
    session_regenerate_id(true);
}

function admin_page_open(string $title, string $active_page, string $heading, ?string $username = null): void {
    $safe_title = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
    $safe_username = htmlspecialchars($username ?? 'Admin', ENT_QUOTES, 'UTF-8');
    $nav_items = [
        'dashboard' => ['admin_dashboard.php', 'speedometer2', 'Dashboard'],
        'users' => ['admin_users.php', 'people-fill', 'Users'],
        'alumni' => ['admin_alumni.php', 'person-badge-fill', 'View Alumni'],
        'chat' => ['admin_chat.php', 'chat-dots-fill', 'Chat Moderation'],
        'projects' => ['admin_projects.php', 'images', 'Project Media'],
        'settings' => ['admin_settings.php', 'gear-fill', 'Site Settings'],
    ];

    echo '<!DOCTYPE html><html lang="en"><head>';
    echo '<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">';
    echo '<title>' . $safe_title . ' · Admin</title>';
    echo '<link rel="stylesheet" href="site-animations.css?v=2"><script src="site-animations.js?v=3" defer></script>';
    echo '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">';
    echo '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">';
    echo '<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">';
    echo '<style>
        * { font-family: Inter, sans-serif; }
        body { background: #f0f4f9; overflow-x:hidden; }
        .admin-sidebar { width:260px; background:#0b2a3e; color:#fff; position:fixed; top:0; left:0; bottom:0; padding:1.5rem 1rem; overflow-y:auto; z-index:100; }
        .admin-sidebar .brand { display:flex; align-items:center; gap:10px; padding-bottom:1.5rem; border-bottom:1px solid rgba(255,255,255,.08); margin-bottom:1.5rem; text-decoration:none; }
        .brand-icon { width:42px; height:42px; border-radius:10px; background:#f5b042; color:#0b2a3e; display:flex; align-items:center; justify-content:center; font-size:1.4rem; font-weight:900; }
        .brand-text .main { font-weight:900; font-size:1rem; color:#fff; } .brand-text .sub { font-size:.65rem; color:#f5b042; font-weight:700; letter-spacing:1px; text-transform:uppercase; }
        .nav-section { font-size:.65rem; text-transform:uppercase; letter-spacing:1.5px; color:#6c8199; font-weight:700; margin:1.2rem 0 .5rem .5rem; }
        .nav-link { color:rgba(255,255,255,.75); padding:.65rem .9rem; border-radius:10px; font-size:.9rem; display:flex; align-items:center; gap:12px; text-decoration:none; margin-bottom:2px; }
        .nav-link:hover { background:rgba(255,255,255,.06); color:#fff; } .nav-link.active { background:#f5b042; color:#0b2a3e; font-weight:700; }
        .nav-link.text-danger-soft { color:#ff9a9a; }
        .admin-main { margin-left:260px; min-height:100vh; } .admin-topbar { background:linear-gradient(110deg,#ffffff 0%,#f7fbff 58%,#edf7f5 100%); padding:1rem 2rem; border-bottom:3px solid #f5b042; box-shadow:0 4px 18px rgba(11,42,62,.08); display:flex; align-items:center; justify-content:space-between; gap:1rem; position:sticky; top:0; z-index:50; }
        .admin-topbar h1 { font-size:1.3rem; font-weight:800; color:#0b2a3e; margin:0; overflow-wrap:anywhere; letter-spacing:-.2px; } .admin-topbar > span { background:#0b2a3e; color:#fff !important; border-radius:999px; padding:.45rem .85rem; font-weight:700; box-shadow:0 4px 12px rgba(11,42,62,.16); } .admin-content { padding:2rem; min-width:0; }
        .panel { background:#fff; border-radius:16px; padding:1.8rem; box-shadow:0 4px 20px rgba(0,0,0,.04); margin-bottom:1.5rem; border:1px solid rgba(0,0,0,.02); }
        .panel-title { font-weight:800; color:#0b2a3e; font-size:1.05rem; margin-bottom:1.2rem; display:flex; align-items:center; gap:8px; padding-bottom:.8rem; border-bottom:1px solid #f0f3f7; }
        .panel-title i { color:#f5b042; } .stat-card { background:#fff; border-radius:16px; padding:1.3rem; box-shadow:0 4px 20px rgba(0,0,0,.04); height:100%; }
        .stat-icon { width:42px; height:42px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.2rem; margin-bottom:.8rem; }
        .icon-blue { background:#e7f1ff; color:#2471c8; } .icon-green { background:#e4f7ed; color:#198754; } .icon-gold { background:#fff3d8; color:#b47700; } .icon-purple { background:#eee7ff; color:#7048c8; }
        .stat-number { font-size:1.7rem; font-weight:800; color:#0b2a3e; } .stat-label { color:#6c7a8a; font-size:.82rem; } .stat-sub { color:#198754; font-size:.72rem; margin-top:.35rem; }
        .quick-action { display:flex; align-items:center; gap:12px; padding:1rem; border:1px solid #edf0f4; border-radius:12px; color:#0b2a3e; text-decoration:none; height:100%; }
        .quick-action:hover { border-color:#f5b042; background:#fffaf0; } .quick-action > i { color:#f5b042; font-size:1.3rem; }
        .msg-row { padding:.8rem 0; border-bottom:1px solid #f0f3f7; } .msg-user { font-weight:700; color:#0b2a3e; } .msg-time, .msg-preview { color:#6c7a8a; font-size:.8rem; }
        .sidebar-toggle { display:none; background:#0b2a3e; border:0; color:#fff; width:40px; height:40px; border-radius:10px; font-size:1.3rem; }
        @media (max-width:992px) { .admin-sidebar { width:min(82vw,260px); transform:translateX(-105%); } .admin-sidebar.open { transform:translateX(0); box-shadow:12px 0 30px rgba(0,0,0,.18); } .admin-main { margin-left:0; } .sidebar-toggle { display:flex; align-items:center; justify-content:center; flex:0 0 40px; } .admin-topbar { padding:.8rem 1rem; } .admin-content { padding:1rem; } }
        @media (max-width:576px) { .admin-topbar h1 { font-size:1.05rem; } .admin-topbar > div { min-width:0; } .admin-topbar > span { display:none; } .admin-content { padding:.75rem; } .panel { padding:1rem; border-radius:12px; } .stat-card { padding:1rem; } .stat-number { font-size:1.4rem; } .quick-action { padding:.85rem; } }
    </style></head><body>';
    echo '<aside class="admin-sidebar" id="adminSidebar"><a href="admin_dashboard.php" class="brand"><div class="brand-icon"><i class="bi bi-shield-lock-fill"></i></div><div class="brand-text"><div class="main">Admin Panel</div><div class="sub">Sciencesem</div></div></a>';
    echo '<div class="nav-section">Overview</div>';
    foreach ($nav_items as $key => [$href, $icon, $label]) {
        $active_class = $active_page === $key ? ' active' : '';
        echo '<a class="nav-link' . $active_class . '" href="' . $href . '"><i class="bi bi-' . $icon . '"></i> ' . $label . '</a>';
        if ($key === 'dashboard') echo '<div class="nav-section">Manage</div>';
    }
    echo '<div class="nav-section">Site</div><a class="nav-link" href="index.php" target="_blank"><i class="bi bi-house-fill"></i> View Homepage</a><a class="nav-link" href="projects.php" target="_blank"><i class="bi bi-building"></i> View Projects</a><div class="nav-section">Account</div><a class="nav-link text-danger-soft" href="logout.php?admin=1"><i class="bi bi-box-arrow-right"></i> Logout</a></aside>';
    echo '<div class="admin-main"><div class="admin-topbar"><div class="d-flex align-items-center gap-3"><button class="sidebar-toggle" type="button" onclick="document.getElementById(\'adminSidebar\').classList.toggle(\'open\')"><i class="bi bi-list"></i></button><h1>' . $heading . '</h1></div><span class="small text-secondary">' . $safe_username . '</span></div><main class="admin-content">';
}

function admin_page_close(): void {
    echo '</main></div></body></html>';
}