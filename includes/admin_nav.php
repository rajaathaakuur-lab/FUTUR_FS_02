<?php
$user = current_user();
$current = basename($_SERVER['PHP_SELF']);
?>
<aside class="admin-sidebar">
    <a class="brand" href="/PROJECT_02/admin/dashboard.php">Lead<span>Flow</span></a>
    <nav>
        <a class="<?= $current === 'dashboard.php' ? 'active' : '' ?>" href="/PROJECT_02/admin/dashboard.php">Dashboard</a>
        <a class="<?= in_array($current, ['leads.php', 'lead.php'], true) ? 'active' : '' ?>" href="/PROJECT_02/admin/leads.php">Leads</a>
        <a href="/PROJECT_02/index.php" target="_blank" rel="noopener">Public form</a>
    </nav>
    <div class="sidebar-foot">
        <span class="user-chip"><?= e($user['username'] ?? 'Admin') ?></span>
        <a class="btn btn-ghost btn-sm" href="/PROJECT_02/admin/logout.php">Sign out</a>
    </div>
</aside>
