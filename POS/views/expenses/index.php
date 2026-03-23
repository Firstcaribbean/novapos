<section class="content-grid">
    <div class="panel">
        <div class="panel-head"><h3>Record Expense</h3></div>
        <form method="post" action="<?= e(route('expenses.save')) ?>" class="form-grid">
            <input type="hidden" name="_csrf" value="<?= e($csrf) ?>">
            <label><span>Expense name</span><input type="text" name="name" required></label>
            <label><span>Amount</span><input type="number" step="0.01" name="amount" required></label>
            <label><span>Date</span><input type="date" name="expense_date" required></label>
            <label class="full"><span>Description</span><textarea name="description"></textarea></label>
            <button class="btn-primary full" type="submit">Save Expense</button>
        </form>
    </div>
    <div class="panel">
        <div class="panel-head"><h3>Expense Summary</h3></div>
        <div class="stats-grid single">
            <article class="stat-card"><span>Total Entries</span><strong><?= e((string) ($summary['total_expenses'] ?? 0)) ?></strong></article>
            <article class="stat-card"><span>Total Amount</span><strong><?= e(currency((float) ($summary['total_amount'] ?? 0))) ?></strong></article>
        </div>
    </div>
</section>

<section class="panel">
    <div class="panel-head"><h3>Expenses</h3></div>
    <table class="table">
        <thead><tr><th>Name</th><th>Amount</th><th>Date</th><th>Description</th></tr></thead>
        <tbody>
        <?php foreach ($expenses as $expense): ?>
            <tr>
                <td><?= e($expense['name']) ?></td>
                <td><?= e(currency((float) $expense['amount'])) ?></td>
                <td><?= e($expense['expense_date']) ?></td>
                <td><?= e($expense['description']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
