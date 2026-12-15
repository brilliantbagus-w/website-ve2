(() => {
  'use strict';

  const STORAGE_KEY = 'kik_cart_v1';
  const cfg = window.APP_CONFIG || { basePath: '', checkoutUrl: '/checkout' };

  function formatRupiah(amount) {
    return 'Rp ' + Number(amount || 0).toLocaleString('id-ID');
  }

  function escapeHtml(text) {
    return String(text)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function loadCart() {
    try {
      const raw = localStorage.getItem(STORAGE_KEY);
      const parsed = raw ? JSON.parse(raw) : [];
      return Array.isArray(parsed) ? parsed : [];
    } catch {
      return [];
    }
  }

  function saveCart(items) {
    localStorage.setItem(STORAGE_KEY, JSON.stringify(items));
    renderCart();
    renderCheckoutSummary();
  }

  function addItemToCart(item) {
    const cart = loadCart();
    const existing = cart.find(
      (entry) => Number(entry.id) === Number(item.id) && entry.variant === item.variant
    );
    if (existing) {
      existing.qty = Math.min(99, existing.qty + item.qty);
    } else {
      cart.push({
        id: Number(item.id),
        name: item.name,
        price: Number(item.price),
        dept: item.dept,
        variant: item.variant,
        image: item.image,
        slug: item.slug,
        qty: Math.max(1, Number(item.qty || 1)),
      });
    }
    saveCart(cart);
    showToast(`${item.name} ditambahkan ke keranjang`);
  }

  function updateItemQty(index, delta) {
    const cart = loadCart();
    if (!cart[index]) return;
    cart[index].qty += delta;
    if (cart[index].qty <= 0) {
      cart.splice(index, 1);
    }
    saveCart(cart);
  }

  function removeItem(index) {
    const cart = loadCart();
    cart.splice(index, 1);
    saveCart(cart);
  }

  let toastTimer = null;
  function showToast(message) {
    const el = document.getElementById('toastNotification');
    if (!el) return;
    el.textContent = message;
    el.hidden = false;
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => {
      el.hidden = true;
    }, 2600);
  }

  // Cart Drawer controls
  const drawer = document.getElementById('cartDrawer');
  const backdrop = document.getElementById('cartBackdrop');
  const openBtn = document.getElementById('openCartBtn');
  const closeBtn = document.getElementById('closeCartBtn');

  function openDrawer() {
    if (!drawer || !backdrop) return;
    backdrop.hidden = false;
    drawer.classList.add('is-open');
    drawer.setAttribute('aria-hidden', 'false');
  }

  function closeDrawer() {
    if (!drawer || !backdrop) return;
    drawer.classList.remove('is-open');
    drawer.setAttribute('aria-hidden', 'true');
    backdrop.hidden = true;
  }

  if (openBtn) openBtn.addEventListener('click', openDrawer);
  if (closeBtn) closeBtn.addEventListener('click', closeDrawer);
  if (backdrop) backdrop.addEventListener('click', closeDrawer);

  function renderCart() {
    const cart = loadCart();
    const badge = document.getElementById('cartCountBadge');
    const body = document.getElementById('cartDrawerBody');
    const footer = document.getElementById('cartDrawerFooter');
    const subtotalEl = document.getElementById('cartSubtotalText');

    const totalQty = cart.reduce((sum, item) => sum + Number(item.qty || 0), 0);
    const subtotal = cart.reduce((sum, item) => sum + Number(item.price) * Number(item.qty), 0);

    if (badge) badge.textContent = String(totalQty);
    if (!body || !footer) return;

    if (cart.length === 0) {
      body.innerHTML = `
        <div class="cart-empty">
          <p>Keranjang belanja masih kosong.</p>
          <p>Pilih produk unggulan TKR, TITL, atau DKV untuk mulai memesan.</p>
        </div>
      `;
      footer.hidden = true;
      return;
    }

    body.innerHTML = cart
      .map(
        (item, idx) => `
      <div class="cart-item">
        <img src="${escapeHtml(item.image)}" alt="${escapeHtml(item.name)}">
        <div>
          <p class="cart-item-title">${escapeHtml(item.name)}</p>
          <div class="cart-item-variant">${escapeHtml(item.dept)} &bull; ${escapeHtml(item.variant)}</div>
          <div class="cart-item-controls">
            <div class="mini-qty">
              <button type="button" data-cart-dec="${idx}" aria-label="Kurangi">&minus;</button>
              <span>${item.qty}</span>
              <button type="button" data-cart-inc="${idx}" aria-label="Tambah">+</button>
            </div>
            <strong>${formatRupiah(item.price * item.qty)}</strong>
            <button type="button" class="remove-item-btn" data-cart-rem="${idx}">Hapus</button>
          </div>
        </div>
      </div>
    `
      )
      .join('');

    if (subtotalEl) subtotalEl.textContent = formatRupiah(subtotal);
    footer.hidden = false;

    body.querySelectorAll('[data-cart-dec]').forEach((btn) => {
      btn.addEventListener('click', () => updateItemQty(Number(btn.dataset.cartDec), -1));
    });
    body.querySelectorAll('[data-cart-inc]').forEach((btn) => {
      btn.addEventListener('click', () => updateItemQty(Number(btn.dataset.cartInc), 1));
    });
    body.querySelectorAll('[data-cart-rem]').forEach((btn) => {
      btn.addEventListener('click', () => removeItem(Number(btn.dataset.cartRem)));
    });
  }

  // Mobile Menu
  const mobileBtn = document.getElementById('mobileMenuBtn');
  const mobileNav = document.getElementById('mobileNav');
  if (mobileBtn && mobileNav) {
    mobileBtn.addEventListener('click', () => {
      const expanded = mobileBtn.getAttribute('aria-expanded') === 'true';
      mobileBtn.setAttribute('aria-expanded', String(!expanded));
      mobileNav.hidden = expanded;
    });
  }

  // Catalog Add-to-Cart buttons
  document.querySelectorAll('.add-to-cart-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
      addItemToCart({
        id: btn.dataset.productId,
        name: btn.dataset.productName,
        price: btn.dataset.productPrice,
        dept: btn.dataset.productDept,
        variant: btn.dataset.productVariant,
        image: btn.dataset.productImage,
        slug: btn.dataset.productSlug,
        qty: 1,
      });
    });
  });

  // Catalog Client-side Instant Filter & Search
  const filterPills = document.querySelectorAll('.filter-pill');
  const searchInput = document.getElementById('catalogSearchInput');
  const productCards = document.querySelectorAll('#productGrid .product-card');
  const emptyCatalogState = document.getElementById('emptyCatalogState');
  const resetCatalogBtn = document.getElementById('resetCatalogFilterBtn');

  let activeDeptFilter =
    document.querySelector('.filter-pill.is-active')?.dataset.dept || 'ALL';

  function applyCatalogFilter() {
    if (productCards.length === 0) return;
    const query = (searchInput ? searchInput.value : '').trim().toLowerCase();
    let visibleCount = 0;

    productCards.forEach((card) => {
      const dept = card.dataset.dept || '';
      const haystack = card.dataset.search || '';
      const matchDept = activeDeptFilter === 'ALL' || dept === activeDeptFilter;
      const matchQuery = query === '' || haystack.includes(query);
      const show = matchDept && matchQuery;
      card.hidden = !show;
      if (show) visibleCount++;
    });

    if (emptyCatalogState) {
      emptyCatalogState.hidden = visibleCount > 0;
    }
  }

  filterPills.forEach((pill) => {
    pill.addEventListener('click', () => {
      filterPills.forEach((p) => p.classList.remove('is-active'));
      pill.classList.add('is-active');
      activeDeptFilter = pill.dataset.dept || 'ALL';
      applyCatalogFilter();
    });
  });

  if (searchInput) {
    searchInput.addEventListener('input', applyCatalogFilter);
  }

  if (resetCatalogBtn) {
    resetCatalogBtn.addEventListener('click', () => {
      activeDeptFilter = 'ALL';
      filterPills.forEach((p) => p.classList.toggle('is-active', p.dataset.dept === 'ALL'));
      if (searchInput) searchInput.value = '';
      applyCatalogFilter();
    });
  }

  // Product Detail Variant & Qty Stepper
  const variantBtns = document.querySelectorAll('#variantOptions .variant-pill');
  const detailAddBtn = document.getElementById('detailAddToCartBtn');
  const detailBuyBtn = document.getElementById('detailBuyNowBtn');
  const qtyInput = document.getElementById('detailQtyInput');
  const qtyDec = document.getElementById('qtyDecrease');
  const qtyInc = document.getElementById('qtyIncrease');

  variantBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      variantBtns.forEach((b) => b.classList.remove('is-selected'));
      btn.classList.add('is-selected');
      if (detailAddBtn) {
        detailAddBtn.dataset.productVariant = btn.dataset.variant;
      }
    });
  });

  if (qtyDec && qtyInput) {
    qtyDec.addEventListener('click', () => {
      qtyInput.value = String(Math.max(1, Number(qtyInput.value || 1) - 1));
    });
  }
  if (qtyInc && qtyInput) {
    qtyInc.addEventListener('click', () => {
      const max = Number(qtyInput.max || 99);
      qtyInput.value = String(Math.min(max, Number(qtyInput.value || 1) + 1));
    });
  }

  function addFromDetailPage() {
    if (!detailAddBtn) return;
    const qty = Math.max(1, Number(qtyInput ? qtyInput.value : 1));
    addItemToCart({
      id: detailAddBtn.dataset.productId,
      name: detailAddBtn.dataset.productName,
      price: detailAddBtn.dataset.productPrice,
      dept: detailAddBtn.dataset.productDept,
      variant: detailAddBtn.dataset.productVariant,
      image: detailAddBtn.dataset.productImage,
      slug: detailAddBtn.dataset.productSlug,
      qty,
    });
  }

  if (detailAddBtn) {
    detailAddBtn.addEventListener('click', () => {
      addFromDetailPage();
      openDrawer();
    });
  }

  if (detailBuyBtn) {
    detailBuyBtn.addEventListener('click', () => {
      addFromDetailPage();
      window.location.href = cfg.checkoutUrl;
    });
  }

  // Checkout Page Summary & Payload Sync
  function renderCheckoutSummary() {
    const container = document.getElementById('checkoutItemsContainer');
    const totalsBox = document.getElementById('checkoutTotals');
    const payloadInput = document.getElementById('cartPayloadInput');
    const submitBtn = document.getElementById('submitCheckoutBtn');

    if (!container) return;

    const cart = loadCart();
    if (payloadInput) {
      payloadInput.value = JSON.stringify(
        cart.map((i) => ({ id: i.id, qty: i.qty, variant: i.variant }))
      );
    }

    if (cart.length === 0) {
      container.innerHTML = `
        <div class="cart-empty">
          <p>Keranjang belanja Anda kosong.</p>
          <a href="${escapeHtml(cfg.basePath || '/')}" class="btn btn-secondary btn-sm">Pilih Produk KIK</a>
        </div>
      `;
      if (totalsBox) totalsBox.hidden = true;
      if (submitBtn) submitBtn.disabled = true;
      return;
    }

    if (submitBtn) submitBtn.disabled = false;

    container.innerHTML = cart
      .map(
        (item) => `
      <div class="summary-item">
        <img src="${escapeHtml(item.image)}" alt="${escapeHtml(item.name)}">
        <div class="summary-item-info">
          <strong>${escapeHtml(item.name)}</strong>
          <small>${escapeHtml(item.variant)} &bull; Qty ${item.qty}</small>
        </div>
        <strong>${formatRupiah(item.price * item.qty)}</strong>
      </div>
    `
      )
      .join('');

    const subtotal = cart.reduce((sum, i) => sum + Number(i.price) * Number(i.qty), 0);
    const checkedShip = document.querySelector('input[name="shipping_type"]:checked');
    const shippingFee = checkedShip ? Number(checkedShip.dataset.shippingFee || 0) : 0;
    const grandTotal = subtotal + shippingFee;

    const subEl = document.getElementById('summarySubtotal');
    const shipEl = document.getElementById('summaryShipping');
    const grandEl = document.getElementById('summaryGrandTotal');

    if (subEl) subEl.textContent = formatRupiah(subtotal);
    if (shipEl) shipEl.textContent = shippingFee === 0 ? 'Gratis' : formatRupiah(shippingFee);
    if (grandEl) grandEl.textContent = formatRupiah(grandTotal);
    if (totalsBox) totalsBox.hidden = false;
  }

  document.querySelectorAll('input[name="shipping_type"]').forEach((radio) => {
    radio.addEventListener('change', renderCheckoutSummary);
  });

  // Clear cart after successful invoice generation
  if (document.querySelector('[data-clear-cart="true"]')) {
    localStorage.removeItem(STORAGE_KEY);
  }

  // Initial render
  renderCart();
  renderCheckoutSummary();
})();
