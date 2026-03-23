<div class="panel">
    <div class="panel-head">
        <h2>Register Business</h2>
        <p>Create an isolated POS workspace for your shop.</p>
    </div>
    <form method="post" enctype="multipart/form-data" class="form-grid two-column">
        <input type="hidden" name="_csrf" value="<?= e($csrf) ?>">
        <label><span>Business name</span><input type="text" name="business_name" value="<?= e(old('business_name')) ?>" required></label>
        <label><span>Owner name</span><input type="text" name="owner_name" value="<?= e(old('owner_name')) ?>" required></label>
        <label><span>Email</span><input type="email" name="email" value="<?= e(old('email')) ?>" required></label>
        <label><span>Phone number</span><input type="text" name="phone" value="<?= e(old('phone')) ?>" required></label>
        <label><span>Password</span><input type="password" name="password" required></label>
        <label><span>Business logo</span><input type="file" name="business_logo" accept="image/*"></label>
        <label class="full"><span>Business address</span><textarea name="address" required><?= e(old('address')) ?></textarea></label>
        <button class="btn-primary full" type="submit">Create Account</button>
    </form>
    <div class="auth-links">
        <a href="<?= e(route('login')) ?>">Back to admin login</a>
    </div>
</div>
