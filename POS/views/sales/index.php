<section class="panel">
    <div class="panel-head"><h3>Sales History</h3></div>
    <table class="table">
        <thead><tr><th>Transaction</th><th>Cashier</th><th>Method</th><th>Total</th><th>Date</th><th>Receipt</th></tr></thead>
        <tbody>
        <?php foreach ($sales as $sale): ?>
            <tr>
                <td><?= e($sale['transaction_id']) ?></td>
                <td><?= e($sale['cashier_name'] ?? 'System') ?></td>
                <td><?= e($sale['payment_method']) ?></td>
                <td><?= e(currency((float) $sale['total_amount'])) ?></td>
                <td><?= e($sale['created_at']) ?></td>
                <td><a href="<?= e(route('receipt', ['sale_id' => $sale['id']])) ?>">View</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
