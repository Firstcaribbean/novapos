<?php if (!$receipt): ?>
    <div class="panel"><p>Receipt not found.</p></div>
<?php else: ?>
    <div class="receipt-sheet">
        <div class="receipt-head">
            <h1><?= e($receipt['business_name']) ?></h1>
            <p><?= e($receipt['address']) ?></p>
        </div>
        <div class="receipt-meta">
            <span>Transaction: <?= e($receipt['transaction_id']) ?></span>
            <span>Date: <?= e($receipt['created_at']) ?></span>
            <span>Cashier: <?= e($receipt['cashier_name'] ?? 'System') ?></span>
        </div>
        <table class="table receipt-table">
            <thead><tr><th>Item</th><th>Qty</th><th>Price</th><th>Total</th></tr></thead>
            <tbody>
            <?php foreach ($receipt['items'] as $item): ?>
                <tr>
                    <td><?= e($item['product_name']) ?></td>
                    <td><?= e((string) $item['quantity']) ?></td>
                    <td><?= e(currency((float) $item['unit_price'], $receipt['currency'] ?? '₦')) ?></td>
                    <td><?= e(currency((float) $item['line_total'], $receipt['currency'] ?? '₦')) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <div class="receipt-totals">
            <p>Subtotal: <?= e(currency((float) $receipt['subtotal'], $receipt['currency'] ?? '₦')) ?></p>
            <p>Discount: <?= e(currency((float) $receipt['discount_amount'], $receipt['currency'] ?? '₦')) ?></p>
            <p>Tax: <?= e(currency((float) $receipt['tax_amount'], $receipt['currency'] ?? '₦')) ?></p>
            <h3>Total: <?= e(currency((float) $receipt['total_amount'], $receipt['currency'] ?? '₦')) ?></h3>
            <p>Payment: <?= e($receipt['payment_method']) ?></p>
        </div>
        <footer class="receipt-footer"><?= e($receipt['receipt_footer'] ?? 'Thank you for your purchase.') ?></footer>
        <div class="receipt-actions">
            <button class="btn-primary" onclick="window.print()">Print Receipt</button>
            <a class="btn-secondary" href="<?= e(route('sales')) ?>">Back to Sales</a>
        </div>
    </div>
<?php endif; ?>
