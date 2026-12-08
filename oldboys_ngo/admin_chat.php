<?php
require_once __DIR__ . '/admin_auth.php';
admin_require_login();

$chat_file = __DIR__ . '/chat_messages.json';
$messages = [];
if (is_file($chat_file)) {
    $decoded = json_decode((string) file_get_contents($chat_file), true);
    $messages = is_array($decoded) ? $decoded : [];
}

$message = '';
$message_type = 'success';
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!admin_csrf_verify()) {
        $message = 'Security token mismatch. Please try again.';
        $message_type = 'danger';
    } else {
        $delete_id = trim((string) ($_POST['delete_id'] ?? ''));
        if ($delete_id === '') {
            $message = 'Select a message to delete.';
            $message_type = 'danger';
        } else {
            $deleted = false;
            $deleted_audio = '';
            $remaining = [];
            foreach ($messages as $chat_message) {
                if ((string) ($chat_message['id'] ?? '') === $delete_id) {
                    $deleted = true;
                    $audio_url = (string) ($chat_message['audio_url'] ?? '');
                    if ($audio_url !== '' && strpos($audio_url, 'uploads/') === 0) $deleted_audio = __DIR__ . '/' . str_replace('/', DIRECTORY_SEPARATOR, $audio_url);
                    continue;
                }
                $remaining[] = $chat_message;
            }
            if (!$deleted) {
                $message = 'Message not found. Refresh and try again.';
                $message_type = 'danger';
            } elseif (file_put_contents($chat_file, json_encode($remaining, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX) === false) {
                $message = 'The message could not be deleted. Check file permissions.';
                $message_type = 'danger';
            } else {
                if ($deleted_audio !== '' && is_file($deleted_audio)) unlink($deleted_audio);
                $deleted_ids_file = __DIR__ . '/chat_deleted.json';
                $deleted_ids = is_file($deleted_ids_file) ? json_decode((string) file_get_contents($deleted_ids_file), true) : [];
                $deleted_ids = is_array($deleted_ids) ? $deleted_ids : [];
                if (!in_array($delete_id, $deleted_ids, true)) {
                    $deleted_ids[] = $delete_id;
                    file_put_contents($deleted_ids_file, json_encode($deleted_ids, JSON_PRETTY_PRINT), LOCK_EX);
                }
                $messages = $remaining;
                $message = 'Message deleted successfully.';
            }
        }
    }
}

$search = trim((string) ($_GET['search'] ?? ''));
$type_filter = (string) ($_GET['type'] ?? 'all');
if (!in_array($type_filter, ['all', 'text', 'voice'], true)) $type_filter = 'all';
$filtered_messages = array_values(array_filter($messages, static function (array $chat_message) use ($search, $type_filter): bool {
    if ($type_filter !== 'all' && ($chat_message['type'] ?? 'text') !== $type_filter) return false;
    if ($search === '') return true;
    return stripos((string) ($chat_message['user'] ?? ''), $search) !== false || stripos((string) ($chat_message['message'] ?? ''), $search) !== false;
}));
$filtered_messages = array_reverse($filtered_messages);

admin_page_open('Chat Moderation', 'chat', '<i class="bi bi-chat-dots-fill me-2" style="color:#f5b042;"></i>Chat Moderation', $admin_username);
?>
<style>
.moderation-toolbar { background:#fff; border:1px solid #e7edf3; border-radius:14px; padding:1rem; }
.message-card { background:#fff; border:1px solid #e7edf3; border-radius:12px; padding:1rem; }
.message-card .message-meta { color:#6c7a8a; font-size:.78rem; }
.message-card .message-body { color:#243746; white-space:pre-wrap; overflow-wrap:anywhere; margin:.5rem 0; }
.message-card .voice-player { width:100%; max-width:360px; height:38px; }
.message-type { display:inline-block; border-radius:999px; padding:.2rem .55rem; font-size:.65rem; font-weight:800; text-transform:uppercase; }
.message-type-text { background:#e7f1ff; color:#2471c8; } .message-type-voice { background:#fff3d8; color:#9a6700; }
</style>
<?php if ($message): ?><div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show rounded-3" role="alert"><?php echo htmlspecialchars($message); ?><button type="button" class="btn-close" aria-label="Close" onclick="this.parentElement.remove();"></button></div><?php endif; ?>
<div class="moderation-toolbar mb-4">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-7"><label class="form-label">Search messages or members</label><input class="form-control" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search by member or message"></div>
        <div class="col-md-3"><label class="form-label">Message type</label><select class="form-select" name="type"><option value="all"<?php echo $type_filter === 'all' ? ' selected' : ''; ?>>All messages</option><option value="text"<?php echo $type_filter === 'text' ? ' selected' : ''; ?>>Text only</option><option value="voice"<?php echo $type_filter === 'voice' ? ' selected' : ''; ?>>Voice only</option></select></div>
        <div class="col-md-2"><button class="btn btn-dark w-100" type="submit"><i class="bi bi-search me-1"></i>Filter</button></div>
    </form>
</div>
<div class="d-flex justify-content-between align-items-center mb-3"><h2 class="h5 mb-0" style="color:#0b2a3e;">Messages</h2><span class="small text-secondary"><?php echo count($filtered_messages); ?> shown / <?php echo count($messages); ?> total</span></div>
<?php if (!$filtered_messages): ?>
    <div class="panel text-center text-secondary">No messages match your filter.</div>
<?php else: ?>
    <div class="row g-3">
        <?php foreach ($filtered_messages as $chat_message): $chat_id = (string) ($chat_message['id'] ?? ''); $chat_type = ($chat_message['type'] ?? 'text') === 'voice' ? 'voice' : 'text'; ?>
            <div class="col-12"><article class="message-card">
                <div class="d-flex justify-content-between align-items-start gap-3"><div><strong style="color:#0b2a3e;"><?php echo htmlspecialchars($chat_message['user'] ?? 'Unknown'); ?></strong><span class="message-meta ms-2"><?php echo htmlspecialchars($chat_message['time'] ?? ''); ?></span></div><span class="message-type message-type-<?php echo $chat_type; ?>"><?php echo $chat_type; ?></span></div>
                <div class="message-body"><?php echo htmlspecialchars($chat_message['message'] ?? ''); ?></div>
                <?php if ($chat_type === 'voice' && !empty($chat_message['audio_url'])): ?><audio class="voice-player" controls preload="metadata" src="<?php echo htmlspecialchars($chat_message['audio_url']); ?>"></audio><?php endif; ?>
                <div class="d-flex justify-content-between align-items-center mt-2"><span class="message-meta">Sequence <?php echo (int) ($chat_message['sequence'] ?? 0); ?></span><form method="POST" onsubmit="return confirm('Delete this message permanently?');"><?php echo admin_csrf_field(); ?><input type="hidden" name="delete_id" value="<?php echo htmlspecialchars($chat_id); ?>"><button class="btn btn-sm btn-outline-danger" type="submit"><i class="bi bi-trash me-1"></i>Delete</button></form></div>
            </article></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php admin_page_close(); ?>
