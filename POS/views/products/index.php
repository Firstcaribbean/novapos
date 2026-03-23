<section class="content-grid product-page">
    <div class="panel">
        <div class="panel-head"><h3>Add Product</h3></div>
        <form method="post" action="<?= e(route('products.save')) ?>" enctype="multipart/form-data" class="form-grid">
            <input type="hidden" name="_csrf" value="<?= e($csrf) ?>">
            <label><span>Product name</span><input type="text" name="name" required></label>
            <label><span>Category</span>
                <select name="category_id">
                    <option value="">Select category</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= e((string) $category['id']) ?>"><?= e($category['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label><span>New category</span><input type="text" name="category_name"></label>
            <label><span>Product image</span><input type="file" name="image" accept="image/*"></label>
            <label><span>Cost price</span><input type="number" step="0.01" name="cost_price"></label>
            <label><span>Selling price</span><input type="number" step="0.01" name="selling_price" required></label>
            <label><span>Stock quantity</span><input type="number" name="stock_quantity" min="0" value="0"></label>
            <label><span>Low stock alert</span><input type="number" name="low_stock_alert" min="0" value="0"></label>
            <label class="full"><span>Description</span><textarea name="description"></textarea></label>
            <button class="btn-primary full" type="submit">Save Product</button>
        </form>
    </div>
    <div class="panel">
        <div class="panel-head"><h3>Product Catalog</h3></div>
        <div class="card-grid">
            <?php foreach ($products as $product): ?>
                <article class="product-card">
                    <?php if (!empty($product['image_path'])): ?>
                        <img src="<?= e(asset($product['image_path'])) ?>" alt="<?= e($product['name']) ?>">
                    <?php endif; ?>
                    <div>
                        <h4><?= e($product['name']) ?></h4>
                        <p><?= e($product['category_name'] ?? 'Uncategorized') ?></p>
                        <strong><?= e(currency((float) $product['selling_price'])) ?></strong>
                        <p>Stock: <?= e((string) $product['stock_quantity']) ?></p>
                    </div>
                    <form method="post" action="<?= e(route('products.delete')) ?>">
                        <input type="hidden" name="_csrf" value="<?= e($csrf) ?>">
                        <input type="hidden" name="product_id" value="<?= e((string) $product['id']) ?>">
                        <button class="btn-danger" type="submit">Delete</button>
                    </form>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
