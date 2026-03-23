<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? config('app.name')) ?></title>
    <link rel="stylesheet" href="<?= e(asset('assets/css/app.css')) ?>">
</head>
<body>
    <?php $role = $authUser['role'] ?? 'guest'; ?>
    <div class="app-shell">
        <aside class="sidebar">
            <div class="sidebar-brand">
                <div>
                    <span class="eyebrow">Business Workspace</span>
                    <h2><?= e($authBusiness['name'] ?? config('app.name')) ?></h2>
                </div>
            </div>
            <nav class="nav-menu">
                <a href="<?= e(route('dashboard')) ?>">Dashboard</a>
                <a href="<?= e(route('pos')) ?>">POS</a>
                <?php if ($role === 'admin'): ?>
                    <a href="<?= e(route('products')) ?>">Products</a>
                    <a href="<?= e(route('inventory')) ?>">Inventory</a>
                    <a href="<?= e(route('expenses')) ?>">Expenses</a>
                    <a href="<?= e(route('sales')) ?>">Sales</a>
                    <a href="<?= e(route('reports')) ?>">Reports</a>
                    <a href="<?= e(route('users')) ?>">Users</a>
                    <a href="<?= e(route('settings')) ?>">Settings</a>
                <?php else: ?>
                    <a href="<?= e(route('sales')) ?>">Sales</a>
                <?php endif; ?>
                <a href="<?= e(route('logout')) ?>">Logout</a>
            </nav>
        </aside>
        <main class="main-content">
            <header class="topbar">
                <div>
                    <span class="eyebrow"><?= e(ucfirst($authUser['role'] ?? 'guest')) ?></span>
                    <h1><?= e($title ?? 'Workspace') ?></h1>
                </div>
                <div class="topbar-user">
                    <strong><?= e($authUser['name'] ?? 'User') ?></strong>
                    <span><?= e($authBusiness['name'] ?? '') ?></span>
                </div>
            </header>
            <?php if ($message = flash('success')): ?>
                <div class="alert success"><?= e($message) ?></div>
            <?php endif; ?>
            <?php if ($message = flash('error')): ?>
                <div class="alert danger"><?= e($message) ?></div>
            <?php endif; ?>
            <?= $content ?>
        </main>
    </div>
    <script src="<?= e(asset('assets/js/app.js')) ?>"></script>
</body>
</html>
