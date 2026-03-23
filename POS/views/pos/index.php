<section class="pos-layout">
    <div class="panel">
        <div class="panel-head"><h3>Product Browser</h3></div>
        <input class="search-input" type="search" id="productSearch" placeholder="Search products...">
        <div class="card-grid pos-grid" id="productGrid">
            <?php foreach ($products as $product): ?>
                <button
                    type="button"
                    class="product-tile"
                    data-product='<?= e(json_encode(["id" => (int) $product["id"], "name" => $product["name"], "price" => (float) $product["selling_price"]], JSON_HEX_APOS | JSON_HEX_QUOT)) ?>'
                >
                    <?php if (!empty($product['image_path'])): ?>
                        <img src="<?= e(asset($product['image_path'])) ?>" alt="<?= e($product['name']) ?>">
                    <?php endif; ?>
                    <span><?= e($product['name']) ?></span>
                    <strong><?= e(currency((float) $product['selling_price'])) ?></strong>
                </button>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="panel cart-panel">
        <div class="panel-head"><h3>Cart</h3></div>
        <form method="post" action="<?= e(route('pos.checkout')) ?>" id="checkoutForm" class="form-grid">
            <input type="hidden" name="_csrf" value="<?= e($csrf) ?>">
            <input type="hidden" name="cart_payload" id="cartPayload">
            <div id="cartItems" class="cart-items"></div>
            <label><span>Discount</span><input type="number" name="discount" id="discountInput" step="0.01" value="0"></label>
            <label><span>Payment method</span>
                <select name="payment_method">
                    <option>Cash</option>
                    <option>POS</option>
                    <option>Bank transfer</option>
                    <option>Mobile payment</option>
                </select>
            </label>
            <div class="totals">
                <div><span>Subtotal</span><strong id="subtotalValue"><?= e(currency(0)) ?></strong></div>
                <div><span>Total</span><strong id="totalValue"><?= e(currency(0)) ?></strong></div>
            </div>
            <button class="btn-primary full" type="submit">Checkout</button>
        </form>
    </div>
</section>
