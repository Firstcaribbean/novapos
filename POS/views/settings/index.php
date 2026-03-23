<section class="panel">
    <div class="panel-head"><h3>Business Settings</h3></div>
    <form method="post" action="<?= e(route('settings.save')) ?>" enctype="multipart/form-data" class="form-grid two-column">
        <input type="hidden" name="_csrf" value="<?= e($csrf) ?>">
        <label><span>Business name</span><input type="text" name="business_name" value="<?= e($settings['name'] ?? '') ?>" required></label>
        <label><span>Phone number</span><input type="text" name="phone" value="<?= e($settings['phone'] ?? '') ?>" required></label>
        <label><span>Currency</span><input type="text" name="currency" value="<?= e($settings['currency'] ?? '₦') ?>" required></label>
        <label><span>Tax percentage</span><input type="number" step="0.01" name="tax_percentage" value="<?= e((string) ($settings['tax_percentage'] ?? 0)) ?>" required></label>
        <label><span>Business logo</span><input type="file" name="logo" accept="image/*"></label>
        <label><span>Current logo</span><input type="text" value="<?= e($settings['logo_path'] ?? 'No logo uploaded') ?>" disabled></label>
        <label class="full"><span>Address</span><textarea name="address" required><?= e($settings['address'] ?? '') ?></textarea></label>
        <label class="full"><span>Receipt footer message</span><textarea name="receipt_footer" required><?= e($settings['receipt_footer'] ?? 'Thank you for your purchase.') ?></textarea></label>
        <button class="btn-primary full" type="submit">Save Settings</button>
    </form>
</section>
