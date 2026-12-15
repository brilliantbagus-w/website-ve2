  </main>

  <?php require __DIR__ . '/cart-drawer.php'; ?>

  <footer class="site-footer">
    <div class="container footer-grid">
      <div class="footer-brand">
        <div class="brand">
          <span class="brand-mark" aria-hidden="true">K</span>
          <span class="brand-text">
            <strong><?= e(APP_NAME) ?></strong>
            <small><?= e(APP_SUBTITLE) ?></small>
          </span>
        </div>
        <p class="footer-desc">
          Website e-commerce yang dirancang dan dibangun dengan PHP Native oleh siswa kelas XII Rekayasa Perangkat Lunak (RPL) untuk memasarkan produk unggulan KIK dari jurusan TKR, TITL, dan DKV.
        </p>
      </div>

      <div>
        <h3 class="footer-heading">Jurusan Mitra</h3>
        <ul class="footer-links">
          <li><a href="<?= e(url('/?jurusan=TKR#katalog')) ?>">TKR — Kerajinan Besi</a></li>
          <li><a href="<?= e(url('/?jurusan=TITL#katalog')) ?>">TITL — Mesin Pencacah Rumput</a></li>
          <li><a href="<?= e(url('/?jurusan=DKV#katalog')) ?>">DKV — Kaos DTF &amp; Merchandise</a></li>
        </ul>
      </div>

      <div>
        <h3 class="footer-heading">Navigasi</h3>
        <ul class="footer-links">
          <li><a href="<?= e(url('/')) ?>">Beranda &amp; Katalog</a></li>
          <li><a href="<?= e(url('tentang')) ?>">Tentang Ujian Praktik</a></li>
          <li><a href="<?= e(url('checkout')) ?>">Checkout Pesanan</a></li>
        </ul>
      </div>

      <div>
        <h3 class="footer-heading">Unit Produksi SMK</h3>
        <ul class="footer-meta">
          <li><?= e(STORE_ADDRESS) ?></li>
          <li>Email: <?= e(STORE_EMAIL) ?></li>
          <li>Jam Operasional: Senin–Jumat, 08.00–15.30 WIB</li>
        </ul>
      </div>
    </div>

    <div class="container footer-bottom">
      <span>&copy; <?= date('Y') ?> <?= e(APP_NAME) ?> — Proyek Ujian Praktik KIK XII RPL.</span>
      <span class="footer-tech">Built with Native PHP &bull; Ready for GitHub &amp; Vercel</span>
    </div>
  </footer>

  <script src="<?= e(asset('js/app.js')) ?>" defer></script>
</body>
</html>
