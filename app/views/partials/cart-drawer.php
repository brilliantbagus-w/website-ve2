<aside class="cart-drawer-backdrop" id="cartBackdrop" hidden></aside>
<aside class="cart-drawer" id="cartDrawer" aria-hidden="true" aria-label="Keranjang Belanja">
  <div class="cart-drawer-header">
    <div>
      <h2>Keranjang Belanja</h2>
      <p class="cart-drawer-sub">Produk KIK SMK siap dipesan</p>
    </div>
    <button type="button" class="icon-btn" id="closeCartBtn" aria-label="Tutup keranjang">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
        <line x1="18" y1="6" x2="6" y2="18"></line>
        <line x1="6" y1="6" x2="18" y2="18"></line>
      </svg>
    </button>
  </div>

  <div class="cart-drawer-body" id="cartDrawerBody">
    <!-- Diisi dinamis oleh app.js -->
  </div>

  <div class="cart-drawer-footer" id="cartDrawerFooter" hidden>
    <div class="cart-subtotal-row">
      <span>Subtotal Produk</span>
      <strong id="cartSubtotalText">Rp 0</strong>
    </div>
    <p class="cart-note">Ongkos kirim dihitung saat memilih metode pengambilan di halaman checkout.</p>
    <a href="<?= e(url('checkout')) ?>" class="btn btn-primary btn-full">Lanjut ke Checkout</a>
  </div>
</aside>

<div class="toast" id="toastNotification" role="status" aria-live="polite" hidden></div>
