<?php
require_once __DIR__ . '/admin_auth.php';
admin_require_login();

$message = '';
$message_type = 'success';
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!admin_csrf_verify()) {
        $message = 'Security token mismatch. Please try again.';
        $message_type = 'danger';
    } else {
        $action = (string) ($_POST['action'] ?? '');
        $user_id = (int) ($_POST['user_id'] ?? 0);
        $user = $user_id > 0 ? find_user_by_id($user_id) : null;
        if (!$user) {
            $message = 'User not found. Refresh the page and try again.';
            $message_type = 'danger';
        } elseif ($action === 'delete') {
            $statement = database()->prepare('DELETE FROM users WHERE id = :id');
            if ($statement->execute(['id' => $user_id])) {
                $profile_image = (string) ($user['profile_image'] ?? '');
                if ($profile_image !== '' && strpos($profile_image, 'uploads/') === 0) {
                    $profile_image_path = __DIR__ . '/' . str_replace('/', DIRECTORY_SEPARATOR, $profile_image);
                    if (is_file($profile_image_path)) unlink($profile_image_path);
                }
                $message = 'Member deleted successfully from the website.';
            } else {
                $message = 'The member could not be deleted.';
                $message_type = 'danger';
            }
        } elseif ($action === 'update') {
            $updates = [
                'fullname' => trim((string) ($_POST['fullname'] ?? '')),
                'phone' => trim((string) ($_POST['phone'] ?? '')),
                'email' => trim((string) ($_POST['email'] ?? '')),
                'username' => trim((string) ($_POST['username'] ?? '')),
                'graduation_year' => trim((string) ($_POST['graduation_year'] ?? '')),
                'post_held' => trim((string) ($_POST['post_held'] ?? '')),
                'address' => trim((string) ($_POST['address'] ?? '')),
                'bio' => trim((string) ($_POST['bio'] ?? '')),
            ];
            $new_password = (string) ($_POST['password'] ?? '');
            if ($new_password !== '') $updates['password'] = $new_password;
            try {
                if (update_user($user_id, $updates)) $message = 'User details saved successfully.';
                else { $message = 'No user changes were saved.'; $message_type = 'danger'; }
            } catch (PDOException $exception) {
                $message = 'Could not save user. The email or username may already be in use.';
                $message_type = 'danger';
            }
        }
    }
}

$search = trim((string) ($_GET['search'] ?? ''));
$users = get_users();
if ($search !== '') {
    $users = array_values(array_filter($users, static function (array $user) use ($search): bool {
        foreach (['fullname', 'email', 'username', 'phone', 'post_held'] as $field) {
            if (stripos((string) ($user[$field] ?? ''), $search) !== false) return true;
        }
        return false;
    }));
}

admin_page_open('Users', 'users', '<i class="bi bi-people-fill me-2" style="color:#f5b042;"></i>Users', $admin_username);
?>
<style>
.user-card { background:#fff; border:1px solid #e7edf3; border-radius:14px; padding:1.2rem; height:100%; }
.user-card summary { cursor:pointer; list-style:none; display:flex; align-items:center; gap:.75rem; }
.user-card summary::-webkit-details-marker { display:none; }
.user-card summary::after { content:'+'; margin-left:auto; color:#f5b042; font-size:1.35rem; }
.user-card[open] summary::after { content:'−'; }
.user-avatar { width:44px; height:44px; border-radius:50%; object-fit:cover; background:#e7f1ff; flex-shrink:0; }
.user-name { color:#0b2a3e; font-weight:800; } .user-meta { color:#6c7a8a; font-size:.78rem; }
.form-label { font-size:.78rem; font-weight:700; color:#34495e; margin-bottom:.3rem; }
.form-control { border-radius:9px; border:1px solid #dbe3eb; font-size:.85rem; }
</style>
<?php if ($message): ?><div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show rounded-3" role="alert"><?php echo htmlspecialchars($message); ?><button type="button" class="btn-close" aria-label="Close" onclick="this.parentElement.remove();"></button></div><?php endif; ?>
<div class="panel mb-4"><form method="GET" class="row g-2 align-items-end"><div class="col-md-9"><label class="form-label">Search members</label><input class="form-control" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search by name, username, email, phone, or role"></div><div class="col-md-3"><button class="btn btn-dark w-100" type="submit"><i class="bi bi-search me-1"></i>Search</button></div></form></div>
<div class="d-flex justify-content-between align-items-center mb-3"><h2 class="h5 mb-0" style="color:#0b2a3e;">Member Accounts</h2><span class="small text-secondary"><?php echo count($users); ?> shown</span></div>
<?php if (!$users): ?><div class="panel text-center text-secondary">No users match your search.</div><?php else: ?><div class="row g-3">
<?php foreach ($users as $user): $avatar = (string) ($user['profile_image'] ?? ''); ?>
    <div class="col-xl-4 col-md-6"><details class="user-card">
        <summary><img class="user-avatar" src="<?php echo htmlspecialchars($avatar !== '' ? $avatar : 'https://ui-avatars.com/api/?name=' . rawurlencode((string) ($user['fullname'] ?? 'User')) . '&background=f5b042&color=0b2a3e'); ?>" alt=""><span><span class="user-name d-block"><?php echo htmlspecialchars($user['fullname'] ?? 'Unnamed user'); ?></span><span class="user-meta">@<?php echo htmlspecialchars($user['username'] ?? ''); ?> · <?php echo htmlspecialchars($user['email'] ?? ''); ?></span></span></summary>
        <form method="POST" class="row g-2 mt-3">
            <?php echo admin_csrf_field(); ?><input type="hidden" name="action" value="update"><input type="hidden" name="user_id" value="<?php echo (int) $user['id']; ?>">
            <?php foreach (['fullname' => 'Full name', 'phone' => 'Phone', 'email' => 'Email', 'username' => 'Username', 'graduation_year' => 'Graduation year', 'post_held' => 'Post held', 'address' => 'Address'] as $field => $label): ?><div class="col-md-6"><label class="form-label"><?php echo $label; ?></label><input class="form-control" name="<?php echo $field; ?>" value="<?php echo htmlspecialchars((string) ($user[$field] ?? '')); ?>"></div><?php endforeach; ?>
            <div class="col-12"><label class="form-label">Bio</label><textarea class="form-control" name="bio" rows="2"><?php echo htmlspecialchars((string) ($user['bio'] ?? '')); ?></textarea></div>
            <div class="col-12"><label class="form-label">New password <span class="fw-normal text-secondary">(leave blank to keep current)</span></label><input class="form-control" type="password" name="password" autocomplete="new-password"></div>
            <div class="col-12"><button class="btn btn-warning" type="submit"><i class="bi bi-save me-1"></i>Save changes</button></div>
        </form>
        <div class="d-flex justify-content-end mt-2"><form method="POST" onsubmit="return confirm('Delete this user permanently?');"><?php echo admin_csrf_field(); ?><input type="hidden" name="action" value="delete"><input type="hidden" name="user_id" value="<?php echo (int) $user['id']; ?>"><button class="btn btn-sm btn-outline-danger" type="submit"><i class="bi bi-trash me-1"></i>Delete</button></form></div>
    </details></div>
<?php endforeach; ?></div><?php endif; ?>
<?php admin_page_close(); ?>
