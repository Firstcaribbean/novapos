<section class="panel">
    <div class="panel-head">
        <h3>Report Summary</h3>
        <div class="inline-actions">
            <a class="btn-secondary" href="<?= e(route('reports', ['range' => 'daily'])) ?>">Daily</a>
            <a class="btn-secondary" href="<?= e(route('reports', ['range' => 'weekly'])) ?>">Weekly</a>
            <a class="btn-secondary" href="<?= e(route('reports', ['range' => 'monthly'])) ?>">Monthly</a>
            <a class="btn-secondary" href="<?= e(route('reports.export', ['range' => $range, 'format' => 'excel'])) ?>">Export Excel</a>
            <a class="btn-secondary" href="<?= e(route('reports.export', ['range' => $range, 'format' => 'pdf'])) ?>">Export PDF</a>
        </div>
    </div>
    <div class="stats-grid">
        <article class="stat-card"><span>Transactions</span><strong><?= e((string) ($reports['transactions'] ?? 0)) ?></strong></article>
        <article class="stat-card"><span>Revenue</span><strong><?= e(currency((float) ($reports['revenue'] ?? 0))) ?></strong></article>
        <article class="stat-card"><span>Discounts</span><strong><?= e(currency((float) ($reports['discounts'] ?? 0))) ?></strong></article>
        <article class="stat-card"><span>Taxes</span><strong><?= e(currency((float) ($reports['taxes'] ?? 0))) ?></strong></article>
    </div>
</section>

<section class="content-grid">
    <div class="panel">
        <div class="panel-head"><h3>Cashier Performance</h3></div>
        <table class="table">
            <thead><tr><th>Cashier</th><th>Transactions</th><th>Sales</th></tr></thead>
            <tbody>
            <?php foreach ($cashierPerformance as $cashier): ?>
                <tr><td><?= e($cashier['name']) ?></td><td><?= e((string) $cashier['transactions']) ?></td><td><?= e(currency((float) $cashier['total_sales'])) ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="panel">
        <div class="panel-head"><h3>Product Performance</h3></div>
        <table class="table">
            <thead><tr><th>Product</th><th>Units</th><th>Revenue</th></tr></thead>
            <tbody>
            <?php foreach ($productPerformance as $product): ?>
                <tr><td><?= e($product['product_name']) ?></td><td><?= e((string) $product['units_sold']) ?></td><td><?= e(currency((float) $product['revenue'])) ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="content-grid">
    <div class="panel">
        <div class="panel-head"><h3>Expense Report</h3></div>
        <p>Total expense entries: <strong><?= e((string) $expenseSummary['entries']) ?></strong></p>
        <p>Total expense amount: <strong><?= e(currency((float) $expenseSummary['total_expenses'])) ?></strong></p>
    </div>
    <div class="panel">
        <div class="panel-head"><h3>Profit Summary</h3></div>
        <p>Total revenue: <strong><?= e(currency((float) $profitSummary['revenue'])) ?></strong></p>
        <p>Total expenses: <strong><?= e(currency((float) $profitSummary['expenses'])) ?></strong></p>
        <p>Net profit: <strong><?= e(currency((float) $profitSummary['net_profit'])) ?></strong></p>
    </div>
</section>
