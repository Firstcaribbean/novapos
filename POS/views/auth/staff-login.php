<div class="panel">
    <div class="panel-head">
        <h2>Staff PIN Login</h2>
        <p>Cashiers sign in using the business email and their secure PIN.</p>
    </div>
    <form method="post" class="form-grid">
        <input type="hidden" name="_csrf" value="<?= e($csrf) ?>">
        <label>
            <span>Business email</span>
            <input type="email" name="business_email" value="<?= e(old('business_email')) ?>" required>
        </label>
        <label>
            <span>4-digit PIN</span>
            <input type="password" name="pin" inputmode="numeric" maxlength="4" pattern="\d{4}" required>
        </label>
        <button class="btn-primary" type="submit">Start Selling</button>
    </form>
    <div class="auth-links">
        <a href="<?= e(route('login')) ?>">Admin login</a>
        <a href="<?= e(route('register')) ?>">Register business</a>
    </div>
</div>
