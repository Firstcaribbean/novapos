<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? config('app.name')) ?></title>
    <link rel="stylesheet" href="<?= e(asset('assets/css/app.css')) ?>">
</head>
<body class="auth-shell">
    <main class="auth-layout">
        <section class="auth-brand">
            <div class="brand-card">
                <span class="eyebrow">Multi-tenant retail platform</span>
                <h1><?= e(config('app.name')) ?></h1>
                <p>Operate multiple independent businesses from a secure, mobile-first SaaS POS built for supermarkets, pharmacies, retail shops, and electronics stores.</p>
                <div class="feature-badges">
                    <span>Touch POS</span>
                    <span>Tenant Isolation</span>
                    <span>Live Inventory</span>
                    <span>Reports</span>
                </div>
                <?php if (!empty($authUser)): ?>
                    <div class="auth-session-links">
                        <a class="btn-secondary" href="<?= e(route('pos')) ?>">Back to POS</a>
                        <a class="btn-danger" href="<?= e(route('logout')) ?>">Logout</a>
                    </div>
                <?php endif; ?>
            </div>
        </section>
        <section class="auth-panel">
            <?php if ($message = flash('success')): ?>
                <div class="alert success"><?= e($message) ?></div>
            <?php endif; ?>
            <?php if ($message = flash('error')): ?>
                <div class="alert danger"><?= e($message) ?></div>
            <?php endif; ?>
            <?= $content ?>
        </section>
    </main>
</body>
</html>
