<?php
require_once __DIR__ . '/admin_auth.php';
admin_require_login();

// ============================================================
// STATS
// ============================================================
$users = get_users();
$total_users = count($users);

$chat_file = __DIR__ . '/chat_messages.json';
$chat_messages = [];
if (is_file($chat_file)) {
    $decoded = json_decode(file_get_contents($chat_file), true);
    if (is_array($decoded)) $chat_messages = $decoded;
}
$total_messages = count($chat_messages);
$voice_messages = 0;
$text_messages  = 0;
foreach ($chat_messages as $m) {
    if (($m['type'] ?? 'text') === 'voice') $voice_messages++;
    else $text_messages++;
}
$latest_messages = array_slice(array_reverse($chat_messages), 0, 5);

$video_dir = __DIR__ . '/uploads/project-progress';
$project_videos = is_dir($video_dir) ? (glob($video_dir . '/progress-*') ?: []) : [];
usort($project_videos, fn($a, $b) => filemtime($b) <=> filemtime($a));
$latest_video = $project_videos[0] ?? null;

$new_this_month = 0;
$month_start = strtotime(date('Y-m-01'));
foreach ($users as $u) {
    $created = strtotime($u['created_at'] ?? '');
    if ($created && $created >= $month_start) $new_this_month++;
}

