<?php
/** @var string $invoiceCode */
/** @var string $createdAt */
/** @var string $customerName */
/** @var string $customerPhone */
/** @var string $customerEmail */
/** @var string $shippingLabel */
/** @var string $address */
/** @var string $paymentLabel */
/** @var string $notes */
/** @var array $items */
/** @var int $subtotal */
/** @var int $shippingFee */
/** @var int $grandTotal */

$waLines = [
    'Halo Admin ' . APP_NAME . ',',
    'Saya telah membuat pesanan KIK melalui website:',
    'No. Nota: *' . $invoiceCode . '*',
    'Nama: ' . $customerName,
    'No. WA: ' . $customerPhone,
    'Pengiriman: ' . $shippingLabel,
    'Pembayaran: ' . $paymentLabel,
    '',
    'Detail Produk:',
];

foreach ($items as $idx => $item) {
    $waLines[] = ($idx + 1) . '. ' . $item['name'] . ' (' . $item['variant'] . ') x' . $item['qty'] . ' = ' . format_rupiah($item['line_total']);
}
$waLines[] = '';
$waLines[] = 'Total Tagihan: *' . format_rupiah($grandTotal) . '*';
if ($notes !== '') {
    $waLines[] = 'Catatan: ' . $notes;
}

$waUrl = 'https://wa.me/' . STORE_WHATSAPP . '?text=' . rawurlencode(implode("\n", $waLines));
?>

<section class="page-section" data-clear-cart="true">
  <div class="container invoice-container">
    <div class="invoice-banner">
      <span class="invoice-check" aria-hidden="true">&#10003;</span>
      <div>
        <h1>Pesanan Berhasil Dicatat</h1>
        <p>Nota digital Anda telah diterbitkan oleh server. Silakan cetak atau konfirmasi via WhatsApp Unit Produksi.</p>
      </div>
    </div>

    <div class="invoice-card">
      <div class="invoice-head">
        <div>
          <span class="section-kicker">Nota Pembelian Resmi</span>
          <h2><?= e(APP_NAME) ?> — Unit Produksi SMK</h2>
          <p><?= e(STORE_ADDRESS) ?></p>
        </div>
        <div class="invoice-meta-box">
          <div><small>Nomor Nota</small><strong><?= e($invoiceCode) ?></strong></div>
          <div><small>Tanggal</small><strong><?= e($createdAt) ?></strong></div>
        </div>
      </div>

      <div class="invoice-parties">
        <div>
          <h3>Pemesan</h3>
          <p><strong><?= e($customerName) ?></strong></p>
          <p>WhatsApp: <?= e($customerPhone) ?></p>
          <?php if ($customerEmail !== ''): ?>
            <p>Email: <?= e($customerEmail) ?></p>
          <?php endif; ?>
        </div>
        <div>
          <h3>Pengiriman &amp; Pembayaran</h3>
          <p><strong><?= e($shippingLabel) ?></strong></p>
          <p><?= e($address) ?></p>
          <p>Pembayaran: <?= e($paymentLabel) ?></p>
        </div>
      </div>

      <div class="invoice-table-wrap">
        <table class="invoice-table">
          <thead>
            <tr>
              <th>Produk</th>
              <th>Jurusan</th>
              <th>Harga</th>
              <th>Qty</th>
              <th class="text-right">Subtotal</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($items as $item): ?>
              <tr>
                <td>
                  <strong><?= e($item['name']) ?></strong>
                  <div class="table-sub"><?= e($item['sku']) ?> &bull; <?= e($item['variant']) ?></div>
                </td>
                <td><span class="dept-pill dept-<?= e(strtolower($item['department'])) ?>"><?= e($item['department']) ?></span></td>
                <td><?= e(format_rupiah($item['price'])) ?></td>
                <td><?= (int) $item['qty'] ?></td>
                <td class="text-right"><strong><?= e(format_rupiah($item['line_total'])) ?></strong></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <?php if ($notes !== ''): ?>
        <div class="invoice-notes">
          <strong>Catatan Pemesan:</strong> <?= e($notes) ?>
        </div>
      <?php endif; ?>

      <div class="invoice-totals">
        <div><span>Subtotal Produk</span><strong><?= e(format_rupiah($subtotal)) ?></strong></div>
        <div><span>Ongkos Kirim</span><strong><?= $shippingFee === 0 ? 'Gratis' : e(format_rupiah($shippingFee)) ?></strong></div>
        <div class="invoice-grand"><span>Total Pembayaran</span><strong><?= e(format_rupiah($grandTotal)) ?></strong></div>
      </div>

      <div class="invoice-actions no-print">
        <a href="<?= e($waUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary">
          Konfirmasi Pesanan via WhatsApp
        </a>
        <button type="button" class="btn btn-secondary" onclick="window.print()">
          Cetak / Simpan PDF Nota
        </button>
        <a href="<?= e(url('/')) ?>" class="btn btn-ghost">Kembali ke Katalog</a>
      </div>
    </div>
  </div>
</section>
