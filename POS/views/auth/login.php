<div class="panel">
    <div class="panel-head">
        <h2>Admin Login</h2>
        <p>Managers sign in with email and password.</p>
    </div>
    <form method="post" class="form-grid">
        <input type="hidden" name="_csrf" value="<?= e($csrf) ?>">
        <label>
            <span>Email</span>
            <input type="email" name="email" value="<?= e(old('email')) ?>" required>
        </label>
        <label>
            <span>Password</span>
            <input type="password" name="password" required>
        </label>
        <button class="btn-primary" type="submit">Login</button>
    </form>
    <div class="auth-links">
        <a href="<?= e(route('register')) ?>">Create business account</a>
        <a href="<?= e(route('staff-login')) ?>">Cashier PIN login</a>
    </div>
</div>