admin_page_open('Dashboard', 'dashboard', '<i class="bi bi-speedometer2 me-2" style="color:#f5b042;"></i>Dashboard', $admin_username);
?>
<style>
.admin-content .panel {
    background: linear-gradient(145deg, #fff 0%, #fbfdff 100%);
    border: 1px solid #e5edf4;
    border-radius: 18px;
    box-shadow: 0 10px 28px rgba(11, 42, 62, .06);
}
.admin-content .panel-title {
    color: #173a53;
    border-bottom-color: #eaf0f5;
}
.stat-card {
    position: relative;
    min-height: 184px;
    overflow: hidden;
    padding: 1.25rem 1.3rem;
    border: 1px solid #e5edf4;
    border-top: 3px solid var(--card-accent);
    border-radius: 18px;
    background: linear-gradient(145deg, #fff 0%, #fbfdff 100%);
    box-shadow: 0 8px 22px rgba(11, 42, 62, .06);
    transition: transform .2s ease, box-shadow .2s ease;
}
.stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 14px 28px rgba(11, 42, 62, .11);
}
.stat-card-blue { --card-accent: #2471c8; }
.stat-card-green { --card-accent: #198754; }
.stat-card-gold { --card-accent: #d79616; }
.stat-card-purple { --card-accent: #7048c8; }
.stat-icon {
    width: 46px;
    height: 46px;
    margin-bottom: 1rem;
    border-radius: 14px;
    font-size: 1.25rem;
}
.stat-number {
    color: #0b2a3e;
    font-size: clamp(1.65rem, 2.5vw, 2rem);
    line-height: 1.1;
    letter-spacing: -.5px;
}
.stat-label {
    margin-top: .35rem;
    color: #40566d;
    font-size: .85rem;
    font-weight: 700;
}
.stat-sub {
    margin-top: .55rem;
    color: #66788a;
    font-size: .74rem;
    line-height: 1.4;
}
.dashboard-panel { padding: 1.5rem; }
.dashboard-panel-heading {
    display: flex;
    align-items: center;
    gap: .85rem;
    padding-bottom: 1rem;
    margin-bottom: 1.1rem;
    border-bottom: 1px solid #eaf0f5;
}
.panel-heading-icon {
    display: grid;
    flex: 0 0 44px;
    width: 44px;
    height: 44px;
    place-items: center;
    border-radius: 14px;
    background: #fff3d8;
    color: #a76b00;
    font-size: 1.15rem;
}
.panel-heading-icon-blue { background: #e7f1ff; color: #2471c8; }
.panel-heading-icon-slate { background: #eaf0f5; color: #31536c; }
.panel-heading-copy { min-width: 0; }
.panel-heading-title {
    margin: 0;
    color: #173a53;
    font-size: 1rem;
    font-weight: 800;
}
.quick-actions-panel .panel-heading-title { color: #a15c00 !important; }
.activity-panel .panel-heading-title { color: #1769aa !important; }
.admin-info-card .panel-heading-title { color: #286170 !important; }
.panel-heading-subtitle {
    margin: .2rem 0 0;
    color: #758497;
    font-size: .76rem;
    line-height: 1.4;
}
.panel-heading-badge {
    margin-left: auto;
    padding: .38rem .65rem;
    border: 1px solid #e5edf4;
    border-radius: 999px;
    background: #f7f9fc;
    color: #607286;
    font-size: .68rem;
    font-weight: 800;
    letter-spacing: .04em;
    white-space: nowrap;
}
.quick-action {
    --action-color: #2471c8;
    --action-tint: #e7f1ff;
    position: relative;
    display: flex;
    align-items: center;
    gap: .85rem;
    min-height: 96px;
    padding: .95rem;
    overflow: hidden;
    border: 1px solid #e5edf4;
    border-radius: 15px;
    background: #fff;
    box-shadow: 0 5px 16px rgba(11, 42, 62, .04);
    color: inherit;
    text-decoration: none;
    transition: transform .2s ease, border-color .2s ease, box-shadow .2s ease, background .2s ease;
}
.quick-action::before {
    position: absolute;
    inset: 0 auto 0 0;
    width: 3px;
    background: var(--action-color);
    content: "";
    opacity: .8;
}
.quick-action:hover {
    transform: translateY(-2px);
    border-color: var(--action-color);
    background: linear-gradient(120deg, var(--action-tint) 0%, #fff 62%);
    box-shadow: 0 10px 22px rgba(11, 42, 62, .09);
    color: inherit;
}
.quick-action:focus-visible {
    outline: 3px solid rgba(36, 113, 200, .35);
    outline-offset: 2px;
}
.quick-action-blue { --action-color: #2471c8; --action-tint: #f1f7ff; }
.quick-action-purple { --action-color: #7048c8; --action-tint: #f6f2ff; }
.quick-action-green { --action-color: #198754; --action-tint: #effaf4; }
.quick-action-gold { --action-color: #a76b00; --action-tint: #fff8e9; }
.quick-action-teal { --action-color: #16828a; --action-tint: #effafb; }
.quick-action-slate { --action-color: #526579; --action-tint: #f2f5f8; }
.quick-action-icon {
    display: grid;
    flex: 0 0 44px;
    width: 44px;
    height: 44px;
    place-items: center;
    border-radius: 13px;
    background: var(--action-tint);
    color: var(--action-color);
    font-size: 1.15rem;
}
.quick-action-copy { display: block; min-width: 0; }
.quick-action-title {
    display: block;
    color: #173a53;
    font-size: .86rem;
    font-weight: 800;
    line-height: 1.35;
}
.quick-action-description {
    display: block;
    margin-top: .25rem;
    color: #758497;
    font-size: .73rem;
    line-height: 1.4;
}
.quick-action-arrow {
    display: grid;
    flex: 0 0 28px;
    width: 28px;
    height: 28px;
    place-items: center;
    margin-left: auto;
    border: 1px solid #e9eef3;
    border-radius: 50%;
    color: #8291a1;
    font-size: .75rem;
    transition: color .2s ease, border-color .2s ease, transform .2s ease;
}
.quick-action:hover .quick-action-arrow {
    transform: translate(2px, -2px);
    border-color: var(--action-color);
    color: var(--action-color);
}
.chat-message-row {
    display: flex;
    align-items: flex-start;
    gap: .8rem;
    padding: .85rem 0;
    border-bottom: 1px solid #edf2f6;
}
.chat-message-row:first-of-type { padding-top: 0; }
.chat-message-row:last-child { padding-bottom: 0; border-bottom: 0; }
.chat-message-avatar {
    display: grid;
    flex: 0 0 38px;
    width: 38px;
    height: 38px;
    place-items: center;
    border-radius: 12px;
    background: #eaf3fb;
    color: #2471c8;
}
.chat-message-body { flex: 1; min-width: 0; }
.chat-message-meta {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    gap: .75rem;
}
.msg-user { color: #173a53; font-size: .83rem; font-weight: 800; }
.msg-time { color: #8a98a8; font-size: .7rem; white-space: nowrap; }
.msg-preview {
    display: block;
    margin-top: .25rem;
    color: #637589;
    font-size: .78rem;
    line-height: 1.45;
    overflow-wrap: anywhere;
}
.voice-message-label {
    display: inline-flex;
    align-items: center;
    gap: .35rem;
    padding: .22rem .5rem;
    border-radius: 999px;
    background: #f2edff;
    color: #7048c8;
    font-size: .69rem;
    font-weight: 700;
}
.view-all-link {
    display: inline-flex;
    align-items: center;
    gap: .35rem;
    padding: .45rem .7rem;
    border: 1px solid #e5edf4;
    border-radius: 9px;
    color: #2471c8;
    font-size: .74rem;
    font-weight: 700;
    text-decoration: none;
    white-space: nowrap;
}
.view-all-link:hover { border-color: #b7d3f0; background: #f1f7ff; color: #175ba6; }
.admin-profile-summary {
    display: flex;
    align-items: center;
    gap: .8rem;
    padding: 1rem;
    border: 1px solid #21465e;
    border-radius: 14px;
    background: linear-gradient(130deg, #0b2a3e 0%, #174965 100%);
    color: #fff;
}
.admin-profile-icon {
    display: grid;
    flex: 0 0 44px;
    width: 44px;
    height: 44px;
    place-items: center;
    border: 1px solid rgba(255,255,255,.16);
    border-radius: 13px;
    background: rgba(255,255,255,.1);
    color: #f5b042;
    font-size: 1.2rem;
}
.admin-profile-copy { min-width: 0; }
.admin-profile-copy small {
    display: block;
    color: rgba(255,255,255,.7);
    font-size: .68rem;
    font-weight: 600;
}
.admin-profile-copy strong {
    display: block;
    margin-top: .12rem;
    color: #fff;
    font-size: .92rem;
    overflow-wrap: anywhere;
}
.admin-session-badge {
    display: inline-flex;
    align-items: center;
    gap: .35rem;
    margin-left: auto;
    padding: .35rem .55rem;
    border-radius: 999px;
    background: rgba(25, 135, 84, .2);
    color: #b7f0d1;
    font-size: .67rem;
    font-weight: 700;
    white-space: nowrap;
}
.admin-session-badge i { font-size: .55rem; }
.admin-info-list { margin-top: .8rem; }
.admin-info-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: .75rem;
    padding: .75rem .2rem;
    border-bottom: 1px solid #edf2f6;
    color: #65778a;
    font-size: .78rem;
}
.admin-info-row:last-child { border-bottom: 0; }
.admin-info-label { display: inline-flex; align-items: center; gap: .5rem; }
.admin-info-label i { color: #7890a4; }
.admin-info-row strong { color: #173a53; font-size: .76rem; text-align: right; }
.admin-info-note {
    display: flex;
    align-items: flex-start;
    gap: .5rem;
    margin: .7rem 0 0;
    padding: .65rem .75rem;
    border-radius: 10px;
    background: #f5f8fb;
    color: #718296;
    font-size: .7rem;
    line-height: 1.45;
}
.admin-info-note i { color: #2471c8; }
@media (prefers-reduced-motion: reduce) {
    .stat-card, .quick-action { transition: none; }
}
@media (max-width: 576px) {
    .stat-card { min-height: 172px; padding: 1rem; }
    .dashboard-panel { padding: 1rem; }
    .panel-heading-badge { display: none; }
    .quick-action { min-height: 84px; padding: .8rem; gap: .65rem; }
    .quick-action-icon { flex-basis: 40px; width: 40px; height: 40px; }
    .quick-action-arrow { flex-basis: 26px; width: 26px; height: 26px; }
    .chat-message-meta { align-items: flex-start; flex-direction: column; gap: .08rem; }
    .admin-session-badge { padding: .3rem .45rem; }
    .admin-info-row { align-items: flex-start; flex-direction: column; gap: .25rem; }
    .admin-info-row strong { text-align: left; }
}
</style>

<!-- STATS -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="stat-card stat-card-blue">
            <div class="stat-icon icon-blue"><i class="bi bi-people-fill"></i></div>
            <div class="stat-number"><?php echo $total_users; ?></div>
            <div class="stat-label">Total Users</div>
            <?php if ($new_this_month > 0): ?>
                <div class="stat-sub"><i class="bi bi-arrow-up"></i> <?php echo $new_this_month; ?> new this month</div>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card stat-card-green">
            <div class="stat-icon icon-green"><i class="bi bi-chat-dots-fill"></i></div>
            <div class="stat-number"><?php echo $total_messages; ?></div>
            <div class="stat-label">Chat Messages</div>
            <div class="stat-sub" style="color:#6c7a8a;"><?php echo $text_messages; ?> text · <?php echo $voice_messages; ?> voice</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card stat-card-gold">
            <div class="stat-icon icon-gold"><i class="bi bi-images"></i></div>
            <div class="stat-number">16</div>
            <div class="stat-label">Project Images</div>
            <div class="stat-sub" style="color:#6c7a8a;">Editable anytime</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card stat-card-purple">
            <div class="stat-icon icon-purple"><i class="bi bi-camera-video-fill"></i></div>
            <div class="stat-number"><?php echo $latest_video ? '1' : '0'; ?></div>
            <div class="stat-label">Progress Video</div>
            <div class="stat-sub" style="color:#6c7a8a;"><?php echo $latest_video ? 'Active' : 'None uploaded'; ?></div>
        </div>
    </div>
</div>

<!-- QUICK ACTIONS -->
<div class="panel dashboard-panel quick-actions-panel mb-4">
    <div class="dashboard-panel-heading">
        <div class="panel-heading-icon"><i class="bi bi-lightning-charge-fill"></i></div>
        <div class="panel-heading-copy">
            <h2 class="panel-heading-title">Quick Actions</h2>
            <p class="panel-heading-subtitle">Shortcuts to the tools you use most.</p>
        </div>
        <span class="panel-heading-badge">6 SHORTCUTS</span>
    </div>
    <div class="row g-3">
        <div class="col-md-4">
            <a href="admin_projects.php" class="quick-action quick-action-blue">
                <span class="quick-action-icon"><i class="bi bi-image-fill"></i></span>
                <span class="quick-action-copy">
                    <span class="quick-action-title">Change Project Pictures</span>
                    <span class="quick-action-description">Swap any of 16 project images</span>
                </span>
                <span class="quick-action-arrow"><i class="bi bi-arrow-up-right"></i></span>
            </a>
        </div>
        <div class="col-md-4">
            <a href="admin_projects.php#video" class="quick-action quick-action-purple">
                <span class="quick-action-icon"><i class="bi bi-camera-video-fill"></i></span>
                <span class="quick-action-copy">
                    <span class="quick-action-title">Manage Progress Video</span>
                    <span class="quick-action-description">Upload or delete video</span>
                </span>
                <span class="quick-action-arrow"><i class="bi bi-arrow-up-right"></i></span>
            </a>
        </div>
        <div class="col-md-4">
            <a href="admin_settings.php" class="quick-action quick-action-green">
                <span class="quick-action-icon"><i class="bi bi-credit-card-fill"></i></span>
                <span class="quick-action-copy">
                    <span class="quick-action-title">Update Donation Details</span>
                    <span class="quick-action-description">PayPal &amp; bank account</span>
                </span>
                <span class="quick-action-arrow"><i class="bi bi-arrow-up-right"></i></span>
            </a>
        </div>
        <div class="col-md-4">
            <a href="admin_users.php" class="quick-action quick-action-gold">
                <span class="quick-action-icon"><i class="bi bi-person-gear"></i></span>
                <span class="quick-action-copy">
                    <span class="quick-action-title">Manage Users</span>
                    <span class="quick-action-description">Edit, delete, promote</span>
                </span>
                <span class="quick-action-arrow"><i class="bi bi-arrow-up-right"></i></span>
            </a>
        </div>
        <div class="col-md-4">
            <a href="admin_chat.php" class="quick-action quick-action-teal">
                <span class="quick-action-icon"><i class="bi bi-chat-square-text-fill"></i></span>
                <span class="quick-action-copy">
                    <span class="quick-action-title">Moderate Chat</span>
                    <span class="quick-action-description">Remove bad messages</span>
                </span>
                <span class="quick-action-arrow"><i class="bi bi-arrow-up-right"></i></span>
            </a>
        </div>
        <div class="col-md-4">
            <a href="admin_settings.php#text" class="quick-action quick-action-slate">
                <span class="quick-action-icon"><i class="bi bi-pencil-square"></i></span>
                <span class="quick-action-copy">
                    <span class="quick-action-title">Edit Site Text</span>
                    <span class="quick-action-description">Hero, contact, footer</span>
                </span>
                <span class="quick-action-arrow"><i class="bi bi-arrow-up-right"></i></span>
            </a>
        </div>
    </div>
</div>

<!-- LATEST MESSAGES + ADMIN INFO -->
<div class="row g-4">
    <div class="col-lg-7">
        <div class="panel dashboard-panel activity-panel h-100">
            <div class="dashboard-panel-heading">
                <div class="panel-heading-icon panel-heading-icon-blue"><i class="bi bi-chat-dots-fill"></i></div>
                <div class="panel-heading-copy">
                    <h2 class="panel-heading-title">Latest Chat Messages</h2>
                    <p class="panel-heading-subtitle">Recent conversations from your community.</p>
                </div>
                <a href="admin_chat.php" class="view-all-link ms-auto">View all <i class="bi bi-arrow-right"></i></a>
            </div>
            <?php if (empty($latest_messages)): ?>
                <div class="text-center py-4">
                    <div class="panel-heading-icon panel-heading-icon-blue mx-auto mb-2"><i class="bi bi-chat-square"></i></div>
                    <p class="text-secondary small mb-0">No messages yet.</p>
                </div>
            <?php else: ?>
                <?php foreach ($latest_messages as $m): ?>
                    <div class="chat-message-row">
                        <div class="chat-message-avatar"><i class="bi bi-person-fill"></i></div>
                        <div class="chat-message-body">
                            <div class="chat-message-meta">
                                <span class="msg-user"><?php echo htmlspecialchars((string) ($m['user'] ?? 'Unknown'), ENT_QUOTES, 'UTF-8'); ?></span>
                                <span class="msg-time"><i class="bi bi-clock me-1"></i><?php echo htmlspecialchars((string) ($m['time'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                            <div class="msg-preview">
                                <?php
                                $preview = (string) ($m['message'] ?? '');
                                if (($m['type'] ?? '') === 'voice') {
                                    echo '<span class="voice-message-label"><i class="bi bi-mic-fill"></i> Voice message</span>';
                                } else {
                                    echo htmlspecialchars(mb_strimwidth($preview, 0, 90, '…'), ENT_QUOTES, 'UTF-8');
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="panel dashboard-panel admin-info-card h-100">
            <div class="dashboard-panel-heading">
                <div class="panel-heading-icon panel-heading-icon-slate"><i class="bi bi-person-check-fill"></i></div>
                <div class="panel-heading-copy">
                    <h2 class="panel-heading-title">Admin Info</h2>
                    <p class="panel-heading-subtitle">Account and session details.</p>
                </div>
            </div>
            <div class="admin-profile-summary">
                <div class="admin-profile-icon"><i class="bi bi-shield-lock-fill"></i></div>
                <div class="admin-profile-copy">
                    <small>Signed in as</small>
                    <strong><?php echo htmlspecialchars($admin_username ?? 'Admin', ENT_QUOTES, 'UTF-8'); ?></strong>
                </div>
                <span class="admin-session-badge"><i class="bi bi-circle-fill"></i> Active</span>
            </div>
            <div class="admin-info-list">
                <div class="admin-info-row">
                    <span class="admin-info-label"><i class="bi bi-clock-history"></i> Login time</span>
                    <strong><?php echo date('M j, Y · g:i A', $_SESSION['admin_login_time'] ?? time()); ?></strong>
                </div>
                <div class="admin-info-row">
                    <span class="admin-info-label"><i class="bi bi-shield-check"></i> Session status</span>
                    <strong>Authenticated</strong>
                </div>
            </div>
            <p class="admin-info-note"><i class="bi bi-info-circle-fill"></i><span>Your administrator session is active. Remember to log out when you are finished.</span></p>
        </div>
    </div>
</div>

<?php admin_page_close(); ?>