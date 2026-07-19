<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/leads.php';
require_login();

$user = current_user();
$stats = get_lead_stats();
$recent = fetch_leads();
$recent = array_slice($recent, 0, 6);
$pageTitle = 'Dashboard';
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
                <p class="eyebrow">Overview</p>
                <h1>Welcome back, <?= e($user['username']) ?></h1>
                <p class="muted">See new leads fast, track follow-ups, and watch conversions climb.</p>
            </div>
            <a class="btn btn-primary" href="/PROJECT_02/admin/leads.php">View all leads</a>
        </header>

        <section class="stats-grid" aria-label="Lead analytics">
            <article class="stat-tile">
                <span class="stat-label">Total leads</span>
                <strong class="stat-value" data-count="<?= (int) $stats['total'] ?>">0</strong>
            </article>
            <article class="stat-tile accent-new">
                <span class="stat-label">New today</span>
                <strong class="stat-value" data-count="<?= (int) $stats['today'] ?>">0</strong>
            </article>
            <article class="stat-tile accent-contact">
                <span class="stat-label">Contacted</span>
                <strong class="stat-value" data-count="<?= (int) $stats['contacted'] ?>">0</strong>
            </article>
            <article class="stat-tile accent-win">
                <span class="stat-label">Converted</span>
                <strong class="stat-value" data-count="<?= (int) $stats['converted'] ?>">0</strong>
                <span class="stat-sub"><?= e((string) $stats['rate']) ?>% conversion rate</span>
            </article>
        </section>

        <section class="panel">
            <div class="panel-head">
                <h2>Recent leads</h2>
                <a href="/PROJECT_02/admin/leads.php?status=new">Filter: new only</a>
            </div>

            <?php if (empty($recent)): ?>
                <p class="empty">No leads yet. Share your contact form to start capturing inquiries.</p>
            <?php else: ?>
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Source</th>
                                <th>Status</th>
                                <th>Received</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent as $lead): ?>
                                <tr>
                                    <td><a href="/PROJECT_02/admin/lead.php?id=<?= (int) $lead['id'] ?>"><?= e($lead['name']) ?></a></td>
                                    <td><?= e($lead['email']) ?></td>
                                    <td><?= e($lead['source']) ?></td>
                                    <td><span class="badge badge-<?= e($lead['status']) ?>"><?= e(status_label($lead['status'])) ?></span></td>
                                    <td title="<?= e($lead['created_at']) ?>"><?= e(time_ago($lead['created_at'])) ?></td>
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
