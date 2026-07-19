<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/leads.php';

$success = flash('success');
$error = flash('error');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        flash('error', 'Invalid request. Please try again.');
        header('Location: /PROJECT_02/index.php');
        exit;
    }

    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $source  = trim($_POST['source'] ?? 'Website Contact Form');

    if ($name === '' || $email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash('error', 'Please provide a valid name and email.');
        header('Location: /PROJECT_02/index.php');
        exit;
    }

    try {
        create_lead([
            'name'    => $name,
            'email'   => $email,
            'phone'   => $phone !== '' ? $phone : null,
            'source'  => $source !== '' ? $source : 'Website Contact Form',
            'message' => $message !== '' ? $message : null,
            'status'  => 'new',
        ]);
        flash('success', 'Thanks! Your message was received. We will get back to you soon.');
    } catch (Throwable $e) {
        flash('error', 'Something went wrong. Please try again later.');
    }

    header('Location: /PROJECT_02/index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LeadFlow — Get in Touch</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,700&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/PROJECT_02/assets/css/style.css">
</head>
<body class="page-public">
    <div class="public-shell">
        <header class="public-nav">
            <a class="brand" href="/PROJECT_02/index.php">Lead<span>Flow</span></a>
            <a class="nav-link" href="/PROJECT_02/admin/login.php">Admin</a>
        </header>

        <main class="public-hero">
            <div class="hero-copy">
                <p class="eyebrow">Client intake</p>
                <h1 class="brand-hero">LeadFlow</h1>
                <p class="lede">Tell us about your project. Your inquiry becomes a tracked lead in our CRM — so nothing slips through the cracks.</p>
            </div>

            <form class="contact-form" method="post" action="/PROJECT_02/index.php" novalidate>
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

                <?php if ($success): ?>
                    <div class="alert alert-success" role="status"><?= e($success) ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert alert-error" role="alert"><?= e($error) ?></div>
                <?php endif; ?>

                <div class="field-row">
                    <label>
                        <span>Full name</span>
                        <input type="text" name="name" required maxlength="120" placeholder="Jane Cooper" autocomplete="name">
                    </label>
                    <label>
                        <span>Email</span>
                        <input type="email" name="email" required maxlength="120" placeholder="jane@company.com" autocomplete="email">
                    </label>
                </div>

                <div class="field-row">
                    <label>
                        <span>Phone <em>(optional)</em></span>
                        <input type="tel" name="phone" maxlength="40" placeholder="+91 98765 43210" autocomplete="tel">
                    </label>
                    <label>
                        <span>How did you find us?</span>
                        <select name="source">
                            <option value="Website Contact Form">Website</option>
                            <option value="Referral">Referral</option>
                            <option value="LinkedIn">LinkedIn</option>
                            <option value="Instagram">Instagram</option>
                            <option value="Google">Google</option>
                            <option value="Other">Other</option>
                        </select>
                    </label>
                </div>

                <label>
                    <span>Message</span>
                    <textarea name="message" rows="4" maxlength="2000" placeholder="What are you looking to build?"></textarea>
                </label>

                <button type="submit" class="btn btn-primary">Send inquiry</button>
            </form>
        </main>
    </div>
    <script src="/PROJECT_02/assets/js/app.js"></script>
</body>
</html>
