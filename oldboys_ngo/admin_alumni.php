<?php
require_once __DIR__ . '/admin_auth.php';
admin_require_login();

$all_alumni = get_users();
$total_alumni = count($all_alumni);
$search = trim((string) ($_GET['search'] ?? ''));
$alumni = $all_alumni;

if ($search !== '') {
    $alumni = array_values(array_filter($all_alumni, static function (array $member) use ($search): bool {
        foreach (['fullname', 'username', 'post_held', 'graduation_year', 'email', 'phone', 'address'] as $field) {
            if (stripos((string) ($member[$field] ?? ''), $search) !== false) {
                return true;
            }
        }

        return false;
    }));
}

admin_page_open('Alumni Network', 'alumni', '<i class="bi bi-person-badge-fill me-2" style="color:#f5b042;"></i>Alumni Network', $admin_username);
?>
<style>
.admin-topbar > span { display: none !important; }
.alumni-count {
    display: inline-flex;
    align-items: center;
    gap: .45rem;
    padding: .5rem .75rem;
    border: 1px solid #dceaf7;
    border-radius: 999px;
    background: #edf5fd;
    color: #1d5e98;
    font-size: .78rem;
    font-weight: 800;
    white-space: nowrap;
}
.alumni-search-panel { padding: 1rem 1.2rem; }
.alumni-search-panel .form-label {
    color: #34495e;
    font-size: .76rem;
    font-weight: 700;
}
.alumni-search-panel .form-control {
    border: 1px solid #dbe3eb;
    border-radius: 10px;
    font-size: .84rem;
}
.alumni-profile-card {
    --member-accent: #31536c;
    --member-accent-soft: #eef2f6;
    position: relative;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    height: 100%;
    padding: 1.3rem;
    border: 1px solid #e1eaf2;
    border-radius: 20px;
    background: #fff;
    box-shadow: 0 6px 20px rgba(11, 42, 62, .06);
    transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
}
.alumni-profile-card::before {
    position: absolute;
    inset: 0 0 auto;
    height: 4px;
    background: #d7ad60;
    content: "";
}
.alumni-profile-card:hover {
    transform: translateY(-4px);
    border-color: #cbd6df;
    box-shadow: 0 12px 26px rgba(11, 42, 62, .1);
}
.alumni-profile-top {
    display: flex;
    align-items: center;
    gap: .9rem;
    min-width: 0;
    padding: .2rem 0 1rem;
    border-bottom: 1px solid rgba(120, 144, 164, .18);
}
.alumni-avatar {
    display: grid;
    flex: 0 0 62px;
    width: 62px;
    height: 62px;
    place-items: center;
    overflow: hidden;
    border: 3px solid #fff;
    border-radius: 50%;
    background: #eef2f6;
    box-shadow: 0 0 0 1px rgba(120, 144, 164, .18), 0 5px 12px rgba(11, 42, 62, .1);
    color: var(--member-accent);
    font-size: 1.45rem;
}
.alumni-avatar img { width: 100%; height: 100%; object-fit: cover; }
.alumni-avatar-initials { font-size: 1rem; font-weight: 800; letter-spacing: .03em; }
.alumni-name-wrap { min-width: 0; }
.alumni-name {
    margin: 0;
    color: #173a53;
    font-size: 1rem;
    font-weight: 800;
    line-height: 1.3;
    overflow-wrap: anywhere;
}
.alumni-username {
    display: block;
    margin-top: .28rem;
    color: #8291a1;
    font-size: .74rem;
    overflow-wrap: anywhere;
}
.alumni-role {
    display: inline-flex;
    align-self: flex-start;
    align-items: center;
    gap: .45rem;
    margin: 1rem 0 .85rem;
    padding: .42rem .7rem;
    border-radius: 999px;
    background: #f5f3ed;
    color: #745a24;
    font-size: .73rem;
    font-weight: 800;
}
.alumni-facts {
    display: grid;
    gap: .55rem;
    margin-top: auto;
}
.alumni-profile-details {
    margin-top: 1rem;
    border-top: 1px solid rgba(120, 144, 164, .2);
}
.alumni-profile-details summary {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: .5rem;
    padding: .8rem .1rem .15rem;
    color: #31536c;
    cursor: pointer;
    font-size: .76rem;
    font-weight: 800;
    list-style: none;
}
.alumni-profile-details summary::-webkit-details-marker { display: none; }
.alumni-profile-details summary::after {
    content: "+";
    color: #31536c;
    font-size: 1.1rem;
    line-height: 1;
}
.alumni-profile-details[open] summary::after { content: "−"; }
.alumni-profile-details summary:focus-visible {
    outline: 2px solid #71879a;
    outline-offset: 3px;
    border-radius: 4px;
}
.alumni-extra-info {
    display: grid;
    gap: .65rem;
    padding: .7rem 0 .1rem;
}
.alumni-extra-row {
    display: grid;
    grid-template-columns: minmax(88px, .35fr) minmax(0, 1fr);
    gap: .75rem;
    color: #526579;
    font-size: .75rem;
}
.alumni-extra-label {
    color: #8291a1;
    font-size: .68rem;
    font-weight: 700;
}
.alumni-extra-value {
    min-width: 0;
    color: #40566d;
    overflow-wrap: anywhere;
    white-space: pre-line;
}
.alumni-bio {
    padding: .7rem .75rem;
    border-radius: 11px;
    background: rgba(255, 255, 255, .8);
}
.alumni-bio p {
    margin: .25rem 0 0;
    color: #40566d;
    font-size: .75rem;
    line-height: 1.5;
    overflow-wrap: anywhere;
    white-space: pre-line;
}
.alumni-fact {
    display: flex;
    align-items: center;
    gap: .7rem;
    min-width: 0;
    padding: .55rem .65rem;
    border: 1px solid #edf2f6;
    border-radius: 13px;
    background: rgba(255, 255, 255, .78);
}
.alumni-fact-icon {
    display: grid;
    flex: 0 0 34px;
    width: 34px;
    height: 34px;
    place-items: center;
    border-radius: 10px;
    background: #eef2f6;
    color: #31536c;
    font-size: .82rem;
}
.alumni-fact-copy { display: block; min-width: 0; }
.alumni-fact-copy small {
    display: block;
    margin-bottom: .12rem;
    color: #8a98a8;
    font-size: .6rem;
    font-weight: 800;
    letter-spacing: .08em;
    text-transform: uppercase;
}
.alumni-fact-value {
    display: block;
    color: #40566d;
    font-size: .76rem;
    line-height: 1.35;
    overflow-wrap: anywhere;
}
.alumni-year {
    margin-left: auto;
    padding: .4rem .55rem;
    border: 1px solid rgba(120, 144, 164, .14);
    border-radius: 11px;
    background: #f1f4f7;
    color: #40566d;
    font-size: .72rem;
    font-weight: 800;
    white-space: nowrap;
}
.alumni-empty-state {
    padding: 2rem 1rem;
    border: 1px dashed #cfdae5;
    border-radius: 16px;
    background: #fbfdff;
    color: #6c7a8a;
    text-align: center;
}
.alumni-empty-state i { display: block; margin-bottom: .5rem; color: #92a4b5; font-size: 1.8rem; }
@media (prefers-reduced-motion: reduce) {
    .alumni-profile-card { transition: none; }
}
@media (max-width: 576px) {
    .alumni-profile-card { padding: 1.1rem; border-radius: 17px; }
    .alumni-avatar { flex-basis: 56px; width: 56px; height: 56px; }
}
</style>

<form method="GET" class="panel alumni-search-panel mb-4">
    <label class="form-label" for="alumni-search">Search alumni</label>
    <div class="input-group">
        <input id="alumni-search" class="form-control" type="search" name="search" value="<?php echo htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Search name, username, role, year, email, or phone">
        <button class="btn btn-primary" type="submit"><i class="bi bi-search me-1"></i>Search</button>
    </div>
</form>

<div class="d-flex justify-content-end mb-3">
    <span class="alumni-count"><i class="bi bi-people-fill"></i><?php echo $total_alumni; ?> alumni</span>
</div>

<?php if (!$alumni): ?>
    <div class="alumni-empty-state">
        <i class="bi bi-people"></i>
        <strong><?php echo $search === '' ? 'No alumni have registered yet.' : 'No alumni match your search.'; ?></strong>
    </div>
<?php else: ?>
    <div class="row g-3 alumni-profile-grid">
        <?php foreach ($alumni as $member):
            $name = trim((string) ($member['fullname'] ?? '')) ?: 'Unnamed alumnus';
            $image = trim((string) ($member['profile_image'] ?? ''));
            $role = trim((string) ($member['post_held'] ?? '')) ?: 'Alumni';
            $year = trim((string) ($member['graduation_year'] ?? '')) ?: 'Not provided';
            $username = trim((string) ($member['username'] ?? ''));
            $email = trim((string) ($member['email'] ?? ''));
            $phone = trim((string) ($member['phone'] ?? ''));
            $address = trim((string) ($member['address'] ?? ''));
            $bio = trim((string) ($member['bio'] ?? ''));
            $created_at = trim((string) ($member['created_at'] ?? ''));
            $created_timestamp = $created_at !== '' ? strtotime($created_at) : false;
            $initials = '';
            foreach (array_slice(preg_split('/\s+/', $name) ?: [], 0, 2) as $name_part) {
                if ($name_part !== '') {
                    $initials .= mb_strtoupper(mb_substr($name_part, 0, 1, 'UTF-8'), 'UTF-8');
                }
            }
        ?>
            <div class="col-xl-4 col-md-6">
                <article class="alumni-profile-card">
                    <div class="alumni-profile-top">
                        <div class="alumni-avatar">
                            <?php if ($image !== ''): ?>
                                <img src="<?php echo htmlspecialchars($image, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
                            <?php else: ?>
                                <span class="alumni-avatar-initials" aria-hidden="true"><?php echo htmlspecialchars($initials, ENT_QUOTES, 'UTF-8'); ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="alumni-name-wrap">
                            <h3 class="alumni-name"><?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></h3>
                            <?php if ($username !== ''): ?>
                                <span class="alumni-username">@<?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?></span>
                            <?php endif; ?>
                        </div>
                        <span class="alumni-year">Class <?php echo htmlspecialchars($year, ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>
                    <div class="alumni-role"><i class="bi bi-briefcase-fill"></i><?php echo htmlspecialchars($role, ENT_QUOTES, 'UTF-8'); ?></div>
                    <div class="alumni-facts">
                        <?php if ($email !== ''): ?>
                            <div class="alumni-fact">
                                <span class="alumni-fact-icon"><i class="bi bi-envelope-fill"></i></span>
                                <span class="alumni-fact-copy"><small>Email</small><span class="alumni-fact-value"><?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?></span></span>
                            </div>
                        <?php endif; ?>
                        <?php if ($phone !== ''): ?>
                            <div class="alumni-fact">
                                <span class="alumni-fact-icon"><i class="bi bi-telephone-fill"></i></span>
                                <span class="alumni-fact-copy"><small>Phone</small><span class="alumni-fact-value"><?php echo htmlspecialchars($phone, ENT_QUOTES, 'UTF-8'); ?></span></span>
                            </div>
                        <?php endif; ?>
                    </div>
                    <details class="alumni-profile-details">
                        <summary><span><i class="bi bi-person-vcard me-1"></i>View full profile</span></summary>
                        <div class="alumni-extra-info">
                            <div class="alumni-extra-row">
                                <span class="alumni-extra-label">Address</span>
                                <span class="alumni-extra-value"><?php echo htmlspecialchars($address !== '' ? $address : 'Not provided', ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                            <div class="alumni-extra-row">
                                <span class="alumni-extra-label">Joined</span>
                                <span class="alumni-extra-value"><?php echo $created_timestamp ? date('M j, Y', $created_timestamp) : 'Not available'; ?></span>
                            </div>
                            <div class="alumni-bio">
                                <span class="alumni-extra-label">About</span>
                                <p><?php echo htmlspecialchars($bio !== '' ? $bio : 'No biography provided.', ENT_QUOTES, 'UTF-8'); ?></p>
                            </div>
                        </div>
                    </details>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php admin_page_close(); ?>
