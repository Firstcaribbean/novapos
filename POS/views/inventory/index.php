<section class="content-grid">
    <div class="panel">
        <div class="panel-head"><h3>Manual Adjustment</h3></div>
        <form method="post" action="<?= e(route('inventory.adjust')) ?>" class="form-grid">
            <input type="hidden" name="_csrf" value="<?= e($csrf) ?>">
            <label><span>Product</span>
                <select name="product_id" required>
                    <option value="">Select product</option>
                    <?php foreach ($products as $product): ?>
                        <option value="<?= e((string) $product['id']) ?>"><?= e($product['name']) ?> (<?= e((string) $product['stock_quantity']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label><span>Adjustment type</span>
                <select name="change_type">
                    <option value="addition">Addition</option>
                    <option value="deduction">Deduction</option>
                </select>
            </label>
            <label><span>Quantity</span><input type="number" name="quantity" min="1" required></label>
            <label class="full"><span>Note</span><textarea name="note"></textarea></label>
            <button class="btn-primary full" type="submit">Update Stock</button>
        </form>
    </div>
    <div class="panel">
        <div class="panel-head"><h3>Bulk Import</h3></div>
        <form method="post" action="<?= e(route('inventory.import')) ?>" enctype="multipart/form-data" class="form-grid">
            <input type="hidden" name="_csrf" value="<?= e($csrf) ?>">
            <label class="full"><span>CSV file</span><input type="file" name="inventory_file" accept=".csv" required></label>
            <button class="btn-secondary full" type="submit">Import Inventory</button>
        </form>
        <p class="muted">Expected columns: <code>product_name,stock_quantity</code></p>
    </div>
</section>

<section class="panel">
    <div class="panel-head"><h3>Adjustment Logs</h3></div>
    <table class="table">
        <thead><tr><th>Product</th><th>Type</th><th>Quantity</th><th>Note</th><th>By</th><th>Date</th></tr></thead>
        <tbody>
        <?php foreach ($logs as $log): ?>
            <tr>
                <td><?= e($log['product_name']) ?></td>
                <td><?= e($log['change_type']) ?></td>
                <td><?= e((string) $log['quantity']) ?></td>
                <td><?= e($log['note']) ?></td>
                <td><?= e($log['user_name'] ?? 'System') ?></td>
                <td><?= e($log['created_at']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
