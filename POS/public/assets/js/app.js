const productGrid = document.getElementById('productGrid');
const productSearch = document.getElementById('productSearch');
const cartItems = document.getElementById('cartItems');
const subtotalValue = document.getElementById('subtotalValue');
const totalValue = document.getElementById('totalValue');
const cartPayload = document.getElementById('cartPayload');
const discountInput = document.getElementById('discountInput');

const cart = [];

function formatMoney(amount) {
  return new Intl.NumberFormat('en-NG', { style: 'currency', currency: 'NGN' }).format(amount);
}

function renderCart() {
  if (!cartItems) return;

  cartItems.innerHTML = '';
  let subtotal = 0;

  cart.forEach((item, index) => {
    subtotal += item.price * item.quantity;
    const row = document.createElement('div');
    row.className = 'cart-row';
    row.innerHTML = `
      <div>
        <strong>${item.name}</strong>
        <div>${formatMoney(item.price)} x ${item.quantity}</div>
      </div>
      <div class="cart-row-actions">
        <button type="button" class="btn-secondary" data-action="minus" data-index="${index}">-</button>
        <button type="button" class="btn-secondary" data-action="plus" data-index="${index}">+</button>
        <button type="button" class="btn-danger" data-action="remove" data-index="${index}">x</button>
      </div>
    `;
    cartItems.appendChild(row);
  });

  const discount = Number(discountInput?.value || 0);
  const total = Math.max(0, subtotal - discount);

  if (subtotalValue) subtotalValue.textContent = formatMoney(subtotal);
  if (totalValue) totalValue.textContent = formatMoney(total);
  if (cartPayload) cartPayload.value = JSON.stringify(cart);
}

if (productGrid) {
  productGrid.addEventListener('click', (event) => {
    const tile = event.target.closest('.product-tile');
    if (!tile) return;

    const product = JSON.parse(tile.dataset.product);
    const existing = cart.find(item => item.id === product.id);

    if (existing) {
      existing.quantity += 1;
    } else {
      cart.push({ ...product, quantity: 1 });
    }

    renderCart();
  });
}

if (cartItems) {
  cartItems.addEventListener('click', (event) => {
    const button = event.target.closest('button[data-action]');
    if (!button) return;

    const index = Number(button.dataset.index);
    const action = button.dataset.action;
    const item = cart[index];
    if (!item) return;

    if (action === 'plus') item.quantity += 1;
    if (action === 'minus') item.quantity = Math.max(1, item.quantity - 1);
    if (action === 'remove') cart.splice(index, 1);
    renderCart();
  });
}

if (discountInput) {
  discountInput.addEventListener('input', renderCart);
}

if (productSearch && productGrid) {
  productSearch.addEventListener('input', () => {
    const query = productSearch.value.toLowerCase();
    document.querySelectorAll('.product-tile').forEach(tile => {
      tile.style.display = tile.textContent.toLowerCase().includes(query) ? '' : 'none';
    });
  });
}

renderCart();
