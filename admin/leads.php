<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/leads.php';
require_login();

$filters = [
    'status' => $_GET['status'] ?? '',
    'q'      => trim($_GET['q'] ?? ''),
];

$leads = fetch_leads($filters);
$success = flash('success');
$error = flash('error');
$pageTitle = 'Leads';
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
                <p class="eyebrow">Pipeline</p>
                <h1>All leads</h1>
                <p class="muted">Search, filter by status, and open a lead to update or add follow-ups.</p>
            </div>
        </header>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= e($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif; ?>

        <form class="filters" method="get" action="/PROJECT_02/admin/leads.php">
            <label class="search-field">
                <span class="sr-only">Search</span>
                <input type="search" name="q" value="<?= e($filters['q']) ?>" placeholder="Search name, email, source…">
            </label>
            <label>
                <span class="sr-only">Status</span>
                <select name="status">
                    <option value="">All statuses</option>
                    <option value="new" <?= $filters['status'] === 'new' ? 'selected' : '' ?>>New</option>
                    <option value="contacted" <?= $filters['status'] === 'contacted' ? 'selected' : '' ?>>Contacted</option>
                    <option value="converted" <?= $filters['status'] === 'converted' ? 'selected' : '' ?>>Converted</option>
                </select>
            </label>
            <button type="submit" class="btn btn-secondary">Apply</button>
            <?php if ($filters['q'] !== '' || $filters['status'] !== ''): ?>
                <a class="btn btn-ghost" href="/PROJECT_02/admin/leads.php">Clear</a>
            <?php endif; ?>
        </form>

        <section class="panel">
            <div class="panel-head">
                <h2><?= count($leads) ?> lead<?= count($leads) === 1 ? '' : 's' ?></h2>
            </div>

            <?php if (empty($leads)): ?>
                <p class="empty">No leads match your filters.</p>
            <?php else: ?>
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Source</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th>Updated</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($leads as $lead): ?>
                                <tr>
                                    <td><a href="/PROJECT_02/admin/lead.php?id=<?= (int) $lead['id'] ?>"><?= e($lead['name']) ?></a></td>
                                    <td><?= e($lead['email']) ?></td>
                                    <td><?= e($lead['source']) ?></td>
                                    <td><span class="badge badge-<?= e($lead['status']) ?>"><?= e(status_label($lead['status'])) ?></span></td>
                                    <td title="<?= e($lead['created_at']) ?>"><?= e(time_ago($lead['created_at'])) ?></td>
                                    <td title="<?= e($lead['updated_at']) ?>"><?= e(time_ago($lead['updated_at'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </main>
    <script src="/PROJECT_02/assets/js/app.js"></script>
</body>
</html>
