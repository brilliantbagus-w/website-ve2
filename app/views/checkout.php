<?php
/** @var array $errors */
/** @var array $old */
?>

<section class="page-section">
  <div class="container">
    <div class="page-heading">
      <span class="section-kicker">Langkah Akhir</span>
      <h1 class="section-title">Checkout Pesanan KIK</h1>
      <p class="section-lead">Lengkapi data pemesan untuk menerbitkan nota pembelian resmi Unit Produksi SMK.</p>
    </div>

    <?php if (!empty($errors)): ?>
      <div class="alert-error" role="alert">
        <strong>Periksa kembali data pesanan Anda:</strong>
        <ul>
          <?php foreach ($errors as $error): ?>
            <li><?= e($error) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="POST" action="<?= e(url('checkout')) ?>" class="checkout-layout" id="checkoutForm">
      <input type="hidden" name="cart_payload" id="cartPayloadInput" value="[]">

      <div class="checkout-form-card">
        <h2>1. Informasi Pemesan</h2>
        <div class="form-grid">
          <div class="form-group">
            <label for="customer_name">Nama Lengkap <span class="req">*</span></label>
            <input
              type="text"
              id="customer_name"
              name="customer_name"
              required
              placeholder="Contoh: Budi Santoso"
              value="<?= e($old['customer_name'] ?? '') ?>"
            >
          </div>

          <div class="form-group">
            <label for="customer_phone">No. WhatsApp Aktif <span class="req">*</span></label>
            <input
              type="tel"
              id="customer_phone"
              name="customer_phone"
              required
              placeholder="0812xxxxxxxx"
              value="<?= e($old['customer_phone'] ?? '') ?>"
            >
          </div>
        </div>

        <div class="form-group">
          <label for="customer_email">Email (Opsional)</label>
          <input
            type="email"
            id="customer_email"
            name="customer_email"
            placeholder="nama@email.com"
            value="<?= e($old['customer_email'] ?? '') ?>"
          >
        </div>

        <hr class="form-divider">

        <h2>2. Metode Pengambilan / Pengiriman</h2>
        <?php $selectedShip = $old['shipping_type'] ?? 'pickup'; ?>
        <div class="radio-card-group">
          <label class="radio-card">
            <input type="radio" name="shipping_type" value="pickup" data-shipping-fee="0" <?= $selectedShip === 'pickup' ? 'checked' : '' ?>>
            <div>
              <strong>Ambil di Unit Produksi SMK</strong>
              <small>Gratis ongkir • Bisa cek langsung kualitas barang &amp; demo mesin</small>
            </div>
            <span class="radio-price">Gratis</span>
          </label>

          <label class="radio-card">
            <input type="radio" name="shipping_type" value="local" data-shipping-fee="20000" <?= $selectedShip === 'local' ? 'checked' : '' ?>>
            <div>
              <strong>Kurir Lokal Sekolah (Area Kota)</strong>
              <small>Diantar oleh tim logistik KIK SMK dalam 1–2 hari kerja</small>
            </div>
            <span class="radio-price">Rp 20.000</span>
          </label>

          <label class="radio-card">
            <input type="radio" name="shipping_type" value="expedition" data-shipping-fee="45000" <?= $selectedShip === 'expedition' ? 'checked' : '' ?>>
            <div>
              <strong>Ekspedisi Reguler / Kargo Darat</strong>
              <small>Estimasi tarif dasar untuk pengiriman luar kota</small>
            </div>
            <span class="radio-price">Rp 45.000</span>
          </label>
        </div>

        <div class="form-group" id="addressGroup">
          <label for="address">Alamat Pengiriman Lengkap</label>
          <textarea
            id="address"
            name="address"
            rows="3"
            placeholder="Isi alamat lengkap jika memilih Kurir Lokal atau Ekspedisi..."
          ><?= e($old['address'] ?? '') ?></textarea>
        </div>

        <hr class="form-divider">

        <h2>3. Metode Pembayaran &amp; Catatan</h2>
        <?php $selectedPay = $old['payment_method'] ?? 'qris'; ?>
        <div class="form-grid">
          <div class="form-group">
            <label for="payment_method">Metode Pembayaran</label>
            <select id="payment_method" name="payment_method">
              <option value="qris" <?= $selectedPay === 'qris' ? 'selected' : '' ?>>QRIS Unit Produksi SMK</option>
              <option value="transfer" <?= $selectedPay === 'transfer' ? 'selected' : '' ?>>Transfer Bank Sekolah (BRI / BCA)</option>
              <option value="cod" <?= $selectedPay === 'cod' ? 'selected' : '' ?>>Bayar Tunai di Ruang KIK</option>
            </select>
          </div>

          <div class="form-group">
            <label for="notes">Catatan Custom / Pesanan (Opsional)</label>
            <input
              type="text"
              id="notes"
              name="notes"
              placeholder="Misal: Custom logo OSIS / warna rak doff"
              value="<?= e($old['notes'] ?? '') ?>"
            >
          </div>
        </div>

        <button type="submit" class="btn btn-primary btn-lg btn-full" id="submitCheckoutBtn">
          Buat Pesanan &amp; Terbitkan Nota
        </button>
      </div>

      <aside class="checkout-summary-card">
        <h2>Ringkasan Pesanan</h2>
        <div id="checkoutItemsContainer">
          <!-- Diisi dinamis oleh app.js -->
        </div>

        <div class="summary-totals" id="checkoutTotals" hidden>
          <div class="summary-row">
            <span>Subtotal Produk</span>
            <strong id="summarySubtotal">Rp 0</strong>
          </div>
          <div class="summary-row">
            <span>Ongkos Kirim</span>
            <strong id="summaryShipping">Gratis</strong>
          </div>
          <div class="summary-row summary-grand">
            <span>Total Tagihan</span>
            <strong id="summaryGrandTotal">Rp 0</strong>
          </div>
        </div>
      </aside>
    </form>
  </div>
</section>
