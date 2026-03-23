<section class="stats-grid">
    <article class="stat-card"><span>Sales Today</span><strong><?= e(currency((float) ($stats['today_sales'] ?? 0))) ?></strong></article>
    <article class="stat-card"><span>Sales This Week</span><strong><?= e(currency((float) ($stats['week_sales'] ?? 0))) ?></strong></article>
    <article class="stat-card"><span>Sales This Month</span><strong><?= e(currency((float) ($stats['month_sales'] ?? 0))) ?></strong></article>
    <article class="stat-card"><span>Transactions</span><strong><?= e((string) ($stats['transactions'] ?? 0)) ?></strong></article>
</section>

<section class="content-grid">
    <div class="panel">
        <div class="panel-head"><h3>Best Sellers</h3></div>
        <table class="table">
            <thead><tr><th>Product</th><th>Units Sold</th></tr></thead>
            <tbody>
            <?php foreach ($bestSellers as $item): ?>
                <tr><td><?= e($item['name']) ?></td><td><?= e($item['total_quantity']) ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="panel">
        <div class="panel-head"><h3>Low Stock Alerts</h3></div>
        <table class="table">
            <thead><tr><th>Product</th><th>Stock</th><th>Alert</th></tr></thead>
            <tbody>
            <?php foreach ($lowStock as $item): ?>
                <tr><td><?= e($item['name']) ?></td><td><?= e($item['stock_quantity']) ?></td><td><?= e($item['low_stock_alert']) ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="panel">
    <div class="panel-head"><h3>Recent Sales</h3></div>
    <table class="table">
        <thead><tr><th>Transaction</th><th>Cashier</th><th>Method</th><th>Amount</th><th>Date</th></tr></thead>
        <tbody>
        <?php foreach ($recentSales as $sale): ?>
            <tr>
                <td><?= e($sale['transaction_id']) ?></td>
                <td><?= e($sale['cashier_name'] ?? 'System') ?></td>
                <td><?= e($sale['payment_method']) ?></td>
                <td><?= e(currency((float) $sale['total_amount'])) ?></td>
                <td><?= e($sale['created_at']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
