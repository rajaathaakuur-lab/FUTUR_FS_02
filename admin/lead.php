<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/leads.php';
require_login();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$lead = $id > 0 ? fetch_lead($id) : null;

if (!$lead) {
    flash('error', 'Lead not found.');
    header('Location: /PROJECT_02/admin/leads.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        flash('error', 'Invalid request.');
        header('Location: /PROJECT_02/admin/lead.php?id=' . $id);
        exit;
    }

    $action = $_POST['action'] ?? '';

    if ($action === 'status') {
        $status = $_POST['status'] ?? '';
        if (update_lead_status($id, $status)) {
            flash('success', 'Status updated to ' . status_label($status) . '.');
        } else {
            flash('error', 'Could not update status.');
        }
    } elseif ($action === 'note') {
        $content = trim($_POST['content'] ?? '');
        if ($content === '') {
            flash('error', 'Note cannot be empty.');
        } else {
            add_note($id, $content, current_user()['id'] ?? null);
            flash('success', 'Follow-up note added.');
        }
    } elseif ($action === 'delete') {
        delete_lead($id);
        flash('success', 'Lead deleted.');
        header('Location: /PROJECT_02/admin/leads.php');
        exit;
    }

    header('Location: /PROJECT_02/admin/lead.php?id=' . $id);
    exit;
}

$notes = fetch_notes($id);
$success = flash('success');
$error = flash('error');
$pageTitle = $lead['name'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> — LeadFlow</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,700&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/PROJECT_02/assets/css/style.css">
</head>
<body class="page-admin">
    <?php include __DIR__ . '/../includes/admin_nav.php'; ?>

    <main class="admin-main">
        <header class="page-header">
            <div>
                <p class="eyebrow"><a href="/PROJECT_02/admin/leads.php">← Leads</a></p>
                <h1><?= e($lead['name']) ?></h1>
                <p class="muted">
                    <?= e($lead['email']) ?>
                    <?php if (!empty($lead['phone'])): ?> · <?= e($lead['phone']) ?><?php endif; ?>
                </p>
            </div>
            <span class="badge badge-lg badge-<?= e($lead['status']) ?>"><?= e(status_label($lead['status'])) ?></span>
        </header>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= e($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif; ?>

        <div class="detail-grid">
            <section class="panel">
                <div class="panel-head"><h2>Lead details</h2></div>
                <dl class="detail-list">
                    <div><dt>Source</dt><dd><?= e($lead['source']) ?></dd></div>
                    <div><dt>Created</dt><dd><?= e(date('M j, Y · g:i A', strtotime($lead['created_at']))) ?></dd></div>
                    <div><dt>Updated</dt><dd><?= e(date('M j, Y · g:i A', strtotime($lead['updated_at']))) ?></dd></div>
                    <div class="full"><dt>Message</dt><dd><?= $lead['message'] ? nl2br(e($lead['message'])) : '<em class="muted">No message</em>' ?></dd></div>
                </dl>

                <form method="post" class="status-form">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="status">
                    <label>
                        <span>Update status</span>
                        <div class="inline-controls">
                            <select name="status">
                                <option value="new" <?= $lead['status'] === 'new' ? 'selected' : '' ?>>New</option>
                                <option value="contacted" <?= $lead['status'] === 'contacted' ? 'selected' : '' ?>>Contacted</option>
                                <option value="converted" <?= $lead['status'] === 'converted' ? 'selected' : '' ?>>Converted</option>
                            </select>
                            <button type="submit" class="btn btn-primary">Save status</button>
                        </div>
                    </label>
                </form>

                <form method="post" class="danger-zone" onsubmit="return confirm('Delete this lead permanently?');">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="delete">
                    <button type="submit" class="btn btn-danger">Delete lead</button>
                </form>
            </section>

            <section class="panel">
                <div class="panel-head"><h2>Follow-up notes</h2></div>

                <form method="post" class="note-form">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="note">
                    <label>
                        <span>Add a note</span>
                        <textarea name="content" rows="3" required maxlength="2000" placeholder="Called, left voicemail… Next step: send proposal."></textarea>
                    </label>
                    <button type="submit" class="btn btn-secondary">Add note</button>
                </form>

                <?php if (empty($notes)): ?>
                    <p class="empty">No follow-ups yet. Log the first touch here.</p>
                <?php else: ?>
                    <ul class="notes-list">
                        <?php foreach ($notes as $note): ?>
                            <li>
                                <p><?= nl2br(e($note['content'])) ?></p>
                                <footer>
                                    <span><?= e($note['username'] ?? 'Admin') ?></span>
                                    <time datetime="<?= e($note['created_at']) ?>"><?= e(time_ago($note['created_at'])) ?></time>
                                </footer>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </section>
        </div>
    </main>
    <script src="/PROJECT_02/assets/js/app.js"></script>
</body>
</html>
