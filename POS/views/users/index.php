<section class="content-grid">
    <div class="panel">
        <div class="panel-head"><h3>Create Staff Account</h3></div>
        <form method="post" action="<?= e(route('users.save')) ?>" class="form-grid">
            <input type="hidden" name="_csrf" value="<?= e($csrf) ?>">
            <label><span>Full name</span><input type="text" name="name" required></label>
            <label><span>Email</span><input type="email" name="email" required></label>
            <label><span>Phone</span><input type="text" name="phone" required></label>
            <button class="btn-primary full" type="submit">Create Staff</button>
        </form>
    </div>
    <div class="panel">
        <div class="panel-head"><h3>Team Members</h3></div>
        <table class="table">
            <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= e($user['name']) ?></td>
                    <td><?= e($user['email']) ?></td>
                    <td><?= e($user['phone']) ?></td>
                    <td><?= e($user['role']) ?></td>
                    <td><?= e($user['status']) ?></td>
                    <td>
                        <?php if ($user['role'] === 'cashier'): ?>
                            <form method="post" action="<?= e(route('users.reset-pin')) ?>">
                                <input type="hidden" name="_csrf" value="<?= e($csrf) ?>">
                                <input type="hidden" name="user_id" value="<?= e((string) $user['id']) ?>">
                                <button class="btn-secondary" type="submit">Reset PIN</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
